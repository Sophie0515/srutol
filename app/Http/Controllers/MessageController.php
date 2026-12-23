<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
use Inertia\Inertia;

class MessageController extends Controller
{
    // PUBLIC: save a message from the contact form
    public function store(ContactRequest $request)
    {
        Message::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Thank you! Your message was sent.']);

        return back();
    }

    // OWNER ONLY: show all messages (newest first)
    public function index()
    {
        return Inertia::render('inbox/Index', [
            'messages' => Message::latest()->get(),
        ]);
    }

    // OWNER ONLY: mark one message as read
    public function markAsRead(Message $message)
    {
        $message->is_read = true;
        $message->save();

        return back();
    }
}
