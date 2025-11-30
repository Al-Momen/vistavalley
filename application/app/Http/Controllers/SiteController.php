<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Page;
use App\Models\Villa;
use App\Models\Booking;
use App\Models\Product;
use App\Models\Category;
use App\Models\Frontend;
use App\Models\Language;
use App\Models\ProductTag;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\SupportMessage;
use App\Models\AdminNotification;
use Illuminate\Support\Facades\Cookie;

class SiteController extends Controller
{
    public function index()
    {
        $reference = request()->query('reference');
        if ($reference !== null) {
            session()->put('reference', $reference);
        }
        $pageTitle = 'Home';
        $sections = Page::where('tempname', $this->activeTemplate)->where('slug', '/')->first();
        return view($this->activeTemplate . 'home', compact('pageTitle', 'sections'));
    }

    public function pages($slug)
    {
        $page = Page::where('tempname', $this->activeTemplate)->where('slug', $slug)->firstOrFail();
        $pageTitle = $page->name;
        $sections = $page->secs;
        return view($this->activeTemplate . 'pages', compact('pageTitle', 'sections'));
    }

    public function contact()
    {
        $pageTitle = "Contact";
        $pageSubTitle = 'Here when you need us.';
        return view($this->activeTemplate . 'contact', compact('pageTitle', 'pageSubTitle'));
    }

