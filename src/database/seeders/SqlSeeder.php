<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SqlSeeder extends Seeder
{
    public function run(): void
    {
        $sqlPath = base_path('BD_historico_postgrado.sql');
        $sql = file_get_contents($sqlPath);

        $sql = preg_replace('/CREATE TABLE.*?;/s', '', $sql);

        $lines = explode("\n", $sql);
        $filtered = array_filter($lines, function ($line) {
            $line = trim($line);
            return !str_starts_with($line, '--')
                && !str_starts_with($line, '#')
                && !str_starts_with($line, '/*')
                && !str_starts_with($line, 'SET')
                && !str_starts_with($line, 'DROP')
                && !str_starts_with($line, '/*!')
                && !empty($line);
        });

        $cleanSql = implode("\n", $filtered);

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        $statements = explode(';', $cleanSql);
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement) && str_starts_with(strtoupper($statement), 'INSERT')) {
                DB::unprepared($statement . ';');
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}
