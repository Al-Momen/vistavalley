<?php

namespace App\Http\Controllers\User;

use Carbon\Carbon;
use App\Models\Form;
use App\Models\Order;
use App\Models\Review;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\Product;
use App\Models\Wishlist;
use App\Lib\FormProcessor;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Lib\GoogleAuthenticator;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function home()
    {
        $pageTitle                   = 'Dashboard';
        $user                        = auth()->user();
        $widget['total_bookings']    = Booking::where('user_id', $user->id)->count();
        $widget['approved_bookings'] = Booking::where('user_id', $user->id)->where('status', 1)->count();
        $widget['pending_bookings']  = Booking::where('user_id', $user->id)->where('status', 2)->count();
        $widget['canceled_bookings']  = Booking::where('user_id', $user->id)->where('status', 5)->count();
        $bookings                    = Booking::with('villa')->where('user_id', $user->id)->limit(10)->get();
        $widget['bookmarks']         = Wishlist::where('user_id', $user->id)->count();
        $widget['total_support']     = SupportTicket::where('user_id', $user->id)->count();
        $widget['active_supports'] =  SupportTicket::where('user_id', $user->id)
            ->where('status', 1)->count();
        $widget['open_supports'] =  SupportTicket::where('user_id', $user->id)
            ->where('status', 0)->count();

        // order graph
        $monthlyData = Booking::selectRaw('MONTH(created_at) as month, COUNT(*) as total_booking')
            ->where('user_id', $user->id)
            ->whereYear('created_at', date('Y'))
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->pluck('total_booking', 'month');

        $months = [];
        $quantities = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('M', mktime(0, 0, 0, $i, 1));
            $quantities[] = $monthlyData[$i] ?? 0;
        }

        $monthlyBooking = [
            'months' => $months,
            'quantities' => $quantities
        ];

        // deposit
        $monthlyData = Deposit::where('user_id', $user->id)
            ->whereYear('created_at', Carbon::now()->year)
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total_amount')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total_amount', 'month');

        $months = [];
        $amounts = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('M', mktime(0, 0, 0, $i, 1));
            $amounts[] = $monthlyData[$i] ?? 0;
        }

        $monthlyDeposits = [
            'months' => $months,
            'amounts' => $amounts
        ];


        return view($this->activeTemplate . 'user.dashboard', compact('pageTitle', 'widget', 'monthlyBooking', 'monthlyDeposits', 'bookings'));
    }

    public function depositHistory(Request $request)
    {
        $pageTitle = 'Payment Log';
        $deposits = auth()->user()->deposits();
        if ($request->search) {
            $deposits = $deposits->where('trx', $request->search);
        }
        $deposits = $deposits->with(['gateway'])->orderBy('id', 'desc')->paginate(getPaginate());
        return view($this->activeTemplate . 'user.deposit_history', compact('pageTitle', 'deposits'));
    }

    public function show2faForm()
    {
        $general = gs();
        $ga = new GoogleAuthenticator();
        $user = auth()->user();
        $secret = $ga->createSecret();
        $qrCodeUrl = $ga->getQRCodeGoogleUrl($user->username . '@' . $general->site_name, $secret);
        $pageTitle = '2FA Setting';
        return view($this->activeTemplate . 'user.twofactor', compact('pageTitle', 'secret', 'qrCodeUrl'));
    }

    public function create2fa(Request $request)
    {
        $user = auth()->user();
        $this->validate($request, [
            'key' => 'required',
            'code' => 'required',
        ]);
        $response = verifyG2fa($user, $request->code, $request->key);
        if ($response) {
            $user->tsc = $request->key;
            $user->ts = 1;
            $user->save();
            $notify[] = ['success', 'Google authenticator activated successfully'];
            return back()->withNotify($notify);
        } else {
            $notify[] = ['error', 'Wrong verification code'];
            return back()->withNotify($notify);
        }
    }

    public function disable2fa(Request $request)
    {
        $this->validate($request, [
            'code' => 'required',
        ]);

        $user = auth()->user();
        $response = verifyG2fa($user, $request->code);
        if ($response) {
            $user->tsc = null;
            $user->ts = 0;
            $user->save();
            $notify[] = ['success', 'Two factor authenticator deactivated successfully'];
        } else {
            $notify[] = ['error', 'Wrong verification code'];
        }
        return back()->withNotify($notify);
    }

    public function transactions(Request $request)
    {
        $pageTitle = 'Transactions';
        $remarks = Transaction::distinct('remark')->orderBy('remark')->get('remark');
        $transactions = Transaction::where('user_id', auth()->id());

        if ($request->search) {
            $transactions = $transactions->where('trx', $request->search);
        }

        if ($request->type) {
            $transactions = $transactions->where('trx_type', $request->type);
        }

        if ($request->remark) {
            $transactions = $transactions->where('remark', $request->remark);
        }

        $transactions = $transactions->orderBy('id', 'desc')->paginate(getPaginate());
        return view($this->activeTemplate . 'user.transactions', compact('pageTitle', 'transactions', 'remarks'));
    }

    public function kycForm()
    {
        if (auth()->user()->kv == 2) {
            $notify[] = ['error', 'Your KYC is under review'];
            return to_route('user.home')->withNotify($notify);
        }
        if (auth()->user()->kv == 1) {
            $notify[] = ['error', 'You are already KYC verified'];
            return to_route('user.home')->withNotify($notify);
        }
        $pageTitle = 'KYC Form';
        $form = Form::where('act', 'kyc')->first();
        return view($this->activeTemplate . 'user.kyc.form', compact('pageTitle', 'form'));
    }

    public function kycData()
    {
        $user = auth()->user();
        $pageTitle = 'KYC Data';
        return view($this->activeTemplate . 'user.kyc.info', compact('pageTitle', 'user'));
    }

    public function kycSubmit(Request $request)
    {
        $form = Form::where('act', 'kyc')->first();
        $formData = $form->form_data;
        $formProcessor = new FormProcessor();
        $validationRule = $formProcessor->valueValidation($formData);
        $request->validate($validationRule);
        $userData = $formProcessor->processFormData($request, $formData);
        $user = auth()->user();
        $user->kyc_data = $userData;
        $user->kv = 2;
        $user->save();

        $notify[] = ['success', 'KYC data submitted successfully'];
        return to_route('user.home')->withNotify($notify);
    }

    public function attachmentDownload($fileHash)
    {
        $filePath = decrypt($fileHash);
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $general = gs();
        $title = slug($general->site_name) . '- attachments.' . $extension;
        $mimetype = mime_content_type($filePath);
        header('Content-Disposition: attachment; filename="' . $title);
        header("Content-Type: " . $mimetype);
        return readfile($filePath);
    }

    public function userData()
    {
        $user = auth()->user();
        if ($user->reg_step == 1) {
            return to_route('user.home');
        }
        $pageTitle = 'User Data';
        return view($this->activeTemplate . 'user.user_data', compact('pageTitle', 'user'));
    }

    public function userDataSubmit(Request $request)
    {
        $user = auth()->user();
        if ($user->reg_step == 1) {
            return to_route('user.home');
        }
        $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
        ]);
        $user->firstname = $request->firstname;
        $user->lastname = $request->lastname;
        $user->address = [
            'country' => isset($user->address->country) ? $user->address->country : '',
            'address' => $request->address,
            'state' => $request->state,
            'zip' => $request->zip,
            'city' => $request->city,
        ];
        $user->reg_step = 1;
        $user->save();

        $notify[] = ['success', 'Registration process completed successfully'];
        return to_route('user.home')->withNotify($notify);
    }

    public function reviewStore(Request $request)
    {
        $auth = auth()->user();
        $product_id = $request->p_id;
        $product = Product::findOrFail($product_id);

        $existingReview = Review::where('user_id', $auth->id)
            ->where('product_id', $product_id)
            ->first();

        if ($existingReview) {
            $notify[] = ['error', 'You have already submitted a review for this product'];
            return back()->withNotify($notify);
        }

        $isOrder = Order::where('user_id', $auth->id)
            ->where('status', 1)
            ->where('product_id', $product_id)
            ->exists();

        if (!$isOrder) {
            $notify[] = ['error', 'Please purchase this product first before reviewing it'];
            return back()->withNotify($notify);
        }

        $request->validate([
            'rating' => 'required|numeric|min:1|max:5'
        ]);

        $review = new Review();
        $review->product_id = $product_id;
        $review->user_id = $auth->id;
        $review->message = $request->review;
        $review->rating = $request->rating;
        $review->save();

        $reviews = $product->reviews()->get();
        $reviewCount = $reviews->count();
        $totalRating = $reviews->sum('rating');
        $newAverageRating = $totalRating / $reviewCount;

        // Update review_count and average_rating
        $product->review_count = $reviewCount;
        $product->average_rating = $newAverageRating;
        $product->save();

        $notify[] = ['success', 'Review submitted successfully'];
        return back()->withNotify($notify);
    }

    // wishlist or bookmarks
    public function toggleWishlist(Request $request)
    {
        $userId = auth()->id();
        if (!$userId) {
            return response()->json(['error' => 'Please log in to your account']);
        }
        $villaId = $request->villaId;


        if ($villaId) {
            $wishlist = Wishlist::where('user_id', $userId)->where('villa_id', $villaId)->first();

            if ($wishlist) {
                $wishlist->delete();
                return response()->json([
                    'message' => 'Removed from Bookmark'
                ], 200);
            } else {
                $wishlist = new Wishlist();
                $wishlist->user_id = $userId;
                $wishlist->villa_id = $villaId;
                $wishlist->save();
                return response()->json([
                    'message' => 'Added to Bookmark'
                ], 200);
            }
        }

        return response()->json(['error' => 'No valid item to add or remove from wishlist']);
    }

    public function getWishlist(Request $request)
    {
        $pageTitle = 'Bookmarks';
        $wishlists = Wishlist::with(['villa'])->where('user_id', auth()->id())->getSearch(['villa:name'])->latest()->paginate(getPaginate());
        return view($this->activeTemplate . 'user.wishlists', compact('pageTitle', 'wishlists'));
    }

    public function removeWishlist(Request $request, $id)
    {

        $wishlist = Wishlist::where('user_id', auth()->id())->where('id', $id)->first();
        $wishlist->delete();

        $notify[] = ['success', 'Bookmark has been removed'];
        return back()->withNotify($notify);
    }
}
