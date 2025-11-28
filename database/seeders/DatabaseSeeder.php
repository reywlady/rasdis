<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        DB::table('users')->insert([
            [
                'usname' => 'uno',
                'uslevel' => 1,
                'usemail' => 'uno@uno.com',
                'uspwd' => '123',
                'created_at' => Carbon::parse('2025-10-24 23:07:34'),
                'updated_at' => Carbon::parse('2025-10-24 23:07:34'),
            ],
            [
                'usname' => 'dos',
                'uslevel' => 2,
                'usemail' => 'dos@dos.com',
                'uspwd' => '123',
                'created_at' => Carbon::parse('2025-10-24 23:07:51'),
                'updated_at' => Carbon::parse('2025-10-24 23:07:51'),
            ],
            [
                'usname' => 'tres',
                'uslevel' => 2,
                'usemail' => 'tres@tres.com',
                'uspwd' => '123',
                'created_at' => Carbon::parse('2025-10-24 23:10:04'),
                'updated_at' => Carbon::parse('2025-10-24 23:10:04'),
            ],
        ]);

        DB::table('station')->insert([
            [
                'stidstation_pri' => null,
                'stname_pri' => null,
                'stidusr' => 1,
                'stname' => 'uno',
                'stalias' => 'uno',
                'stxx' => -72.4892282,
                'styy' => 7.9070656,
                'stzz' => 0.0,
                'stcoddane' => '54001',
                'stcodpostal' => '54001',
                'created_at' => Carbon::parse('2025-10-24 23:08:17'),
                'updated_at' => Carbon::parse('2025-10-24 23:08:17'),
            ],
            [
                'stidstation_pri' => 1,
                'stname_pri' => 'uno',
                'stidusr' => 2,
                'stname' => 'dos',
                'stalias' => 'dos',
                'stxx' => -72.4860928,
                'styy' => 7.913472,
                'stzz' => 0.0,
                'stcoddane' => '54001',
                'stcodpostal' => '54001',
                'created_at' => Carbon::parse('2025-10-24 23:08:53'),
                'updated_at' => Carbon::parse('2025-10-24 23:08:53'),
            ],
            [
                'stidstation_pri' => 1,
                'stname_pri' => 'uno',
                'stidusr' => 3,
                'stname' => 'tres',
                'stalias' => 'tres',
                'stxx' => -72.4892307,
                'styy' => 7.8,
                'stzz' => 0.0,
                'stcoddane' => '54001',
                'stcodpostal' => '54001',
                'created_at' => Carbon::parse('2025-10-24 23:10:44'),
                'updated_at' => Carbon::parse('2025-10-24 23:10:44'),
            ],
        ]);        
    }
}
