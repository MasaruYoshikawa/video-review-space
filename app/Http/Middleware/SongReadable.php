<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Song;
use App\Models\Group;
use App\Models\GroupSong;
use App\Models\GroupUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SongReadable
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $song = $request->route()->parameter('song');

        if (! $song instanceof Song || ! $song->isReadableByListener(Auth::id())) {
            return redirect('/dashboard');
        }

        return $next($request);
    }
}
