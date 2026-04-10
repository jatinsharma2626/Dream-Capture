<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->text('quote')->nullable()->after('description');
            $table->string('role')->nullable()->after('quote');
            $table->string('metric')->nullable()->after('role');
            $table->string('metric_label')->nullable()->after('metric');
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropColumn(['quote', 'role', 'metric', 'metric_label']);
        });
    }
};
