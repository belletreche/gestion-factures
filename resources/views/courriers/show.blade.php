@extends('layouts.app')
@section('title', 'Détail Courrier')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Détail Courrier</h1>
        <div class="space-x-2">
            @if (auth()->user()->hasRole('ROLE_ADMIN'))
                <a href="{{ route('courriers.edit', $courrier) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Modifier</a>
            @endif
            <a href="{{ route('courriers.index') }}" class="text-gray-600 hover:text-gray-900">Retour</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">N° Enregistrement</dt>
                <dd class="text-gray-900">{{ $courrier->n_enreg }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Nature</dt>
                <dd class="text-gray-900">{{ $courrier->nature }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Référence Note</dt>
                <dd class="text-gray-900">{{ $courrier->reference_note ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Objet</dt>
                <dd class="text-gray-900">{{ $courrier->objet }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Structure Émettrice</dt>
                <dd class="text-gray-900">{{ $courrier->structure_emettrice }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Date d'Arrivée</dt>
                <dd class="text-gray-900">{{ $courrier->date_arrivee?->format('d/m/Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Date Note</dt>
                <dd class="text-gray-900">{{ $courrier->date_note?->format('d/m/Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Observation</dt>
                <dd class="text-gray-900">{{ $courrier->observation ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fichier</dt>
                <dd class="text-gray-900">
                    @if ($courrier->file_path)
                        <a href="{{ asset('storage/' . $courrier->file_path) }}" target="_blank" class="text-blue-600 hover:underline">Voir le fichier</a>
                    @else
                        -
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Créé par</dt>
                <dd class="text-gray-900">{{ $courrier->user?->name ?? 'Système' }}</dd>
            </div>
        </dl>
    </div>
@endsection
