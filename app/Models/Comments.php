<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comments extends Model
{
    protected $fillable = [
        'post_id',
        'name',
        'email',
        'comment'
    ];

    public function post()
    {
        return $this->belongsTo(Posts::class);
    }
}
