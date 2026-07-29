<?php

namespace App\Livewire\Actions;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Logout
{
    /**
     * Log the current user out of the application.
     *
     * Sin type-hint de retorno: dentro del ciclo de vida de Livewire, el
     * helper redirect() devuelve Livewire\Features\SupportRedirects\Redirector
     * en vez de Illuminate\Http\RedirectResponse.
     */
    public function __invoke()
    {
        Auth::guard('web')->logout();

        Session::flush();
        /* Session::invalidate(); */
        Session::regenerateToken();

        return redirect('/');
    }
}