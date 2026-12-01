<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class SuperAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::user()->role != 'super admin'){
            if(Auth::user()->role == 'admin'){
                return redirect('dashboard-admin');
            } else if(Auth::user()->role == 'user'){
                return redirect('dashboard-user');
            }
            return redirect('/');
        }

        return $next($request);
    }
}
