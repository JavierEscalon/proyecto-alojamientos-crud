<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alojamiento extends Model
{
    use HasFactory;
    
    /**
     * los atributos que se pueden asignar masivamente.
     * (los campos que si permitimos llenar desde un formulario)
     *
     * @var array
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'ubicacion',
        'precio_noche',
        'ruta_imagen',
    ];

    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'usuarios_alojamientos');
    }
}
