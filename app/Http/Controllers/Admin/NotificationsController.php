<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification; // À créer
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationsController extends Controller
{
    public function index()
    {
        $notifications = Notification::orderBy('created_at', 'desc')->get();
        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        return view('admin.notifications.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string',
            'message' => 'required|string',
            'type' => 'required|in:info,warning,success,danger',
            'cible' => 'required|in:tous,enseignants,eleves',
        ]);

        $users = User::where('role', '!=', 'admin');
        if ($request->cible == 'enseignants') $users->where('role', 'enseignant');
        elseif ($request->cible == 'eleves') $users->where('role', 'eleve');

        foreach ($users->get() as $user) {
            Notification::create([
                'user_id' => $user->id,
                'titre' => $request->titre,
                'message' => $request->message,
                'type' => $request->type,
                'lu' => false,
            ]);
        }

        return redirect()->route('admin.notifications')->with('success', 'Notification envoyée');
    }

    public function destroy($id)
    {
        Notification::findOrFail($id)->delete();
        return redirect()->route('admin.notifications')->with('success', 'Notification supprimée');
    }
}