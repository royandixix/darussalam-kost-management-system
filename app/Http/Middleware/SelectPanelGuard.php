<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SelectPanelGuard
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $previousGuard = Auth::getDefaultDriver();

        Auth::shouldUse(Filament::getAuthGuard());

        try {
            return $next($request);
        } finally {
            Auth::shouldUse($previousGuard);
        }
    }
}
