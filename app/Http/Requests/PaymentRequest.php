<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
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
            'amount' => [
                'required',
                'numeric',
                'min:1',
                'regex:/^\d+(\.\d{1,2})?$/',
                'max:999.99'
            ],
            
            'discount' => [
                'required',
                'numeric',
                'min:0',
                'regex:/^\d+(\.\d{1,2})?$/',
                'lte:amount'
            ],
            'tax' => [
                'required',
                'numeric',
                'min:1',
                'regex:/^\d+(\.\d{1,2})?$/',
                'max:99.99'
            ]
        ];
    }

    public function messages()
    {
        return [
            'amount.required' => 'The amount field is required.',
            'amount.numeric' => 'The amount must be a valid number.',
            'amount.min' => 'The amount must be at least 1.',
            'amount.regex' => 'The amount must be a valid monetary value with up to two decimal places.',
            'amount.max' => 'The amount may not be greater than 999.99.',

            'discount.required' => 'The discount field is required.',
            'discount.numeric' => 'The discount must be a valid number.',
            'discount.min' => 'The discount must be at least 0.',
            'discount.regex' => 'The discount must be a valid monetary value with up to two decimal places.',
            'discount.lte' => 'The discount may not be greater than the amount.',

            'tax.required' => 'The tax field is required.',
            'tax.numeric' => 'The tax must be a valid number.',
            'tax.min' => 'The tax must be at least 1.',
            'tax.regex' => 'The tax must be a valid monetary value with up to two decimal places.',
            'tax.max' => 'The tax may not be greater than 99.99.',  


        ];
    }
}
