<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatchUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? $this->route('user');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'lastname' => ['sometimes', 'required', 'string', 'max:255'],
            'username' => [
                'sometimes', 'required', 'string', 'max:255',
                Rule::unique('users', 'username')->ignore($userId),
            ],
            'email' => [
                'sometimes', 'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'hiring_date' => ['sometimes', 'nullable', 'date'],
            'dui' => [
                'sometimes', 'required', 'string', 'regex:/^\d{8}-\d$/',
                Rule::unique('users', 'dui')->ignore($userId),
            ],
            'phone_number' => ['sometimes', 'nullable', 'string', 'regex:/^[0-9+\-\s()]+$/', 'max:20'],
            'birth_date' => ['sometimes', 'required', 'date', 'before:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'dui.regex' => 'El DUI debe tener el formato 00000000-0.',
            'birth_date.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ];
    }
}
