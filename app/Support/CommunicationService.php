<?php

namespace App\Support;

use App\Models\Business;
use App\Models\CommunicationLog;
use Illuminate\Support\Facades\Auth;

class CommunicationService
{
    public function send(
        Business $business,
        string $channel,
        string $recipient,
        string $message,
        string $type = 'single',
        array $meta = []
    ): CommunicationLog {
        $channel = strtolower(trim($channel));

        $log = CommunicationLog::create([
            'business_id' => $business->id,
            'user_id' => Auth::id(),
            'channel' => $channel,
            'type' => $type,
            'recipient' => $recipient,
            'message' => $message,
            'status' => 'sent',
            'response' => 'stubbed',
            'meta' => $meta ?: null,
        ]);

        return $log;
    }
}
