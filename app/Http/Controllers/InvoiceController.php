<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\Invoice;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('supplier')
            ->latest()
            ->paginate(15);

        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nom')->get();

        return view('invoices.create', compact('suppliers'));
    }

    public function store(StoreInvoiceRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')
                ->storeAs(
                    'invoices/' . now()->year,
                    time() . '_' . $request->file('file')->getClientOriginalName(),
                    'public'
                );
        }

        $validated['user_id'] = auth()->id();

        Invoice::create($validated);

        return to_route('invoices.index')
            ->with('success', 'Facture créée avec succès.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('supplier', 'user');

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $suppliers = Supplier::orderBy('nom')->get();

        return view('invoices.edit', compact('invoice', 'suppliers'));
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        $validated = $request->validated();

        if ($request->hasFile('file')) {
            if ($invoice->file_path) {
                Storage::disk('public')->delete($invoice->file_path);
            }

            $validated['file_path'] = $request->file('file')
                ->storeAs(
                    'invoices/' . now()->year,
                    time() . '_' . $request->file('file')->getClientOriginalName(),
                    'public'
                );
        }

        $invoice->update($validated);

        return to_route('invoices.index')
            ->with('success', 'Facture mise à jour avec succès.');
    }

    public function destroy(Invoice $invoice)
    {
        if ($invoice->file_path) {
            Storage::disk('public')->delete($invoice->file_path);
        }

        $invoice->delete();

        return to_route('invoices.index')
            ->with('success', 'Facture supprimée avec succès.');
    }

    public function uploadScan(Request $request, Invoice $invoice)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        if ($invoice->file_path) {
            Storage::disk('public')->delete($invoice->file_path);
        }

        $filePath = $request->file('file')->storeAs(
            'invoices/' . now()->year,
            time() . '_' . $request->file('file')->getClientOriginalName(),
            'public'
        );

        $invoice->update([
            'file_path' => $filePath,
        ]);

        return back()->with('success', 'Document numérisé (scan) enregistré avec succès.');
    }
}
