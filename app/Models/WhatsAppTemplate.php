<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsAppTemplate extends Model
{
    use HasFactory;
    use BelongsToBusiness;

    protected $table = 'whatsapp_templates';

    protected $fillable = [
        'business_id',
        'key',
        'name',
        'header',
        'body',
        'footer',
    ];
}
