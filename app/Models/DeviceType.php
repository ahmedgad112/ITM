<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceType extends Model
{
    protected $fillable = ['name'];
    
    public $timestamps = false;
    
    protected $casts = [
        'created_at' => 'datetime',
    ];
}
