<?php

namespace App\Http\Controllers;

use App\Actions\Empleado\DeleteEmpleadoAction;
use App\Actions\Empleado\UpsertEmpleadoAction;
use App\Http\Requests\Empleado\StoreEmpleadoRequest;
use App\Http\Requests\Empleado\UpdateEmpleadoRequest;
use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\Nivel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EmpleadoController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->toString();
        $cargoId = $request->integer('idcargo') ?: null;

        $allowedPerPage = [5, 10, 25];
        $perPage = $request->integer('per_page', 10);
        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $empleados = Empleado::query()
            ->with([
                'cargo:idcargo,nombre_cargo',
                'nivel:idnivel,salario',
            ])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('nombre', 'ilike', "%{$search}%")
                        ->orWhere('primer_apellido', 'ilike', "%{$search}%")
                        ->orWhere('segundo_apellido', 'ilike', "%{$search}%")
                        ->orWhere('email', 'ilike', "%{$search}%");
                });
            })
            ->when(
                $cargoId !== null,
                fn (Builder $query): Builder => $query->where('idcargo', $cargoId)
            )
            ->orderByDesc('idempleado')
            ->paginate($perPage)
            ->withQueryString();

            return Inertia::render('Empleados/Index', [
                'empleados' => $empleados,
                'cargos' => Cargo::query()
                    ->orderBy('nombre_cargo')
                    ->get(['idcargo', 'nombre_cargo']),
                'niveles' => Nivel::query()
                    ->orderBy('salario')
                    ->get(['idnivel', 'salario']),
                'filters' => [
                    'search' => $search,
                    'idcargo' => $cargoId,
                    'per_page' => $perPage,
                ],
            ]);
    }

    public function store(
        StoreEmpleadoRequest $request,
        UpsertEmpleadoAction $upsertEmpleadoAction
    ): RedirectResponse {
        $upsertEmpleadoAction->execute(
            $request->validated(),
            $request->file('foto')
        );

        return to_route('empleados.index')
            ->with('success', 'Empleado registrado correctamente.');
    }

    public function update(
        UpdateEmpleadoRequest $request,
        Empleado $empleado,
        UpsertEmpleadoAction $upsertEmpleadoAction
    ): RedirectResponse {
        $upsertEmpleadoAction->execute(
            $request->validated(),
            $request->file('foto'),
            $empleado
        );

        return to_route('empleados.index')
            ->with('success', 'Empleado actualizado correctamente.');
    }

    public function destroy(
        Empleado $empleado,
        DeleteEmpleadoAction $deleteEmpleadoAction
    ): RedirectResponse {
        $deleteEmpleadoAction->execute($empleado);

        return to_route('empleados.index')
            ->with('success', 'Empleado eliminado correctamente.');
    }
}
