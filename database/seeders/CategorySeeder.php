<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tiers = [
            'Epic',
            'Legend',
            'Mythic',
            'Mythic Honor',
            'Mythic Glory',
            'Mythic Immortal',
        ];

        $departments = DB::table('departments')->get();

        foreach ($departments as $department) {
            // Insert top-level category for department
            $departmentCategoryId = DB::table('categories')->insertGetId([
                'name' => $department->name,
                'slug' => Str::slug($department->name),
                'department_id' => $department->id,
                'parent_id' => null,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($tiers as $tier) {
                // Insert tier directly under department category
                DB::table('categories')->insert([
                    'name' => $tier,
                    'slug' => Str::slug($department->name . '-' . $tier),
                    'department_id' => $department->id,
                    'parent_id' => $departmentCategoryId,
                    'active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
