@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Bonjour, {{ Auth::user()->name }} !</h1>
        <p class="text-green-100">Espace enseignant - Gérez vos cours et utilisez l'IA</p>
    </div>

    <!-- Cartes de statistiques enseignant -->
    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Mes cours</p>
                    <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Cours::where('enseignant_id', Auth::id())->count() }}</p>
                </div>
                <div class="bg-blue-100 rounded-lg p-3">
                    <i class="fas fa-book text-blue-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('cours.create') }}" class="text-sm text-blue-600 mt-3 inline-block">+ Créer un cours</a>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Élèves suivis</p>
                    <p class="text-3xl font-bold text-green-600">{{ \App\Models\User::where('role','eleve')->count() }}</p>
                </div>
                <div class="bg-green-100 rounded-lg p-3">
                    <i class="fas fa-users text-green-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('notes.create') }}" class="text-sm text-green-600 mt-3 inline-block">+ Ajouter une note</a>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Exercices IA générés</p>
                    <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Exercice::where('enseignant_id', Auth::id())->count() }}</p>
                </div>
                <div class="bg-purple-100 rounded-lg p-3">
                    <i class="fas fa-robot text-purple-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('exercices.create') }}" class="text-sm text-purple-600 mt-3 inline-block">+ Générer exercice IA</a>
        </div>
    </div>

    <!-- Actions principales -->
    <div class="grid md:grid-cols-3 gap-6">
        <a href="{{ route('cours.index') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition text-center">
            <div class="bg-blue-100 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-book-open text-blue-600 text-xl"></i>
            </div>
            <h3 class="font-bold mb-1">Mes cours</h3>
            <p class="text-sm text-gray-500">Consulter et gérer mes cours</p>
        </a>

        <a href="{{ route('notes.create') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition text-center">
            <div class="bg-green-100 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-chart-line text-green-600 text-xl"></i>
            </div>
            <h3 class="font-bold mb-1">Notes</h3>
            <p class="text-sm text-gray-500">Ajouter des évaluations</p>
        </a>

        <a href="{{ route('exercices.create') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition text-center">
            <div class="bg-purple-100 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-magic text-purple-600 text-xl"></i>
            </div>
            <h3 class="font-bold mb-1">Générateur IA</h3>
            <p class="text-sm text-gray-500">Créer des exercices avec l'IA</p>
        </a>
    </div>

    <!-- Derniers cours ajoutés -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-bold mb-4">📚 Derniers cours ajoutés</h2>
        @php $derniersCours = \App\Models\Cours::where('enseignant_id', Auth::id())->latest()->take(5)->get(); @endphp
        @forelse($derniersCours as $cours)
        <div class="border-b py-3 flex justify-between items-center">
            <div>
                <p class="font-semibold">{{ $cours->titre }}</p>
                <p class="text-sm text-gray-500">{{ $cours->matiere }} - Niveau {{ $cours->niveau }}</p>
            </div>
            <span class="text-xs text-gray-400">{{ $cours->created_at->diffForHumans() }}</span>
        </div>
        @empty
        <p class="text-gray-500 text-center py-4">Aucun cours pour le moment</p>
        @endforelse
    </div>
</div>
@endsection