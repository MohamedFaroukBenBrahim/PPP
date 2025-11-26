<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product\Booking;
use App\Models\Product\Order;
use App\Models\Product\Review;
class UsersController extends Controller
{
    public function orders()
    {
        $orders = Order::select()->where('user_id', Auth::user()->id)->orderBy('id', 'desc')->get();

        return view('users.orders', compact('orders'));
    }

    public function bookings()
    {
        $bookings = Booking::select()->where('user_id', Auth::user()->id)->orderBy('id', 'desc')->get();

        return view('users.bookings', compact('bookings'));
    }

    public function writeReview()
    {
        return view('users.writereview');
    }
    public function proccesswriteReview(Request $request)
    {
        $writeReviews = Review::create([
            'name' => Auth::user()->name,
            'review' => $request->review,
        ]);

        if($writeReviews){
            return redirect()->route('write.review')->with('review', 'Thank you for your review!');
        }
    }
}
