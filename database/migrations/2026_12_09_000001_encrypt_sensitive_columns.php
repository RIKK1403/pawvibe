<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

/**
 * Enkripsi data sensitif yang sudah ada (jika ada) sebelum model memakai cast encrypted.
 *
 * Nilai yang sudah terenkripsi dilewati, jadi migration ini aman dijalankan ulang.
 * APP_KEY harus dijaga: jika APP_KEY berubah, data terenkripsi tidak bisa dibaca.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->transform('messages', 'body', true);
        $this->transform('conversations', 'soap_notes', true);
        $this->transform('conversations', 'prescription', true);
        $this->transform('call_signals', 'payload', true);
    }

    public function down(): void
    {
        $this->transform('messages', 'body', false);
        $this->transform('conversations', 'soap_notes', false);
        $this->transform('conversations', 'prescription', false);
        $this->transform('call_signals', 'payload', false);
    }

    private function transform(string $table, string $column, bool $encrypt): void
    {
        DB::table($table)
            ->select('id', $column)
            ->whereNotNull($column)
            ->orderBy('id')
            ->chunkById(100, function ($rows) use ($table, $column, $encrypt) {
                foreach ($rows as $row) {
                    $value = $row->{$column};
                    if (! is_string($value) || $value === '') {
                        continue;
                    }

                    if ($encrypt) {
                        if ($this->isEncrypted($value)) {
                            continue;
                        }

                        DB::table($table)->where('id', $row->id)->update([
                            $column => Crypt::encryptString($value),
                        ]);
                    } else {
                        try {
                            $plain = Crypt::decryptString($value);
                        } catch (Throwable) {
                            continue;
                        }

                        DB::table($table)->where('id', $row->id)->update([
                            $column => $plain,
                        ]);
                    }
                }
            });
    }

    private function isEncrypted(string $value): bool
    {
        try {
            Crypt::decryptString($value);

            return true;
        } catch (Throwable) {
            return false;
        }
    }
};
