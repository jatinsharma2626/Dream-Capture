<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_socials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('social_id')->constrained('socials')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['team_id', 'social_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_socials');
    }
};
