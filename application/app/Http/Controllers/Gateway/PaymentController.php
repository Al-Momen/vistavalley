<?php

namespace App\Http\Controllers\Gateway;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Order;
use App\Models\Villa;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\Product;
use App\Lib\FormProcessor;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\GatewayCurrency;
use App\Models\AdminNotification;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;


class PaymentController extends Controller
{

    public function villaPayment(Request $request)
    {
        $request->validate([
            'method_code'          => 'required',
            'currency'             => 'required',
            'villa_id'             => 'required|exists:villas,id',
            'check_in'             => ['required', 'date_format:Y/m/d', 'after_or_equal:' . now()->format('Y/m/d')],
            'check_out'            => ['required', 'date_format:Y/m/d', 'after:check_in'],
            'adult_person'         => 'required|integer|min:1',
            'children_person'      => 'nullable|integer|min:0',
            'first_name'           => 'required|string|max:100',
            'last_name'            => 'required|string|max:100',
            'email'                => 'required|email|max:150',
            'phone'                => 'required|string|max:25',
            'address'              => 'required',
            'note'                 => 'nullable',
            'complimentary_pickup' => 'required|in:0,1',
        ], [
            'method_code.required'           => 'Please select a payment method.',
            'currency.required'              => 'Currency is required.',
            'villa_id.required'              => 'Villa information is missing.',
            'villa_id.exists'                => 'The selected villa does not exist.',
            'check_in.required'              => 'Check-in date is required.',
            'check_in.date_format'           => 'Check-in date format is invalid (Y/m/d).',
            'check_in.after_or_equal'        => 'Check-in date cannot be in the past.',
            'check_out.required'             => 'Check-out date is required.',
            'check_out.date_format'          => 'Check-out date format is invalid (Y/m/d).',
            'check_out.after'                => 'Check-out date must be after the check-in date.',
            'adult_person.required'          => 'Please enter number of adults.',
            'adult_person.integer'           => 'Adults field must be a valid number.',
            'adult_person.min'               => 'At least 1 adult is required.',
            'children_person.integer'        => 'Children field must be a valid number.',
            'children_person.min'            => 'Children count cannot be negative.',
            'first_name.required'            => 'First name is required.',
            'first_name.string'              => 'First name must be a valid string.',
            'first_name.max'                 => 'First name may not be greater than 100 characters.',
            'last_name.required'             => 'Last name is required.',
            'last_name.string'               => 'Last name must be a valid string.',
            'last_name.max'                  => 'Last name may not be greater than 100 characters.',
            'email.required'                 => 'Email address is required.',
            'email.email'                    => 'Please enter a valid email address.',
            'email.max'                      => 'Email may not be greater than 150 characters.',
            'phone.required'                 => 'Phone number is required.',
            'phone.string'                   => 'Phone number must be a valid string.',
            'phone.max'                      => 'Phone number may not be greater than 25 characters.',
            'address.required'               => 'Full address is required.',
            'complimentary_pickup.required' => 'Please choose if you want complimentary pickup.',
            'complimentary_pickup.in'       => 'Invalid value for complimentary pickup option.',
        ]);



        $villa = Villa::findOrFail($request->villa_id);

        $price = discountPrice($villa->price, $villa->discount) *  villaVacationCount($request->check_in, $request->check_out);
        $user = auth()->user();

        $from = Carbon::parse($request->check_in)->format('Y-m-d');
        $to = Carbon::parse($request->check_out)->format('Y-m-d');
        //  existing bookings check
        $overlappingBookings = checkVillaAvailability($from, $to, $villa->id, $booking = null);

        if ($overlappingBookings) {
            $notify[] = ['error', 'Booking already exists during this time'];
            return back()->withErrors($notify)->withInput($request->all());
        }

        $gate = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', 1);
        })->where('method_code', $request->method_code)->where('currency', $request->currency)->first();
        if (!$gate) {
            $notify[] = ['error', 'Invalid gateway'];
            return back()->withErrors($notify)->withInput($request->all());
        }

        if ($gate->min_amount > $price || $gate->max_amount < $price) {
            $notify[] = ['error', 'Please follow Payment limit'];
            return back()->withErrors($notify)->withInput($request->all());
        }

        $charge = $gate->fixed_charge + ($price * $gate->percent_charge / 100);
        $payable = $price + $charge;
        $final_amo = $payable * $gate->rate;

        // Booking table data insert
        $booking = new Booking();
        $booking->user_id = $user->id;
        $booking->villa_id = $villa->id;
        $booking->booking_number = getTrx(4);
        $booking->check_in = $from;
        $booking->check_out = $to;
        $booking->price = $price;
        $booking->discount = $villa->discount;
        $booking->adult_person = $request->adult_person ?? 0;
        $booking->children_person = $request->children_person ?? 0;
        $booking->note = $request->note ?? 0;
        $booking->complimentary_pickup = $request->complimentary_pickup;
        $booking->status = 0; //its Initiated
        $booking->save();


        $adminNotification = new AdminNotification();
        $adminNotification->user_id = $booking->user_id;
        $adminNotification->title = 'Booking request from ' . $user->fullname;
        $adminNotification->click_url = urlPath('admin.booking.details', $booking->id);
        $adminNotification->save();

        notify($user, 'BOOKING_REQUEST', [
            'villa_name' => $villa->name,
            'booking_number' => $booking->booking_number,
            'amount' => showAmount($booking->price),
            'check_in' => showDateTime($booking->check_in),
            'check_out' => showDateTime($booking->check_out),
        ]);


        $data = new Deposit();
        $data->user_id = $user->id;
        $data->booking_id = $booking->id;
        $data->method_code = $gate->method_code;
        $data->method_currency = strtoupper($gate->currency);
        $data->amount = $price;
        $data->charge = $charge;
        $data->rate = $gate->rate;
        $data->final_amo = $final_amo;
        $data->btc_amo = 0;
        $data->btc_wallet = "";
        $data->trx = getTrx();
        $data->try = 0;
        $data->status = 0;
        $data->save();
        session()->put('Track', $data->trx);
        return to_route('user.deposit.confirm');
    }

    // end product place
    public function deposit()
    {
        $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', 1);
        })->with('method')->orderby('method_code')->get();
        $pageTitle = 'Deposit Methods';
        return view($this->activeTemplate . 'user.payment.deposit', compact('gatewayCurrency', 'pageTitle'));
    }

    public function depositInsert(Request $request)
    {

        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'method_code' => 'required',
            'currency' => 'required',
        ]);


        $user = auth()->user();
        $gate = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', 1);
        })->where('method_code', $request->method_code)->where('currency', $request->currency)->first();
        if (!$gate) {
            $notify[] = ['error', 'Invalid gateway'];
            return back()->withNotify($notify);
        }

        if ($gate->min_amount > $request->amount || $gate->max_amount < $request->amount) {
            $notify[] = ['error', 'Please follow deposit limit'];
            return back()->withNotify($notify);
        }

        $charge = $gate->fixed_charge + ($request->amount * $gate->percent_charge / 100);
        $payable = $request->amount + $charge;
        $final_amo = $payable * $gate->rate;

        $data = new Deposit();
        $data->user_id = $user->id;
        $data->method_code = $gate->method_code;
        $data->method_currency = strtoupper($gate->currency);
        $data->amount = $request->amount;
        $data->charge = $charge;
        $data->rate = $gate->rate;
        $data->final_amo = $final_amo;
        $data->btc_amo = 0;
        $data->btc_wallet = "";
        $data->trx = getTrx();
        $data->try = 0;
        $data->status = 0;
        $data->save();
        session()->put('Track', $data->trx);
        return to_route('user.deposit.confirm');
    }


    public function appDepositConfirm($hash)
    {
        try {
            $id = decrypt($hash);
        } catch (\Exception $ex) {
            return "Sorry, invalid URL.";
        }
        $data = Deposit::where('id', $id)->where('status', 0)->orderBy('id', 'DESC')->firstOrFail();
        $user = User::findOrFail($data->user_id);
        auth()->login($user);
        session()->put('Track', $data->trx);
        return to_route('user.deposit.confirm');
    }


    public function depositConfirm()
    {
        $track = session()->get('Track');
        $deposit = Deposit::where('trx', $track)->where('status', 0)->orderBy('id', 'DESC')->with('gateway')->firstOrFail();


        if ($deposit->method_code >= 1000) {
            return to_route('user.deposit.manual.confirm');
        }

        $dirName = $deposit->gateway->alias;
        $new = __NAMESPACE__ . '\\' . $dirName . '\\ProcessController';

        $data = $new::process($deposit);
        $data = json_decode($data);


        if (isset($data->error)) {
            $notify[] = ['error', $data->message];
            return to_route(gatewayRedirectUrl())->withNotify($notify);
        }
        if (isset($data->redirect)) {
            return redirect($data->redirect_url);
        }

        // for Stripe V3
        if (isset($data->session)) {
            $deposit->btc_wallet = $data->session->id;
            $deposit->save();
        }

        $pageTitle = 'Payment Confirm';
        return view($this->activeTemplate . $data->view, compact('data', 'pageTitle', 'deposit'));
    }


    public static function userDataUpdate($deposit, $isManual = null)
    {

        $booking = Booking::findOrFail($deposit->booking_id);

        $from = Carbon::parse($booking->check_in)->format('Y-m-d');
        $to = Carbon::parse($booking->check_out)->format('Y-m-d');

        //  existing bookings check
        $overlappingBookings = checkVillaAvailability($from, $to, $booking->villa_id, $booking);

        if ($overlappingBookings) {
            return ['bookingExists' => true];
        }

        if ($deposit->status == 0 || $deposit->status == 2) {
            $deposit->status = 1;
            $deposit->save();

            $user = User::find($deposit->user_id);
            if ($deposit->booking_id == 0) {
                $user->balance += $deposit->amount;
                $user->save();
            }

            // if booking
            if ($deposit->booking_id != 0) {
                $booking->status = 1;
                $booking->save();

                $adminNotification = new AdminNotification();
                $adminNotification->user_id = $deposit->user_id;
                $adminNotification->title = 'Booking place from ' . $user->fullname;
                $adminNotification->click_url = urlPath('admin.deposit.successful');
                $adminNotification->save();

                notify($user, 'BOOKING_SUCCESS', [
                    'villa_name' => strtolower(ucfirst($booking->villa->name)),
                    'booking_number' => $booking->booking_number,
                    'amount' => showAmount($booking->price),
                    'trx' => $user->trx,
                    'post_balance' => showAmount($user->balance)
                ]);
            }

            $transaction = new Transaction();
            $transaction->user_id = $deposit->user_id;
            $transaction->amount = $deposit->amount;
            $transaction->post_balance = $user->balance;
            $transaction->charge = $deposit->charge;
            $transaction->trx_type = '+';
            $transaction->details = 'Payment Via ' . $deposit->gatewayCurrency()->name;
            $transaction->trx = $deposit->trx;
            $transaction->remark = 'payment';
            $transaction->save();

            if (!$isManual) {
                $adminNotification = new AdminNotification();
                $adminNotification->user_id = $user->id;
                $adminNotification->title = 'Payment successful via ' . $deposit->gatewayCurrency()->name;
                $adminNotification->click_url = urlPath('admin.deposit.successful');
                $adminNotification->save();
            }

            notify($user, $isManual ? 'PAYMENT_APPROVE' : 'PAYMENT_COMPLETE', [
                'villa_name' => strtolower(ucfirst($booking->villa->name)),
                'method_name' => $deposit->gatewayCurrency()->name,
                'method_currency' => $deposit->method_currency,
                'method_amount' => showAmount($deposit->final_amo),
                'amount' => showAmount($deposit->amount),
                'charge' => showAmount($deposit->charge),
                'rate' => showAmount($deposit->rate),
                'trx' => $deposit->trx,
                'post_balance' => showAmount($user->balance)
            ]);
        }
    }

    public function manualDepositConfirm()
    {
        $track = session()->get('Track');
        $data = Deposit::with('gateway')->where('status', 0)->where('trx', $track)->first();
        if (!$data) {
            return to_route(gatewayRedirectUrl());
        }
        if ($data->method_code > 999) {
            $pageTitle = 'Payment Confirm';
            $method = $data->gatewayCurrency();
            $gateway = $method->method;
            return view($this->activeTemplate . 'user.payment.manual', compact('data', 'pageTitle', 'method', 'gateway'));
        }
        abort(404);
    }

    public function manualDepositUpdate(Request $request)
    {
        $track = session()->get('Track');
        $data = Deposit::with('gateway', 'booking.villa')->where('status', 0)->where('trx', $track)->first();

        if (!$data) {
            return to_route(gatewayRedirectUrl());
        }
        $gatewayCurrency = $data->gatewayCurrency();
        $gateway = $gatewayCurrency->method;
        $formData = $gateway->form->form_data;

        $formProcessor = new FormProcessor();
        $validationRule = $formProcessor->valueValidation($formData);
        $request->validate($validationRule);
        $userData = $formProcessor->processFormData($request, $formData);

        $data->booking->status = 2; // booking pending
        $data->booking->save();


        $data->detail = $userData;
        $data->status = 2; // pending
        $data->save();


        $adminNotification = new AdminNotification();
        $adminNotification->user_id = $data->user->id;
        $adminNotification->title = 'Payment request from ' . $data->user->username;
        $adminNotification->click_url = urlPath('admin.deposit.details', $data->id);
        $adminNotification->save();

        notify($data->user, 'PAYMENT_PENDING', [
            'villa_name' => strtolower(ucfirst($data->booking->villa->name)),
            'method_name' => $data->gatewayCurrency()->name,
            'method_currency' => $data->method_currency,
            'method_amount' => showAmount($data->final_amo),
            'amount' => showAmount($data->amount),
            'charge' => showAmount($data->charge),
            'rate' => showAmount($data->rate),
            'trx' => $data->trx
        ]);

        $notify[] = ['success', 'Your Payment request has been taken'];
        return to_route('user.deposit.history')->withNotify($notify);
    }
}
