<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        $suppliers = Supplier::withCount('invoices')
            ->latest()
            ->paginate(15);

        return view('suppliers.index', compact('suppliers'));
    }

    public function create(): View
    {
        return view('suppliers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'registre_commerce' => ['nullable', 'string', 'max:100', 'unique:suppliers,registre_commerce'],
            'nif' => ['nullable', 'string', 'max:50', 'unique:suppliers,nif'],
            'adresse' => ['nullable', 'string'],
        ]);

        Supplier::create($validated);

        return to_route('suppliers.index')
            ->with('success', 'Fournisseur créé avec succès.');
    }

    public function show(Supplier $supplier): View
    {
        $supplier->load('invoices');

        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier): View
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'registre_commerce' => ['nullable', 'string', 'max:100', 'unique:suppliers,registre_commerce,' . $supplier->id],
            'nif' => ['nullable', 'string', 'max:50', 'unique:suppliers,nif,' . $supplier->id],
            'adresse' => ['nullable', 'string'],
        ]);

        $supplier->update($validated);

        return to_route('suppliers.index')
            ->with('success', 'Fournisseur mis à jour avec succès.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        if ($supplier->invoices()->exists()) {
            return back()->withErrors('Impossible de supprimer un fournisseur avec des factures associées.');
        }

        $supplier->delete();

        return to_route('suppliers.index')
            ->with('success', 'Fournisseur supprimé avec succès.');
    }
}
