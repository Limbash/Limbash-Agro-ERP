<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('branches')->insert([
            [
                'name' => 'Head Office',
                'location' => 'Main Office',
            ],
            [
                'name' => 'Branch 1',
                'location' => 'Operational Branch',
            ],
        ]);
    }
}
