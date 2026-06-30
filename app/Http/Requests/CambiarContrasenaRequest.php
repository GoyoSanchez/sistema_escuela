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
        // Reglas para la nueva contraseña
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

        // Reglas generales (incluye validación de cédula)
        return [
            'cedula'        => 'required|numeric|digits_between:7,8|exists:usuarios,cedula',
            'newPassword'   => $passwordRules,
            'newPassword_confirmation' => 'required',
        ];
    }
    
    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // Mensajes para la cédula
            'cedula.required'         => 'La cédula es obligatoria.',
            'cedula.numeric'          => 'La cédula debe ser numérica.',
            'cedula.digits_between'   => 'La cédula debe tener 7 u 8 dígitos numéricos.',
            'cedula.exists'           => 'No existe un usuario con esa cédula.',

            // Mensajes para la nueva contraseña
            'newPassword.required'    => 'La nueva contraseña es requerida.',
            'newPassword.confirmed'   => 'La nueva contraseña y su confirmación no coinciden.',
            'newPassword.string'      => 'La nueva contraseña debe ser una cadena de texto.',
            'newPassword.min'         => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'newPassword.max'         => 'La nueva contraseña no puede tener más de 64 caracteres.',
            'newPassword_confirmation.required' => 'La confirmación de la nueva contraseña es obligatoria.',

            // Mensajes específicos para cada requisito de la contraseña
            'newPassword.regex:/[a-z]/' => 'La nueva contraseña debe contener al menos una letra minúscula.',
            'newPassword.regex:/[A-Z]/' => 'La nueva contraseña debe contener al menos una letra mayúscula.',
            'newPassword.regex:/[0-9]/' => 'La nueva contraseña debe contener al menos un número.',
            'newPassword.regex:/[^a-zA-Z0-9]/' => 'La nueva contraseña debe contener al menos un carácter especial.',
        ];
    }
}