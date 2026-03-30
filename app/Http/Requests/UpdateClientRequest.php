<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $client = $this->route('client');

        return [
            'nom' => 'required|string|max:255',
            'cif' => [
                'required',
                'string',
                'max:50',
                Rule::unique('clients', 'cif')->ignore($client?->id),
            ],
            'email_contacte' => 'required|email|max:255',
            'telefon' => 'nullable|string|max:50',
            'direccio' => 'nullable|string|max:255',
            'actiu' => 'required|boolean',
        ];
    }
}

