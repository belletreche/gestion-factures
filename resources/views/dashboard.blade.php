@extends('layouts.app')
@section('title', 'Tableau de bord')

@section('content')
    @php
        $isAdmin = auth()->user()->hasRole('ROLE_ADMIN');
    @endphp

    <div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Tableau de bord</h1>
            <p class="text-sm text-gray-500">Suivi des factures, courriers et fournisseurs</p>
        </div>

        @if ($isAdmin)
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('invoices.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Nouvelle facture</a>
                <a href="{{ route('courriers.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700">Nouveau courrier</a>
                <a href="{{ route('users.create') }}" class="bg-gray-900 text-white px-4 py-2 rounded hover:bg-black">Nouvel utilisateur</a>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-4 mb-8 md:grid-cols-4">
        <div class="bg-white rounded shadow p-5">
            <h3 class="text-sm font-medium text-gray-500">Factures en cours</h3>
            <p class="text-3xl font-bold text-yellow-600">{{ $invoiceCounts->get('En Cours', 0) }}</p>
            <p class="text-xs text-gray-500">{{ number_format($totalEnCours, 2, ',', ' ') }} DA</p>
        </div>
        <div class="bg-white rounded shadow p-5">
            <h3 class="text-sm font-medium text-gray-500">Factures payées</h3>
            <p class="text-3xl font-bold text-green-600">{{ $invoiceCounts->get('Payée', 0) }}</p>
            <p class="text-xs text-gray-500">{{ number_format($totalPayee, 2, ',', ' ') }} DA</p>
        </div>
        <div class="bg-white rounded shadow p-5">
            <h3 class="text-sm font-medium text-gray-500">Factures validées</h3>
            <p class="text-3xl font-bold text-blue-600">{{ $invoiceCounts->get('Validée', 0) }}</p>
            <p class="text-xs text-gray-500">Prêtes pour paiement</p>
        </div>
        <div class="bg-white rounded shadow p-5">
            <h3 class="text-sm font-medium text-gray-500">Courriers récents</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $recentCourriers->count() }}</p>
            <p class="text-xs text-gray-500">Derniers enregistrements</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="bg-white rounded shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">Dernières factures</h3>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Enreg</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fournisseur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">État</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Montant</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($recentInvoices as $invoice)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:underline">{{ $invoice->n_enreg }}</a>
                            </td>
                            <td class="px-6 py-4">{{ $invoice->supplier?->nom ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $invoice->etat }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ number_format($invoice->montant_ttc, 2, ',', ' ') }} DA</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">Aucune facture enregistrée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">Derniers courriers</h3>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Enreg</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Objet</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nature</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($recentCourriers as $courrier)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('courriers.show', $courrier) }}" class="text-blue-600 hover:underline">{{ $courrier->n_enreg }}</a>
                            </td>
                            <td class="px-6 py-4">{{ $courrier->objet }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $courrier->nature }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-center text-gray-500">Aucun courrier enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
