<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function enviar(Request $request)
    {
        // Validar datos del formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email',
            'mensaje' => 'required|string',
        ]);

        // Aquí podrías enviar un correo o guardar en la base de datos
        // Por ahora solo mostramos un mensaje de éxito
        return back()->with('success', '¡Gracias por contactarnos! Te responderemos pronto.');
    }
}
