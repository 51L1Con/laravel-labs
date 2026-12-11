<?php

namespace App\Http\Middleware;

use App\Models\Part;
use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->is('tracker*')) {
            return $response;
        }

        $routePart = $request->route('part');
        $partId = null;

        if ($routePart instanceof Part) {
            $partId = $routePart->id;
        } elseif (is_numeric($routePart)) {
            $partId = (int) $routePart;
        }

        Visit::create([
            'ip' => $request->ip(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'user_agent' => $request->userAgent(),
            'route_name' => $request->route()?->getName() ?? 'unnamed',
            'part_id' => $partId,
        ]);

        return $response;
    }
}
