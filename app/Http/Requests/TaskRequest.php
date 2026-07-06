<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'priority' => 'required|in:Low,Medium,High',
            'status' => 'required|in:Pending,Completed',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The task title is required.',
            'due_date.required' => 'Please provide a due date.',
            'priority.required' => 'Please select a priority level.',
            'status.required' => 'Please select a status.',
        ];
    }
}
