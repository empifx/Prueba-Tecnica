<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vehiculo extends Model
{
    use HasFactory;
    
    protected $table = 'vehiculos';

    protected $primaryKey = 'placa';
    public $incrementing = false;
    protected $keyType = "string";

    protected $fillable = [
        'placa',
        'color',
        'marca',
        'tipo_vehiculo',
        'conductor_cedula',
        'propietario_cedula',
    ];
    public function propietario()
    {
        return $this->belongsTo(persona::class,'propietario_cedula','cedula');
    }
    public function conductor ()
    { return $this ->belongsTo(persona::class,'conductor_cedula','cedula');
    }
}