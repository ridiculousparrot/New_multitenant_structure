<?php

namespace App\Http\Requests\user\requests;

use Illuminate\Foundation\Http\FormRequest;

class NewCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'entercode' => 'required|numeric|digits:6'
        ];
    }
}
