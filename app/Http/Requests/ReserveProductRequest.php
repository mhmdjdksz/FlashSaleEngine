<?php

namespace App\Http\Requests;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ReserveProductRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|integer|min:1',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => $validator->getMessageBag()->first(),
        ], 422));
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'آیدی کاربر لازم است',
            'user_id.integer' => 'آیدی کاربر باید عددی باشد',
            'user_id.min' => 'آیدی کاربر باید حداقل 1 باشد',
        ];
    }
}
