<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClassType;

class ClassTypeCodeSeeder extends Seeder
{
    public function run(): void
    {
        ClassType::where('name', 'Khmer')
            ->update(['code' => 'KH']);

        ClassType::where('name', 'Arabic')
            ->update(['code' => 'AR']);
    }
}