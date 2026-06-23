@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.cours.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h2 class="text-2xl font-bold">Ajouter un cours</h2>
    </div>

    <form action="{{ route('admin.cours.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Titre *</label>
            <input type="text" name="titre" value="{{ old('titre') }}" class="w-full border-gray-300 rounded-lg @error('titre') border-red-500 @enderror" required>
            @error('titre')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Description</label>
            <textarea name="description" rows="4" class="w-full border-gray-300 rounded-lg">{{ old('description') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Enseignant *</label>
            <select name="enseignant_id" class="w-full border-gray-300 rounded-lg" required>
                <option value="">Sélectionner un enseignant</option>
                @foreach($enseignants as $enseignant)
                    <option value="{{ $enseignant->id }}" {{ old('enseignant_id') == $enseignant->id ? 'selected' : '' }}>{{ $enseignant->name }}</option>
                @endforeach
            </select>
            @error('enseignant_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Classe</label>
            <select name="classe_id" class="w-full border-gray-300 rounded-lg">
                <option value="">Aucune</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.cours.index') }}" class="px-4 py-2 bg-gray-300 rounded-lg">Annuler</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Enregistrer</button>
        </div>
    </form>
</div>
@endsection