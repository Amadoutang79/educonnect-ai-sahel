@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Gestion des Enseignants</h1>
        <p class="text-blue-100">Liste des enseignants inscrits sur la plateforme</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-6 border-b">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-bold">Enseignants</h2>
                <a href="{{ route('register') }}?role=enseignant" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    + Ajouter un enseignant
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
                    @forelse($enseignants as $enseignant)
                    <tr>
                        <td class="px-6 py-4">{{ $enseignant->name }}</td>
                        <td class="px-6 py-4">{{ $enseignant->email }}</td>
                        <td class="px-6 py-4">{{ $enseignant->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            <button class="text-red-600 hover:text-red-800">Supprimer</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">Aucun enseignant inscrit</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection