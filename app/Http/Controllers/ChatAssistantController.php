<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatAssistantController extends Controller
{
    public function respond(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $message = trim($validated['message']);
        $apiKey = env('OPENAI_API_KEY');

        if ($apiKey) {
            try {
                $response = Http::withToken($apiKey)
                    ->timeout(20)
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
                        'messages' => [
                            [
                                'role' => 'system',
                                'content' => 'You are DawaZetu Assistant for a medicine supply and procurement platform. Give concise, practical, safe support. Do not diagnose patients or prescribe medicines. For medical emergencies, advise contacting emergency services. Ask for the relevant facility, stock, order or supplier details when needed.',
                            ],
                            ['role' => 'user', 'content' => $message],
                        ],
                    ]);

                if ($response->successful()) {
                    return response()->json([
                        'reply' => $response->json('choices.0.message.content', 'I could not prepare a response.'),
                    ]);
                }
            } catch (\Throwable) {
                // Fall through to the local assistant if the provider is unavailable.
            }
        }

        return response()->json(['reply' => $this->localReply($message)]);
    }

    private function localReply(string $message): string
    {
        $text = strtolower($message);

        if (preg_match('/(emergency|urgent|critical|life threatening)/', $text)) {
            return 'For a suspected medical emergency, contact local emergency services immediately. I can help navigate supply, stock or order issues, but I cannot provide emergency medical advice.';
        }

        if (preg_match('/(stock|inventory|available|shortage|out of stock)/', $text)) {
            return 'For stock issues, open Stock and check the facility, product and available quantity. If a medicine is unavailable, confirm the stock status and create or follow up the relevant supply request.';
        }

        if (preg_match('/(purchase|order|procurement|profoma|invoice)/', $text)) {
            return 'For procurement help, open Purchase Orders or Profoma Invoice and check the order status, supplier, quantity and requested date. Share the order number and status if you need help tracing a specific order.';
        }

        if (preg_match('/(supplier|vendor|catalogue|contract)/', $text)) {
            return 'Supplier information is available under Suppliers and Supplier Products. You can review contact details, contracts and catalogue records there.';
        }

        if (preg_match('/(login|password|account|access)/', $text)) {
            return 'If you cannot sign in, verify that your email and password are correct. If access is still unavailable, contact the system administrator or use the password reset option shown on the sign-in page.';
        }

        if (preg_match('/(hello|hi|help|hey)/', $text)) {
            return 'Hello! I can help with stock checks, purchase orders, suppliers, accounts and general platform navigation. What would you like help with?';
        }

        return 'I can help with stock, purchase orders, suppliers, facilities and account access. Please describe the issue or include the relevant order, supplier or facility name.';
    }
}
