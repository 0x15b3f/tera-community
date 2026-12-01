<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('places', function (Blueprint $table) {
            // approved | pending | rejected. Places added by owners start as
            // pending and only show on the site after an admin approves them.
            $table->string('status', 20)->default('approved')->after('is_active');
            $table->string('submitter_name', 120)->nullable()->after('status');
            $table->string('submitter_phone', 30)->nullable()->after('submitter_name');
            $table->timestamp('submitted_at')->nullable()->after('submitter_phone');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('places', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'submitter_name', 'submitter_phone', 'submitted_at']);
        });
    }
};
