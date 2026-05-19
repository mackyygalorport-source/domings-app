<?php

namespace App\Http\Controllers;

use App\Models\Inbox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InboxController extends Controller
{
    public function index(string $section = 'inbox')
    {
        $user = Auth::user();

        switch ($section) {
            case 'inbox':
                $inbox = Inbox::where('user_id', $user->id)
                    ->where('is_trash', false)
                    ->where('is_archived', false)
                    ->where('is_draft', false)
                    ->with('compose.sender')
                    ->latest()
                    ->paginate(25);

                return view('pages.mailbox.inbox', compact('inbox'));

            case 'drafts':
                $inbox = Inbox::where('user_id', $user->id)
                    ->where('is_draft', true)
                    ->with('compose.sender')
                    ->latest()
                    ->paginate(25);

                return view('pages.mailbox.inbox', compact('inbox'));

            case 'archived':
                $inbox = Inbox::where('user_id', $user->id)
                    ->where('is_archived', true)
                    ->with('compose.sender')
                    ->latest()
                    ->paginate(25);

                return view('pages.mailbox.inbox', compact('inbox'));

            case 'trash':
                $inbox = Inbox::where('user_id', $user->id)
                    ->where('is_trash', true)
                    ->with('compose.sender')
                    ->latest()
                    ->paginate(25);

                return view('pages.mailbox.inbox', compact('inbox'));

            case 'sent':
                $inbox = Inbox::where('user_id', $user->id)
                    ->where('is_trash', false)
                    ->where('is_archived', false)
                    ->where('is_draft', false)
                    ->whereHas('compose', function ($query) use ($user) {
                        $query->where('sender_id', $user->id);
                    })
                    ->with('compose.sender')
                    ->latest()
                    ->paginate(25);

                return view('pages.mailbox.inbox', compact('inbox'));
            default:
                abort(404);
        }
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'mail_id' => 'required',
                'action' => 'required|in:archived,trash,delete',
            ]);

            $inbox = Inbox::findOrFail($request->mail_id);

            switch ($request->input('action')) {
                case 'archived':
                    $inbox->update([
                        'is_archived' => true,
                    ]);
                    break;
                case 'trash':
                    $inbox->update([
                        'is_trash' => true,
                    ]);
                    break;
                case 'delete':
                    $inbox->delete();
                    break;
            }

            return redirect()->route('view.mailbox')->with('success', 'Successfully updated!');
        } catch (\Throwable $th) {
            return back()->with('error', $th->getMessage());
        }

    }
}
