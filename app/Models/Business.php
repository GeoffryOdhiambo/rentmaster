<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use App\Models\Resident;

class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'subdomain',
        'estate_type',
        'location',
        'unit_count',
        'logo_path',
        'plan_id',
        'contact_name',
        'email',
        'phone',
        'status',
        'trial_ends_at',
        'onboarding_completed_at',
        'mpesa_base_url',
        'mpesa_paybill_number',
        'mpesa_short_code',
        'mpesa_passkey',
        'mpesa_consumer_key',
        'mpesa_consumer_secret',
        'mpesa_stk_callback_url',
        'mpesa_default_service_charge_id',
        'enable_sms',
        'sms_provider',
        'sms_api_key',
        'sms_username',
        'sms_sender_id',
        'enable_whatsapp',
        'whatsapp_provider',
        'whatsapp_token',
        'whatsapp_phone_number',
        'whatsapp_default_template',
        'whatsapp_default_language',
        'message_channel',
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
        'onboarding_completed_at' => 'datetime',
        'enable_sms' => 'boolean',
        'enable_whatsapp' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function mpesaDefaultServiceCharge(): BelongsTo
    {
        return $this->belongsTo(ServiceCharge::class, 'mpesa_default_service_charge_id');
    }

    /**
     * @return array{base_url:?string,consumer_key:?string,consumer_secret:?string,short_code:?string,paybill:?string,passkey:?string,callback_url:?string}
     */
    public function mpesaConfig(): array
    {
        return [
            'base_url' => $this->mpesa_base_url ?: env('MPESA_BASE_URL'),
            'consumer_key' => $this->mpesa_consumer_key ?: env('MPESA_CONSUMER_KEY'),
            'consumer_secret' => $this->mpesa_consumer_secret ?: env('MPESA_CONSUMER_SECRET'),
            'short_code' => $this->mpesa_short_code ?: env('MPESA_SHORTCODE'),
            'paybill' => $this->mpesa_paybill_number ?: env('MPESA_PAYBILL'),
            'passkey' => $this->mpesa_passkey ?: env('MPESA_PASSKEY'),
            'callback_url' => $this->mpesa_stk_callback_url ?: env('MPESA_STK_CALLBACK_URL'),
        ];
    }

    public function isTrialExpired(): bool
    {
        if ($this->status !== 'trial') {
            return false;
        }

        if (! $this->trial_ends_at) {
            return false;
        }

        $endsAt = $this->trial_ends_at instanceof Carbon
            ? $this->trial_ends_at
            : Carbon::parse($this->trial_ends_at);

        return $endsAt->isPast();
    }

    public function isSubscriptionActive(): bool
    {
        if ($this->status === 'active') {
            return true;
        }

        if ($this->status === 'trial') {
            return ! $this->isTrialExpired();
        }

        return false;
    }

    public function maxResidentialUnits(): ?int
    {
        if (! $this->plan) {
            return null;
        }

        return $this->plan->max_residential_units;
    }

    public function canAddResidentialUnits(int $additional = 1): bool
    {
        $limit = $this->maxResidentialUnits();
        if (! $limit) {
            return true;
        }

        $current = Resident::query()
            ->where('business_id', $this->id)
            ->count();

        return ($current + max($additional, 0)) <= $limit;
    }
}
