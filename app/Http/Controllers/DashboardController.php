<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\Note;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            $totalEleves = \App\Models\User::where('role', 'eleve')->count();
            $totalEnseignants = \App\Models\User::where('role', 'enseignant')->count();
            $totalCours = Cours::count();
            
            return view('dashboard.admin', compact('totalEleves', 'totalEnseignants', 'totalCours'));
        }
        
        if ($user->isEnseignant()) {
            $mesCours = Cours::where('enseignant_id', $user->id)->count();
            $mesExercices = \App\Models\Exercice::where('enseignant_id', $user->id)->count();
            return view('dashboard.enseignant', compact('mesCours', 'mesExercices'));
        }
        
        // Élève
        $mesNotes = Note::where('eleve_id', $user->id)->get();
        $moyenneGenerale = $mesNotes->avg('note') ?: 0;
        $mesCours = Cours::count(); // Tous les cours disponibles
        
        return view('dashboard.eleve', compact('mesNotes', 'moyenneGenerale', 'mesCours'));
    }
}