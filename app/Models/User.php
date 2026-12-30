<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable, HasRoles, SoftDeletes;
    protected $fillable = ['name', 'email', 'username', 'password', 'is_active'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['email_verified_at' => 'datetime', 'password' => 'hashed', 'is_active' => 'boolean'];
    public function mahasiswa()
    {
        return $this->hasOne(Mahasiswa::class);
    }
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
