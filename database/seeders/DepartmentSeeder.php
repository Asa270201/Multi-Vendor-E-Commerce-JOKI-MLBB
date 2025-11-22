<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Joki Akun',
                'slug' => Str::slug('joki-akun'),
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Joki Gendong',
                'slug' => Str::slug('joki-gendong'),
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mabar VIP',
                'slug' => Str::slug('mabar-vip'),
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mainin Akun',
                'slug' => Str::slug('mainin-akun'),
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'VS BOT FLEX',
                'slug' => Str::slug('vs-bot-flex'),
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'VS BOT NO FLEX',
                'slug' => Str::slug('vs-bot-no-flex'),
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];
        DB::table('departments')->insert($departments);
    }
}
