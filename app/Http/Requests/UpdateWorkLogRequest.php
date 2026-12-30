<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWorkLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isOperator();
    }

    public function rules(): array
    {
        return [
            'equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'operator_id' => ['required', 'integer', 'exists:operators,id'],
            'customer_project' => ['required', 'string', 'max:255'],
            'work_date' => ['required', 'date', 'before_or_equal:today'],
            'work_hours' => ['required', 'integer', 'min:1', 'max:24'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['customer_project' => mb_strtoupper(trim((string) $this->input('customer_project')))]);
    }
}
