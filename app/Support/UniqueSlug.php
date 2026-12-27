<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UniqueSlug
{
    public static function make(string $title, string $table, ?int $ignoreId = null, string $column = 'slug'): string
    {
        $base = Str::slug($title) ?: 'item';
        $slug = $base;
        $counter = 2;

        while (
            // Jangan pakai whereKeyNot(): pada Query Builder DB::table()
            // method itu tidak ada dan diterjemahkan menjadi kolom "key_not"
            // (SQLSTATE 42703 di PostgreSQL); whereKeyNot hanya milik Eloquent Builder.
            DB::table($table)
                ->where($column, $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
