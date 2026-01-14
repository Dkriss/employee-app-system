<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    DB::table('employees')->insert([
        [
            'name' => 'Andi',
            'birth_date' => '1980-01-13',
            'position_id' => 1,
            'city_id' => 1,
        ],
        [
            'name' => 'Budi',
            'birth_date' => '1987-05-28',
            'position_id' => 2,
            'city_id' => 2,
        ],
        [
            'name' => 'Dewi',
            'birth_date' => '1974-12-04',
            'position_id' => 3,
            'city_id' => 3,
        ],
        [
            'name' => 'Sari',
            'birth_date' => '1990-03-31',
            'position_id' => 4,
            'city_id' => 2,
        ],
    ]);
}

}
