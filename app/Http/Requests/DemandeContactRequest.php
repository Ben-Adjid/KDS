<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

// Formulaire court de contact (cahier §4.3). Mêmes principes que la commande : anti-spam, accord.
class DemandeContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $telephone = $this->input('telephone');

        if (is_string($telephone)) {
            $this->merge(['telephone' => preg_replace('/[\s.\-()]/', '', $telephone)]);
        }
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'min:2', 'max:80', 'regex:/^[\p{L} \-]+$/u'],
            'email' => ['nullable', 'string', 'email:rfc', 'max:255'],
            'telephone' => ['nullable', 'string', 'regex:/^\+[1-9][0-9]{7,14}$/'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
            'accord' => ['accepted'],
            'site_web' => ['nullable', 'size:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Indiquez votre nom et prénom',
            'nom.min' => 'Indiquez votre nom et prénom',
            'nom.max' => 'Indiquez votre nom et prénom',
            'nom.regex' => 'Indiquez votre nom et prénom',
            'email.email' => 'Vérifiez l\'adresse e-mail',
            'email.max' => 'Vérifiez l\'adresse e-mail',
            'telephone.regex' => 'Vérifiez le numéro, avec l\'indicatif du pays',
            'message.required' => 'Écrivez votre message',
            'message.min' => 'Écrivez votre message',
            'message.max' => 'Votre message est trop long (1 000 caractères maximum)',
            'accord.accepted' => 'Cochez la case pour envoyer votre message',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($this->filled('site_web')) {
            throw new HttpResponseException(redirect()->route('contact'));
        }

        parent::failedValidation($validator);
    }
}
