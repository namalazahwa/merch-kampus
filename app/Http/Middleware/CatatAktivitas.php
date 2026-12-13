<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CatatAktivitas
{
    public function handle(Request $request, Closure $next): Response
    {
        $email = $request->user()?->email ?? 'tamu';
        Log::info("Aktivitas Admin - User: {$email} | Path: {$request->path()}");

        return $next($request);
    }
}