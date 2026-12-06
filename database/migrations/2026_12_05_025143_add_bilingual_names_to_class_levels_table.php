<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('class_levels', function (Blueprint $table) {
            $table->string('level_name_kh', 100)->nullable()->after('level_name');
            $table->string('level_name_arab', 100)->nullable()->after('level_name_kh');
        });

        // Copy old level_name values into Khmer column
        DB::table('class_levels')
            ->whereNull('level_name_kh')
            ->update([
                'level_name_kh' => DB::raw('level_name'),
            ]);

        Schema::table('class_levels', function (Blueprint $table) {
            $table->unique('level_name_kh');
        });
    }

    public function down(): void
    {
        Schema::table('class_levels', function (Blueprint $table) {
            $table->dropUnique(['level_name_kh']);
            $table->dropColumn([
                'level_name_kh',
                'level_name_arab',
            ]);
        });
    }
};
