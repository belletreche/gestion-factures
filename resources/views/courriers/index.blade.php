@extends('layouts.app')
@section('title', 'Courriers')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Courriers</h1>
        @if (auth()->user()->hasAnyRole(['ROLE_ADMIN', 'ROLE_FACTURE']))
            <a href="{{ route('courriers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Nouveau Courrier
            </a>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Enreg</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Objet</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nature</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Structure</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($courriers as $courrier)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $courrier->n_enreg }}</td>
                        <td class="px-6 py-4">{{ $courrier->objet }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded {{ $courrier->nature === 'Arrivée' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $courrier->nature }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $courrier->structure_emettrice }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $courrier->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap space-x-2">
                            <a href="{{ route('courriers.show', $courrier) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                            @if (auth()->user()->hasAnyRole(['ROLE_ADMIN', 'ROLE_FACTURE']))
                                <a href="{{ route('courriers.edit', $courrier) }}" class="text-yellow-600 hover:text-yellow-900">Modifier</a>
                                <form action="{{ route('courriers.destroy', $courrier) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Confirmer la suppression?')">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">Aucun courrier trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">
            {{ $courriers->links() }}
        </div>
    </div>
@endsection
