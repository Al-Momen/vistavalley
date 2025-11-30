<?php

namespace App\Http\Controllers\Admin;


use App\Models\Booking;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BookingController extends Controller
{
    public function index($getStatus = 'all')
    {
        $query = Booking::with(['villa', 'user','deposit'])
            ->getSearch(['villa:name', 'booking_number']);

        $status = [
            'initiated' => 0,
            'approved'  => 1,
            'pending'   => 2,
            'running'   => 3,
            'complete'  => 4,
            'canceled'  => 5,
        ];

        if (array_key_exists($getStatus, $status)) {
            $query->where('status', $status[$getStatus]);
        }

        $pageTitle = ucfirst($getStatus) . " Bookings List";
        $bookings = $query->orderBy('created_at', 'desc')->paginate(getPaginate());
        return view('admin.bookings.index', compact('bookings', 'pageTitle'));
    }


    public function BookingDetail ($id)
    {
        $pageTitle = "Booking Details";
        $bookingDetails = Booking::with(['villa'])->find($id);
        return view('admin.bookings.booking_details', compact('bookingDetails', 'pageTitle'));
    }
}
