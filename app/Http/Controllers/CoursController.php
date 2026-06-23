<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CoursController extends Controller
{
    public function index()
    {
        if (Auth::user()->isEnseignant()) {
            $cours = Cours::where('enseignant_id', Auth::id())->get();
        } else {
            $cours = Cours::all();
        }
        
        return view('cours.index', compact('cours'));
    }

    public function create()
    {
        return view('cours.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required',
            'description' => 'required',
            'matiere' => 'required',
            'niveau' => 'required',
        ]);

        Cours::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'matiere' => $request->matiere,
            'niveau' => $request->niveau,
            'enseignant_id' => Auth::id(),
        ]);

        return redirect()->route('cours.index')->with('success', 'Cours créé avec succès');
    }

    public function show(Cours $cours)
    {
        return view('cours.show', compact('cours'));
    }
}