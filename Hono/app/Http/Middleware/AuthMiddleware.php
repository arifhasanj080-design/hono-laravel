<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Session;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Session::get('customer_id'))
        {
            Session::put('redirect_url', url()->full());
            return $next($request);
        }
        else
        {
            return redirect('/product-login')->with('message','Login First Please....');
        }

    }
}
