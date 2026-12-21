<?php

namespace App\Http\Requests;

use App\Models\Room;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class ReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'room_id' => ['required', 'exists:rooms,id'],
            'guest_id' => ['required', 'exists:guests,id'],
            'check_in' => ['required', 'date'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests_count' => ['required', 'integer', 'min:1', function (string $attribute, mixed $value, Closure $fail) {
                $room = Room::find($this->input('room_id'));

                if ($room && $value > $room->capacity) {
                    $fail('Soba sprejme največ ' . $room->capacity . ' oseb.');
                }
            }],
            'is_confirmed' => ['required', 'boolean'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Polje :attribute je obvezno.',
            'exists' => 'Izbrana :attribute ne obstaja.',
            'date' => 'Polje :attribute ni veljaven datum.',
            'check_out.after' => 'Datum odhoda mora biti po datumu prihoda.',
            'integer' => 'Polje :attribute mora biti celo število.',
            'min' => 'Polje :attribute mora biti najmanj :min.',
            'max' => 'Polje :attribute ima lahko največ :max znakov.',
        ];
    }

    public function attributes(): array
    {
        return [
            'room_id' => 'soba',
            'guest_id' => 'gost',
            'check_in' => 'prihod',
            'check_out' => 'odhod',
            'guests_count' => 'število oseb',
            'note' => 'opomba',
        ];
    }
}
