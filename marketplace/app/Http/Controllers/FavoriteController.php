<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Listing;

class FavoriteController extends Controller
{
    public function toggle(Listing $listing)
    {
        $user    = auth()->user();
        $existing = Favorite::where('user_id', $user->id)->where('listing_id', $listing->id)->first();

        if ($existing) {
            $existing->delete();
            $msg = 'Removed from saved.';
        } else {
            Favorite::create(['user_id' => $user->id, 'listing_id' => $listing->id]);
            $msg = 'Saved to your favourites!';
        }

        return back()->with('success', $msg);
    }
}
