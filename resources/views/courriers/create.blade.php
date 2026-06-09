@extends('layouts.app')
@section('title', 'Nouveau Courrier')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Nouveau Courrier</h1>
        <a href="{{ route('courriers.index') }}" class="text-gray-600 hover:text-gray-900">Retour</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('courriers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nature</label>
                    <select name="nature" class="w-full border rounded px-3 py-2" required>
                        <option value="Arrivée">Arrivée</option>
                        <option value="Départ">Départ</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">N° Enregistrement</label>
                    <input type="text" name="n_enreg" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Référence Note</label>
                    <input type="text" name="reference_note" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Objet</label>
                    <input type="text" name="objet" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Structure Émettrice</label>
                    <input type="text" name="structure_emettrice" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date d'Arrivée</label>
                    <input type="date" name="date_arrivee" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Note</label>
                    <input type="date" name="date_note" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fichier (PDF)</label>
                    <input type="file" name="file" accept=".pdf" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Observation</label>
                <textarea name="observation" rows="3" class="w-full border rounded px-3 py-2"></textarea>
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
@endsection
