<?php

namespace App\Jobs;

use App\Services\WhatsAppService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendWhatsAppMessageJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $phone,
        public readonly string $message,
    ) {
    }

    public function handle(WhatsAppService $whatsAppService): void
    {
        $whatsAppService->send($this->phone, $this->message);
    }
}
