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
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'subtitle')) {
                $table->string('subtitle')->nullable()->after('title');
            }
            if (!Schema::hasColumn('projects', 'slug')) {
                $table->string('slug')->nullable()->after('subtitle');
            }
            if (!Schema::hasColumn('projects', 'category')) {
                $table->string('category')->nullable()->after('slug');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'category')) {
                $table->dropColumn('category');
            }
            if (Schema::hasColumn('projects', 'slug')) {
                $table->dropColumn('slug');
            }
            if (Schema::hasColumn('projects', 'subtitle')) {
                $table->dropColumn('subtitle');
            }
        });
    }
};
