<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void{


    Schema::table('users', function (Blueprint $table) {
            $table->foreignId('classe_id')->constrained()->onDelete('cascade')->nullable();
            $table->foreignId('academic_year_id')->constrained()->onDelete('cascade')->nullable();
            $table->string('admission_date')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('dob')->nullable();
    });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropColumns('classe_id');
        Schema::dropColumns('academic_year_id');
        Schema::dropColumns('admission_date');
        Schema::dropColumns('father_name');
        Schema::dropColumns('mother_name');
        Schema::dropColumns('phone_number');
        Schema::dropColumns('dob');
    }
};
