<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
//use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Contracts\Auth\MustVerifyEmail;
class User extends Authenticatable
{
    use  HasFactory, Notifiable;


    
 public function tasks()
    {
        return $this->hasMany(Task::class); // Adjust the relationship type and model as needed
    }

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}





    