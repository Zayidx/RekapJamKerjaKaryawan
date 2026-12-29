<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOperatorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $operator = $this->route('operator');
        $userId = $operator?->user_id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50', Rule::unique('operators', 'nip')->ignore($operator)],
            'contact' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'account_email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'account_password' => ['nullable', 'string', 'min:8'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $operator = $this->route('operator');
            if ($this->filled('account_email') && ! $operator?->user_id && ! $this->filled('account_password')) {
                $validator->errors()->add('account_password', 'Password wajib diisi saat membuat akun login baru.');
            }
        });
    }
}
