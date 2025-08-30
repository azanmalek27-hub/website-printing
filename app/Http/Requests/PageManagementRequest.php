<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PageManagementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-pages');
    }

    public function rules(): array
    {
        return [
            'route_name' => ['required', 'string', 'max:255'],
            'page_title' => ['required', 'string', 'max:255'],
            'page_url' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:active,blocked,maintenance,construction,archived'],
            'message' => ['nullable', 'string', 'max:1000'],
            'allowed_ips' => ['nullable', 'array'],
            'allowed_ips.*' => ['ip'],
            'allowed_roles' => ['nullable', 'array'],
            'allowed_roles.*' => ['string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'route_name.required' => 'Route name is required.',
            'page_title.required' => 'Page title is required.',
            'page_url.required' => 'Page URL is required.',
            'status.required' => 'Status is required.',
            'status.in' => 'Invalid status. Must be one of: active, blocked, maintenance, construction, archived.',
            'message.max' => 'Message cannot exceed 1000 characters.',
            'allowed_ips.array' => 'Allowed IPs must be an array.',
            'allowed_ips.*.ip' => 'Each allowed IP must be a valid IP address.',
            'allowed_roles.array' => 'Allowed roles must be an array.',
            'notes.max' => 'Notes cannot exceed 1000 characters.',
        ];
    }
}