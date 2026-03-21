<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateKycRequest extends FormRequest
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
        $guestId = $this->route('id');

        return [
            'name' => 'sometimes|required|string|max:255',
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('guests', 'email')->ignore($guestId)
            ],
            'mobile' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('guests', 'mobile')->ignore($guestId)
            ],
            'address' => 'sometimes|nullable|string|max:500',
            'id_proof_type' => 'sometimes|required|in:passport,driving_license,national_id,voter_id,other',
            'id_proof_number' => 'sometimes|required|string|max:50',
            'id_proof_front_image' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max
            'id_proof_back_image' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max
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
            'name.required' => 'Guest name is required',
            'email.required' => 'Email address is required',
            'email.email' => 'Please provide a valid email address',
            'email.unique' => 'This email address is already registered',
            'mobile.required' => 'Mobile number is required',
            'mobile.unique' => 'This mobile number is already registered',
            'id_proof_type.required' => 'ID proof type is required',
            'id_proof_type.in' => 'Invalid ID proof type. Allowed types: passport, driving_license, national_id, voter_id, other',
            'id_proof_number.required' => 'ID proof number is required',
            'id_proof_front_image.image' => 'Front image must be a valid image file',
            'id_proof_front_image.mimes' => 'Front image must be in JPEG, PNG, JPG, or GIF format',
            'id_proof_front_image.max' => 'Front image size must not exceed 5MB',
            'id_proof_back_image.image' => 'Back image must be a valid image file',
            'id_proof_back_image.mimes' => 'Back image must be in JPEG, PNG, JPG, or GIF format',
            'id_proof_back_image.max' => 'Back image size must not exceed 5MB',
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
            'id_proof_type' => 'ID proof type',
            'id_proof_number' => 'ID proof number',
            'id_proof_front_image' => 'front image',
            'id_proof_back_image' => 'back image',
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