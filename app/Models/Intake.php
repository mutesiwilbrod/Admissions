<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Intake extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'semester_start_date'];

    protected $casts = ['semester_start_date' => 'date'];

    public function programmes()
    {
        return $this->belongsToMany(Programme::class, 'intake_programme');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
