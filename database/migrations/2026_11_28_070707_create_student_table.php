<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student', function (Blueprint $table) {

    $table->id();

    $table->string('student_code', 50)->unique();

    // Student Name
    $table->string('name_kh');
    $table->string('name_arab')->nullable();

    // Personal Information
    $table->date('dob')->nullable();

    $table->string('pob_kh')->nullable();
    $table->string('pob_arab')->nullable();

    $table->string('phone', 20)->nullable();

    // Student Type and Stay
    $table->unsignedBigInteger('student_type_id');
    $table->unsignedBigInteger('student_stay_id');

    // Parents
    $table->string('father_name_kh')->nullable();
    $table->string('father_name_arab')->nullable();

    $table->string('mother_name_kh')->nullable();
    $table->string('mother_name_arab')->nullable();

    // Address
    $table->text('address_kh')->nullable();
    $table->text('address_arab')->nullable();

    // Other Information
    $table->string('image')->nullable();

    $table->date('enrollment_date')->nullable();

    $table->boolean('status')->default(true);

    $table->timestamps();
    $table->softDeletes();

});
    }

    public function down(): void
    {
        Schema::dropIfExists('student');
    }
};