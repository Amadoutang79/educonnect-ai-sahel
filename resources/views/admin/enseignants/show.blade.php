{{-- resources/views/admin/enseignants/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.enseignants.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h2 class="text-2xl font-bold">Détails de l'enseignant</h2>
    </div>

    <div class="border rounded-lg p-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-gray-500 text-sm">Nom complet</p>
                <p class="font-medium">{{ $enseignant->name }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Email</p>
                <p class="font-medium">{{ $enseignant->email }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Matière</p>
                <p class="font-medium">{{ $enseignant->matiere ?? '-' }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Rôle</p>
                <p class="font-medium">{{ ucfirst($enseignant->role) }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Inscrit le</p>
                <p class="font-medium">{{ $enseignant->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>

    <div class="mt-6 flex justify-end">
        <a href="{{ route('admin.enseignants.edit', $enseignant) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition">
            <i class="fas fa-edit mr-2"></i>Modifier
        </a>
    </div>
</div>
@endsection