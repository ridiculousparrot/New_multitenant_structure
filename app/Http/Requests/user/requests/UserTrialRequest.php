<?php

namespace App\Http\Requests\user\requests;

use Illuminate\Foundation\Http\FormRequest;

class UserTrialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'cnpj' => 'required|string|min:14|max:24',
            'is_admin' => 'boolean',
        ];
    }
}
