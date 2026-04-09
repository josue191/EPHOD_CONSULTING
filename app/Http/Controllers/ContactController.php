<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Store a new contact message in the database.
     */
    public function store(ContactRequest $request)
    {
        $validated = $request->validated();

        // By default, a new message is unread (is_read = false normally in migration)
        $message = Message::create($validated);

        // Send email asynchronously via Queues
        // Note: mail.from.address will be the destination by default as per the user's instructions.
        $destinationEmail = config('mail.from.address', 'contact@ephodconsulting.com');
        \Illuminate\Support\Facades\Mail::to($destinationEmail)->send(new \App\Mail\ContactMessageMail($message));

        if ($request->wantsJson()) {
            return response()->json(['success' => 'Votre message a été envoyé avec succès.']);
        }

        return redirect()->back()->with('success', 'Votre message a été envoyé avec succès ! Nous vous recontacterons bientôt.');
    }
}
