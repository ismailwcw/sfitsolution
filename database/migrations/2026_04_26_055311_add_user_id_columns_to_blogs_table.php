<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by_id')->nullable()->after('create_by');
            $table->unsignedBigInteger('updated_by_id')->nullable()->after('update_by');

            // Add foreign key constraints
            $table->foreign('created_by_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by_id')->references('id')->on('users')->onDelete('set null');
        });

        // Migrate existing data
        DB::statement('UPDATE blogs SET created_by_id = CAST(create_by AS UNSIGNED) WHERE create_by IS NOT NULL AND create_by REGEXP "^[0-9]+$"');
        DB::statement('UPDATE blogs SET updated_by_id = CAST(update_by AS UNSIGNED) WHERE update_by IS NOT NULL AND update_by REGEXP "^[0-9]+$"');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropForeign(['updated_by_id']);
            $table->dropForeign(['created_by_id']);
            $table->dropColumn(['updated_by_id', 'created_by_id']);
        });
    }
};
