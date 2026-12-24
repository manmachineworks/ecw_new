<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function send(string $phone, string $message): void
    {
        Log::info('WhatsApp placeholder message queued', [
            'phone' => $phone,
            'message' => $message,
        ]);
    }
}
