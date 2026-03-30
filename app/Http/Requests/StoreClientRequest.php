<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'cif' => 'required|string|max:50|unique:clients,cif',
            'email_contacte' => 'required|email|max:255',
            'telefon' => 'nullable|string|max:50',
            'direccio' => 'nullable|string|max:255',
            'actiu' => 'nullable|boolean',
        ];
    }
}

