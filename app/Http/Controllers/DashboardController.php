<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Invoice;

class DashboardController extends Controller
{
    public function index()
    {
        $invoiceCounts = Invoice::query()
            ->selectRaw('etat, count(*) as total')
            ->groupBy('etat')
            ->pluck('total', 'etat');

        $totalPayee = Invoice::where('etat', 'Payée')
            ->sum('montant_ttc');

        $totalEnCours = Invoice::where('etat', 'En Cours')
            ->sum('montant_ttc');

        $recentCourriers = Courrier::with('user')
            ->latest()
            ->take(5)
            ->get();

        $recentInvoices = Invoice::with('supplier')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'invoiceCounts',
            'totalEnCours',
            'totalPayee',
            'recentCourriers',
            'recentInvoices'
        ));
    }
}
