<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuoteRequest extends FormRequest
{
    /**
     * Tout le monde peut faire un devis (même les non-inscrits).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Les règles de validation strictes.
     */
    public function rules(): array
    {
        return [
            'project_type' => ['required', 'string', 'in:showcase,ecommerce,webapp'],
            'design_level' => ['required', 'string', 'in:template,custom,premium'],
            'features' => ['array'], // Peut être vide
            'features.*' => ['string'], // Chaque feature doit être une string
            
            // Validation de l'objet contact imbriqué
            'contact.name' => ['required', 'string', 'min:2', 'max:255'],
            'contact.email' => ['required', 'email', 'max:255'],
            'contact.company' => ['nullable', 'string', 'max:255'],
            'contact.phone' => ['nullable', 'string', 'max:20'],
            'contact.message' => ['nullable', 'string', 'max:1000'],
            
            // Sécurité : On valide que le total envoyé correspond à un format numérique
            // Idéalement, on recalcule le prix coté serveur pour éviter la fraude,
            // mais pour ce simulateur, on valide le format.
            'estimated_total' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'contact.email.required' => 'Votre adresse email est nécessaire pour recevoir le devis.',
            'project_type.required' => 'Veuillez sélectionner un type de projet.',
        ];
    }
}