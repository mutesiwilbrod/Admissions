<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'default_amount', 'frequency', 'is_mandatory'];

    protected $casts = [
        'is_mandatory'   => 'boolean',
        'default_amount' => 'decimal:2',
    ];

    public function programmes()
    {
        return $this->belongsToMany(Programme::class, 'programme_payment_items')
            ->withPivot('override_amount')
            ->withTimestamps();
    }

    public function studentPayments()
    {
        return $this->hasMany(StudentPayment::class);
    }
}
