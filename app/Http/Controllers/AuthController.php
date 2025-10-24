<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Метод для отображения страницы регистрации
    public function create()
    {
        return view('auth.signin');
    }

    // Метод для обработки регистрации
    public function registration(Request $request)
    {
        // Валидация данных
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6',
        ]);

        // Если валидация не прошла, возвращаем ошибки
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Если валидация прошла успешно, возвращаем данные
        return response()->json([
            'success' => true,
            'message' => 'Registration successful!',
            'data' => [
                'name' => $request->name,
                'email' => $request->email,
                // Пароль не возвращаем из соображений безопасности
            ]
        ], 200);
    }
}