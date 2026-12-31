<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ServerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('servers')->insert([
            [
                'name' => 'Docker Host',
                'host' => 'host.docker.internal',
                'port' => 9000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
