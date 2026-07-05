<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tab  = $request->get('tab', 'ads');
        $user = auth()->user();

        $myListings = $user->listings()
            ->with(['images', 'category'])
            ->latest()
            ->paginate(10, ['*'], 'ads_page')
            ->withQueryString();

        $savedListings = $user->favorites()
            ->with(['listing.images', 'listing.user', 'listing.category'])
            ->latest()
            ->paginate(12, ['*'], 'saved_page')
            ->withQueryString();

        $messages = $user->receivedMessages()
            ->with(['sender', 'listing.images'])
            ->latest()
            ->paginate(15, ['*'], 'msg_page')
            ->withQueryString();

        $unreadCount = $user->receivedMessages()->whereNull('read_at')->count();

        return view('account.index', compact('tab', 'myListings', 'savedListings', 'messages', 'unreadCount'));
    }
}
