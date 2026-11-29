<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('author')->default('مجتمع تيره');
            $t->string('kind')->default('news');
            $t->text('body');
            $t->string('source')->nullable();
            $t->unsignedInteger('likes')->default(0);
            $t->unsignedInteger('comments_count')->default(0);
            $t->string('image_path')->nullable();
            $t->boolean('is_published')->default(true);
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
