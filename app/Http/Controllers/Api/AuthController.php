<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
public function login(LoginRequest $request)
{
    $data = $request->validated();

    $student = Student::where('nis', $data['nis'])->first();

    if (! $student) {
        return response()->json(['message' => 'NIS atau password salah'], 401);
    }

    if (! Hash::check($data['password'], $student->password)) {
        return response()->json(['message' => 'NIS atau password salah'], 401);
    }

    if ($student->status !== 'aktif') {
        return response()->json(['message' => 'Akun tidak aktif'], 403);
    }

    $student->update(['last_login_at' => now()]);

    return response()->json([
        'message' => 'Login berhasil',
        'token' => $student->createToken('student-token')->plainTextToken,
        'student' => [
            'id' => $student->id,
            'nis' => $student->nis,
        ],
    ]);
}


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil'
        ]);
    }
}
