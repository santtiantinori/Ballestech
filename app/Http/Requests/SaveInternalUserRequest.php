<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveInternalUserRequest extends FormRequest
{
    public function rules(): array
    {
        $user = $this->route('user');
        $email = Rule::unique('users', 'email');

        if ($user) {
            $email->ignore($user);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $email],
            'role' => ['required', Rule::in(['admin', 'empleado'])],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
