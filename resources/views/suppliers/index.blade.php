@extends('layouts.app')
@section('title', 'Fournisseurs')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Fournisseurs</h1>
        @if (auth()->user()->hasAnyRole(['ROLE_ADMIN', 'ROLE_FACTURE']))
            <a href="{{ route('suppliers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Nouveau Fournisseur
            </a>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIF</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reg. Commerce</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factures</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($suppliers as $supplier)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $supplier->nom }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $supplier->nif ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $supplier->registre_commerce ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $supplier->invoices_count ?? $supplier->invoices()->count() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap space-x-2">
                            <a href="{{ route('suppliers.show', $supplier) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                            @if (auth()->user()->hasAnyRole(['ROLE_ADMIN', 'ROLE_FACTURE']))
                                <a href="{{ route('suppliers.edit', $supplier) }}" class="text-yellow-600 hover:text-yellow-900">Modifier</a>
                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Confirmer la suppression?')">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">Aucun fournisseur trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">
            {{ $suppliers->links() }}
        </div>
    </div>
@endsection
