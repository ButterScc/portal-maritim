<?php

namespace App\Http\Middleware;

use App\Models\TrainingShip;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateShipToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $ship = TrainingShip::query()->where('slug', $request->route('kapal'))->first();

        $authorization = (string) $request->header('Authorization', '');
        $token = null;

        if (str_starts_with($authorization, 'Bearer ')) {
            $token = trim(substr($authorization, 7));
        } elseif ($request->hasHeader('X-Ship-Token')) {
            $token = trim((string) $request->header('X-Ship-Token'));
        } else {
            $token = $request->input('token');
        }

        if (
            $ship === null
            || ! $ship->is_active
            || ! is_string($ship->token_hash)
            || ! is_string($token)
            || $token === ''
            || ! hash_equals($ship->token_hash, hash('sha256', $token))
        ) {
            return response()->json(['message' => 'Token API kapal tidak valid.'], 401);
        }

        $request->attributes->set('ship', $ship);

        return $next($request);
    }
}
