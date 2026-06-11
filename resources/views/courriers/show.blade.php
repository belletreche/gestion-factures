@extends('layouts.app')
@section('title', 'Détail Courrier')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Détail Courrier</h1>
        <div class="space-x-2 print:hidden">
            @if (auth()->user()->hasAnyRole(['ROLE_ADMIN', 'ROLE_FACTURE']))
                <a href="{{ route('courriers.edit', $courrier) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Modifier</a>
            @endif
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Imprimer</button>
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

    @if (auth()->user()->hasAnyRole(['ROLE_ADMIN', 'ROLE_FACTURE', 'ROLE_SECRETAIRE']))
        <div class="bg-white rounded-lg shadow p-6 print:hidden mt-6">
            <h3 class="text-lg font-semibold mb-4">Numérisation (Scanner le document)</h3>
            
            @if ($courrier->file_path)
                <div class="mb-4 p-4 bg-blue-50 text-blue-800 rounded flex items-center justify-between">
                    <span>
                        <strong>Document actuel :</strong> 
                        <a href="{{ asset('storage/' . $courrier->file_path) }}" target="_blank" class="underline hover:text-blue-900">
                            Voir le scan PDF
                        </a>
                    </span>
                    <span class="text-xs text-blue-600">
                        Ajouté par le système ou le secrétariat.
                    </span>
                </div>
            @else
                <div class="mb-4 p-4 bg-yellow-50 text-yellow-800 rounded">
                    Aucun document numérisé n'est actuellement associé à cette lettre.
                </div>
            @endif

            <form action="{{ route('courriers.scan', $courrier) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Sélectionner le fichier du Scan (Format PDF uniquement, max 10 Mo)
                    </label>
                    <div class="flex flex-col md:flex-row items-stretch md:items-center gap-4">
                        <input type="file" name="file" accept=".pdf" class="border rounded px-3 py-2 text-sm w-full md:w-auto text-gray-600" required>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded text-sm transition text-center">
                            Uploader / Remplacer le Scan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif
@endsection
