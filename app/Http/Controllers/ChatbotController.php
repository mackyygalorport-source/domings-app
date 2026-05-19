<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    private function buildSystemPrompt(): string
    {
        $user = Auth::user();

        return config('services.groq.system_prompt') . "\n\n" .
            "Current user:\n" .
            "- Name: {$user->name}\n" .
            "- Email: {$user->email}\n\n" .
            "Today: " . now()->format('F j, Y g:i A') . "\n\n" .
            "Here is the current user data in JSON format:\n" .
            "```json\n" . $user->toJson() . "\n```\n\n" .
            "Use this data to answer any questions about the current user.";
    }

    public function message(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'history' => 'array',
        ]);

        $userMessage = $request->input('message');
        $history     = $request->input('history', []);
        $history[]   = ['role' => 'user', 'content' => $userMessage];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.groq.key'),
                'Content-Type'  => 'application/json',
            ])->post('https://api.groq.com/openai/v1/chat/completions', [
                'model'       => config('services.groq.model'),
                'max_tokens'  => 1024,
                'temperature' => 0.7,
                'messages'    => array_merge(
                    [['role' => 'system', 'content' => $this->buildSystemPrompt()]],
                    $history
                ),
            ]);

            if ($response->failed()) {
                \Log::error('Groq Error', [
                    'status' => $response->status(),
                    'body'   => $response->json(),
                ]);
            
                return response()->json([
                    'success' => false,
                    'message' => 'AI service unavailable. Please try again.',
                ], 503);
            }

            $aiMessage = $response->json('choices.0.message.content');

            return response()->json([
                'success' => true,
                'message' => $aiMessage,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}