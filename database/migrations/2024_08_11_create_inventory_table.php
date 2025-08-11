<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('inventory', function (Blueprint $table) {
            $table->unsignedBigInteger('sku_id')->primary();
            $table->unsignedInteger('available');
            $table->unsignedInteger('reserved')->default(0);
            $table->unsignedBigInteger('price_minor')->default(0); // price in minor units
            $table->unsignedInteger('version')->default(0);
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }
    public function down(): void { Schema::dropIfExists('inventory'); }
};
