<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PageActionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-pages');
    }

    public function rules(): array
    {
        return [
            'actions' => ['required', 'array', 'min:1'],
            'actions.*.page_id' => ['required', 'integer', 'exists:page_status,id'],
            'actions.*.action' => ['required', 'string', 'in:activate,block,maintenance,construction,deactivate,archive'],
            'actions.*.notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'actions.required' => 'At least one action is required.',
            'actions.array' => 'Actions must be an array.',
            'actions.min' => 'At least one action is required.',
            'actions.*.page_id.required' => 'Page ID is required for each action.',
            'actions.*.page_id.exists' => 'Invalid page ID provided.',
            'actions.*.action.required' => 'Action is required.',
            'actions.*.action.in' => 'Invalid action type. Must be one of: activate, block, maintenance, construction, deactivate, archive.',
            'actions.*.notes.max' => 'Notes cannot exceed 1000 characters.',
        ];
    }
}