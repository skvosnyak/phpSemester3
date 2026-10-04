<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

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

        return redirect()
            ->route('login')
            ->with('success', 'Регистрация прошла успешно! Теперь войдите в аккаунт.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Неверный email или пароль.',
            ]);
        }

        // Пересоздаём сессию — защита от session fixation при входе
        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        // Удаляем старые токены (опционально, чтобы не копились)
        $user->tokens()->delete();

        // Создаём новый токен аутентификации
        $token = $user->createToken('auth-token')->plainTextToken;

        // Сохраняем токен в сессию — пригодится для AJAX-запросов с этой же страницы
        session(['auth_token' => $token]);

        return redirect()->route('home')->with('success', 'Добро пожаловать, ' . $user->name . '!');
    }

    /**
     * Выход пользователя
     */
    public function logout(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        // Удаляем все Sanctum-токены пользователя
        if ($user) {
            $user->tokens()->delete();
        }

        // Завершаем веб-сессию (гвард 'web')
        Auth::guard('web')->logout();

        // Аннулируем текущую сессию полностью
        $request->session()->invalidate();

        // Генерируем новый CSRF-токен
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Вы вышли из аккаунта.');
    }
}
