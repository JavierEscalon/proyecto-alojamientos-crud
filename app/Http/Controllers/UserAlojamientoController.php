<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAlojamientoController extends Controller
{
    /**
     * guarda un nuevo alojamiento en la cuenta del usuario.
     */
    public function store(Request $request)
    {
        // 1 validar que el alojamiento_id venga en la peticion
        $request->validate([
            'alojamiento_id' => 'required|exists:alojamientos,id'
        ]);

        // 2 obtener el usuario que esta logeado
        $usuario = Auth::user();
        $alojamientoId = $request->alojamiento_id;

        // 3 usamos la relacion alojamientos() que definimos en el modelo
        // attach es el comando de laravel para anadir un registro
        // en una tabla pivote (belongsToMany)
        
        try {
            /** @var \App\Models\User $usuario */ //docblock para Intelephense
            // anadimos la relacion
            $usuario->alojamientos()->attach($alojamientoId);
            
            // si todo sale bien, lo regresamos a la pagina principal
            return redirect('/')->with('success', '¡Alojamiento seleccionado!');
            
        } catch (\Exception $e) {
            // esto previene un error si el usuario intenta
            // seleccionar el mismo alojamiento dos veces
            return redirect('/')->with('error', 'Ya has seleccionado este alojamiento.');
        }
    }


    /**
     * elimina la relacion entre un usuario y un alojamiento.
     * el $id viene de la url (ruta).
     */
    public function destroy($id)
    {
        /** @var \App\Models\User $usuario */ //docblock para Intelephense
        // 1 obtener el usuario logueado
        $usuario = Auth::user();

        // 2 usamos la relacion 'alojamientos()'
        // detach es el comando opuesto a 'attach'
        // borra el registro de la tabla pivote
        $usuario->alojamientos()->detach($id);

        // 3 redirigir de vuelta al dashboard
        return redirect()->route('dashboard')->with('success', 'Alojamiento eliminado de tu lista.');
    }

}
