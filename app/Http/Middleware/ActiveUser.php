<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ActiveUser
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->check()) {
            return redirect(route('login'));
        }

        //if user is not active log the user out
        if (! auth()->user()->is_active) {
            flash('Your account has been deactivated. You cannot login.')->warning();
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect(route('login'));
        }

        if ($request->routeIs('logout')) {
            return $next($request);
        }

        if (session('2fa-login') === true && url()->current() !== url('admin/2fa')) {
            return redirect('admin/2fa');
        }

        if (session('2fa-setup') === true && url()->current() !== url('admin/2fa-setup')) {
            return redirect('admin/2fa-setup');
        }

        return $next($request);
    }
}
