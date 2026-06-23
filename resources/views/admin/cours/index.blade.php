{{-- resources/views/admin/cours/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Gestion des cours</h2>
        <a href="{{ route('admin.cours.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-plus mr-2"></i>Ajouter un cours
        </a>
    </div>

    @if($cours->count())
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left">Titre</th>
                        <th class="px-6 py-3 text-left">Description</th>
                        <th class="px-6 py-3 text-left">Enseignant</th>
                        <th class="px-6 py-3 text-left">Classe</th>
                        <th class="px-6 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cours as $cour)
                    <tr class="border-b">
                        <td class="px-6 py-4">{{ $cour->titre }}</td>
                        <td class="px-6 py-4">{{ Str::limit($cour->description, 50) }}</td>
                        <td class="px-6 py-4">{{ $cour->enseignant->name ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $cour->classe->nom ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.cours.show', $cour) }}" class="text-blue-600 hover:text-blue-800 mr-2">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.cours.edit', $cour) }}" class="text-yellow-600 hover:text-yellow-800 mr-2">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.cours.destroy', $cour) }}" method="POST" class="inline-block">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Supprimer ce cours ?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $cours->links() }}
        </div>
    @else
        <p class="text-gray-500">Aucun cours enregistré.</p>
    @endif
</div>
@endsection