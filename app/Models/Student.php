<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
    



class Student extends Authenticatable   
{
    use HasApiTokens;
    protected $fillable = ['nis', 'password', 'status', 'last_login_at'];
        protected $hidden = [
        'password',
    ];

    protected $casts = [
        'last_login_at' => 'datetime',
    ];

    public function profile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
    public function socialLinks()
    {
        return $this->hasMany(SocialLink::class);
    }
}
