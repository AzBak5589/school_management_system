<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'two_factor_enabled',
        'two_factor_setup_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'reset_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected $casts = [
        'last_login' => 'datetime',
        'reset_token_expiry' => 'datetime',
        'is_active' => 'boolean',
        'two_factor_confirmed_at' => 'datetime',
        'two_factor_setup_at' => 'datetime',
        'two_factor_recovery_codes' => 'encrypted:json',
        'two_factor_enabled' => 'boolean',
    ];
    
    public function administrator()
    {
        return $this->hasOne(Administrator::class, 'user_id');
    }
    
    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }
    
    public function student()
    {
        return $this->hasOne(Student::class, 'user_id');
    }
    
    public function isAdmin()
    {
        return $this->role === 'admin' || $this->hasAnyRole(['Admin','Owner']);
    }
    
    public function isTeacher()
    {
        return $this->role === 'teacher' || $this->hasRole('Teacher');
    }
    
    public function isStudent()
    {
        return $this->role === 'student' || $this->hasRole('Student');
    }
    
    public function profile()
    {
        return match($this->role) {
            'admin' => $this->administrator,
            'teacher' => $this->teacher,
            'student' => $this->student,
            default => null,
        };
    }
}