<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;

class PortalController extends Controller
{
    /**
     * Redireciona o utilizador para o Portal do Cliente do Stripe.
     */
    public function redirect(): RedirectResponse
    {
        $user = Auth::user();

        // Se o utilizador não tiver um ID de cliente, não há portal para mostrar.
        if (!$user->stripe_customer_id) {
            return redirect()->route('profile.edit')
                ->with('error', 'Você ainda não possui um histórico de assinaturas para gerir.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        // Cria uma sessão no Portal de Faturação
        $portalSession = \Stripe\BillingPortal\Session::create([
            'customer' => $user->stripe_customer_id,
            'return_url' => route('profile.edit'), // Para onde o utilizador volta depois de sair do portal
        ]);

        // Redireciona o utilizador para o portal
        return redirect($portalSession->url);
    }
}