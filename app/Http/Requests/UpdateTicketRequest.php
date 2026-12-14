<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user
            && $user->can('update', $this->route('ticket'))
            && (! $this->exists('assigned_agent_id') || $user->hasRole('admin'));
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', Rule::in(array_keys(Ticket::STATUSES))],
            'priority' => ['sometimes', Rule::in(array_keys(Ticket::PRIORITIES))],
            'assigned_agent_id' => ['sometimes', 'nullable', 'integer', Rule::exists('users', 'id')->where('role', 'agent')->where('is_active', true)],
            'category_id' => ['sometimes', 'integer', Rule::exists('categories', 'id')->where('is_active', true)],
            'title' => ['sometimes', 'required', 'string', 'min:20', 'max:160'],
            'description' => ['sometimes', 'required', 'string', 'max:10000'],
            'due_at' => ['sometimes', 'nullable', 'date'],
        ];
    }
}
