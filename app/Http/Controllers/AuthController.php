<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ==================== LAB3 МЕТОДЫ ====================
    
    // Метод для отображения страницы регистрации (Lab3)
    public function create()
    {
        return view('auth.signin');
    }

    // Метод для обработки регистрации (Lab3 - JSON response)
    public function registration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Registration successful!',
            'data' => [
                'name' => $request->name,
                'email' => $request->email,
            ]
        ], 200);
    }

    // ==================== LAB6 МЕТОДЫ ====================

    // Форма регистрации (Lab6)
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Сохранение пользователя в БД (Lab6)
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }

    // Форма авторизации (Lab6)
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Аутентификация с токеном (Lab6)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            
            // Создаем токен Sanctum
            $token = $user->createToken('web-token')->plainTextToken;
            session(['auth_token' => $token]);

            return redirect()->route('home')->with('success', 'Login successful!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }


    // Выход с удалением токена (Lab6)
// Выход (Lab6)
public function logout(Request $request)
{
    // Для web аутентификации просто выходим из сессии
    // Токены Sanctum для web хранятся в сессии, а не в БД
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home')->with('success', 'Logged out successfully!');
}
}