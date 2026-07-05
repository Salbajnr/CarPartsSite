<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        $validated = $request->validate([
            'body' => 'required|string|min:10|max:2000',
        ]);

        Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $listing->user_id,
            'listing_id'  => $listing->id,
            'body'        => $validated['body'],
        ]);

        return back()->with('success', 'Your message has been sent!');
    }
}
