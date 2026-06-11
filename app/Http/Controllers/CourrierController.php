<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourrierController extends Controller
{
    public function index()
    {
        $courriers = Courrier::with('user')->latest()->paginate(15);

        return view('courriers.index', compact('courriers'));
    }

    public function create()
    {
        return view('courriers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nature' => ['required', 'string', 'in:Arrivée,Départ'],
            'n_enreg' => ['required', 'string', 'max:50', 'unique:courriers,n_enreg'],
            'reference_note' => ['nullable', 'string', 'max:100'],
            'objet' => ['required', 'string', 'max:255'],
            'structure_emettrice' => ['required', 'string', 'max:255'],
            'date_arrivee' => ['nullable', 'date'],
            'date_note' => ['nullable', 'date'],
            'observation' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')
                ->storeAs(
                    'courriers/' . now()->year,
                    time() . '_' . $request->file('file')->getClientOriginalName(),
                    'public'
                );
        }

        $validated['user_id'] = auth()->id();

        Courrier::create($validated);

        return to_route('courriers.index')
            ->with('success', 'Courrier créé avec succès.');
    }

    public function show(Courrier $courrier)
    {
        $courrier->load('user');

        return view('courriers.show', compact('courrier'));
    }

    public function edit(Courrier $courrier)
    {
        return view('courriers.edit', compact('courrier'));
    }

    public function update(Request $request, Courrier $courrier)
    {
        $validated = $request->validate([
            'nature' => ['required', 'string', 'in:Arrivée,Départ'],
            'n_enreg' => ['required', 'string', 'max:50', 'unique:courriers,n_enreg,' . $courrier->id],
            'reference_note' => ['nullable', 'string', 'max:100'],
            'objet' => ['required', 'string', 'max:255'],
            'structure_emettrice' => ['required', 'string', 'max:255'],
            'date_arrivee' => ['nullable', 'date'],
            'date_note' => ['nullable', 'date'],
            'observation' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        if ($request->hasFile('file')) {
            if ($courrier->file_path) {
                Storage::disk('public')->delete($courrier->file_path);
            }

            $validated['file_path'] = $request->file('file')
                ->storeAs(
                    'courriers/' . now()->year,
                    time() . '_' . $request->file('file')->getClientOriginalName(),
                    'public'
                );
        }

        $courrier->update($validated);

        return to_route('courriers.index')
            ->with('success', 'Courrier mis à jour avec succès.');
    }

    public function destroy(Courrier $courrier)
    {
        if ($courrier->file_path) {
            Storage::disk('public')->delete($courrier->file_path);
        }

        $courrier->delete();

        return to_route('courriers.index')
            ->with('success', 'Courrier supprimé avec succès.');
    }

    public function uploadScan(Request $request, Courrier $courrier)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        if ($courrier->file_path) {
            Storage::disk('public')->delete($courrier->file_path);
        }

        $filePath = $request->file('file')->storeAs(
            'courriers/' . now()->year,
            time() . '_' . $request->file('file')->getClientOriginalName(),
            'public'
        );

        $courrier->update([
            'file_path' => $filePath,
        ]);

        return back()->with('success', 'Document numérisé (scan) enregistré avec succès.');
    }
}
