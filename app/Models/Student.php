<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'birth_date',
        'town_id',
    ];

    public function town()
    {
        return $this->belongsTo(Town::class);
    }
}
