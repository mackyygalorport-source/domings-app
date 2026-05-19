<?php

namespace App\Http\Controllers;

use App\Models\Compose;
use App\Models\Inbox;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ComposeController extends Controller
{
    public function store(Request $request)
    {

        $key = 'compose:'.$request->input('uniqueKey');

        if (Cache::has($key)) {
            return back()->with('error', 'Too many request');
        }

        Cache::put($key, true, 10);

        try {
            $request->validate([
                'to' => 'required|exists:users,email',
                'subject' => $request->input('action') === 'send' ? 'required|string|max:255' : 'nullable',
                'message' =>  $request->input('action') === 'send' ? 'required|string' : 'nullable',
                'action' => 'required|in:send,draft',
            ]);

            $user = User::where('email', $request->input('to'))->first();

            if (! $user) {
                return back()->with('error', 'Recipient not found.');
            }

            // DAPAT DILI PWEDE AND NAKA LOGIN MA SENDAN
            if ($user->id === Auth::id()) {
                return back()->with('warning', 'You cannot send an email to yourself.');

            }

            $mail = Compose::create([
                'sender_id' => Auth::id(),
                'receiver_id' => $user->id,
                'subject' => $request->input('subject'),
                'message' => $request->input('message'),
            ]);

            // Receiver Inbox
            if ($request->input('action') == 'send') {
                Inbox::create([
                    'user_id' => $user->id,
                    'compose_id' => $mail->id,
                    'type' => 'receiver',
                ]);

                // Sender Inbox
                Inbox::create([
                    'user_id' => Auth::id(),
                    'compose_id' => $mail->id,
                    'type' => 'sender',
                ]);

                return back()->with('success', 'Email sent successfully!');

            } else {
                // Sender Inbox
                Inbox::create([
                    'user_id' => Auth::id(),
                    'compose_id' => $mail->id,
                    'is_draft' => true,
                    'type' => 'sender',
                ]);

                return back()->with('success', 'Email draft successfully!');

            }

        } catch (\Throwable $th) {
            Log::error('Failed to send email: '.$th->getMessage());

            return back()->with('error', $th->getMessage());
        }
    }

    public function show(int $composeId)
    {
        $mail = Inbox::with(['compose.sender', 'compose.receiver'])
            ->where('user_id', Auth::id())
            ->where('compose_id', $composeId)
            ->first();

        if (! $mail) {
            abort(404);
        }

        return view('pages.mailbox.mail', compact('mail'));
    }
}
