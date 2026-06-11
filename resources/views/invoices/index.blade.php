@extends('layouts.app')
@section('title', 'Factures')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Factures</h1>
        @if (auth()->user()->hasAnyRole(['ROLE_ADMIN', 'ROLE_FACTURE']))
            <a href="{{ route('invoices.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Nouvelle Facture
            </a>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Enreg</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Facture</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fournisseur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Montant TTC</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">État</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Conformité</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($invoices as $invoice)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $invoice->n_enreg }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $invoice->num_facture ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $invoice->supplier->nom }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($invoice->montant_ttc, 2, ',', ' ') }} DA</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded
                                {{ $invoice->etat === 'Payée' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $invoice->etat === 'Validée' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $invoice->etat === 'En Cours' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $invoice->etat === 'Rejetée' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ $invoice->etat }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if ($invoice->conformite_interne)
                                <span class="text-green-600">✓ Conforme</span>
                            @else
                                <span class="text-red-600">✗ Non conforme</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap space-x-2">
                            <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                            @if (auth()->user()->hasAnyRole(['ROLE_ADMIN', 'ROLE_FACTURE']))
                                <a href="{{ route('invoices.edit', $invoice) }}" class="text-yellow-600 hover:text-yellow-900">Modifier</a>
                                <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Confirmer la suppression?')">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">Aucune facture trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">
            {{ $invoices->links() }}
        </div>
    </div>
@endsection
