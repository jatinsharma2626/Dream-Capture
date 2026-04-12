<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->foreignId('category_id')->nullable()->constrained('blog_categories')->nullOnDelete();
                $table->date('date')->nullable();
                $table->text('description')->nullable();
                $table->string('url')->nullable();
                $table->string('image')->nullable();
                $table->string('image_alt')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            return;
        }

        Schema::table('blogs', function (Blueprint $table) {
            if (Schema::hasColumn('blogs', 'name') && ! Schema::hasColumn('blogs', 'title')) {
                $table->renameColumn('name', 'title');
            }
        });

        Schema::table('blogs', function (Blueprint $table) {
            if (! Schema::hasColumn('blogs', 'category_id')) {
                $table->foreignId('category_id')->nullable()->after('title')->constrained('blog_categories')->nullOnDelete();
            }

            if (! Schema::hasColumn('blogs', 'date')) {
                $table->date('date')->nullable()->after('category_id');
            }

            if (! Schema::hasColumn('blogs', 'image')) {
                $table->string('image')->nullable()->after('url');
            }

            if (! Schema::hasColumn('blogs', 'image_alt')) {
                $table->string('image_alt')->nullable()->after('image');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('blogs')) {
            return;
        }

        Schema::table('blogs', function (Blueprint $table) {
            if (Schema::hasColumn('blogs', 'category_id')) {
                $table->dropConstrainedForeignId('category_id');
            }

            if (Schema::hasColumn('blogs', 'image_alt')) {
                $table->dropColumn('image_alt');
            }

            if (Schema::hasColumn('blogs', 'image')) {
                $table->dropColumn('image');
            }

            if (Schema::hasColumn('blogs', 'date')) {
                $table->dropColumn('date');
            }
        });

        Schema::table('blogs', function (Blueprint $table) {
            if (Schema::hasColumn('blogs', 'title') && ! Schema::hasColumn('blogs', 'name')) {
                $table->renameColumn('title', 'name');
            }
        });
    }
};