    public function contactSubmit(Request $request)
    {
        $pageSubTitle = 'Help & Support Center';
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required',
            'subject' => 'required|string|max:255',
            'message' => 'required',
        ]);

        if (!verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];
            return back()->withNotify($notify);
        }

        $request->session()->regenerateToken();

        $random = getNumber();

        $ticket = new SupportTicket();
        $ticket->user_id = auth()->id() ?? 0;
        $ticket->name = $request->name;
        $ticket->email = $request->email;
        $ticket->priority = 2;


        $ticket->ticket = $random;
        $ticket->subject = $request->subject;
        $ticket->last_reply = Carbon::now();
        $ticket->status = 0;
        $ticket->save();

        $adminNotification = new AdminNotification();
        $adminNotification->user_id = auth()->user() ? auth()->user()->id : 0;
        $adminNotification->title = 'A new support ticket has opened ';
        $adminNotification->click_url = urlPath('admin.ticket.view', $ticket->id);
        $adminNotification->save();

        $message = new SupportMessage();
        $message->support_ticket_id = $ticket->id;
        $message->message = $request->message;
        $message->save();

        $notify[] = ['success', 'Ticket created successfully!'];

        return to_route('ticket.view', [$ticket->ticket])->withNotify($notify);
    }

    public function policyPages($slug, $id)
    {
        $policy = Frontend::where('id', $id)->where('data_keys', 'policy_pages.element')->firstOrFail();
        $pageTitle = $policy->data_values->title;
        $pageSubTitle = 'Your Terms of service and privacy is our promise.';
        return view($this->activeTemplate . 'policy', compact('policy', 'pageTitle', 'pageSubTitle'));
    }

    public function changeLanguage($lang = null)
    {
        $language = Language::where('code', $lang)->first();
        if (!$language)
            $lang = 'en';
        session()->put('lang', $lang);
        return back();
    }

    public function blog()
    {
        $pageTitle = 'Blog';
        $pageSubTitle = 'Fresh from the valley';
        $blogs = Frontend::where('data_keys', 'blog.element')->orderBy('id', 'desc')->paginate(getPaginate());
        $sections = Page::where('tempname', $this->activeTemplate)->where('slug', 'blog')->first();
        return view($this->activeTemplate . 'blog', compact('pageTitle', 'blogs', 'pageSubTitle', 'sections'));
    }

    public function blogDetails($slug, $id)
    {
        $blog = Frontend::where('id', $id)->where('data_keys', 'blog.element')->firstOrFail();
        $pageSubTitle = ucfirst(strtolower($blog->data_values->blog_category_name));
        $pageTitle = $blog->data_values->title;
        $blogs = Frontend::where('data_keys', 'blog.element')->orderBy('id', 'desc')->limit(3)->get();
        return view($this->activeTemplate . 'blog_details', compact('blog', 'pageTitle', 'pageSubTitle', 'blogs'));
    }

    public function about()
    {
        $pageTitle = 'Luxury VistaValley';
        $pageSubTitle = 'Nestled in height, embraced by nature.';
        $sections = Page::where('tempname', $this->activeTemplate)->where('slug', 'about')->first();
        return view($this->activeTemplate . 'about', compact('pageTitle', 'pageSubTitle', 'sections'));
    }

    public function amenitiesAndServices()
    {
        $amenitiesAndServices = getContent('amenities_and_services.content', true);
        $pageSubTitle = $amenitiesAndServices->data_values->title;
        $pageTitle = $amenitiesAndServices->data_values->heading;
        $sections = Page::where('tempname', $this->activeTemplate)->where('slug', 'amenities-and-services')->first();

        return view($this->activeTemplate . 'amenities_and_services', compact('pageTitle', 'pageSubTitle', 'sections', 'amenitiesAndServices'));
    }

    public function cookieAccept()
    {
        $general = gs();
        Cookie::queue('gdpr_cookie', $general->site_name, 43200);
        return back();
    }

    public function cookiePolicy()
    {
        $pageTitle = 'Cookie Policy';
        $pageSubTitle = 'Simple Our Cookie Policy';
        $cookie = Frontend::where('data_keys', 'cookie.data')->first();
        return view($this->activeTemplate . 'cookie', compact('pageTitle', 'cookie', 'pageSubTitle'));
    }

    public function placeholderImage($size = null)
    {
        $imgWidth = explode('x', $size)[0];
        $imgHeight = explode('x', $size)[1];
        $text = $imgWidth . '×' . $imgHeight;
        $fontFile = realpath('assets/font') . DIRECTORY_SEPARATOR . 'RobotoMono-Regular.ttf';
        $fontSize = round(($imgWidth - 50) / 8);
        if ($fontSize <= 9) {
            $fontSize = 9;
        }
        if ($imgHeight < 100 && $fontSize > 30) {
            $fontSize = 30;
        }

        $image = imagecreatetruecolor($imgWidth, $imgHeight);
        $colorFill = imagecolorallocate($image, 255, 255, 255);
        $bgFill = imagecolorallocate($image, 28, 35, 47);
        imagefill($image, 0, 0, $bgFill);
        $textBox = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        $textX = ($imgWidth - $textWidth) / 2;
        $textY = ($imgHeight + $textHeight) / 2;
        header('Content-Type: image/jpeg');
        imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);
        imagejpeg($image);
        imagedestroy($image);
    }

    public function villa()
    {
        $villaPageSectionContent = getContent('villa_page.content', true);
        $pageSubTitle = $villaPageSectionContent->data_values->title;
        $pageTitle = $villaPageSectionContent->data_values->heading;
        $villas = Villa::with(['villa_images'])->where('status', 1)->latest()->paginate(getPaginate());
        $sections = Page::where('tempname', $this->activeTemplate)->where('slug', 'villa')->first();
        $categories = Category::where('status', 1)->limit(4)->get();
        return view($this->activeTemplate . 'villa.villa', compact('pageTitle', 'pageSubTitle', 'villas', 'sections', 'villaPageSectionContent', 'categories'));
    }

    public function villaDetails($slug, $id)
    {
        $villa = Villa::with('villa_images')->where('status', 1)->where('id', $id)->firstOrFail();
        $pageTitle = $villa->name;
        $pageSubTitle = $villa->title;

        $bookings = Booking::select('check_in', 'check_out')
            ->where('status', 1)
            ->where('villa_id', $villa->id)
            ->get();

        $bookedDates = [];

        foreach ($bookings as $booking) {
            $start = Carbon::parse($booking->check_in);
            $end = Carbon::parse($booking->check_out)->subDay();

            for ($date = $start; $date->lte($end); $date->addDay()) {
                $bookedDates[] = $date->format('Y-m-d');
            }
        }
        $bookedDates = array_values(array_unique($bookedDates));

        return view($this->activeTemplate . 'villa.details', compact('pageTitle', 'pageSubTitle', 'villa', 'bookedDates'));
    }


    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|unique:subscribers',
        ]);
        $subscribe = new Subscriber();
        $subscribe->email = $request->email;
        $subscribe->save();
        $notify[] = ['success', 'You have successfully subscribed to the Newsletter'];
        return back()->withNotify($notify);
    }


    public function villaCategorySearch(Request $request)
    {
        if ($request->category_id != 0) {
            $request->validate([
                'category_id' => 'required|exists:categories,id',
            ]);
        }
        $villas = Villa::with(['category'])
            ->when($request->category_id != 0, function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->latest()
            ->take(20)
            ->get();

        if ($villas->isEmpty()) {
            return response()->json([
                'status' => false,
                'html' => '<h4 class="text-center text--black">No villa found.</h4>',
            ]);
        }

        $html = view($this->activeTemplate . 'components.villa', [
            'villas' => $villas
        ])->render();

        return response()->json([
            'status' => true,
            'html' => $html,
        ]);
    }

    public function checkAvailability(Request $request)
    {
        $from = Carbon::parse($request->from_date)->format('Y-m-d');
        $to = Carbon::parse($request->to_date)->format('Y-m-d');
        $overlappingBookings = checkVillaAvailability($from, $to, $request->villa_id, $booking = null);
        if ($overlappingBookings) {
            return response()->json([
                'status' => 'error',
                'message' => 'Booking already exists during this time'
            ]);
        }
        elseif ($from > $to) {
            return response()->json([
                'status' => 'error',
                'message' => 'Check-out date must be after check-in date'
            ]);
        }
         else {
            return response()->json([
                'status' => 'success',
                'message' => 'This time slot is available for booking'
            ]);
        }
    }
}
