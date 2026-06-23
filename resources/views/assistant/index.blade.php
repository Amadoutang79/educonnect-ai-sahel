@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 p-6 text-white">
            <div class="flex items-center gap-3">
                <i class="fas fa-robot text-4xl"></i>
                <div>
                    <h1 class="text-2xl font-bold">Assistant IA Pédagogique</h1>
                    <p class="text-purple-100">Posez vos questions sur les cours, l'IA vous répond avec des explications adaptées</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div id="chat-messages" class="h-96 overflow-y-auto mb-6 space-y-4 p-4 bg-gray-50 rounded-lg">
                @if(isset($historique) && count($historique) > 0)
                    @foreach($historique as $conv)
                        <div class="flex justify-start">
                            <div class="bg-blue-100 rounded-lg p-3 max-w-md">
                                <p class="text-sm text-gray-500 mb-1">👤 Vous</p>
                                <p>{{ $conv->question }}</p>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <div class="bg-purple-100 rounded-lg p-3 max-w-md">
                                <p class="text-sm text-purple-600 mb-1">🤖 Assistant IA</p>
                                <p>{{ $conv->reponse }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-gray-400 py-8">
                        <i class="fas fa-comment-dots text-4xl mb-2"></i>
                        <p>Aucune conversation. Posez votre première question !</p>
                    </div>
                @endif
            </div>

            <form id="chat-form" class="flex gap-3">
                @csrf
                <textarea id="question" name="question" rows="2" required 
                    class="flex-1 border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-purple-500 resize-none"
                    placeholder="Exprimez votre question... (ex: Racine carrée de 144)"></textarea>
                <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-2 rounded-lg hover:shadow-lg transition">
                    <i class="fas fa-paper-plane"></i> Envoyer
                </button>
            </form>

            <div class="mt-6">
                <p class="text-sm text-gray-500 mb-3">Questions suggérées :</p>
                <div class="flex flex-wrap gap-2">
                    <button onclick="setQuestion('Racine carrée de 144')" class="bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded-full text-sm transition">🔢 Racine carrée de 144</button>
                    <button onclick="setQuestion('Multiplier 2/3 par 4/5')" class="bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded-full text-sm transition">📐 Multiplication des fractions</button>
                    <button onclick="setQuestion('Photosynthèse')" class="bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded-full text-sm transition">🌿 Photosynthèse</button>
                    <button onclick="setQuestion('Conjugaison du verbe prendre au présent')" class="bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded-full text-sm transition">📖 Conjugaison</button>
                    <button onclick="setQuestion('Résoudre 2x+5=15')" class="bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded-full text-sm transition">➗ Équation</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function setQuestion(text) {
    document.getElementById('question').value = text;
    document.getElementById('question').focus();
}

document.getElementById('chat-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const questionInput = document.getElementById('question');
    const question = questionInput.value.trim();
    if (!question) return;

    const chatMessages = document.getElementById('chat-messages');
    
    // Afficher la question
    const userDiv = document.createElement('div');
    userDiv.className = 'flex justify-start';
    userDiv.innerHTML = `<div class="bg-blue-100 rounded-lg p-3 max-w-md"><p class="text-sm text-gray-500">👤 Vous</p><p>${escapeHtml(question)}</p></div>`;
    chatMessages.appendChild(userDiv);
    questionInput.value = '';
    chatMessages.scrollTop = chatMessages.scrollHeight;

    // Loader
    const loaderDiv = document.createElement('div');
    loaderDiv.id = 'loader-' + Date.now();
    loaderDiv.className = 'flex justify-end';
    loaderDiv.innerHTML = `<div class="bg-gray-200 rounded-lg p-3"><i class="fas fa-spinner fa-spin"></i> L'IA réfléchit...</div>`;
    chatMessages.appendChild(loaderDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;

    try {
        const response = await fetch('{{ route("assistant.ask") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ question: question })
        });

        if (!response.ok) {
            const text = await response.text();
            throw new Error(`HTTP ${response.status}: ${text.substring(0, 100)}`);
        }

        const data = await response.json();
        loaderDiv.remove();

        // Afficher la réponse
        const aiDiv = document.createElement('div');
        aiDiv.className = 'flex justify-end';
        aiDiv.innerHTML = `<div class="bg-purple-100 rounded-lg p-3 max-w-md"><p class="text-sm text-purple-600">🤖 Assistant IA</p><p>${escapeHtml(data.reponse)}</p></div>`;
        chatMessages.appendChild(aiDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    } catch (error) {
        loaderDiv.remove();
        const errorDiv = document.createElement('div');
        errorDiv.className = 'flex justify-end';
        errorDiv.innerHTML = `<div class="bg-red-100 rounded-lg p-3"><p class="text-red-600">❌ Erreur: ${error.message}</p></div>`;
        chatMessages.appendChild(errorDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
        console.error('Erreur détaillée:', error);
    }
});

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
@endsection