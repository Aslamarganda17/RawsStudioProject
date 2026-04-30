<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    // ─── Relationships ───────────────────────────────────────────

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class);
    }

    // ─── Role helpers ────────────────────────────────────────────

    public function isCustomer(): bool { return $this->role === 'customer'; }
    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isKru(): bool      { return $this->role === 'kru'; }
    public function isManajer(): bool  { return $this->role === 'manajer'; }

    public function hasRole(string|array $roles): bool
    {
        return is_array($roles) ? in_array($this->role, $roles) : $this->role === $roles;
    }

    public function getDashboardRoute(): string
    {
        return match ($this->role) {
            'admin'   => 'dashboard.admin',
            'kru'     => 'dashboard.kru',
            'manajer' => 'dashboard.manajer',
            default   => 'dashboard.customer',
        };
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin'   => 'Admin',
            'kru'     => 'Kru Studio',
            'manajer' => 'Manajer',
            default   => 'Customer',
        };
    }
}
