<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TelegramService;

class TelegramWebhookController extends Controller
{
    public function handle(Request $request, TelegramService $telegram)
    {
        $update = $request->all();

        $message = $update['message'] ?? null;

        if (!$message) {
            return response()->json(['ok' => true]);
        }

        $chat_id = $message['chat']['id'];

        $telegram->sendMessage(
            $chat_id,
            'Your message has been received.'
        );

        return response()->json(['ok' => true]);
    }
}
