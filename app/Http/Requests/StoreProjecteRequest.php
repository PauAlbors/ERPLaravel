<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjecteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required|exists:clients,id,actiu,1',
            'gestor_id' => 'required|exists:users,id',
            'nom' => 'required|string|max:255',
            'descripcio' => 'nullable|string',
            'estat' => 'required|in:PLANIFICACIO,EN_CURS,PAUSAT,FINALIZAT,CANCELAT',
            'data_inici' => 'nullable|date',
            'data_fi_prevista' => 'nullable|date|after_or_equal:data_inici',
            'pressupost_hores_estimades' => 'required|integer|gt:0',
        ];
    }
}
