@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Gestion des Élèves</h1>
        <p class="text-green-100">Liste des élèves inscrits sur la plateforme</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-6 border-b">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-bold">Élèves</h2>
                <a href="{{ route('register') }}?role=eleve" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    + Ajouter un élève
                </a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date d'inscription</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($eleves as $eleve)
                    <tr>
                        <td class="px-6 py-4">{{ $eleve->name }}</td>
                        <td class="px-6 py-4">{{ $eleve->email }}</td>
                        <td class="px-6 py-4">{{ $eleve->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            <button class="text-red-600 hover:text-red-800">Supprimer</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">Aucun élève inscrit</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection