<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = auth()->user()->wishlists()->with('trip.images')->paginate(12);
        return view('customer.wishlist.index', compact('wishlists'));
    }

    public function toggle(Trip $trip)
    {
        $user    = auth()->user();
        $exists  = Wishlist::where('user_id', $user->id)->where('trip_id', $trip->id)->first();

        if ($exists) {
            $exists->delete();
            $wishlisted = false;
            $message    = 'Dihapus dari wishlist.';
        } else {
            Wishlist::create(['user_id' => $user->id, 'trip_id' => $trip->id]);
            $wishlisted = true;
            $message    = 'Ditambahkan ke wishlist!';
        }

        if (request()->ajax()) {
            return response()->json(['wishlisted' => $wishlisted, 'message' => $message]);
        }

        return back()->with('success', $message);
    }
}
