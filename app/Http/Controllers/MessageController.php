<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    // PUBLIC: save a message from the contact form
    public function store(ContactRequest $request): RedirectResponse
    {
        Message::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Thank you! Your message was sent.']);

        return back();
    }

    // OWNER ONLY: show all messages (newest first)
    public function index(): Response
    {
        return Inertia::render('inbox/Index', [
            'messages' => Message::latest()->get(),
        ]);
    }

    // OWNER ONLY: mark one message as read
    public function markAsRead(Message $message): RedirectResponse
    {
        $message->is_read = true;
        $message->save();

        return back();
    }
}
