<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Policies will control fine-grained access
    }

    public function rules(): array
    {
        if ($this->isMethod('POST')) {
            return [
                'subject' => 'required|string|max:255',
                'description' => 'required|string',
                'category_id' => 'required|exists:categories,id',
                'priority' => 'required|in:Low,Medium,High,Critical',
                'due_date' => 'nullable|date|after_or_equal:today',
            ];
        }

        return [
            'subject' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'category_id' => 'sometimes|required|exists:categories,id',
            'priority' => 'sometimes|required|in:Low,Medium,High,Critical',
            'status' => 'sometimes|required|in:New,Open,In Progress,Waiting for Customer,Resolved,Closed',
            'assigned_agent_id' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
        ];
    }
}
