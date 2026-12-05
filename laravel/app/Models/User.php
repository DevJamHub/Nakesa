<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

// Week 11 · Task 01 — User mengimplementasikan JWTSubject supaya bisa dibuatkan JWT saat login.
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Isi klaim "sub" di JWT: id user. JWT middleware memakai id ini untuk mencari pemilik token. */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /** Klaim tambahan di JWT. Tidak ada: data user tidak perlu ikut di dalam token. */
    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
