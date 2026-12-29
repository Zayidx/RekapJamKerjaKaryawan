<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $record = $this->route('customerProject');

        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'project_name' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'customer_name_project' => [
                Rule::unique('customer_projects', 'customer_name')
                    ->ignore($record)
                    ->where(fn ($query) => $query->where('project_name', $this->input('project_name'))),
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['customer_name_project' => $this->input('customer_name')]);
    }
}
