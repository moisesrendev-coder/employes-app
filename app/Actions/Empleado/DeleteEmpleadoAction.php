<?php

namespace App\Actions\Empleado;

use App\Models\Empleado;

class DeleteEmpleadoAction
{
    public function execute(Empleado $empleado): void
    {
        $empleado->delete();
    }
}
