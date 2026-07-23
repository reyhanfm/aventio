<?php

namespace App\Repositories\Concerns;

trait LoadsSqlFile
{
    /**
     * Ambil isi file SQL dari resources/sql/{module}/{file}.sql
     */
    protected function sql(string $module, string $file): string
    {
        $path = resource_path("sql/{$module}/{$file}.sql");

        abort_unless(file_exists($path), 500, "Query file tidak ditemukan: {$path}");

        return file_get_contents($path);
    }
}
