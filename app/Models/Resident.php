<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resident extends Model
{
    use BelongsToBusiness;
    /**
     * Attributes that can be mass-assigned when importing rows.
     */
    protected $fillable = [
        'business_id',
        'name',
        'amount',
        'plot_number',
        'mobile_number',
        'email',
        'receipt_number',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
