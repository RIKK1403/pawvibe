<?php

namespace Tests\Feature;

use App\Models\CallSignal;
use App\Models\ConsultationCall;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EncryptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_data_sensitif_terenkripsi_di_database(): void
    {
        [$owner, $dokter] = $this->makeUsers();

        $conversation = Conversation::create([
            'user_id' => $owner->id,
            'dokter_id' => $dokter->id,
            'pet_name' => 'Milo',
            'pet_type' => 'cat',
            'soap_notes' => 'Catatan SOAP rahasia',
            'prescription' => 'Resep rahasia',
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => $owner->id,
            'body' => 'Pesan rahasia',
        ]);

        $call = ConsultationCall::create([
            'conversation_id' => $conversation->id,
            'caller_id' => $owner->id,
            'callee_id' => $dokter->id,
            'type' => 'video',
            'status' => 'ringing',
        ]);

        $signal = CallSignal::create([
            'call_id' => $call->id,
            'from_id' => $owner->id,
            'to_id' => $dokter->id,
            'type' => 'offer',
            'payload' => ['type' => 'offer', 'sdp' => 'v=0 rahasia'],
        ]);

        $this->assertNotSame('Pesan rahasia', DB::table('messages')->where('id', $message->id)->value('body'));
        $this->assertSame('Pesan rahasia', $message->fresh()->body);

        $rawConversation = DB::table('conversations')->where('id', $conversation->id)->first();
        $this->assertNotSame('Catatan SOAP rahasia', $rawConversation->soap_notes);
        $this->assertNotSame('Resep rahasia', $rawConversation->prescription);
        $this->assertSame('Catatan SOAP rahasia', $conversation->fresh()->soap_notes);
        $this->assertSame('Resep rahasia', $conversation->fresh()->prescription);

        $rawSignal = DB::table('call_signals')->where('id', $signal->id)->value('payload');
        $this->assertStringNotContainsString('v=0 rahasia', $rawSignal);
        $this->assertSame('v=0 rahasia', $signal->fresh()->payload['sdp']);
    }

    public function test_foto_chat_terenkripsi_dan_hanya_peserta_bisa_melihat(): void
    {
        Storage::fake('local');

        [$owner, $dokter] = $this->makeUsers();
        $outsider = User::create([
            'name' => 'Orang Lain',
            'email' => 'outsider@example.test',
            'password' => 'password',
            'role' => User::ROLE_USER,
        ]);

        $conversation = Conversation::create([
            'user_id' => $owner->id,
            'dokter_id' => $dokter->id,
            'pet_name' => 'Milo',
            'pet_type' => 'cat',
        ]);

        $response = $this->actingAs($owner)->post(
            route('chat.messages', $conversation),
            ['image' => UploadedFile::fake()->image('gejala.jpg', 800, 600)],
            ['Accept' => 'application/json'],
        );

        $response->assertCreated();
        $imageUrl = $response->json('image_url');
        $this->assertNotNull($imageUrl);

        $message = Message::findOrFail($response->json('id'));
        $this->assertStringStartsWith('chat/', $message->image_path);
        $this->assertStringEndsWith('.enc', $message->image_path);

        $rawFile = Storage::disk('local')->get($message->image_path);
        $this->assertStringStartsWith('eyJ', $rawFile);
        $this->assertStringNotContainsString('JFIF', $rawFile);

        $this->actingAs($owner)->get($imageUrl)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');

        $this->actingAs($dokter)->get($imageUrl)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');

        $this->actingAs($outsider)->get($imageUrl)->assertForbidden();

        auth()->logout();
        $this->get($imageUrl)->assertRedirect(route('login'));
    }

    public function test_migration_mengenkripsi_data_lama_yang_sudah_ada(): void
    {
        [$owner, $dokter] = $this->makeUsers();
        $now = now();

        $conversationId = DB::table('conversations')->insertGetId([
            'user_id' => $owner->id,
            'dokter_id' => $dokter->id,
            'pet_name' => 'Milo Lama',
            'pet_type' => 'cat',
            'soap_notes' => 'Catatan SOAP lama',
            'prescription' => 'Resep lama',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $messageId = DB::table('messages')->insertGetId([
            'conversation_id' => $conversationId,
            'sender_id' => $owner->id,
            'body' => 'Pesan lama',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $callId = DB::table('consultation_calls')->insertGetId([
            'conversation_id' => $conversationId,
            'caller_id' => $owner->id,
            'callee_id' => $dokter->id,
            'type' => 'video',
            'status' => 'ended',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $signalId = DB::table('call_signals')->insertGetId([
            'call_id' => $callId,
            'from_id' => $owner->id,
            'to_id' => $dokter->id,
            'type' => 'offer',
            'payload' => json_encode(['type' => 'offer', 'sdp' => 'v=0 lama']),
            'created_at' => $now,
        ]);

        $migration = require database_path('migrations/2026_12_09_000001_encrypt_sensitive_columns.php');
        $migration->up();

        $rawConversation = DB::table('conversations')->where('id', $conversationId)->first();
        $this->assertNotSame('Catatan SOAP lama', $rawConversation->soap_notes);
        $this->assertNotSame('Resep lama', $rawConversation->prescription);
        $this->assertSame('Catatan SOAP lama', Conversation::find($conversationId)->soap_notes);
        $this->assertSame('Resep lama', Conversation::find($conversationId)->prescription);

        $this->assertNotSame('Pesan lama', DB::table('messages')->where('id', $messageId)->value('body'));
        $this->assertSame('Pesan lama', Message::find($messageId)->body);

        $rawSignal = DB::table('call_signals')->where('id', $signalId)->value('payload');
        $this->assertStringNotContainsString('v=0 lama', $rawSignal);
        $this->assertSame('v=0 lama', CallSignal::find($signalId)->payload['sdp']);

        // Dijalankan ulang tidak boleh mengenkripsi ciphertext dua kali.
        $before = $rawConversation->soap_notes;
        $migration->up();
        $this->assertSame($before, DB::table('conversations')->where('id', $conversationId)->value('soap_notes'));
        $this->assertSame('Catatan SOAP lama', Conversation::find($conversationId)->soap_notes);
    }

    private function makeUsers(): array
    {
        $owner = User::create([
            'name' => 'Pemilik Uji',
            'email' => 'owner@example.test',
            'password' => 'password',
            'role' => User::ROLE_USER,
        ]);

        $dokter = User::create([
            'name' => 'Dokter Uji',
            'email' => 'dokter@example.test',
            'password' => 'password',
            'role' => User::ROLE_DOKTER,
        ]);

        return [$owner, $dokter];
    }
}
