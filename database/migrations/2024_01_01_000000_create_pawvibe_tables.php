<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Setara dengan docs/database.sql
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('owners', function (Blueprint $t) {
            $t->bigIncrements('owner_id');
            $t->string('name', 120);
            $t->string('phone', 30)->nullable()->unique('uq_owners_phone');
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('pet_types', function (Blueprint $t) {
            $t->smallIncrements('pet_type_id');
            $t->string('code', 30)->unique('uq_pet_types_code');
            $t->string('name', 80);
        });

        Schema::create('pets', function (Blueprint $t) {
            $t->bigIncrements('pet_id');
            $t->unsignedBigInteger('owner_id');
            $t->unsignedSmallInteger('pet_type_id');
            $t->string('name', 100);
            $t->timestamp('created_at')->useCurrent();
            $t->index('owner_id', 'idx_pets_owner');
            $t->foreign('owner_id')->references('owner_id')->on('owners')->cascadeOnDelete();
            $t->foreign('pet_type_id')->references('pet_type_id')->on('pet_types');
        });

        Schema::create('veterinarians', function (Blueprint $t) {
            $t->bigIncrements('veterinarian_id');
            $t->string('name', 120);
            $t->string('specialty', 120)->nullable();
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('consultation_topics', function (Blueprint $t) {
            $t->smallIncrements('topic_id');
            $t->string('code', 30)->unique('uq_consultation_topics_code');
            $t->string('name', 120);
        });

        Schema::create('appointments', function (Blueprint $t) {
            $t->bigIncrements('appointment_id');
            $t->unsignedBigInteger('owner_id');
            $t->unsignedBigInteger('pet_id')->nullable();
            $t->unsignedSmallInteger('pet_type_id');
            $t->unsignedBigInteger('veterinarian_id');
            $t->unsignedSmallInteger('topic_id')->nullable();
            $t->dateTime('appointment_time');
            $t->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
            $t->timestamp('created_at')->useCurrent();
            $t->index('owner_id', 'idx_appointments_owner');
            $t->index(['veterinarian_id', 'appointment_time'], 'idx_appointments_vet_time');
            $t->index(['status', 'appointment_time'], 'idx_appointments_status_time');
            $t->foreign('owner_id')->references('owner_id')->on('owners');
            $t->foreign('pet_id')->references('pet_id')->on('pets')->nullOnDelete();
            $t->foreign('pet_type_id')->references('pet_type_id')->on('pet_types');
            $t->foreign('veterinarian_id')->references('veterinarian_id')->on('veterinarians');
            $t->foreign('topic_id')->references('topic_id')->on('consultation_topics')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('consultation_topics');
        Schema::dropIfExists('veterinarians');
        Schema::dropIfExists('pets');
        Schema::dropIfExists('pet_types');
        Schema::dropIfExists('owners');
    }
};
