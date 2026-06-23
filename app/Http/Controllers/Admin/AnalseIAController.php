<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\User;
use App\Models\Cours;
use Illuminate\Support\Facades\DB;

class AnalyseIAController extends Controller
{
    public function index()
    {
        // Élèves en difficulté (moyenne < 10)
        $elevesDifficulte = Note::select('eleve_id', DB::raw('AVG(note) as moyenne'))
            ->groupBy('eleve_id')
            ->having('moyenne', '<', 10)
            ->with('eleve')
            ->get();

        // Matières faibles (moyenne par matière)
        $matieresFaibles = Note::select('matiere', DB::raw('AVG(note) as moyenne'))
            ->groupBy('matiere')
            ->orderBy('moyenne')
            ->get();

        // Classes les plus performantes (si liaison classe)
        $classesPerformantes = collect(); // à implémenter

        // Recommandations générées par IA (simulation)
        $recommandations = $this->genererRecommandations($matieresFaibles);

        return view('admin.analyse.index', compact('elevesDifficulte', 'matieresFaibles', 'classesPerformantes', 'recommandations'));
    }

    private function genererRecommandations($matieresFaibles)
    {
        $recos = [];
        foreach ($matieresFaibles as $matiere) {
            if ($matiere->moyenne < 12) {
                $recos[] = "📉 La matière {$matiere->matiere} affiche une moyenne de {$matiere->moyenne}/20. Proposez des exercices supplémentaires et des séances de tutorat.";
            }
        }
        if (empty($recos)) {
            $recos[] = "✅ Toutes les matières ont une moyenne satisfaisante. Maintenez les bonnes pratiques pédagogiques.";
        }
        return $recos;
    }
}