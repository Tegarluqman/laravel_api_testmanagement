<?php
class StoreProjectRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'start_date' => 'required|date',
            'due_date' => 'required|after_or_equal:start_date',
            'project_status_id' => 'required|exists:project_statuses,id'
        ];
    }
}
