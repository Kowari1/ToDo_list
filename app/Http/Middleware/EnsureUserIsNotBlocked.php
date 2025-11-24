<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Support\Messages;

class EnsureUserIsNotBlocked
{
	public function handle(Request $request, Closure $next): Response
	{
		if (in_array($request->route()->getName(), ['login', 'logout', 'password.request'])) {
			return $next($request);
		}

		if (auth()->check() && auth()->user()->is_blocked) {
			return response()->view('auth.blocked');
		}

		return $next($request);
	}
}
