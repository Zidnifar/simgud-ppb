<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        \Log::info('AUTH MIDDLEWARE - Redirect to login:', [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'session_id' => session()->getId(),
            'cookies' => $request->cookies->all(),
        ]);
        
        if (!$request->expectsJson()) {
            return route('login');
        }
        return null;
    }
}