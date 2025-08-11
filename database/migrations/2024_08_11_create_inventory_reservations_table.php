<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('inventory_reservations', function (Blueprint $table) {
            $table->uuid('reservation_id')->primary();
            $table->uuid('order_id');
            $table->unsignedBigInteger('sku_id');
            $table->unsignedInteger('qty');
            $table->enum('status', ['PENDING','CONFIRMED','CANCELLED','EXPIRED']);
            $table->dateTime('expires_at');
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['order_id','sku_id']);
            $table->index(['sku_id','status','expires_at']);
            $table->foreign('sku_id')->references('sku_id')->on('inventory')->cascadeOnUpdate()->restrictOnDelete();
        });
    }
    public function down(): void { Schema::dropIfExists('inventory_reservations'); }
};
