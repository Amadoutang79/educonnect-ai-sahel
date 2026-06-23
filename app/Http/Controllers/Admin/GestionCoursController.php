<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\User;
use Illuminate\Http\Request;

class GestionCoursController extends Controller
{
    public function index()
    {
        $cours = Cours::with('enseignant')->get();
        return view('admin.cours.index', compact('cours'));
    }

    public function create()
    {
        $enseignants = User::where('role', 'enseignant')->get();
        return view('admin.cours.create', compact('enseignants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required',
            'matiere' => 'required',
            'niveau' => 'required',
            'enseignant_id' => 'required|exists:users,id',
        ]);

        Cours::create($request->all());
        return redirect()->route('admin.cours')->with('success', 'Cours créé');
    }

    public function edit($id)
    {
        $cours = Cours::findOrFail($id);
        $enseignants = User::where('role', 'enseignant')->get();
        return view('admin.cours.edit', compact('cours', 'enseignants'));
    }

    public function update(Request $request, $id)
    {
        $cours = Cours::findOrFail($id);
        $cours->update($request->all());
        return redirect()->route('admin.cours')->with('success', 'Cours modifié');
    }

    public function destroy($id)
    {
        Cours::findOrFail($id)->delete();
        return redirect()->route('admin.cours')->with('success', 'Cours supprimé');
    }
}