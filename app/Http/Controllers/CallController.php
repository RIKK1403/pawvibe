<?php

namespace App\Http\Controllers;

use App\Models\CallSignal;
use App\Models\Conversation;
use App\Models\ConsultationCall;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CallController extends Controller
{
    public function start(Request $request, Conversation $conversation): JsonResponse
    {
        $me = $request->user();
        abort_unless($conversation->includes($me), 403, 'Anda bukan peserta percakapan ini.');

        $data = $request->validate(['type' => ['required', 'in:voice,video']]);

        ConsultationCall::expireStale($conversation->id);

        $busy = ConsultationCall::where('conversation_id', $conversation->id)
            ->whereIn('status', ['ringing', 'active'])
            ->exists();
        if ($busy) {
            return response()->json(['message' => 'Masih ada panggilan yang berjalan di percakapan ini.'], 409);
        }

        $other = $conversation->partnerFor($me);
        $call = ConsultationCall::create([
            'conversation_id' => $conversation->id,
            'caller_id' => $me->id,
            'callee_id' => $other->id,
            'type' => $data['type'],
            'status' => 'ringing',
        ]);

        return response()->json($call->toPayload(), 201);
    }

    public function accept(Request $request, ConsultationCall $call): JsonResponse
    {
        $me = $request->user();
        abort_unless($call->callee_id === $me->id, 403, 'Hanya penerima panggilan yang dapat menerima.');

        if ($call->status !== 'ringing') {
            return response()->json(['message' => 'Panggilan sudah tidak aktif.'], 409);
        }

        $call->update(['status' => 'active', 'answered_at' => now()]);

        return response()->json($call->toPayload());
    }

    public function decline(Request $request, ConsultationCall $call): JsonResponse
    {
        $me = $request->user();
        abort_unless($call->callee_id === $me->id, 403, 'Hanya penerima panggilan yang dapat menolak.');

        if ($call->status === 'ringing') {
            $call->update(['status' => 'declined', 'ended_at' => now()]);
            $call->signals()->delete();
        }

        return response()->json($call->toPayload());
    }

    public function end(Request $request, ConsultationCall $call): JsonResponse
    {
        abort_unless($call->involves($request->user()), 403);

        if ($call->isOpen()) {
            $call->update(['status' => 'ended', 'ended_at' => now()]);
            $call->signals()->delete();
        }

        return response()->json($call->toPayload());
    }

    /** Meneruskan offer / answer / ICE candidate ke lawan bicara. */
    public function signal(Request $request, ConsultationCall $call): JsonResponse
    {
        $me = $request->user();
        abort_unless($call->involves($me), 403);

        $data = $request->validate([
            'type' => ['required', 'in:offer,answer,candidate'],
            'payload' => ['required', 'array'],
        ]);

        if (! $call->isOpen()) {
            return response()->json(['message' => 'Panggilan sudah berakhir.'], 409);
        }

        CallSignal::create([
            'call_id' => $call->id,
            'from_id' => $me->id,
            'to_id' => $call->caller_id === $me->id ? $call->callee_id : $call->caller_id,
            'type' => $data['type'],
            'payload' => $data['payload'],
        ]);

        return response()->json(['ok' => true]);
    }
}
