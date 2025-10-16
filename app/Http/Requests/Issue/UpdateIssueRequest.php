<?php

namespace App\Http\Requests\Issue;

use Illuminate\Foundation\Http\FormRequest;

class UpdateIssueRequest extends FormRequest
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
        return [
            'assignee_id' => 'nullable','exists:users,id',
            'title' => 'sometimes','string','max:255',
            'description' =>'nullable','string',
            'status' => 'nullable','in:open,in_progress,closed',
            'priority' => 'nullable','in:low,medium,high',
            'window_due' => 'nullable','array',
            'labels' => 'nullable','array',
            'labels.*' => 'exists:labels,id',
        ];
    }
}
