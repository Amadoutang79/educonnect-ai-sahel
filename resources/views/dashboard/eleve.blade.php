@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Bonjour, {{ Auth::user()->name }} !</h1>
        <p class="text-purple-100">Votre espace d'apprentissage personnalisé</p>
    </div>

    <!-- Cartes statistiques élève -->
    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Moyenne générale</p>
                    <p class="text-3xl font-bold text-blue-600">
                        @php $moyenne = \App\Models\Note::where('eleve_id', Auth::id())->avg('note') ?? 0; @endphp
                        {{ number_format($moyenne, 2) }}/20
                    </p>
                </div>
                <div class="bg-blue-100 rounded-lg p-3">
                    <i class="fas fa-chart-line text-blue-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('notes.eleve') }}" class="text-sm text-blue-600 mt-3 inline-block">Voir détails →</a>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Cours suivis</p>
                    <p class="text-3xl font-bold text-green-600">{{ \App\Models\Cours::count() }}</p>
                </div>
                <div class="bg-green-100 rounded-lg p-3">
                    <i class="fas fa-book text-green-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('cours.index') }}" class="text-sm text-green-600 mt-3 inline-block">Voir les cours →</a>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Assistant IA</p>
                    <p class="text-2xl font-bold">Disponible 24/7</p>
                </div>
                <div class="bg-white/20 rounded-lg p-3">
                    <i class="fas fa-robot text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('assistant.index') }}" class="text-sm text-white underline mt-3 inline-block">Poser une question →</a>
        </div>
    </div>

    <!-- Actions principales -->
    <div class="grid md:grid-cols-3 gap-6">
        <a href="{{ route('cours.index') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition text-center">
            <div class="bg-blue-100 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-book-open text-blue-600 text-xl"></i>
            </div>
            <h3 class="font-bold mb-1">Mes cours</h3>
            <p class="text-sm text-gray-500">Accéder à tous mes cours</p>
        </a>

        <a href="{{ route('notes.eleve') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition text-center">
            <div class="bg-green-100 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-chart-simple text-green-600 text-xl"></i>
            </div>
            <h3 class="font-bold mb-1">Mes notes</h3>
            <p class="text-sm text-gray-500">Consulter mes résultats</p>
        </a>

        <a href="{{ route('assistant.index') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition text-center">
            <div class="bg-purple-100 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-robot text-purple-600 text-xl"></i>
            </div>
            <h3 class="font-bold mb-1">Assistant IA</h3>
            <p class="text-sm text-gray-500">Poser des questions à l'IA</p>
        </a>
    </div>

    <!-- Dernières notes -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-bold mb-4">📊 Mes dernières notes</h2>
        @php $dernieresNotes = \App\Models\Note::where('eleve_id', Auth::id())->latest()->take(5)->get(); @endphp
        @forelse($dernieresNotes as $note)
        <div class="border-b py-3 flex justify-between items-center">
            <div>
                <p class="font-semibold">{{ $note->matiere }}</p>
                <p class="text-sm text-gray-500">Évaluation du {{ \Carbon\Carbon::parse($note->date_evaluation)->format('d/m/Y') }}</p>
            </div>
            <div class="text-right">
                <span class="text-xl font-bold {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                    {{ $note->note }}/20
                </span>
            </div>
        </div>
        @empty
        <p class="text-gray-500 text-center py-4">Aucune note pour le moment</p>
        @endforelse
    </div>
</div>
@endsection