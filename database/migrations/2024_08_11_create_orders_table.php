<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('uuid')->primary();
            $table->string('idempotency_key', 80)->nullable()->unique();
            $table->enum('status', ['PENDING','RESERVED','REJECTED','CONFIRMED'])->index();
            $table->json('items');
            $table->json('rejection')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('orders'); }
};
