<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'projecte_id' => 'required|exists:projectes,id',
            'ticket_pare_id' => [
                'nullable',
                'integer',
                'exists:tickets,id',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value === null || $value === '') {
                        return;
                    }

                    $ticketPare = Ticket::query()->find($value);

                    if (!$ticketPare) {
                        return;
                    }

                    if ((int) $ticketPare->projecte_id !== (int) $this->input('projecte_id')) {
                        $fail('El ticket pare ha de pertanyer al mateix projecte.');
                    }
                },
            ],
            'titol' => 'required|string|max:255',
            'descripcio' => 'nullable|string',
            'estat' => 'required|in:NOU,ASSIGNAT,EN_PROGRES,EN_REVISIO,TANCAT',
        ];
    }
}
