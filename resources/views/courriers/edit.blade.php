@extends('layouts.app')
@section('title', 'Modifier Courrier')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Modifier Courrier</h1>
        <a href="{{ route('courriers.index') }}" class="text-gray-600 hover:text-gray-900">Retour</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('courriers.update', $courrier) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nature</label>
                    <select name="nature" class="w-full border rounded px-3 py-2" required>
                        <option value="Arrivée" {{ $courrier->nature === 'Arrivée' ? 'selected' : '' }}>Arrivée</option>
                        <option value="Départ" {{ $courrier->nature === 'Départ' ? 'selected' : '' }}>Départ</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">N° Enregistrement</label>
                    <input type="text" name="n_enreg" value="{{ $courrier->n_enreg }}" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Référence Note</label>
                    <input type="text" name="reference_note" value="{{ $courrier->reference_note }}" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Objet</label>
                    <input type="text" name="objet" value="{{ $courrier->objet }}" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Structure Émettrice</label>
                    <input type="text" name="structure_emettrice" value="{{ $courrier->structure_emettrice }}" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date d'Arrivée</label>
                    <input type="date" name="date_arrivee" value="{{ $courrier->date_arrivee?->format('Y-m-d') }}" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Note</label>
                    <input type="date" name="date_note" value="{{ $courrier->date_note?->format('Y-m-d') }}" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fichier (PDF)</label>
                    <input type="file" name="file" accept=".pdf" class="w-full border rounded px-3 py-2">
                    @if ($courrier->file_path)
                        <p class="text-xs text-gray-500 mt-1">Laissez vide pour conserver le fichier actuel.</p>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Observation</label>
                <textarea name="observation" rows="3" class="w-full border rounded px-3 py-2">{{ $courrier->observation }}</textarea>
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-yellow-600 text-white px-6 py-2 rounded hover:bg-yellow-700">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
@endsection
