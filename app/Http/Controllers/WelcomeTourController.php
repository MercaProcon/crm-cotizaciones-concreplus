<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WelcomeTourController extends Controller
{
    /**
     * Marca el tutorial de bienvenida como visto para que no vuelva a
     * aparecer automaticamente. No borra nada ni cambia otros datos del
     * usuario.
     */
    public function complete(Request $request): RedirectResponse
    {
        $request->user()->update(['welcomed_at' => now()]);

        return back();
    }

    /**
     * Marca como vista la mini-anuncio de la funcion de folio/monto (Fase
     * 15). Mismo mecanismo que complete(), campo separado para no
     * interferir con el tour de bienvenida general.
     */
    public function completeAmountFeature(Request $request): RedirectResponse
    {
        $request->user()->update(['seen_amount_feature_at' => now()]);

        return back();
    }
}
