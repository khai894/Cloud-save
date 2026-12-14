<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('save_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_save_id')->constrained('game_saves')->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->unsignedInteger('turn_number');
            $table->string('r2_path');
            $table->char('checksum', 64);
            $table->string('note')->nullable();
            $table->boolean('is_milestone')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['game_save_id', 'version']);
            $table->index(['game_save_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('save_snapshots');
    }
};
