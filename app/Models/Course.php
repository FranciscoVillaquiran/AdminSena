<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_number',
        'day'
    ];

    public function Area()
    {
        return $this->belongsTo('App\Models\Area');
    }

    public function TrainingCenter()
    {
        return $this->belongsTo('App\Models\TrainingCenter');
    }

    public function Apprentices()
    {
        return $this->hasMany('App\Models\Apprentices');
    }
}
