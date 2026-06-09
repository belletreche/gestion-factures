<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $invoiceId = $this->route('invoice');

        return [
            'n_enreg' => ['required', 'string', 'max:50', Rule::unique('invoices', 'n_enreg')->ignore($invoiceId)],
            'num_facture' => ['nullable', 'string', 'max:100'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'structure_receptrice' => ['required', 'string', 'max:255'],
            'etat' => ['required', 'string', Rule::in(['En Cours', 'Validée', 'Payée', 'Rejetée'])],
            'conformite_interne' => ['sometimes', 'boolean'],
            'montant_ht' => ['required', 'numeric', 'min:0'],
            'tva_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'taxe' => ['required', 'numeric', 'min:0'],
            'penalite_ttc' => ['required', 'numeric', 'min:0'],
            'date_facture' => ['nullable', 'date'],
            'date_reception' => ['nullable', 'date'],
            'date_trans_stru' => ['nullable', 'date'],
            'date_recep_dfccg' => ['nullable', 'date'],
            'date_comptabilisation' => ['nullable', 'date'],
            'date_trans_finance' => ['nullable', 'date'],
            'n_ov' => ['nullable', 'string', 'max:100'],
            'date_ov' => ['nullable', 'date'],
            'date_depot_ov_banque' => ['nullable', 'date'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'n_enreg.required' => 'Le numéro d\'enregistrement est obligatoire.',
            'n_enreg.unique' => 'Ce numéro d\'enregistrement existe déjà.',
            'supplier_id.required' => 'Le fournisseur est obligatoire.',
            'supplier_id.exists' => 'Le fournisseur sélectionné n\'existe pas.',
            'montant_ht.required' => 'Le montant HT est obligatoire.',
            'montant_ht.numeric' => 'Le montant HT doit être un nombre valide.',
            'montant_ht.min' => 'Le montant HT ne peut pas être négatif.',
            'tva_percentage.required' => 'Le pourcentage de TVA est obligatoire.',
            'tva_percentage.max' => 'Le pourcentage de TVA ne peut pas dépasser 100%.',
            'etat.in' => 'L\'état sélectionné n\'est pas valide.',
            'file.mimes' => 'Le fichier doit être au format PDF.',
            'file.max' => 'Le fichier ne doit pas dépasser 10 Mo.',
        ];
    }
}
