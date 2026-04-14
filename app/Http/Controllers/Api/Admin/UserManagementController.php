<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->ensureSuperAdmin($request);

        $users = User::query()
            ->select(['id', 'name', 'email', 'role', 'suspended_at', 'created_at'])
            ->latest()
            ->get();

        return response()->json([
            'users' => $users,
        ]);
    }

    public function suspend(Request $request, User $user): JsonResponse
    {
        $this->ensureSuperAdmin($request);
        $this->ensureNotSelf($request, $user);

        $user->update([
            'suspended_at' => now(),
        ]);

        $user->tokens()->delete();

        return response()->json([
            'message' => 'ระงับผู้ใช้เรียบร้อยแล้ว',
            'user' => $user->fresh(),
        ]);
    }

    public function restore(Request $request, User $user): JsonResponse
    {
        $this->ensureSuperAdmin($request);
        $this->ensureNotSelf($request, $user);

        $user->update([
            'suspended_at' => null,
        ]);

        return response()->json([
            'message' => 'ปลดระงับผู้ใช้เรียบร้อยแล้ว',
            'user' => $user->fresh(),
        ]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        $this->ensureSuperAdmin($request);
        $this->ensureNotSelf($request, $user);

        $user->tokens()->delete();
        $user->delete();

        return response()->json([
            'message' => 'ลบผู้ใช้เรียบร้อยแล้ว',
        ]);
    }

    private function ensureSuperAdmin(Request $request): void
    {
        /** @var User $currentUser */
        $currentUser = $request->user();

        abort_unless($currentUser->isSuperAdmin(), 403, 'ไม่มีสิทธิ์เข้าถึง');
    }

    private function ensureNotSelf(Request $request, User $targetUser): void
    {
        /** @var User $currentUser */
        $currentUser = $request->user();

        abort_if($currentUser->is($targetUser), 422, 'ไม่สามารถจัดการบัญชีของตัวเองด้วยคำสั่งนี้ได้');
    }
}
