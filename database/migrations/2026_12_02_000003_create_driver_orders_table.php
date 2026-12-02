<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained()->cascadeOnDelete();
            $table->foreignId('place_id')->nullable()->constrained()->nullOnDelete();
            // Kept even if the place is deleted later, so the order still reads.
            $table->string('place_name', 120)->nullable();
            $table->text('items');
            $table->string('customer_name', 60)->nullable();
            $table->string('customer_phone', 20);
            $table->string('note', 200)->nullable();
            $table->string('status', 20)->default('new');   // new | done | cancelled
            $table->string('requester_ip', 45)->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_orders');
    }
};
