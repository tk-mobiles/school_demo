<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Remove old foreign key and unique index
        |--------------------------------------------------------------------------
        */

        Schema::table('student_classes', function (Blueprint $table) {
            $table->dropForeign(['class_id']);
            $table->dropUnique('student_class_unique');
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Rename class table to schoolclass
        |--------------------------------------------------------------------------
        */

        Schema::rename('class', 'schoolclass');

        /*
        |--------------------------------------------------------------------------
        | 3. Rename primary key
        |--------------------------------------------------------------------------
        */

        Schema::table('schoolclass', function (Blueprint $table) {
            $table->renameColumn('class_id', 'schoolclass_id');
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Rename student_classes foreign key column
        |--------------------------------------------------------------------------
        */

        Schema::table('student_classes', function (Blueprint $table) {
            $table->renameColumn('class_id', 'schoolclass_id');
        });

        /*
        |--------------------------------------------------------------------------
        | 5. Create new foreign key and unique index
        |--------------------------------------------------------------------------
        */

        Schema::table('student_classes', function (Blueprint $table) {
            $table->foreign('schoolclass_id')
                ->references('schoolclass_id')
                ->on('schoolclass')
                ->restrictOnDelete();

            $table->unique(
                ['student_id', 'schoolclass_id'],
                'student_schoolclass_unique'
            );
        });
    }

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Remove new foreign key and unique index
        |--------------------------------------------------------------------------
        */

        Schema::table('student_classes', function (Blueprint $table) {
            $table->dropForeign(['schoolclass_id']);
            $table->dropUnique('student_schoolclass_unique');
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Rename student_classes column back
        |--------------------------------------------------------------------------
        */

        Schema::table('student_classes', function (Blueprint $table) {
            $table->renameColumn('schoolclass_id', 'class_id');
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Rename primary key back
        |--------------------------------------------------------------------------
        */

        Schema::table('schoolclass', function (Blueprint $table) {
            $table->renameColumn('schoolclass_id', 'class_id');
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Rename table back
        |--------------------------------------------------------------------------
        */

        Schema::rename('schoolclass', 'class');

        /*
        |--------------------------------------------------------------------------
        | 5. Restore old foreign key and unique index
        |--------------------------------------------------------------------------
        */

        Schema::table('student_classes', function (Blueprint $table) {
            $table->foreign('class_id')
                ->references('class_id')
                ->on('class')
                ->restrictOnDelete();

            $table->unique(
                ['student_id', 'class_id'],
                'student_class_unique'
            );
        });
    }
};
