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
        // Skip foreign key constraint due to existing invalid category_id values
        // Will handle relationships in application code
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No foreign key to drop
    }
};
