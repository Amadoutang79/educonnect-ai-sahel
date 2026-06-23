<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps; // À créer
use App\Models\Classe;
use App\Models\Cours;
use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
    public function index()
    {
        $emplois = EmploiDuTemps::with('classe', 'cours')->get();
        $classes = Classe::all();
        $cours = Cours::all();
        return view('admin.emploi.index', compact('emplois', 'classes', 'cours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'cours_id' => 'required|exists:cours,id',
            'jour' => 'required|in:lundi,mardi,mercredi,jeudi,vendredi,samedi',
            'heure_debut' => 'required',
            'heure_fin' => 'required',
        ]);

        EmploiDuTemps::create($request->all());
        return redirect()->route('admin.emploi')->with('success', 'Cours planifié');
    }

    public function destroy($id)
    {
        EmploiDuTemps::findOrFail($id)->delete();
        return redirect()->route('admin.emploi')->with('success', 'Supprimé');
    }
}