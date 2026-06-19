<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;

// Controlador de solicitud
class SolicitudController extends Controller {

    // Función para eliminar solicitud
    public function eliminarSolicitud($id) {
        $solicitud = Solicitud::findOrFail($id);

        $solicitud->delete();

        return redirect()->back()->with('success', 'Solicitud eliminada correctamente.');
    }

    // Función para mostrar las solicitudes del admin
    public function solicitudes_admin() {
         $solicitudes = Solicitud::all();

        return view('solicitudes_admin', compact('solicitudes'));
    }

    // Función para aceptar solicitud
    public function aceptar(Solicitud $solicitud) {
        $solicitud->estado = 'aceptada';
        $solicitud->save();

        return back()->with('success', 'Solicitud aceptada correctamente.');
    }

    // Función para rechazar solicitud
    public function rechazar(Solicitud $solicitud) {
        $solicitud->estado = 'rechazada';
        $solicitud->save();

        return back()->with('success', 'Solicitud rechazada correctamente.');
    }

}