<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    protected $fillable = [
        'user_id',
        'warehouse_id',
        'type',
        'description',
        'approved',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}