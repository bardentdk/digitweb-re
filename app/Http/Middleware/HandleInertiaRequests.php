<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;


class HandleInertiaRequests extends Middleware
{
    /**
     * Le template racine chargé lors de la première visite.
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Détermine la version actuelle des assets (pour le cache busting).
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Définit les props partagées par défaut à toutes les pages Vue.
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            
            // 1. L'utilisateur authentifié (accessible via page.props.auth.user)
            'auth' => [
                'user' => $request->user(),
            ],

            // 2. Les messages Flash (Success/Error venant des controlleurs)
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],

            // 3. La configuration Ziggy (pour utiliser route() dans Vue)
            // Note: Assure-toi d'avoir fait 'composer require tightenco/ziggy'
            // Si tu n'utilises pas Ziggy, tu peux retirer cette ligne.
            'ziggy' => fn () => [
                // ...(new \Ziggy\Ziggy)->toArray(),
                'location' => $request->url(),
            ],
        ];
    }
}