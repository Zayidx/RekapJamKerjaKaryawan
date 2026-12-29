<?php

namespace App\Support;

use App\Models\Equipment;
use Illuminate\Support\Collection;

class EquipmentCodeSorter
{
    public static function key(string $code): string
    {
        preg_match_all('/\d+/', $code, $matches);
        $numbers = $matches[0] ?? [];
        $numeric = $numbers ? (int) implode('', $numbers) : 0;

        return sprintf('%09d-%s', $numeric, strtoupper($code));
    }

    public static function sortCollection(Collection $equipment): Collection
    {
        return $equipment->sortBy(fn (Equipment $item) => self::key($item->code))->values();
    }
}
