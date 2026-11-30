<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollment', function (Blueprint $table) {
            $table->id('enrollment_id');

            $table->unsignedBigInteger('stu_id');
            $table->unsignedBigInteger('academic_year_id');

            $table->date('enrollment_date');
            $table->string('status', 20)->default('Pending');

            $table->timestamps();

            // Foreign Keys
            $table->foreign('stu_id')
                ->references('id')
                ->on('student')
                ->restrictOnDelete();

            $table->foreign('academic_year_id')
                ->references('academic_year_id')
                ->on('academic_years')
                ->restrictOnDelete();

            // Prevent duplicate enrollment in the same academic year
            $table->unique(['stu_id', 'academic_year_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollment');
    }
};
