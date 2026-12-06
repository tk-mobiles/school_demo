<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class', function (Blueprint $table) {

            $table->id('class_id');

            // Class Information
            $table->string('class_name', 100);

            // Class Type: Khmer / Arabic
            $table->unsignedBigInteger('class_type_id');

            // Class Level
            $table->unsignedBigInteger('classlevel_id');

            // Academic Year
            $table->unsignedBigInteger('academic_year_id');

            $table->boolean('status')->default(true);

            $table->timestamps();

            // Foreign Keys
            $table->foreign('class_type_id')
                ->references('class_type_id')
                ->on('class_types')
                ->restrictOnDelete();

            $table->foreign('classlevel_id')
                ->references('classlevel_id')
                ->on('class_levels')
                ->restrictOnDelete();

            $table->foreign('academic_year_id')
                ->references('academic_year_id')
                ->on('academic_years')
                ->restrictOnDelete();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class');
    }
};