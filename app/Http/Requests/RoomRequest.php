<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'number' => ['required', 'string', 'max:10', Rule::unique('rooms', 'number')->ignore($this->route('room'))],
            'name' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'between:1,10'],
            'price_per_night' => ['required', 'numeric', 'min:0', 'max:9999'],
            'has_balcony' => ['required', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Polje :attribute je obvezno.',
            'number.unique' => 'Soba s to številko že obstaja.',
            'integer' => 'Polje :attribute mora biti celo število.',
            'numeric' => 'Polje :attribute mora biti število.',
            'between' => 'Polje :attribute mora biti med :min in :max.',
            'min' => 'Polje :attribute mora biti najmanj :min.',
            'max' => 'Polje :attribute je predolgo ali preveliko (največ :max).',
        ];
    }

    public function attributes(): array
    {
        return [
            'number' => 'številka sobe',
            'name' => 'ime',
            'capacity' => 'kapaciteta',
            'price_per_night' => 'cena na noč',
            'has_balcony' => 'balkon',
            'description' => 'opis',
        ];
    }
}
