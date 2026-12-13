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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('teacher_code')->unique();
            $table->string('name')->nullable();
            $table->string('name_kh');
            $table->string('name_arab')->nullable();
            $table->string('gender')->nullable();
            $table->date('dob')->nullable();
            $table->string('pob_kh')->nullable();
            $table->string('pob_arab')->nullable();
            $table->string('education_level')->nullable();
            $table->date('start_work_date')->nullable();
            $table->unsignedTinyInteger('service_years')->default(0);
            $table->string('position')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->text('address_kh')->nullable();
            $table->text('address_arab')->nullable();
            $table->string('image')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};