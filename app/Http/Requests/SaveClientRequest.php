<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveClientRequest extends FormRequest
{
    public function rules(): array
    {
        $dni = Rule::unique('clients', 'dni');
        $email = Rule::unique('clients', 'email');

        if ($client = $this->route('client')) {
            $dni->ignore($client);
            $email->ignore($client);
        }

        return [
            'name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', $email],
            'phone' => ['nullable', 'string', 'max:50'],
            'dni' => ['required', 'string', 'max:20', $dni],
            'password' => [Rule::excludeIf($client !== null), 'nullable', 'string', 'min:8', 'max:72', 'confirmed'],
        ];
    }
}
