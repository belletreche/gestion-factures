@extends('layouts.app')
@section('title', 'Modifier Facture')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Modifier Facture</h1>
        <a href="{{ route('invoices.index') }}" class="text-gray-600 hover:text-gray-900">Retour</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('invoices.update', $invoice) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <h3 class="text-lg font-semibold mb-4">Informations Générales</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">N° Enregistrement</label>
                    <input type="text" name="n_enreg" value="{{ $invoice->n_enreg }}" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">N° Facture</label>
                    <input type="text" name="num_facture" value="{{ $invoice->num_facture }}" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fournisseur</label>
                    <select name="supplier_id" class="w-full border rounded px-3 py-2" required>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ $invoice->supplier_id === $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Structure Réceptrice</label>
                    <input type="text" name="structure_receptrice" value="{{ $invoice->structure_receptrice }}" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">État</label>
                    <select name="etat" class="w-full border rounded px-3 py-2" required>
                        <option value="En Cours" {{ $invoice->etat === 'En Cours' ? 'selected' : '' }}>En Cours</option>
                        <option value="Validée" {{ $invoice->etat === 'Validée' ? 'selected' : '' }}>Validée</option>
                        <option value="Payée" {{ $invoice->etat === 'Payée' ? 'selected' : '' }}>Payée</option>
                        <option value="Rejetée" {{ $invoice->etat === 'Rejetée' ? 'selected' : '' }}>Rejetée</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Conformité Interne</label>
                    <select name="conformite_interne" class="w-full border rounded px-3 py-2">
                        <option value="0" {{ !$invoice->conformite_interne ? 'selected' : '' }}>Non conforme</option>
                        <option value="1" {{ $invoice->conformite_interne ? 'selected' : '' }}>Conforme</option>
                    </select>
                </div>
            </div>

            <h3 class="text-lg font-semibold mb-4">Montants Financiers</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Montant HT</label>
                    <input type="number" step="0.01" min="0" name="montant_ht" value="{{ $invoice->montant_ht }}" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">TVA (%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="tva_percentage" value="{{ $invoice->tva_percentage }}" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Taxe</label>
                    <input type="number" step="0.01" min="0" name="taxe" value="{{ $invoice->taxe }}" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pénalité TTC</label>
                    <input type="number" step="0.01" min="0" name="penalite_ttc" value="{{ $invoice->penalite_ttc }}" class="w-full border rounded px-3 py-2" required>
                </div>
            </div>

            <h3 class="text-lg font-semibold mb-4">Dates Clés</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Facture</label>
                    <input type="date" name="date_facture" value="{{ $invoice->date_facture?->format('Y-m-d') }}" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Réception</label>
                    <input type="date" name="date_reception" value="{{ $invoice->date_reception?->format('Y-m-d') }}" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Trans. Structure</label>
                    <input type="date" name="date_trans_stru" value="{{ $invoice->date_trans_stru?->format('Y-m-d') }}" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Récep. DFCCG</label>
                    <input type="date" name="date_recep_dfccg" value="{{ $invoice->date_recep_dfccg?->format('Y-m-d') }}" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Comptabilisation</label>
                    <input type="date" name="date_comptabilisation" value="{{ $invoice->date_comptabilisation?->format('Y-m-d') }}" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Trans. Finance</label>
                    <input type="date" name="date_trans_finance" value="{{ $invoice->date_trans_finance?->format('Y-m-d') }}" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <h3 class="text-lg font-semibold mb-4">Paiement Bancaire</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">N° OV</label>
                    <input type="text" name="n_ov" value="{{ $invoice->n_ov }}" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date OV</label>
                    <input type="date" name="date_ov" value="{{ $invoice->date_ov?->format('Y-m-d') }}" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Dépôt OV Banque</label>
                    <input type="date" name="date_depot_ov_banque" value="{{ $invoice->date_depot_ov_banque?->format('Y-m-d') }}" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Fichier (PDF)</label>
                <input type="file" name="file" accept=".pdf" class="w-full border rounded px-3 py-2">
                @if ($invoice->file_path)
                    <p class="text-xs text-gray-500 mt-1">Laissez vide pour conserver le fichier actuel.</p>
                @endif
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-yellow-600 text-white px-6 py-2 rounded hover:bg-yellow-700">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
@endsection
