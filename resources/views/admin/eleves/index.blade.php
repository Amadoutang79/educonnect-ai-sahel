@extends('layouts.app')
@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Gestion des élèves</h1>
        <a href="{{ route('admin.eleves.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg">+ Nouvel élève</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr><th class="px-4 py-2">Nom</th><th class="px-4 py-2">Email</th><th class="px-4 py-2">Classe</th><th class="px-4 py-2">Actions</th></tr>
            </thead>
            <tbody>
                @foreach($eleves as $eleve)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $eleve->name }}</td>
                    <td class="px-4 py-2">{{ $eleve->email }}</td>
                    <td class="px-4 py-2">{{ $eleve->classe ?? 'Non affecté' }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('admin.eleves.edit', $eleve->id) }}" class="text-blue-600">Modifier</a>
                        <form action="{{ route('admin.eleves.destroy', $eleve->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 ml-2">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection