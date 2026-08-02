<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Auth\Client\AuthClientInterface;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiToken
{
    protected AuthClientInterface $authService;

    /**
     * Inject AuthClientInterface to decouple from implementation details.
     */
    public function __construct(AuthClientInterface $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['message' => 'Token required.'], 401);
        }

        $userData = $this->authService->verifyToken($token);

        if (!$userData) {
            return response()->json(['message' => 'Invalid or expired token.'], 401);
        }

        // Attach authenticated user information to request
        $request->merge(['auth_user' => $userData]);

        return $next($request);
    }
}
