<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory;

    // Table name (optional if following convention)
    protected $table = 'admins';

    // Fillable fields for mass assignment
    protected $fillable = [
        'name',
        'email',
        'image',
        'password',
        'mobile',
        'status',
    ];

    // Hidden fields when returning JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Cast fields
    protected $casts = [
        'status' => 'integer',
    ];

    // Automatically hash password when setting it
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
}
