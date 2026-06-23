<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cours;
use App\Models\Note;
use App\Models\ConversationIA;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Afficher le tableau de bord administrateur
     */
    public function dashboard()
    {
        $stats = [
            'total_eleves' => User::where('role', 'eleve')->count(),
            'total_enseignants' => User::where('role', 'enseignant')->count(),
            'total_cours' => Cours::count(),
            'total_notes' => Note::count(),
            'total_questions_ia' => ConversationIA::count(),
        ];
        
        return view('dashboard.admin', compact('stats'));
    }
    
    /**
     * Gestion des enseignants
     */
    public function enseignants()
    {
        $enseignants = User::where('role', 'enseignant')->get();
        return view('admin.enseignants', compact('enseignants'));
    }
    
    /**
     * Gestion des élèves
     */
    public function eleves()
    {
        $eleves = User::where('role', 'eleve')->get();
        return view('admin.eleves', compact('eleves'));
    }
    
    /**
     * Statistiques avancées
     */
    public function statistiques()
    {
        $stats = [
            'total_enseignants' => User::where('role', 'enseignant')->count(),
            'total_eleves' => User::where('role', 'eleve')->count(),
            'total_cours' => Cours::count(),
            'total_notes' => Note::count(),
            'total_questions_ia' => ConversationIA::count(),
        ];
        return view('admin.statistiques', compact('stats'));
    }
}