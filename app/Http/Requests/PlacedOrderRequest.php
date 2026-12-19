<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PlacedOrderRequest extends FormRequest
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
            'user_id' => 'required | integer | min:1',
            'reservation_id' => 'required | integer | min:1',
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
            'userId.required' => 'آیدی کاربر لازم است',
            'userId.integer' => 'آیدی کاربر باید عددی باشد',
            'userId.min' => 'آیدی کاربر باید حداقل 1 باشد',
            'reservation_id.required' => 'آیدی رزرو لازم است',
            'reservation_id.min' => 'ایدی حداقل باید 1 باشد',
            'reservation_id.integer' => 'ایدی رزرو باید عددی باشد'
        ];
    }
}
