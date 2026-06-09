<?php

namespace App\Observers;

use App\Models\Invoice;

class InvoiceObserver
{
    private function calculate(Invoice $invoice): void
    {
        $montantHt = $invoice->montant_ht ?? 0;
        $tvaPercentage = $invoice->tva_percentage ?? 0;
        $taxe = $invoice->taxe ?? 0;

        $invoice->tva_value = ($montantHt * $tvaPercentage) / 100;
        $invoice->montant_ttc = $montantHt + $invoice->tva_value + $taxe;
    }

    public function creating(Invoice $invoice): void
    {
        $this->calculate($invoice);
    }

    public function updating(Invoice $invoice): void
    {
        $this->calculate($invoice);
    }
}
