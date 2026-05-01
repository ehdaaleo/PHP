<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return $this->unauthorized();
        }

        $payload = app(JwtService::class)->verify($token);

        if (! $payload || ! isset($payload['sub'])) {
            return $this->unauthorized();
        }

        $user = User::find($payload['sub']);

        if (! $user) {
            return $this->unauthorized();
        }

        $request->setUserResolver(fn () => $user);

        return $next($request);
    }

    private function unauthorized(): Response
    {
        return response()->json([
            'success' => false,
            'data' => null,
            'message' => 'Unauthorized.',
        ], 401);
    }
}
