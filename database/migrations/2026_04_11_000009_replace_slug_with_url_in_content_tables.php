<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('projects', 'slug')) {
            DB::table('projects')
                ->whereNull('url')
                ->orWhere('url', '')
                ->update([
                    'url' => DB::raw('slug'),
                ]);

            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('slug');
            });
        }

        if (Schema::hasColumn('services', 'slug')) {
            DB::table('services')
                ->whereNull('url')
                ->orWhere('url', '')
                ->update([
                    'url' => DB::raw('slug'),
                ]);

            Schema::table('services', function (Blueprint $table) {
                $table->dropColumn('slug');
            });
        }

        if (! Schema::hasColumn('testimonials', 'url')) {
            Schema::table('testimonials', function (Blueprint $table) {
                $table->string('url')->nullable()->after('metric_label');
            });
        }

        if (Schema::hasColumn('testimonials', 'slug')) {
            DB::table('testimonials')
                ->whereNull('url')
                ->orWhere('url', '')
                ->update([
                    'url' => DB::raw('slug'),
                ]);

            Schema::table('testimonials', function (Blueprint $table) {
                $table->dropColumn('slug');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('projects', 'slug')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('image_alt');
            });

            DB::table('projects')
                ->whereNull('slug')
                ->orWhere('slug', '')
                ->update([
                    'slug' => DB::raw('url'),
                ]);
        }

        if (! Schema::hasColumn('services', 'slug')) {
            Schema::table('services', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('url');
            });

            DB::table('services')
                ->whereNull('slug')
                ->orWhere('slug', '')
                ->update([
                    'slug' => DB::raw('url'),
                ]);
        }

        if (! Schema::hasColumn('testimonials', 'slug')) {
            Schema::table('testimonials', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('image_alt');
            });

            DB::table('testimonials')
                ->whereNull('slug')
                ->orWhere('slug', '')
                ->update([
                    'slug' => DB::raw('url'),
                ]);
        }
    }
};
