<?php

namespace App\Http\Controllers;

use App\Models\CallSignal;
use App\Models\ConsultationCall;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Support\ChatImageStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ChatController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $me = $request->user();
        $conversations = $this->conversationsFor($me);

        $wantsNew = $me->isUser() && $request->boolean('new');
        if ($conversations->isNotEmpty() && ! $wantsNew) {
            return redirect()->route('chat.show', $conversations->first());
        }

        return $this->render($me, $conversations, null);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $me = $request->user();
        $this->authorizeParticipant($conversation, $me);

        return $this->render($me, $this->conversationsFor($me), $conversation);
    }

    /** Sajikan foto chat yang tersimpan terenkripsi — hanya untuk peserta percakapan. */
    public function image(Request $request, Conversation $conversation, Message $message): Response
    {
        $this->authorizeParticipant($conversation, $request->user());
        abort_unless((int) $message->conversation_id === (int) $conversation->id, 404);

        $image = $message->image_path ? (new ChatImageStore)->read($message->image_path) : null;
        abort_if($image === null, 404);

        return response($image['bytes'], 200, [
            'Content-Type' => $image['mime'],
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** Pemilik hewan memulai (atau membuka kembali) konsultasi dengan seorang dokter. */
    public function start(Request $request): JsonResponse
    {
        $me = $request->user();
        $data = $request->validate([
            'dokter_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', User::ROLE_DOKTER)],
            'pet_name' => ['required', 'string', 'max:100'],
            'pet_type' => ['required', Rule::in(['cat', 'dog', 'rabbit', 'exotic'])],
        ], [
            'dokter_id.required' => 'Pilih dokter hewan terlebih dahulu.',
            'dokter_id.exists' => 'Dokter tidak ditemukan.',
            'pet_name.required' => 'Nama hewan wajib diisi.',
        ]);

        $conversation = Conversation::firstOrCreate(
            ['user_id' => $me->id, 'dokter_id' => $data['dokter_id'], 'pet_name' => trim($data['pet_name'])],
            ['pet_type' => $data['pet_type']]
        );

        return response()->json(['url' => route('chat.show', $conversation)]);
    }

    /** Dipanggil berkala oleh browser: pesan baru, status panggilan, dan sinyal WebRTC. */
    public function poll(Request $request, Conversation $conversation): JsonResponse
    {
        $me = $request->user();
        $this->authorizeParticipant($conversation, $me);

        $after = (int) $request->query('after', 0);
        $signalAfter = (int) $request->query('signal', 0);
        $trackedId = (int) $request->query('call', 0);

        ConsultationCall::expireStale($conversation->id);

        $messages = $conversation->messages()
            ->where('id', '>', $after)
            ->orderBy('id')
            ->limit(100)
            ->get();

        $current = ConsultationCall::where('conversation_id', $conversation->id)
            ->whereIn('status', ['ringing', 'active'])
            ->latest('id')
            ->first();
        $tracked = $trackedId > 0
            ? ConsultationCall::where('conversation_id', $conversation->id)->find($trackedId)
            : null;

        $call = $tracked ?: $current;

        $callIds = [];
        if ($current) {
            $callIds[] = $current->id;
        }
        if ($tracked) {
            $callIds[] = $tracked->id;
        }
        $signals = $callIds
            ? CallSignal::whereIn('call_id', array_unique($callIds))
                ->where('to_id', $me->id)
                ->where('id', '>', $signalAfter)
                ->orderBy('id')
                ->get()
            : collect();

        return response()->json([
            'messages' => $messages->map(fn (Message $m) => $this->messageJson($m))->values(),
            'call' => $call ? $call->toPayload() : null,
            'signals' => $signals->map(fn (CallSignal $s) => [
                'id' => $s->id,
                'call_id' => $s->call_id,
                'from_id' => $s->from_id,
                'type' => $s->type,
                'payload' => $s->payload,
            ])->values(),
            'prescription' => $conversation->fresh()->prescription,
        ]);
    }

    public function send(Request $request, Conversation $conversation): JsonResponse
    {
        $me = $request->user();
        $this->authorizeParticipant($conversation, $me);

        $data = $request->validate([
            'body' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ], [
            'image.mimes' => 'Foto harus berformat JPG, PNG, WEBP, atau GIF.',
            'image.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $body = isset($data['body']) ? trim($data['body']) : '';
        if ($body === '' && ! $request->hasFile('image')) {
            throw ValidationException::withMessages(['body' => 'Pesan tidak boleh kosong.']);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            // Kompres, lalu enkripsi foto ke storage privat (tidak bisa diakses langsung)
            $imagePath = (new ChatImageStore)->store($request->file('image'));
        }

        $message = $conversation->messages()->create([
            'sender_id' => $me->id,
            'body' => $body !== '' ? $body : null,
            'image_path' => $imagePath,
        ]);

        return response()->json($this->messageJson($message), 201);
    }

    /** Catatan SOAP dan resep — hanya dokter pada percakapan tersebut. */
    public function notes(Request $request, Conversation $conversation): JsonResponse
    {
        $me = $request->user();
        abort_unless($conversation->dokter_id === $me->id, 403, 'Hanya dokter yang dapat mengubah catatan klinis.');

        $data = $request->validate([
            'soap_notes' => ['nullable', 'string', 'max:5000'],
            'prescription' => ['nullable', 'string', 'max:5000'],
            'send' => ['nullable', 'boolean'],
        ]);

        $conversation->update([
            'soap_notes' => $data['soap_notes'] ?? null,
            'prescription' => $data['prescription'] ?? null,
        ]);

        $message = null;
        $rx = trim((string) ($data['prescription'] ?? ''));
        if (! empty($data['send']) && $rx !== '') {
            $message = $conversation->messages()->create([
                'sender_id' => $me->id,
                'body' => "Resep digital:\n".$rx,
            ]);
        }

        return response()->json(['ok' => true, 'message' => $message ? $this->messageJson($message) : null]);
    }

    // ---------------------------------------------------------------------

    private function authorizeParticipant(Conversation $conversation, User $me): void
    {
        abort_unless($conversation->includes($me), 403, 'Anda bukan peserta percakapan ini.');
    }

    private function conversationsFor(User $me)
    {
        $column = $me->isDokter() ? 'dokter_id' : 'user_id';

        return Conversation::where($column, $me->id)
            ->with(['user:id,name', 'dokter:id,name', 'latestMessage'])
            ->orderByDesc('updated_at')
            ->get();
    }

    private function messageJson(Message $m): array
    {
        return [
            'id' => $m->id,
            'sender_id' => $m->sender_id,
            'body' => $m->body,
            'image_url' => $m->image_path
                ? route('chat.image', ['conversation' => $m->conversation_id, 'message' => $m->id])
                : null,
            'created_at' => $m->created_at ? $m->created_at->toIso8601String() : null,
        ];
    }

    private function render(User $me, $conversations, ?Conversation $active): View
    {
        $config = [
            'me' => ['id' => $me->id, 'name' => $me->name, 'role' => $me->role],
            'csrf' => csrf_token(),
            'ice' => [['urls' => 'stun:stun.l.google.com:19302']],
            'urls' => [
                'index' => route('chat'),
                'start' => route('chat.start'),
                'callBase' => url('/calls'),
            ],
            'conversations' => $conversations->map(function (Conversation $c) use ($me) {
                $partner = $c->partnerFor($me);
                $last = $c->latestMessage;

                return [
                    'id' => $c->id,
                    'url' => route('chat.show', $c),
                    'partner_name' => $partner->name,
                    'pet_name' => $c->pet_name,
                    'pet_type' => $c->pet_type,
                    'last_body' => $last ? ($last->body ? Str::limit($last->body, 60) : 'Foto') : null,
                    'last_at' => $last && $last->created_at ? $last->created_at->toIso8601String() : null,
                ];
            })->values(),
            'doctors' => $me->isUser()
                ? User::where('role', User::ROLE_DOKTER)->orderBy('name')->get(['id', 'name'])
                : [],
            'active' => null,
            'messages' => [],
        ];

        if ($active) {
            $partner = $active->partnerFor($me);
            $config['active'] = [
                'id' => $active->id,
                'pet_name' => $active->pet_name,
                'pet_type' => $active->pet_type,
                'soap_notes' => $me->isDokter() ? $active->soap_notes : null,
                'prescription' => $active->prescription,
                'partner' => [
                    'id' => $partner->id,
                    'name' => $partner->name,
                    'role' => $partner->role,
                    'subtitle' => $partner->isDokter() ? 'Dokter Hewan' : 'Pemilik Hewan',
                ],
            ];
            $config['urls'] += [
                'poll' => route('chat.poll', $active),
                'messages' => route('chat.messages', $active),
                'notes' => route('chat.notes', $active),
                'calls' => route('chat.calls', $active),
            ];
            $config['messages'] = $active->messages()
                ->latest('id')
                ->limit(200)
                ->get()
                ->reverse()
                ->values()
                ->map(fn (Message $m) => $this->messageJson($m));
        }

        return view('chat', ['config' => $config]);
    }
}
