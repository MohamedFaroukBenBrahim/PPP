<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class Checkforprice
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is accessing checkout, pay, or success pages
        if($request->is('products/checkout') || $request->is('products/pay') || $request->is('products/success')) {
            // Check if there's no price in session (cart is empty)
            if(!Session::has('price') || Session::get('price') == 0){
                return redirect()->route('cart');
            }
        }

        return $next($request);
    }
}
