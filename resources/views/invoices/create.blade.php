@extends('layouts.app')
@section('title', 'Nouvelle Facture')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Nouvelle Facture</h1>
        <a href="{{ route('invoices.index') }}" class="text-gray-600 hover:text-gray-900">Retour</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('invoices.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <h3 class="text-lg font-semibold mb-4">Informations Générales</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">N° Enregistrement</label>
                    <input type="text" name="n_enreg" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">N° Facture</label>
                    <input type="text" name="num_facture" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fournisseur</label>
                    <select name="supplier_id" class="w-full border rounded px-3 py-2" required>
                        <option value="">Sélectionner...</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Structure Réceptrice</label>
                    <input type="text" name="structure_receptrice" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">État</label>
                    <select name="etat" class="w-full border rounded px-3 py-2" required>
                        <option value="En Cours">En Cours</option>
                        <option value="Validée">Validée</option>
                        <option value="Payée">Payée</option>
                        <option value="Rejetée">Rejetée</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Conformité Interne</label>
                    <select name="conformite_interne" class="w-full border rounded px-3 py-2">
                        <option value="0">Non conforme</option>
                        <option value="1">Conforme</option>
                    </select>
                </div>
            </div>

            <h3 class="text-lg font-semibold mb-4">Montants Financiers</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Montant HT</label>
                    <input type="number" step="0.01" min="0" name="montant_ht" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">TVA (%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="tva_percentage" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Taxe</label>
                    <input type="number" step="0.01" min="0" name="taxe" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pénalité TTC</label>
                    <input type="number" step="0.01" min="0" name="penalite_ttc" class="w-full border rounded px-3 py-2" required>
                </div>
            </div>

            <h3 class="text-lg font-semibold mb-4">Dates Clés</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Facture</label>
                    <input type="date" name="date_facture" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Réception</label>
                    <input type="date" name="date_reception" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Trans. Structure</label>
                    <input type="date" name="date_trans_stru" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Récep. DFCCG</label>
                    <input type="date" name="date_recep_dfccg" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Comptabilisation</label>
                    <input type="date" name="date_comptabilisation" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Trans. Finance</label>
                    <input type="date" name="date_trans_finance" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <h3 class="text-lg font-semibold mb-4">Paiement Bancaire</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">N° OV</label>
                    <input type="text" name="n_ov" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date OV</label>
                    <input type="date" name="date_ov" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Dépôt OV Banque</label>
                    <input type="date" name="date_depot_ov_banque" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Fichier (PDF)</label>
                <input type="file" name="file" accept=".pdf" class="w-full border rounded px-3 py-2">
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
@endsection
