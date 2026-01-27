<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
        'created_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
    
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }
    
    public function isSupport(): bool
    {
        return in_array($this->role, ['admin', 'manager', 'support']);
    }
    
    /**
     * Check if user has a specific permission
     */
    public function hasPermission($permission): bool
    {
        $permissions = config("permissions.{$this->role}", []);
        return $permissions[$permission] ?? false;
    }
    
    /**
     * Get dashboard route based on user role
     */
    public function getDashboardRoute(): string
    {
        if ($this->isAdmin()) {
            return 'dashboard.admin';
        } elseif ($this->isManager()) {
            return 'dashboard.manager';
        } else {
            return 'dashboard.support';
        }
    }
    
    /**
     * Get the user who created this user.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    /**
     * Get users created by this user.
     */
    public function createdUsers()
    {
        return $this->hasMany(User::class, 'created_by');
    }
}


//  صح 