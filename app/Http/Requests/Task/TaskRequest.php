<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
        'name' => "$required|string|max:150",
        'description' => 'sometimes|nullable|string',
        'assigned_to' => "$required|exists:users,id",
        'start_date' => "$required|date",
        'due_date' => "$required|date|after_or_equal:start_date",
        'finished_at' => 'sometimes|nullable|date',
        'project_status_id' => "$required|exists:project_statuses,id",
    ];
    }
}
