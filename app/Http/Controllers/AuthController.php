<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\LoginService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(LoginRequest $request, UserService $userService)
    {
        $user = $userService->login($request->only('password', 'username'));

        if ($user) {
            return $user;
        }

        return response()->json([
            'message' => 'Credenciais incorretas'
        ], 401);
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'message' => 'Logout realizado com sucesso.'
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao realizar logout.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
}
