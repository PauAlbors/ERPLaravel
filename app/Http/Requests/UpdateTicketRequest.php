<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titol' => 'required|string|max:255',
            'descripcio' => 'nullable|string',
            'estat' => 'required|in:NOU,ASSIGNAT,EN_PROGRES,EN_REVISIO,TANCAT',
        ];
    }
}
