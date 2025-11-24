<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Support\Messages;

class EnsureUserIsAdmin
{
	public function handle(Request $request, Closure $next): Response
	{
		if (!auth()->check() || !auth()->user()->is_admin) {
			if ($request->expectsJson()) {
				return response()->json(['message' => Messages::ADMINISTRATOR_RIGHTS_REQUIRED], 403);
			}
			abort(403);
		}

		return $next($request);
	}
}
