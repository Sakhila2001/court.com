<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Auth;
class UserMiddleware
{
   
    public function handle(Request $request, Closure $next): Response
    {
        if(!empty(Auth::check())){
            if(Auth::user()->role_id == 6){
                return $next($request);
            }
            else{
                Auth::logout();
             return redirect( url(''));

            }
        }
        else
        {
            Auth::logout();
             return redirect( url(''));
    }
}
}