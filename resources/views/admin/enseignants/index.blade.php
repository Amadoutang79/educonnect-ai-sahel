{{-- resources/views/admin/enseignants/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Liste des enseignants</h2>
        <a href="{{ route('admin.enseignants.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-plus mr-2"></i>Ajouter un enseignant
        </a>
    </div>

    @if($enseignants->count())
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left">Nom</th>
                        <th class="px-6 py-3 text-left">Email</th>
                        <th class="px-6 py-3 text-left">Matière</th>
                        <th class="px-6 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enseignants as $enseignant)
                    <tr class="border-b">
                        <td class="px-6 py-4">{{ $enseignant->name }}</td>
                        <td class="px-6 py-4">{{ $enseignant->email }}</td>
                        <td class="px-6 py-4">{{ $enseignant->matiere ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.enseignants.edit', $enseignant) }}" class="text-blue-600 hover:text-blue-800 mr-3">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.enseignants.destroy', $enseignant) }}" method="POST" class="inline-block">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Supprimer cet enseignant ?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $enseignants->links() }}
    @else
        <p class="text-gray-500">Aucun enseignant enregistré.</p>
    @endif
</div>
@endsection