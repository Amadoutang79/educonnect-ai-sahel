<?php

namespace App\Http\Controllers;

use App\Models\Exercice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GenerateurExerciceController extends Controller
{
    public function index()
    {
        $exercices = Exercice::where('enseignant_id', Auth::id())->latest()->take(10)->get();
        return view('exercices.generateur', compact('exercices'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'matiere' => 'required',
            'niveau' => 'required',
        ]);

        $exercice = $this->generateExercice($request->matiere, $request->niveau);
        
        return response()->json($exercice);
    }

    public function save(Request $request)
    {
        $request->validate([
            'matiere' => 'required',
            'niveau' => 'required',
            'enonce' => 'required',
            'correction' => 'required',
        ]);

        Exercice::create([
            'matiere' => $request->matiere,
            'niveau' => $request->niveau,
            'enonce' => $request->enonce,
            'correction' => $request->correction,
            'enseignant_id' => Auth::id(),
        ]);

        return redirect()->route('generateur.index')->with('success', 'Exercice sauvegardé avec succès');
    }

    private function generateExercice($matiere, $niveau)
    {
        // Générateur d'exercices simplifié
        $exercices = [
            'Mathématiques' => [
                '6ème' => [
                    'enonce' => "Résoudre les équations suivantes :\n1) 2x + 5 = 15\n2) 3x - 7 = 8\n3) x/4 = 6",
                    'correction' => "1) 2x = 10 → x = 5\n2) 3x = 15 → x = 5\n3) x = 24"
                ],
                '5ème' => [
                    'enonce' => "Calculer les fractions :\n1) 1/2 + 1/3\n2) 3/4 - 1/2\n3) 2/3 × 3/5",
                    'correction' => "1) 5/6\n2) 1/4\n3) 6/15 = 2/5"
                ],
                '4ème' => [
                    'enonce' => "Développer et réduire :\n1) 3(x+2)\n2) (x+1)(x+3)\n3) (2x-1)²",
                    'correction' => "1) 3x+6\n2) x²+4x+3\n3) 4x²-4x+1"
                ]
            ],
            'Français' => [
                '6ème' => [
                    'enonce' => "Conjuguez les verbes au présent :\n1) Manger\n2) Finir\n3) Prendre",
                    'correction' => "1) Je mange, tu manges, il mange, nous mangeons, vous mangez, ils mangent\n2) Je finis, tu finis, il finit, nous finissons, vous finissez, ils finissent\n3) Je prends, tu prends, il prend, nous prenons, vous prenez, ils prennent"
                ]
            ]
        ];

        if (isset($exercices[$matiere][$niveau])) {
            return $exercices[$matiere][$niveau];
        }

        return [
            'enonce' => "Exercice généré pour $matiere niveau $niveau.\n\n1) Première question sur le sujet\n2) Deuxième question\n3) Troisième question",
            'correction' => "1) Réponse 1\n2) Réponse 2\n3) Réponse 3"
        ];
    }
}