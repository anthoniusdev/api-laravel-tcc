<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('status_community_posts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('community_post_id');
            $table->uuid('guardian_id');
            $table->enum('status', ['unread', 'read']);
            $table->foreign('community_post_id')->references('id')->on('community_posts')->onDelete('cascade');
            $table->foreign('guardian_id')->references('id')->on('guardians')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('status_community_posts');
    }
};
