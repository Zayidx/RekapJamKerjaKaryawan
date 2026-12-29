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
            'customer_project_id' => ['required', 'integer', 'exists:customer_projects,id'],
            'work_date' => ['required', 'date', 'before_or_equal:today'],
            'work_hours' => ['required', 'integer', 'min:1', 'max:24'],
        ];
    }
}
