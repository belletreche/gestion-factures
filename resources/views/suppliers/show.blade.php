@extends('layouts.app')
@section('title', 'Détail Fournisseur')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">{{ $supplier->nom }}</h1>
        <div class="space-x-2">
            @if (auth()->user()->hasAnyRole(['ROLE_ADMIN', 'ROLE_FACTURE']))
                <a href="{{ route('suppliers.edit', $supplier) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Modifier</a>
            @endif
            <a href="{{ route('suppliers.index') }}" class="text-gray-600 hover:text-gray-900">Retour</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <dl class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">NIF</dt>
                <dd class="text-gray-900">{{ $supplier->nif ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Registre de Commerce</dt>
                <dd class="text-gray-900">{{ $supplier->registre_commerce ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Adresse</dt>
                <dd class="text-gray-900">{{ $supplier->adresse ?? '-' }}</dd>
            </div>
        </dl>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Factures ({{ $supplier->invoices->count() }})</h3>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Enreg</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Facture</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Montant TTC</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">État</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($supplier->invoices as $invoice)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $invoice->n_enreg }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $invoice->num_facture ?? '-' }}</td>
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
                        <td class="px-6 py-4 whitespace-nowrap">{{ $invoice->date_facture?->format('d/m/Y') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">Aucune facture associée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
