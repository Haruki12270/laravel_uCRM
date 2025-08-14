<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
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
            'name'  => ['required','string','max:255'],
            'memo'  => ['nullable','string','max:1000'],
            'price' => ['required','numeric','min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'  => '商品名',
            'memo'  => 'メモ',
            'price' => '商品価格',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => ':attributeは必須です。',
            'price.required' => ':attributeは必須です。',
            'price.numeric'  => ':attributeは数値で入力してください。',
            'price.min'      => ':attributeは0以上で入力してください。',
        ];
    }

}
