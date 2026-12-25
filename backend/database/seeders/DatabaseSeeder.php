<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** Sample data for a database without the MySQL dumps (see EmployeesSeeder). */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(EmployeesSeeder::class);
    }
}
