<?php

namespace App\Http\Requests;

use App\Models\Service;
use App\Support\Pays;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

// Règles du formulaire de commande (cahier §7.1). Messages exacts du cahier.
class DemandeCommandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Numéro saisi avec espaces, tirets ou points : on garde les chiffres et le « + » initial.
        $telephone = $this->input('telephone');

        if (is_string($telephone)) {
            $telephone = preg_replace('/[\s.\-()]/', '', $telephone);

            if (str_starts_with($telephone, '00')) {
                $telephone = '+'.substr($telephone, 2);
            }

            $this->merge(['telephone' => $telephone]);
        }
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'min:2', 'max:80', 'regex:/^[\p{L} \-]+$/u'],
            'telephone' => ['required', 'string', 'regex:/^\+[1-9][0-9]{7,14}$/'],
            'pays' => ['required', Rule::in(array_keys(Pays::liste()))],
            'service_id' => [
                'required',
                Rule::exists(Service::class, 'id')->where('actif', true)->whereNull('deleted_at'),
            ],
            'format' => ['required', Rule::in(['pdf', 'docx', 'pdf_docx'])],
            'description' => ['required', 'string', 'min:20', 'max:1000'],
            'email' => ['nullable', 'string', 'email:rfc', 'max:255'],
            'accord' => ['accepted'],
            'jeton' => ['nullable', 'uuid'],
            // Champ anti-spam : invisible, doit rester vide (cahier §7.1).
            'site_web' => ['nullable', 'size:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Indiquez votre nom et prénom',
            'nom.min' => 'Indiquez votre nom et prénom',
            'nom.max' => 'Indiquez votre nom et prénom',
            'nom.string' => 'Indiquez votre nom et prénom',
            'nom.regex' => 'Indiquez votre nom et prénom',
            'telephone.required' => 'Vérifiez le numéro, avec l\'indicatif du pays',
            'telephone.regex' => 'Vérifiez le numéro, avec l\'indicatif du pays',
            'telephone.string' => 'Vérifiez le numéro, avec l\'indicatif du pays',
            'pays.required' => 'Choisissez votre pays',
            'pays.in' => 'Choisissez votre pays',
            'service_id.required' => 'Choisissez un service',
            'service_id.exists' => 'Choisissez un service',
            'format.required' => 'Choisissez un format',
            'format.in' => 'Choisissez un format',
            'description.required' => 'Décrivez votre besoin en quelques lignes',
            'description.string' => 'Décrivez votre besoin en quelques lignes',
            'description.min' => 'Décrivez votre besoin en quelques lignes',
            'description.max' => 'Décrivez votre besoin en quelques lignes',
            'email.email' => 'Vérifiez l\'adresse e-mail',
            'email.max' => 'Vérifiez l\'adresse e-mail',
            'accord.accepted' => 'Cochez la case pour envoyer votre demande',
        ];
    }

    /**
     * Un champ anti-spam rempli : la demande est rejetée sans message et rien n'est enregistré.
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator): void
    {
        if ($this->filled('site_web')) {
            throw new HttpResponseException(redirect()->route('commander'));
        }

        parent::failedValidation($validator);
    }
}
