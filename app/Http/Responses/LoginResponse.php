<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): Response
    {
        $user = $request->user();

        // Load roles eagerly (avoid N+1)
        $user->loadMissing('roles');

        $route = match (true) {
            $user->hasRole('admin') => 'admin.dashboard',
            $user->hasRole('sdm') => 'sdm.dashboard',
            $user->hasRole('finance') => 'finance.dashboard',
            $user->hasRole('pimpinan') => 'pimpinan.dashboard',
            $user->hasRole('requester') => 'requester.dashboard',
            default => 'no-role',
        };

        return redirect()->route($route);
    }
}
