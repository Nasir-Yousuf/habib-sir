<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TravelAiMessage;
use App\Services\TravelAiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TravelAiController extends Controller
{
    public function __construct(
        private readonly TravelAiService $travelAiService
    ) {}

    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'current_page' => ['nullable', 'string', 'max:200'],
            'history' => ['nullable', 'array', 'max:10'],
            'history.*.role' => ['required_with:history', 'in:user,model'],
            'history.*.text' => ['required_with:history', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        if ($user) {
            $history = TravelAiMessage::where('user_id', $user->id)
                ->latest('id')
                ->limit(8)
                ->get(['role', 'message'])
                ->reverse()
                ->map(fn (TravelAiMessage $m): array => [
                    'role' => $m->role,
                    'text' => $m->message,
                ])
                ->values()
                ->all();
        } else {
            // Read guest conversation history from server session (preventing client-forged model turns)
            $history = $request->session()->get('travel_ai_guest_history', []);
        }

        $result = $this->travelAiService->ask(
            $validated['message'],
            $history,
            $validated['current_page'] ?? null
        );

        if ($user) {
            $pageUrl = $validated['current_page'] ?? null;

            TravelAiMessage::create([
                'user_id' => $user->id,
                'role' => 'user',
                'message' => $validated['message'],
                'page_url' => $pageUrl,
            ]);

            TravelAiMessage::create([
                'user_id' => $user->id,
                'role' => 'model',
                'message' => $result['reply'],
                'page_url' => $pageUrl,
            ]);
        } else {
            $history[] = ['role' => 'user', 'text' => $validated['message']];
            $history[] = ['role' => 'model', 'text' => $result['reply'], 'source' => $result['source']];
            $request->session()->put('travel_ai_guest_history', array_slice($history, -12));
        }

        return response()->json([
            'reply' => $result['reply'],
            'display_text' => $result['display_text'],
            'cards' => $result['cards'],
            'actions' => $result['actions'],
            'configured' => $result['configured'],
            'source' => $result['source'],
            'fallback_reason' => $result['fallback_reason'] ?? null,
            'persisted' => (bool) $user,
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            $guestMessages = collect($request->session()->get('travel_ai_guest_history', []))
                ->map(function (array $item): array {
                    $role = ($item['role'] ?? 'user') === 'model' ? 'model' : 'user';
                    $text = (string) ($item['text'] ?? '');

                    if ($role === 'model' && $text !== '') {
                        $meta = $this->travelAiService->buildReplyMetadata($text);
                        $source = ($item['source'] ?? null) === 'fallback'
                            ? 'fallback'
                            : (($item['source'] ?? null) === 'gemini' ? 'gemini' : $this->travelAiService->inferReplySource($text));

                        return [
                            'role' => 'model',
                            'text' => $text,
                            'display_text' => $meta['display_text'],
                            'cards' => $meta['cards'],
                            'actions' => $meta['actions'],
                            'source' => $source,
                        ];
                    }

                    return [
                        'role' => $role,
                        'text' => $text,
                    ];
                })
                ->values()
                ->all();

            return response()->json([
                'authenticated' => false,
                'messages' => $guestMessages,
            ]);
        }

        $messages = TravelAiMessage::where('user_id', $user->id)
            ->latest('id')
            ->limit(50)
            ->get(['id', 'role', 'message', 'created_at'])
            ->reverse()
            ->map(function (TravelAiMessage $m): array {
                $row = [
                    'id' => $m->id,
                    'role' => $m->role,
                    'text' => $m->message,
                    'created_at' => $m->created_at?->toIso8601String(),
                ];

                if ($m->role === 'model' && trim((string) $m->message) !== '') {
                    $meta = $this->travelAiService->buildReplyMetadata((string) $m->message);
                    $row['display_text'] = $meta['display_text'];
                    $row['cards'] = $meta['cards'];
                    $row['actions'] = $meta['actions'];
                    $row['source'] = $this->travelAiService->inferReplySource((string) $m->message);
                }

                return $row;
            })
            ->values()
            ->all();

        return response()->json([
            'authenticated' => true,
            'messages' => $messages,
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            $request->session()->forget('travel_ai_guest_history');

            return response()->json(['cleared' => true]);
        }

        TravelAiMessage::where('user_id', $user->id)->delete();

        return response()->json(['cleared' => true]);
    }
}
