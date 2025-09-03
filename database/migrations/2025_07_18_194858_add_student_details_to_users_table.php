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
        Schema::table('users', function (Blueprint $table) {
            // New, foolproof method: Add the new columns first
            $table->string('first_name')->after('id'); // Add new first_name column
            $table->string('surname')->after('first_name'); // Add new surname column
            $table->string('gender')->nullable()->after('surname');
            $table->date('date_of_birth')->nullable()->after('gender');
            $table->foreignId('program_id')->nullable()->constrained()->after('date_of_birth');
            $table->year('admission_year')->nullable()->after('program_id');

            // Now, safely drop the old 'name' column
            $table->dropColumn('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Define how to reverse the changes if we ever need to
            $table->string('name')->nullable()->after('id');
            $table->dropColumn([
                'first_name',
                'surname',
                'gender',
                'date_of_birth',
                'program_id',
                'admission_year'
            ]);
        });
    }
};