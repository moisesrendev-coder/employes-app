<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $activosCount = Empleado::query()->count();
        $bajasCount = Empleado::onlyTrashed()->count();

        $ultimosEmpleados = Empleado::query()
            ->with([
                'cargo:idcargo,nombre_cargo',
                'nivel:idnivel,salario',
            ])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get([
                'idempleado',
                'nombre',
                'primer_apellido',
                'segundo_apellido',
                'email',
                'idcargo',
                'idnivel',
                'fecha_contraracion',
                'foto',
            ]);

        return Inertia::render('Dashboard', [
            'stats' => [
                'activos' => $activosCount,
                'bajas' => $bajasCount,
            ],
            'ultimosEmpleados' => $ultimosEmpleados,
        ]);
    }
}
