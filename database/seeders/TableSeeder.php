<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tables = [
            ['number' => 'M01', 'capacity' => 2, 'status' => 'available'],
            ['number' => 'M02', 'capacity' => 2, 'status' => 'available'],
            ['number' => 'M03', 'capacity' => 4, 'status' => 'available'],
            ['number' => 'M04', 'capacity' => 4, 'status' => 'available'],
            ['number' => 'M05', 'capacity' => 4, 'status' => 'available'],
            ['number' => 'M06', 'capacity' => 6, 'status' => 'available'],
            ['number' => 'M07', 'capacity' => 6, 'status' => 'available'],
            ['number' => 'M08', 'capacity' => 8, 'status' => 'available'],
            ['number' => 'VIP1', 'capacity' => 10, 'status' => 'available'],
            ['number' => 'VIP2', 'capacity' => 10, 'status' => 'available'],
        ];

        foreach ($tables as $table) {
            Table::create($table);
        }
    }
}
