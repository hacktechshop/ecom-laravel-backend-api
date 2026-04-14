<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role' , 'suspended_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens ;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    // ฟังก์ชั่น casts สำหรับแปลงค่าของคอลัมน์ในฐานข้อมูลให้เป็นชนิดข้อมูลที่เหมาะสมเมื่อเรียกใช้งานผ่าน Eloquent Model
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'suspended_at' => 'datetime', // แปลงคอลัมน์ suspended_at เป็นชนิด datetime เพื่อให้สามารถใช้งานกับ Carbon ได้สะดวกขึ้น
        ];
    }

    // ฟังก์ชั่นสำหรับตรวจสอบว่าผู้ใช้เป็น Super Admin หรือไม่
     public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    // ฟังก์ชั่นสำหรับตรวจสอบว่าผู้ใช้ถูกระงับการใช้งานหรือไม่
    public function isSuspended(): bool
    {
        return $this->suspended_at !== null;
    }
}





