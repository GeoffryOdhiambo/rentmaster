<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunicationLog extends Model
{
    use HasFactory;
    use BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'user_id',
        'channel',
        'type',
        'recipient',
        'message',
        'status',
        'response',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];
}
