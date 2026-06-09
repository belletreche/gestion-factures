@extends('layouts.app')
@section('title', 'Détail Facture')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Facture {{ $invoice->n_enreg }}</h1>
        <div class="space-x-2">
            @if (auth()->user()->hasRole('ROLE_ADMIN'))
                <a href="{{ route('invoices.edit', $invoice) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Modifier</a>
            @endif
            <a href="{{ route('invoices.index') }}" class="text-gray-600 hover:text-gray-900">Retour</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4">Informations Générales</h3>
        <dl class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">N° Enregistrement</dt>
                <dd class="text-gray-900">{{ $invoice->n_enreg }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">N° Facture</dt>
                <dd class="text-gray-900">{{ $invoice->num_facture ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fournisseur</dt>
                <dd class="text-gray-900">{{ $invoice->supplier->nom }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Structure Réceptrice</dt>
                <dd class="text-gray-900">{{ $invoice->structure_receptrice }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">État</dt>
                <dd class="text-gray-900">{{ $invoice->etat }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Conformité Interne</dt>
                <dd class="text-gray-900">{{ $invoice->conformite_interne ? 'Conforme' : 'Non conforme' }}</dd>
            </div>
        </dl>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4">Détails Financiers</h3>
        <dl class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Montant HT</dt>
                <dd class="text-gray-900">{{ number_format($invoice->montant_ht, 2, ',', ' ') }} DA</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">TVA ({{ $invoice->tva_percentage }}%)</dt>
                <dd class="text-gray-900">{{ number_format($invoice->tva_value, 2, ',', ' ') }} DA</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Taxe</dt>
                <dd class="text-gray-900">{{ number_format($invoice->taxe, 2, ',', ' ') }} DA</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Pénalité TTC</dt>
                <dd class="text-gray-900">{{ number_format($invoice->penalite_ttc, 2, ',', ' ') }} DA</dd>
            </div>
            <div class="col-span-4">
                <dt class="text-sm font-medium text-gray-500">Montant TTC</dt>
                <dd class="text-2xl font-bold text-blue-600">{{ number_format($invoice->montant_ttc, 2, ',', ' ') }} DA</dd>
            </div>
        </dl>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Suivi des Étapes</h3>
            <dl class="space-y-3">
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Date Facture</dt>
                    <dd class="text-sm">{{ $invoice->date_facture?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Date Réception</dt>
                    <dd class="text-sm">{{ $invoice->date_reception?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Transmission Structure</dt>
                    <dd class="text-sm">{{ $invoice->date_trans_stru?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Réception DFCCG</dt>
                    <dd class="text-sm">{{ $invoice->date_recep_dfccg?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Comptabilisation</dt>
                    <dd class="text-sm">{{ $invoice->date_comptabilisation?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Transmission Finance</dt>
                    <dd class="text-sm">{{ $invoice->date_trans_finance?->format('d/m/Y') ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Paiement Bancaire</h3>
            <dl class="space-y-3">
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">N° OV</dt>
                    <dd class="text-sm">{{ $invoice->n_ov ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Date OV</dt>
                    <dd class="text-sm">{{ $invoice->date_ov?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Dépôt OV Banque</dt>
                    <dd class="text-sm">{{ $invoice->date_depot_ov_banque?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Fichier</dt>
                    <dd class="text-sm">
                        @if ($invoice->file_path)
                            <a href="{{ asset('storage/' . $invoice->file_path) }}" target="_blank" class="text-blue-600 hover:underline">Voir PDF</a>
                        @else
                            -
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Créé par</dt>
                    <dd class="text-sm">{{ $invoice->user?->name ?? 'Système' }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endsection
