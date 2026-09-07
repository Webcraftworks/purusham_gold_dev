<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['countries', 'states', 'cities'] as $table) {
            $path = database_path("seeders/data/{$table}.sql");

            if (! is_file($path)) {
                throw new RuntimeException("Missing location seed file: {$path}");
            }

            $sql = file_get_contents($path);
            preg_match_all('/INSERT\s+INTO\s+.*?;\s*/is', $sql, $statements);

            foreach ($statements[0] as $statement) {
                DB::unprepared($statement);
            }
        }
    }
}
