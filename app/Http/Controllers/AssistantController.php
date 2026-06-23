<?php

namespace App\Http\Controllers;

use App\Models\ConversationIA;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AssistantController extends Controller
{
    public function index()
    {
        $historique = ConversationIA::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();
        return view('assistant.index', compact('historique'));
    }

    public function ask(Request $request)
    {
        try {
            // Validation
            $request->validate([
                'question' => 'required|string|max:1000'
            ]);

            $question = $request->question;
            $reponse = $this->getAIResponse($question);

            // Sauvegarde (ignore si la table n'existe pas encore)
            try {
                ConversationIA::create([
                    'user_id' => Auth::id(),
                    'question' => $question,
                    'reponse' => $reponse
                ]);
            } catch (\Exception $e) {
                Log::warning('Sauvegarde IA ignorée : ' . $e->getMessage());
            }

            // Retour JSON pour AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['reponse' => $reponse]);
            }

            return redirect()->route('assistant.index')->with('reponse', $reponse);
            
        } catch (\Exception $e) {
            Log::error('Erreur AssistantController: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function getAIResponse($question)
    {
        $q = strtolower(trim($question));
        
        // RACINES CARRÉES
        if (preg_match('/racine carrée de (\d+)/', $q, $matches) || preg_match('/√(\d+)/', $q, $matches)) {
            $nb = (int)$matches[1];
            if ($nb > 0) {
                $sqrt = sqrt($nb);
                if (floor($sqrt) == $sqrt) {
                    return "✅ La racine carrée de $nb est " . $sqrt . " car " . $sqrt . " × " . $sqrt . " = $nb.";
                } else {
                    return "📐 La racine carrée de $nb est environ " . round($sqrt, 2) . ".\n💡 $nb n'est pas un carré parfait. Le carré parfait le plus proche est " . pow(floor($sqrt), 2) . " (" . floor($sqrt) . "²).";
                }
            }
        }
        
        // FRACTIONS
        if (str_contains($q, 'fraction') || str_contains($q, 'multiplier fraction')) {
            return "📚 Multiplication de fractions : (numérateur × numérateur) / (dénominateur × dénominateur)\nExemple : 2/3 × 4/5 = (2×4)/(3×5) = 8/15";
        }
        
        // ÉQUATIONS
        if (str_contains($q, 'équation') || str_contains($q, 'résoudre')) {
            return "🧮 Pour résoudre une équation : isolez x.\nExemple : 2x + 3 = 7 → 2x = 4 → x = 2";
        }
        
        // PHOTOSYNTHÈSE
        if (str_contains($q, 'photosynthèse')) {
            return "🌿 La photosynthèse est le processus par lequel les plantes fabriquent leur nourriture à partir de CO₂, eau et lumière, produisant de l'oxygène.";
        }
        
        // CONJUGAISON
        if (str_contains($q, 'conjug') || str_contains($q, 'verbe')) {
            return "📖 Conjugaison du verbe 'prendre' au présent : je prends, tu prends, il/elle prend, nous prenons, vous prenez, ils/elles prennent.";
        }
        
        // RÉPONSE PAR DÉFAUT
        return "🤖 Je suis votre assistant pédagogique.\n\nExemples de questions que je comprends :\n- Racine carrée de 144\n- Multiplier 2/3 par 4/5\n- Résoudre 2x+5=15\n- Photosynthèse\n- Conjugaison du verbe finir";
    }
}