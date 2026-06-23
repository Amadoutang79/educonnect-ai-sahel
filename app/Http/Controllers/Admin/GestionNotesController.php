<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\User;
use App\Models\Cours;
use Illuminate\Http\Request;

class GestionNotesController extends Controller
{
    public function index()
    {
        $notes = Note::with('eleve')->get();
        $eleves = User::where('role', 'eleve')->get();
        $matieres = Cours::distinct()->pluck('matiere');
        return view('admin.notes.index', compact('notes', 'eleves', 'matieres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'eleve_id' => 'required|exists:users,id',
            'matiere' => 'required|string',
            'note' => 'required|numeric|min:0|max:20',
            'date_evaluation' => 'required|date',
            'appreciation' => 'nullable|string',
        ]);

        Note::create($request->all());
        return redirect()->route('admin.notes')->with('success', 'Note ajoutée');
    }

    public function destroy($id)
    {
        Note::findOrFail($id)->delete();
        return redirect()->route('admin.notes')->with('success', 'Note supprimée');
    }
}