@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b">
            <h2 class="text-xl font-bold flex items-center">
                <i class="fas fa-magic text-purple-600 mr-2"></i>
                Générateur d'exercices IA
            </h2>
        </div>
        
        <form id="generate-form" class="p-4">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Matière</label>
                <select name="matiere" id="matiere" required class="w-full border rounded px-3 py-2">
                    <option value="Mathématiques">Mathématiques</option>
                    <option value="Français">Français</option>
                    <option value="Sciences">Sciences</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Niveau</label>
                <select name="niveau" id="niveau" required class="w-full border rounded px-3 py-2">
                    <option value="6ème">6ème</option>
                    <option value="5ème">5ème</option>
                    <option value="4ème">4ème</option>
                    <option value="3ème">3ème</option>
                </select>
            </div>
            
            <button type="submit" class="w-full bg-purple-500 text-white py-2 rounded hover:bg-purple-600">
                <i class="fas fa-cogs mr-2"></i>Générer avec IA
            </button>
        </form>
    </div>
    
    <div class="bg-white rounded-lg shadow" id="result-container" style="display: none;">
        <div class="p-4 border-b">
            <h2 class="text-xl font-bold">Exercice généré</h2>
        </div>
        
        <div class="p-4">
            <form id="save-exercice" method="POST" action="{{ route('generateur.save') }}">
                @csrf
                <input type="hidden" name="matiere" id="save-matiere">
                <input type="hidden" name="niveau" id="save-niveau">
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Énoncé</label>
                    <textarea name="enonce" id="enonce" rows="6" required class="w-full border rounded px-3 py-2"></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Correction</label>
                    <textarea name="correction" id="correction" rows="4" required class="w-full border rounded px-3 py-2"></textarea>
                </div>
                
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Sauvegarder l'exercice
                </button>
            </form>
        </div>
    </div>
</div>

@if($exercices->count() > 0)
<div class="mt-6 bg-white rounded-lg shadow">
    <div class="p-4 border-b">
        <h3 class="font-bold">Exercices récemment générés</h3>
    </div>
    <div class="p-4">
        @foreach($exercices as $exercice)
        <div class="border rounded p-3 mb-3">
            <div class="flex justify-between items-start">
                <div>
                    <span class="font-bold text-blue-600">{{ $exercice->matiere }}</span>
                    <span class="text-gray-500 ml-2">Niveau {{ $exercice->niveau }}</span>
                </div>
                <span class="text-sm text-gray-400">{{ $exercice->created_at->diffForHumans() }}</span>
            </div>
            <p class="text-gray-600 mt-2">{{ Str::limit($exercice->enonce, 100) }}</p>
        </div>
        @endforeach
    </div>
</div>
@endif

<script>
document.getElementById('generate-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const matiere = document.getElementById('matiere').value;
    const niveau = document.getElementById('niveau').value;
    
    const response = await fetch('{{ route("generateur.generate") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ matiere: matiere, niveau: niveau })
    });
    
    const data = await response.json();
    
    document.getElementById('save-matiere').value = matiere;
    document.getElementById('save-niveau').value = niveau;
    document.getElementById('enonce').value = data.enonce;
    document.getElementById('correction').value = data.correction;
    document.getElementById('result-container').style.display = 'block';
    
    // Scroll to result
    document.getElementById('result-container').scrollIntoView({ behavior: 'smooth' });
});
</script>
@endsection