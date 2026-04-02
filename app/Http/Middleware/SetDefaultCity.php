<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\City;
use Illuminate\Support\Facades\Session;

class SetDefaultCity
{
    public function handle($request, Closure $next)
    {
        if (!Session::has('location_data')) {
            $city = City::where('is_default', 1)->first();
            Session::put('location_data', $city);
        }
        return $next($request);
    }
}
