<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 32)->unique();
            $table->string('customer_name', 120);
            $table->string('email', 160);
            $table->string('phone', 30);
            $table->string('address', 300);
            $table->json('items');
            $table->unsignedBigInteger('total_vnd');
            $table->unsignedBigInteger('paid_amount')->default(0);
            $table->string('status', 24)->default('pending'); // pending | underpaid | paid | cancelled
            $table->unsignedBigInteger('sepay_transaction_id')->nullable()->unique();
            $table->string('sepay_reference_code', 100)->nullable();
            $table->string('sepay_gateway', 64)->nullable();
            $table->json('sepay_payload')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
