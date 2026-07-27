<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SighInRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function attributes()
    {
        return[
            'password' => 'Contraseña'
        ];
    }

    public function messages(): array {

        return [

            'email.exists' => 'No existe una cuenta con ese correo electrónico'
        ];
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //  se solicita el email y password
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required']
        ];
    }
}
