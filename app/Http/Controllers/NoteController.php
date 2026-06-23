<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\User;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $eleves = User::where('role', 'eleve')->get();
        $notes = Note::with('eleve')->get();
        return view('notes.index', compact('notes', 'eleves'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'eleve_id' => 'required',
            'matiere' => 'required',
            'note' => 'required|numeric|min:0|max:20',
            'date_evaluation' => 'required|date',
        ]);

        Note::create($request->all());

        return redirect()->route('notes.index')->with('success', 'Note ajoutée avec succès');
    }
}