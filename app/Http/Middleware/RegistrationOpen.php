<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * O cadastro só fica aberto até existir o primeiro usuário (o dono do site).
 * Para liberar de novo, defina ALLOW_REGISTRATION=true no .env.
 */
class RegistrationOpen
{
    public function handle(Request $request, Closure $next): Response
    {
        if (User::query()->exists() && ! config('app.allow_registration')) {
            abort(404);
        }

        return $next($request);
    }
}
