<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_saves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('slot_name', 32);
            $table->unsignedInteger('version')->default(1);
            $table->unsignedInteger('turn_number')->default(0);
            $table->json('resources');
            $table->json('sanity_state')->nullable();
            $table->string('r2_path');
            $table->char('checksum', 64);
            $table->unsignedInteger('file_size');
            $table->timestamps();

            $table->unique(['user_id', 'slot_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_saves');
    }
};
