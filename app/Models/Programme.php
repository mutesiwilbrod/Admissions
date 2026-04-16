<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Programme extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'programme_name', 'faculty', 'duration_years', 'study_session',
        'campus', 'programme_level', 'entry_requirements',
        'academic_qualification', 'minimum_grades',
    ];

    public function intakes()
    {
        return $this->belongsToMany(Intake::class, 'intake_programme');
    }

    public function paymentItems()
    {
        return $this->belongsToMany(PaymentItem::class, 'programme_payment_items')
            ->withPivot('override_amount')
            ->withTimestamps();
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
