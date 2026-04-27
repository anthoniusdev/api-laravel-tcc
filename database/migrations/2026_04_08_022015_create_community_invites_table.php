<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('community_invites', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('community_id');
            $table->uuid('inviter_id');
            $table->uuid('invitee_id');
            $table->enum('status', ['pending', 'accepted', 'declined'])->default('pending');
            $table->foreign('community_id')->references('id')->on('communities')->onDelete('cascade');
            $table->foreign('inviter_id')->references('id')->on('guardians')->onDelete('cascade');
            $table->foreign('invitee_id')->references('id')->on('guardians')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('community_invites');
    }
};
