<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TelegramService
{
    private string $token;

    public function __construct()
    {
        $this->token = config('services.telegram.token');
    }

    private function api(string $method): string
    {
        return "https://api.telegram.org/bot{$this->token}/{$method}";
    }

    public function sendMessage(
        int|string $chat_id,
        string $text,
        array $extra = [],
    ): array
    {
        return Http::post(
            $this->api('sendMessage'),
            array_merge([
                'chat_id' => $chat_id,
                'text' => $text,
            ], $extra)
        )->json();
    }
}
