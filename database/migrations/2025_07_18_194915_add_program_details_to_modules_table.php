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
    Schema::table('modules', function (Blueprint $table) {
        $table->foreignId('program_id')->nullable()->constrained()->after('name');
        $table->integer('year_of_study')->nullable()->after('program_id'); // e.g., 1, 2, 3, 4
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            //
        });
    }
};
