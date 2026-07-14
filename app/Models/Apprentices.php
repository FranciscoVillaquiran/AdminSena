<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apprentices extends Model
{
    use HasFactory;

     protected $fillable = [
        'name',
        'email',
        'number',
    ];

    public function Course()
    {
        return $this->belongsTo('App\Models\Course');
    }

    public function Computer()
    {
        return $this->belongsTo('App\Models\Computer');
    }
}
