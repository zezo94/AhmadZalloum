<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class Sequence
{
    /**
     * Atomically get the next sequence value for a given name.
     */
    public static function next(string $name): int
    {
        return DB::transaction(function () use ($name) {
            // اقفل الصف عشان سباق البيانات
            $row = DB::table('sequences')->lockForUpdate()->where('name', $name)->first();

            if (! $row) {
                DB::table('sequences')->insert([
                    'name'       => $name,
                    'value'      => 19,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $row = (object) ['value' => 19];
            }

            $next = (int) $row->value + 1;

            DB::table('sequences')->where('name', $name)->update([
                'value'      => $next,
                'updated_at' => now(),
            ]);

            return $next;
        }, 3);
    }
}
