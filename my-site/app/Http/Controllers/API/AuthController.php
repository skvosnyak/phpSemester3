<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::make([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Все новые пользователи регистрируются читателями
        $user->role()->associate(Role::where('name', Role::READER)->first());
        $user->save();

        return response()->json([
            'message' => 'Регистрация прошла успешно! Теперь войдите в аккаунт.',
            'user' => $user->load('role'),
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // В API нет сессии, поэтому проверяем пароль сами, без Auth::attempt
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'Неверный email или пароль.',
            ]);
        }

        // Удаляем старые токены (опционально, чтобы не копились)
        $user->tokens()->delete();

        // Токен передаётся в заголовке Authorization: Bearer <token>
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Добро пожаловать, ' . $user->name . '!',
            'user' => $user->load('role'),
            'token' => $token,
        ]);
    }

    public function user(Request $request)
    {
        return response()->json($request->user()->load('role'));
    }

    public function logout(Request $request)
    {
        // Удаляем все Sanctum-токены пользователя
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Вы вышли из аккаунта.',
        ]);
    }
}
