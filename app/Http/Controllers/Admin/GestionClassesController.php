<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe; // À créer
use App\Models\User;
use Illuminate\Http\Request;

class GestionClassesController extends Controller
{
    public function index()
    {
        $classes = Classe::withCount('eleves')->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nom' => 'required|string|unique:classes']);
        Classe::create($request->only('nom', 'description', 'niveau'));
        return redirect()->route('admin.classes')->with('success', 'Classe créée');
    }

    public function edit($id)
    {
        $classe = Classe::findOrFail($id);
        return view('admin.classes.edit', compact('classe'));
    }

    public function update(Request $request, $id)
    {
        $classe = Classe::findOrFail($id);
        $classe->update($request->only('nom', 'description', 'niveau'));
        return redirect()->route('admin.classes')->with('success', 'Classe modifiée');
    }

    public function destroy($id)
    {
        Classe::findOrFail($id)->delete();
        return redirect()->route('admin.classes')->with('success', 'Classe supprimée');
    }

    public function affecter($id)
    {
        $classe = Classe::findOrFail($id);
        $eleves = User::where('role', 'eleve')->whereNull('classe_id')->get();
        return view('admin.classes.affecter', compact('classe', 'eleves'));
    }

    public function affecterStore(Request $request, $id)
    {
        $classe = Classe::findOrFail($id);
        User::whereIn('id', $request->eleves_ids)->update(['classe_id' => $classe->id]);
        return redirect()->route('admin.classes')->with('success', 'Élèves affectés');
    }
}