<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class checkPaymentStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(!Auth::guard('web')->check()==true){
            return redirect()->route('login')->with('fail', 'Unauthorized Access');
        }
        return $next($request);
    }
}
