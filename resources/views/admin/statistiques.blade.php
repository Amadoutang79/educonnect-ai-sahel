@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Statistiques de la plateforme</h1>
        <p class="text-purple-100">Vue d'ensemble de l'activité éducative</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Enseignants</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $stats['total_enseignants'] }}</p>
                </div>
                <div class="bg-blue-100 rounded-lg p-3">
                    <i class="fas fa-chalkboard-user text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Élèves</p>
                    <p class="text-3xl font-bold text-green-600">{{ $stats['total_eleves'] }}</p>
                </div>
                <div class="bg-green-100 rounded-lg p-3">
                    <i class="fas fa-users text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Cours créés</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $stats['total_cours'] }}</p>
                </div>
                <div class="bg-purple-100 rounded-lg p-3">
                    <i class="fas fa-book text-purple-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Questions IA</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $stats['total_questions_ia'] }}</p>
                </div>
                <div class="bg-orange-100 rounded-lg p-3">
                    <i class="fas fa-robot text-orange-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-bold mb-4">Évolution des inscriptions</h2>
        <div class="h-64 flex items-center justify-center text-gray-400">
            <i class="fas fa-chart-line text-4xl mr-2"></i>
            <span>Graphique d'évolution (à intégrer)</span>
        </div>
    </div>
</div>
@endsection