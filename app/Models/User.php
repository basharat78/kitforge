<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Every column we are allowed to mass-assign (User::create([...]) or $user->update([...]))
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'timezone',
        'two_factor_secret',
        'two_factor_enabled',
        'last_login_at',
        'last_login_ip',
        'email_verified_at',
    ];

    // Never expose these in JSON responses or toArray()
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    // Tell Eloquent how to cast column values when reading from DB
    protected function casts(): array
    {
        return [
            'email_verified_at'  => 'datetime',
            'last_login_at'      => 'datetime',   // auto-converts to Carbon instance
            'two_factor_enabled' => 'boolean',
            'password'           => 'hashed',      // auto-bcrypt on assignment
        ];
    }

    // Simple helper used in middleware and views: if (auth()->user()->isAdmin())
    public function isAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    // Returns a human-readable label for the role value
    public function roleName(): string
    {
        return match($this->role) {
            'super_admin' => 'Super Admin',
            default       => 'User',
        };
    }
}
