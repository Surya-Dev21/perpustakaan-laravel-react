<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && ! $request->expectsJson() && ! $request->is('admin', 'admin/*')) {
            $key = $request->user()
                ? 'user:'.$request->user()->id
                : 'guest:'.hash('sha256', $request->session()->getId());

            Visit::insertOrIgnore([
                'visitor_key' => $key,
                'visited_on' => today()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $next($request);
    }
}
