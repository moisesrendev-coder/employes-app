<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nivel extends Model
{
    protected $table = 'niveles';
    
    protected $primaryKey = 'idnivel';

    protected $fillable = [
        'salario',
    ];

    protected function casts(): array
    {
        return [
            'idnivel' => 'integer',
            'salario' => 'float',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function empleados(): HasMany
    {
        return $this->hasMany(Empleado::class, 'idnivel', 'idnivel');
    }
}
