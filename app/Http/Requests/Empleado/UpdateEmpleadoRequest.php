<?php

namespace App\Http\Requests\Empleado;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Http\Requests\Empleado\StoreEmpleadosRequest;

class UpdateEmpleadoRequest extends FormRequest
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
        $empleado = $this->route('empleado');
        $ignoreId = $empleado instanceof Empleado ? $empleado->getKey() : $empleado;

       return [
            'nombre' => ['required', 'string', 'max:120'],
            'primer_apellido' => ['required', 'string', 'max:120'],
            'segundo_apellido' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'email',
                'max:180',
                Rule::unique('empleados', 'email')
                    ->ignore($ignoreId, 'idempleado')
                    ->whereNull('deleted_at'),
            ],
            'idcargo' => ['required', 'integer', Rule::exists('cargos', 'idcargo')],
            'idnivel' => ['required', 'integer', Rule::exists('niveles', 'idnivel')],
            'fecha_contraracion' => ['required', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return (new StoreEmpleadoRequest())->messages();
    }
}
