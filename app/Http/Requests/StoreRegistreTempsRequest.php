<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;

class StoreRegistreTempsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data' => 'required|date|before_or_equal:today',
            'hores_treballades' => 'required|numeric|gt:0|max:100',
            'descripcio_treball' => 'required|string|max:255',
        ];
    }
}

