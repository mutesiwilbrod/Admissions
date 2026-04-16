<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bursary extends Model
{
    use HasFactory;

    protected $fillable = ['application_id', 'type', 'percentage', 'amount', 'notes'];

    protected $casts = [
        'percentage' => 'decimal:2',
        'amount'     => 'decimal:2',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
