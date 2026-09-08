<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admins';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    public function hasPermission(string $permission): bool
    {
        return $this->role === 'super_admin'
            || $this->roleRelation?->permissions()->where('slug', $permission)->exists();
    }

    public function roleRelation()
    {
        return $this->belongsTo(Role::class, 'role', 'slug');
    }
}
