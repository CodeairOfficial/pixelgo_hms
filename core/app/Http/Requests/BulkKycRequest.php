<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class BulkKycRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization should be handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'action' => 'required|string|in:delete,update_status,export',
            'ids' => 'required|array|min:1|max:100',
            'ids.*' => 'integer|exists:guests,id',
            'status' => 'required_if:action,update_status|string|in:complete,incomplete,pending',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'action.required' => 'The action field is required.',
            'action.in' => 'The action must be one of: delete, update_status, export.',
            'ids.required' => 'The ids field is required.',
            'ids.array' => 'The ids must be an array.',
            'ids.min' => 'At least one ID must be provided.',
            'ids.max' => 'Maximum 100 IDs can be processed at once.',
            'ids.*.integer' => 'Each ID must be an integer.',
            'ids.*.exists' => 'One or more guest IDs do not exist.',
            'status.required_if' => 'The status field is required when action is update_status.',
            'status.in' => 'The status must be one of: complete, incomplete, pending.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}