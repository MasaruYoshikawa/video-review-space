<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Group;
use App\Models\GroupUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class GroupAccessible
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $group = $request->route()->parameter('group');

        if (! $group instanceof Group || ! $group->isAccessibleBy(Auth::id())) {
            return redirect('/dashboard');
        }

        return $next($request);
    }
}
