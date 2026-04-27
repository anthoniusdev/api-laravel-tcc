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
        Schema::create('health_professionals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('email');
            $table->timestamp('phone_verified_at')->nullable();
            $table->string('photo_profile_path')->nullable();
            $table->string('cpf')->unique();
            $table->string('bio')->nullable();
            $table->string('registration_type')->nullable(); // Verificar o que pode ter aqui
            $table->string('professional_registration_number');
            $table->string('specialty')->nullable();
            $table->integer('years_of_experience')->nullable();
            $table->timestamps();
        });

        Schema::create('clinic_health_professional', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('health_professional_id')->constrained('health_professionals')->onDelete('cascade');
            $table->foreignUuid('clinic_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinic_health_professional');
        Schema::dropIfExists('health_professionals');
    }
};
