<?php

namespace App\Http\Controllers;

use App\Services\ReLoopAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class AssistantChatController extends Controller
{
    public function __invoke(Request $request, ReLoopAssistantService $assistant): JsonResponse
    {
        $data = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:12'],
            'messages.*.role' => ['required', 'string', Rule::in(['user', 'model'])],
            'messages.*.text' => ['required', 'string', 'max:1600'],
        ]);

        $messages = collect($data['messages'])
            ->map(fn (array $message) => [
                'role' => $message['role'],
                'text' => trim($message['text']),
            ])
            ->filter(fn (array $message) => $message['text'] !== '')
            ->values();

        if ($messages->isEmpty() || $messages->last()['role'] !== 'user') {
            return response()->json([
                'message' => app()->isLocale('ar')
                    ? 'اكتب سؤالك أولًا وبعدين ابعته.'
                    : 'Write a message before sending it.',
            ], 422);
        }

        try {
            return response()->json(['reply' => $assistant->reply($messages->all())]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => app()->isLocale('ar')
                    ? 'المساعد مش قادر يرد هلا. جرّب مرة ثانية بعد شوي.'
                    : 'The assistant could not reply right now. Please try again shortly.',
            ], 503);
        }
    }
}
