<?php

namespace App\Actions\Empleado;

use App\Models\Empleado;
use App\Services\CloudinaryStorageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UpsertEmpleadoAction
{
     public function __construct(
        private readonly CloudinaryStorageService $cloudinaryStorage
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, ?UploadedFile $foto = null, ?Empleado $empleado = null): Empleado
    {
        return DB::transaction(function () use ($data, $foto, $empleado): Empleado {
            if ($foto instanceof UploadedFile) {
                if ($empleado?->foto) {
                    $this->cloudinaryStorage->deleteByUrl($empleado->foto);
                }

                $data['foto'] = $this->cloudinaryStorage->uploadImage($foto, 'empleados');
            } elseif ($empleado !== null) {
                unset($data['foto']);
            }

            if ($empleado === null) {
                return Empleado::create($data);
            }

            $empleado->update($data);

            return $empleado->refresh();
        });
    }
}
