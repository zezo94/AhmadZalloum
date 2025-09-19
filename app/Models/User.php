<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\ProfileStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'name',
        'vis_number',
        'profile_pic',
        'email',
        'username',
        'phone',
        'password',
        'role',
        'profile_status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        // Laravel will hash the password automatically
        'password'       => 'hashed',

        // Cast to PHP Enums
        'role'           => UserRole::class,
        'profile_status' => ProfileStatus::class,
    ];
    protected static function booted(): void
    {
        static::creating(function (self $user) {
            if (empty($user->vis_number)) {
                $user->vis_number = (string) \App\Services\Sequence::next('vis_number');
            }
        });
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->profile_pic) {
            return asset('storage/'.$this->profile_pic);
        }
        return asset('images/avatar-default.svg'); // local fallback
    }

    // === Role helpers ===
    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SuperAdmin;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isManager(): bool
    {
        return $this->role === UserRole::Manager;
    }

    public function posts() { return $this->hasMany(\App\Models\Post::class); }
    public function comments() { return $this->hasMany(\App\Models\Comment::class); }


}
