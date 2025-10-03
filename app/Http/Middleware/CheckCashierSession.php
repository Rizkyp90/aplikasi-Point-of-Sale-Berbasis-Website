<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\CashierSession;

class CheckCashierSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   // app/Http/Middleware/CheckCashierSession.php
public function handle(Request $request, Closure $next) {
    $session = CashierSession::where('user_id', auth()->id())->where('status', 'open')->first();
    if (!$session) {
        return redirect()->route('session.create');
    }
    return $next($request);
}
}
