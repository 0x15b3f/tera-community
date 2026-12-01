<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('place_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('place_id')->constrained()->cascadeOnDelete();
            $table->string('reason', 20);              // wrong_phone | closed | other
            $table->string('note', 300)->nullable();
            $table->string('reporter_ip', 45)->nullable();
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();
            $table->index(['place_id', 'handled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('place_reports');
    }
};
