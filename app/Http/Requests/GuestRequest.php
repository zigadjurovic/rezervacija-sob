<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('guests', 'email')->ignore($this->route('guest'))],
            'phone' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Polje :attribute je obvezno.',
            'email' => 'Polje :attribute mora biti veljaven e-naslov.',
            'email.unique' => 'Gost s tem e-naslovom že obstaja.',
            'max' => 'Polje :attribute ima lahko največ :max znakov.',
        ];
    }

    public function attributes(): array
    {
        return [
            'first_name' => 'ime',
            'last_name' => 'priimek',
            'email' => 'e-naslov',
            'phone' => 'telefon',
            'country' => 'država',
        ];
    }
}
