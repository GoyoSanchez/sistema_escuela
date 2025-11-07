<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CambiarContrasenaRequest extends FormRequest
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
        // 1. Reglas base para la nueva contraseña (siempre las mismas)
        // Uso de Password::defaults() es más limpio, pero mantendremos tu array original
        $passwordRules = [
            'required',
            'confirmed',
            'string',
            'min:8',
            'max:64',
            'regex:/[a-z]/', 
            'regex:/[A-Z]/', 
            'regex:/[0-9]/', 
            'regex:/[^a-zA-Z0-9]/' 
        ];

        // 2. Definición de reglas por defecto (newPassword siempre se requiere)
        $rules = [
            'newPassword' => $passwordRules,
            // 'newPassword_confirmation' solo necesita ser requerido si 'newPassword' lo es, 
            // pero la regla 'confirmed' ya lo valida implícitamente, así que la dejamos simple:
            'newPassword_confirmation' => 'required', 
        ];
        
        return $rules;
    }
    
    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [

            'newPassword.required' => 'La nueva contraseña es requerida.',
            'newPassword.confirmed' => 'La nueva contraseña y su confirmación no coinciden.',
            'newPassword.string' => 'La nueva contraseña debe ser una cadena de texto.',
            'newPassword.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'newPassword.max' => 'La nueva contraseña no puede tener más de 64 caracteres.',
            'newPassword_confirmation.required' => 'La confirmación de la nueva contraseña es obligatoria.',

            // MENSAJES ESPECÍFICOS PARA CADA REGEX
            'newPassword.regex:/[a-z]/' => 'La nueva contraseña debe contener al menos una letra minúscula.',
            'newPassword.regex:/[A-Z]/' => 'La nueva contraseña debe contener al menos una letra mayúscula.',
            'newPassword.regex:/[0-9]/' => 'La nueva contraseña debe contener al menos un número.',
            'newPassword.regex:/[^a-zA-Z0-9]/' => 'La nueva contraseña debe contener al menos un carácter especial.',

            // Este es el mensaje general, pero los específicos tienen prioridad
            'newPassword.regex' => 'La nueva contraseña debe contener una mayúscula, una minúscula, un número y un carácter especial.'
        ];
    }
}
