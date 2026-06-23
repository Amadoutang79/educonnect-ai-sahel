<?php

namespace App\Http\Controllers\Admin;

use App\Models\Cours;
use App\Models\User;    // pour les enseignants
use App\Models\Classe;  // pour les classes
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CoursController extends Controller
{
    public function index()
    {
        $cours = Cours::with(['enseignant', 'classe'])->paginate(10);
        return view('admin.cours.index', compact('cours'));
    }

    public function create()
    {
        $enseignants = User::where('role', 'enseignant')->get();
        $classes = Classe::all();
        return view('admin.cours.create', compact('enseignants', 'classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'enseignant_id' => 'required|exists:users,id',
            'classe_id' => 'nullable|exists:classes,id',
        ]);

        Cours::create($request->all());
        return redirect()->route('admin.cours.index')->with('success', 'Cours ajouté.');
    }

    // Les autres méthodes (edit, update, show, destroy) suivent le même modèle
}