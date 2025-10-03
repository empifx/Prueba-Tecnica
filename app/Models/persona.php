<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class persona extends Model
{
    use HasFactory;
    protected $table = 'personas';
    protected $primaryKey = 'cedula';
     public $incrementing = false;
     protected $keyType = 'string';
 protected $fillable = [
        'cedula', 
        'primer_nombre', 
        'segundo_nombre', 
        'apellidos', 
        'direccion', 
        'telefono', 
        'ciudad'
    ];
public function vehiculosPropios()
    { return $this->hasMany(vehiculo::class, 'propietario_cedula', 'cedula');
    }
public function vehiculosConducidos()
    {
        return $this->hasMany(vehiculo::class, 'conductor_cedula', 'cedula');
    }
      public function getNombreCompletoAttribute()
    {
        $nombre = $this->primer_nombre;
        if ($this->segundo_nombre) {
            $nombre .= ' ' . $this->segundo_nombre;
        }
        $nombre .= ' ' . $this->apellidos;
        return $nombre;
    }
} 
