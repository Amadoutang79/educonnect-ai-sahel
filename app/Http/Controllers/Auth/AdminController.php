<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cours;
use App\Models\Note;
use App\Models\ConversationIA;
use App\Models\Exercice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_eleves' => User::where('role', 'eleve')->count(),
            'total_enseignants' => User::where('role', 'enseignant')->count(),
            'total_cours' => Cours::count(),
            'total_notes' => Note::count(),
            'total_questions_ia' => ConversationIA::count(),
            'total_exercices_ia' => Exercice::count(),
            'taux_reussite' => $this->calculerTauxReussite(),
        ];
        
        $eleves_difficulte = $this->getElevesEnDifficulte();
        $matieres_faibles = $this->getMatieresFaibles();
        $classes_performantes = $this->getClassesPerformantes();
        
        return view('dashboard.admin', compact('stats', 'eleves_difficulte', 'matieres_faibles', 'classes_performantes'));
    }
    
    private function calculerTauxReussite()
    {
        $moyennes = Note::select('eleve_id', DB::raw('AVG(note) as moyenne'))
            ->groupBy('eleve_id')
            ->get();
        
        $reussite = $moyennes->filter(function($m) {
            return $m->moyenne >= 10;
        })->count();
        
        $total = $moyennes->count();
        
        return $total > 0 ? round(($reussite / $total) * 100, 1) : 0;
    }
    
    private function getElevesEnDifficulte()
    {
        return Note::select('eleve_id', DB::raw('AVG(note) as moyenne'))
            ->groupBy('eleve_id')
            ->having('moyenne', '<', 10)
            ->with('eleve')
            ->get();
    }
    
    private function getMatieresFaibles()
    {
        return Note::select('matiere', DB::raw('AVG(note) as moyenne'))
            ->groupBy('matiere')
            ->orderBy('moyenne', 'asc')
            ->get();
    }
    
    private function getClassesPerformantes()
    {
        // Logique pour récupérer les classes
        return collect([]);
    }
}