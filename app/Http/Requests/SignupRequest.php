<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SignupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array{

        return [
            "name.required" => "El nombre es requerido",
            "email.required" => "El email es requerido",
            "email.email" => "El email no es valido",
            "email.unique" => "El email ya existe",
            "password.required" => "El password es requerido",
            "password.confirmed" => "El password no coincide",
            "password.min" => "El password debe tener al menos 8 caracteres",
            "password.regex" => "El password debe tener al menos 8 caracteres, una mayuscula, una minuscula y un numero",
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
            "name" => ["required", "string"],    
            "email" => ["required", "email", "unique:users,email"],
            "password" => ["required", "confirmed", "min:8", "regex:/(?=.*[A-Z])(?=.*[a-z])(?=.*\d)/"]
             // cambio por IA: se agregó delimitador final '/' al regex
            //
        ];
    }
}
