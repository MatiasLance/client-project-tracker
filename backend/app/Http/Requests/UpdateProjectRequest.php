<?php

namespace App\Http\Requests;

use App\Enums\ProjectPriority;
use App\Enums\ProjectStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_name' => ['required', 'string', 'max:255'],
            'project_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string', Rule::in(ProjectStatus::values())],
            'priority' => ['required', 'string', Rule::in(ProjectPriority::values())],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $startDate = $this->input('start_date');
            $dueDate = $this->input('due_date');

            if ($startDate && $dueDate && $dueDate < $startDate) {
                $validator->errors()->add('due_date', 'Due Date cannot be earlier than Start Date.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'client_name.required' => 'Client Name is required.',
            'project_name.required' => 'Project Name is required.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be one of: '.implode(', ', ProjectStatus::values()).'.',
            'priority.required' => 'Priority is required.',
            'priority.in' => 'Priority must be one of: '.implode(', ', ProjectPriority::values()).'.',
        ];
    }
}
