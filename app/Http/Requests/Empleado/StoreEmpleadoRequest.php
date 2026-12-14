<?php

namespace App\Http\Requests\Empleado;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmpleadoRequest extends FormRequest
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
            'nombre' => ['required', 'string', 'max:120'],
            'primer_apellido' => ['required', 'string', 'max:120'],
            'segundo_apellido' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'email',
                'max:180',
                Rule::unique('empleados', 'email')->whereNull('deleted_at'),
            ],
            'idcargo' => ['required', 'integer', Rule::exists('cargos', 'idcargo')],
            'idnivel' => ['required', 'integer', Rule::exists('niveles', 'idnivel')],
            'fecha_contraracion' => ['required', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'primer_apellido.required' => 'El primer apellido es obligatorio.',
            'segundo_apellido.required' => 'El segundo apellido es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'idcargo.required' => 'Debes seleccionar un cargo.',
            'idcargo.exists' => 'El cargo seleccionado no es válido.',
            'idnivel.required' => 'Debes seleccionar un nivel salarial.',
            'idnivel.exists' => 'El nivel seleccionado no es válido.',
            'fecha_contraracion.required' => 'La fecha de contratación es obligatoria.',
            'fecha_contraracion.date' => 'La fecha de contratación no tiene un formato válido.',
            'foto.image' => 'El archivo debe ser una imagen.',
            'foto.mimes' => 'La foto debe ser de tipo JPG, JPEG, PNG o WEBP.',
            'foto.max' => 'La foto no debe pesar más de 2 MB.',
        ];
    }
}
