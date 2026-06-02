<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'senha' => ['required', 'string'],
        ]);
        $userData = [
            'email' => 'test@example.com',
            'password' => $validated['senha'],
        ];
        if (! Auth::attempt($userData)) {
            return response()->json([
                'erro' => 'Credenciais Inválidas ou Incorretas',
            ], 401);
        }
        $user = Auth::user();

        return response()->json([
            'token' => $user->createToken('api_token')->plainTextToken,
            'token_tipo' => 'Bearer',
        ]);
    }
}
