<?php

namespace App\Http\Controllers\User;

use Carbon\Carbon;
use App\Models\Villa;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\GatewayCurrency;
use App\Http\Controllers\Controller;

class BookingController extends Controller
{
    public function checkout(Request $request)
    {
        $villa = Villa::where('status', 1)->where('id', $request->villa_id)->firstOrFail();
        $bladeInputDisable = false;

        $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', 1);
        })->with('method')->orderby('method_code')->get();

        // Always validate villa_id
        $request->validate([
            'villa_id' => 'required|integer|exists:villas,id',
        ]);

        // Determine previous route path (without domain, query string)
        $previousUrl = url()->previous();
        $previousPath = parse_url($previousUrl, PHP_URL_PATH);
        $villaPath = parse_url(route('villa'), PHP_URL_PATH);

        // If previous URL is NOT from route('villa'), validate the date
        if ($previousPath !== $villaPath) {
            if ($request->has('date')) {
                $bladeInputDisable = true;
                $request->validate([
                    'date' => 'required|string',
                ]);
            }
        }

        // If date is present, parse and validate check-in and check-out and existing bookings check
        if ($request->date) {
            $date = explode('-', $request->date);
            $request->merge([
                'check_in' => isset($date[0]) ? trim($date[0]) : null,
                'check_out' => isset($date[1]) ? trim($date[1]) : null
            ]);

            $request->validate([
                'check_in' => 'required|date_format:m/d/Y',
                'check_out' => 'required|date_format:m/d/Y'
            ]);

            $from = Carbon::parse($request->check_in)->format('Y-m-d');
            $to = Carbon::parse($request->check_out)->format('Y-m-d');
            
            $overlappingBookings = checkVillaAvailability($from, $to, $villa->id, $booking = null);

            if ($overlappingBookings) {
                $notify[] = ['error', 'Booking already exists during this time'];
      
                return back()->withErrors($notify)->withInput($request->all());
            }
        }

        // Prepare user address if logged in
        $address = '';
        if (auth()->check()) {
            foreach (auth()->user()->address as $item) {
                $address .= $item ?? '';
                $address .= ', ';
            }
            $address = rtrim($address, ', ');
        }

        $pageTitle = "Reserve Your Stay";
        $pageSubTitle = "Time to unwind";
        $checkIn = $request->check_in;
        $checkOut = $request->check_out;

        $villaPrice = discountPrice($villa->price, $villa->discount);
        $villaFinalPrice = showAmount($villaPrice);


        return view($this->activeTemplate . 'villa.checkout', compact(
            'pageTitle',
            'pageSubTitle',
            'villa',
            'checkIn',
            'checkOut',
            'address',
            'bladeInputDisable',
            'gatewayCurrency',
            'villaFinalPrice'
        ));
    }

    public function bookings()
    {
        $pageTitle = "Bookings";
        $bookings = Booking::with('villa')->where('user_id', auth()->id())->getSearch(['booking_number'])->latest()->paginate(getPaginate());
        return view($this->activeTemplate . 'user.booking.index', compact('pageTitle', 'bookings'));
    }

    public function bookingDetails($id)
    {
        $pageTitle = "Booking Details";
        $bookingDetails = Booking::with('villa', 'user')->where('user_id', auth()->id())->findOrFail($id);
        return view($this->activeTemplate . 'user.booking.details', compact('pageTitle', 'bookingDetails'));
    }
}
