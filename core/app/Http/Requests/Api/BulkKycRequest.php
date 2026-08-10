<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class BulkKycRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('api')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'action' => 'required|in:delete,update_status,export',
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|exists:guests,id',
            'status' => 'required_if:action,update_status|in:complete,incomplete',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'action.required' => 'Bulk action is required',
            'action.in' => 'Invalid bulk action. Allowed actions: delete, update_status, export',
            'ids.required' => 'At least one ID is required',
            'ids.array' => 'IDs must be provided as an array',
            'ids.min' => 'At least one ID is required',
            'ids.*.required' => 'Each ID is required',
            'ids.*.integer' => 'Each ID must be a valid integer',
            'ids.*.exists' => 'One or more guest IDs do not exist',
            'status.required_if' => 'Status is required when action is update_status',
            'status.in' => 'Invalid status. Allowed statuses: complete, incomplete',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'ids' => 'guest IDs',
            'ids.*' => 'guest ID',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param Validator $validator
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}