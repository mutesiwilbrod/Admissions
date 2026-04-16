<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'payment_item_id', 'amount',
        'is_confirmed', 'transaction_reference',
    ];

    protected $casts = [
        'is_confirmed' => 'boolean',
        'amount'       => 'decimal:2',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function paymentItem()
    {
        return $this->belongsTo(PaymentItem::class);
    }
}
