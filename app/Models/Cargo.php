<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    protected $table = 'cargos';
    
    protected $primaryKey = 'idcargo';

    protected $fillable = [
        'nombre_cargo',
    ];

    protected function casts(): array
    {
        return [
            'idcargo' => 'integer',
            'nombre_cargo' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function empleados(): HasMany
    {
        return $this->hasMany(Empleado::class, 'idcargo', 'idcargo');
    }

}
