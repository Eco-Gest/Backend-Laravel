<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tag_post', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tag_id')->constrained(
                table: 'tags',
                indexName: 'tag_id',
            )->cascadeOnDelete();
            $table->foreignId('post_id')->constrained(
                table: 'posts',
                indexName: 'post_id',
            )->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tag_post');
    }
};
