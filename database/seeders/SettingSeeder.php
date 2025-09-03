<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('settings')->insert([
            [
                'key' => 'registration_status',
                'value' => 'closed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [ // This is the new setting
                'key' => 'results_status',
                'value' => 'hidden',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}