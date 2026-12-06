<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        // 1. Add academic_year_id to student_classes
        Schema::table('student_classes', function (Blueprint $table) {
            $table->unsignedBigInteger('academic_year_id')
                ->nullable()
                ->after('schoolclass_id');
        });

        // 2. Copy academic year from schoolclass
        DB::table('student_classes')
            ->join(
                'schoolclass',
                'student_classes.schoolclass_id',
                '=',
                'schoolclass.schoolclass_id'
            )
            ->update([
                'student_classes.academic_year_id' => DB::raw('schoolclass.academic_year_id'),
            ]);

        // 3. Check existing records
        if (DB::table('student_classes')
            ->whereNull('academic_year_id')
            ->exists()) {

            throw new RuntimeException(
                'Some student_classes records have no academic year.'
            );
        }

        // 4. Update unique key and add academic year foreign key
        Schema::table('student_classes', function (Blueprint $table) {
            $table->dropUnique('student_schoolclass_unique');

            $table->unsignedBigInteger('academic_year_id')
                ->nullable(false)
                ->change();

            $table->foreign('academic_year_id')
                ->references('academic_year_id')
                ->on('academic_years')
                ->restrictOnDelete();

            $table->unique(
                ['student_id', 'schoolclass_id', 'academic_year_id'],
                'student_schoolclass_year_unique'
            );
        });

        // 5. Remove academic year from schoolclass
        Schema::table('schoolclass', function (Blueprint $table) {
            $table->dropForeign('class_academic_year_id_foreign');
            $table->dropColumn('academic_year_id');
        });
    }

    public function down(): void
    {
        throw new RuntimeException(
            'This migration cannot be safely reversed automatically.'
        );
    }
};