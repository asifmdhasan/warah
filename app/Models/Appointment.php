<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'preferred_at', 'message', 'status'];

    protected function casts(): array
    {
        return ['preferred_at' => 'datetime'];
    }
}
