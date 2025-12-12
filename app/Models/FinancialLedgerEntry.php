<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialLedgerEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'entry_type',
        'category',
        'reference',
        'amount',
        'highlight',
        'occurred_on',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'highlight' => 'boolean',
        'occurred_on' => 'date',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
