<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Application extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'applicant_id', 'programme_id', 'intake_id', 'application_type',
        'status', 'bio_data', 'education_background', 'work_experience',
        'preferred_payment_method', 'admission_number', 'decision_reason',
        'eligibility_override', 'reviewed_by', 'reviewed_at',
        'admission_letter_path',
    ];

    protected $casts = [
        'bio_data'             => 'array',
        'education_background' => 'array',
        'work_experience'      => 'array',
        'reviewed_at'          => 'datetime',
        'eligibility_override' => 'boolean',
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }

    public function intake()
    {
        return $this->belongsTo(Intake::class);
    }

    public function bursary()
    {
        return $this->hasOne(Bursary::class);
    }

    public function payments()
    {
        return $this->hasMany(StudentPayment::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
