<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleForLivewire
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Se é uma requisição do Livewire ou tem o header Livewire, definir locale da sessão
        if ($request->is('livewire/*') || $request->hasHeader('X-Livewire')) {
            $locale = session('locale', config('app.fallback_locale', 'pt'));

            // Valida se o locale é suportado
            $supportedLocales = array_keys(config('laravellocalization.supportedLocales', []));
            if (in_array($locale, $supportedLocales)) {
                app()->setLocale($locale);
            }
        }

        return $next($request);
    }
}
