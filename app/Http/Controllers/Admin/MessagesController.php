<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message; // À créer
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessagesController extends Controller
{
    public function index()
    {
        $messages = Message::with('sender', 'receiver')->orderBy('created_at', 'desc')->get();
        $users = User::where('role', '!=', 'admin')->get();
        return view('admin.messages.index', compact('messages', 'users'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'sujet' => 'required|string',
            'contenu' => 'required|string',
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'sujet' => $request->sujet,
            'contenu' => $request->contenu,
            'lu' => false,
        ]);

        return redirect()->route('admin.messages')->with('success', 'Message envoyé');
    }

    public function markAsRead($id)
    {
        $message = Message::findOrFail($id);
        $message->update(['lu' => true]);
        return redirect()->route('admin.messages')->with('success', 'Message marqué comme lu');
    }
}