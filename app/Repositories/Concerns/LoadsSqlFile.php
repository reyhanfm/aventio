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

    /**
     * PDO driver pgsql mengembalikan kolom boolean sebagai string "t"/"f",
     * bukan PHP bool asli. String "f" itu truthy di PHP (hanya "" dan "0"
     * yang falsy), jadi tanpa di-cast, cek `if ($row->is_active)` akan
     * SELALU true walau datanya false. Panggil helper ini setelah DB::select()
     * untuk setiap kolom boolean supaya nilainya benar dipakai di Blade.
     *
     * @param  array<int, object>|object|null  $rows  hasil DB::select() (array of stdClass) atau satu baris stdClass
     * @param  array<int, string>  $fields  nama kolom boolean, mis. ['is_active']
     */
    protected function castBooleans(array|object|null $rows, array $fields): array|object|null
    {
        if ($rows === null) {
            return null;
        }

        $cast = function (object $row) use ($fields) {
            foreach ($fields as $field) {
                if (property_exists($row, $field)) {
                    $row->{$field} = filter_var($row->{$field}, FILTER_VALIDATE_BOOLEAN);
                }
            }

            return $row;
        };

        if (is_array($rows)) {
            foreach ($rows as $row) {
                $cast($row);
            }

            return $rows;
        }

        return $cast($rows);
    }
}
