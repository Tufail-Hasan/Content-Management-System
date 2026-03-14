<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // যদি Auth ব্যবহৃত হয়
use Illuminate\Notifications\Notifiable;

class AdminPanel extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admins'; // এখানে টেবিল নাম স্পেসিফাই করুন

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
