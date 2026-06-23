@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Gestion des notes</h2>

    @if($notes->count())
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left">Élève</th>
                        <th class="px-6 py-3 text-left">Matière</th>
                        <th class="px-6 py-3 text-left">Note</th>
                        <th class="px-6 py-3 text-left">Date évaluation</th>
                        <th class="px-6 py-3 text-left">Appréciation</th>
                        <th class="px-6 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($notes as $note)
                    <tr class="border-b">
                        <td class="px-6 py-4">{{ $note->eleve->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4">{{ $note->matiere }}</td>
                        <td class="px-6 py-4">
                            <span class="font-semibold {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $note->note }}/20
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $note->date_evaluation }}</td>
                        <td class="px-6 py-4">{{ $note->appreciation ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <form action="{{ route('admin.notes.destroy', $note->id) }}" method="POST" onsubmit="return confirm('Supprimer cette note ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $notes->links() }}
        </div>
    @else
        <p class="text-gray-500">Aucune note enregistrée.</p>
    @endif
</div>
@endsection