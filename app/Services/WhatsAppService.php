<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private $client;
    private $from;

    public function __construct()
    {
        $this->client = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );
        $this->from = config('services.twilio.whatsapp_number');
    }

    /**
     * Send a WhatsApp message.
     */
    public function sendMessage(string $to, string $message): bool
    {
        try {
            // Ensure phone is in WhatsApp format (whatsapp:+91...)
            if (!str_starts_with($to, 'whatsapp:')) {
                $to = 'whatsapp:' . (str_starts_with($to, '+') ? $to : '+' . $to);
            }

            $this->client->messages->create($to, [
                'from' => 'whatsapp:' . $this->from,
                'body' => $message
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Twilio WhatsApp Error: ' . $e->getMessage());
            return false;
        }
    }
}
