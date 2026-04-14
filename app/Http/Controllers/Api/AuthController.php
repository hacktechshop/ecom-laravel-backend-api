<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
//ฟังก์ชั่น Register API ทำงานตรงนี้
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        // สร้าง token สำหรับผู้ใช้ใหม่ที่ลงทะเบียนสำเร็จ เพื่อให้สามารถเข้าสู่ระบบได้ทันทีหลังจากสมัครสมาชิก
        $token = $user->createToken('auth-token')->plainTextToken;

        //แปลงกลับเป็น JSON แนบ Token ส่งกลับ API เพื่อให้ Nuxt
        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
    }

//ฟังก์ชั่นLogin API ทำงานตรงนี้
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['อีเมลหรือรหัสผ่านไม่ถูกต้อง'],
            ]);
        }

        $user = Auth::user();

        if ($user->isSuspended()) {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => ['บัญชีนี้ถูกระงับการใช้งาน'],
            ]);
        }


        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

   public function user(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->isSuspended()) {
            $user->tokens()->delete();

            return response()->json([
                'message' => 'บัญชีนี้ถูกระงับการใช้งาน',
            ], 403);
        }

        return response()->json($user);
    }


    
    // ฟังก์ชั่น Logout API ทำงานตรงนี้
    public function logout(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete(); // ลบ token ทั้งหมดของผู้ใช้ที่เข้าสู่ระบบอยู่ เพื่อให้ไม่สามารถใช้งาน token เดิมได้อีกต่อไปหลังจากออกจากระบบ

        return response()->json(['message' => 'ออกจากระบบแล้ว']); // ส่งข้อความยืนยันการออกจากระบบกลับไปยัง Nuxt
    }
}
