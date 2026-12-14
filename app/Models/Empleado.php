<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Empleado extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'idempleado';

    protected $fillable = [
        'nombre',
        'primer_apellido',
        'segundo_apellido',
        'email',
        'idcargo',
        'idnivel',
        'fecha_contraracion',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'idempleado' => 'integer',
            'nombre' => 'string',
            'primer_apellido' => 'string',
            'segundo_apellido' => 'string',
            'email' => 'string',
            'idcargo' => 'integer',
            'idnivel' => 'integer',
            'fecha_contraracion' => 'date:Y-m-d',
            'foto' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function cargo(): BelongsTo
    {
        return $this->belongsTo(Cargo::class, 'idcargo', 'idcargo');
    }

    public function nivel(): BelongsTo
    {
        return $this->belongsTo(Nivel::class, 'idnivel', 'idnivel');
    }
}
