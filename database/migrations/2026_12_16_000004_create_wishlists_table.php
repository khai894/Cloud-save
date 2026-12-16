<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('product_sku', 40);
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['user_id', 'product_sku']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
