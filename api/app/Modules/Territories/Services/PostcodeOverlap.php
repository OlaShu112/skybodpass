<?php

namespace App\Modules\Territories\Services;

use App\Modules\Territories\Models\Territory;

/**
 * Detects postcode overlap between territories. "B1" overlaps "B1" and "B1 2AA"
 * (a district contains its sectors/units) but NOT "B15".
 */
class PostcodeOverlap
{
    public static function normalise(string $postcode): string
    {
        return strtoupper(trim(preg_replace('/\s+/', ' ', $postcode)));
    }

    public static function overlaps(string $a, string $b): bool
    {
        $a = self::normalise($a);
        $b = self::normalise($b);

        return $a === $b || str_starts_with($a, $b.' ') || str_starts_with($b, $a.' ');
    }

    /** @return array<int,array{territory:string,postcode:string,conflicts_with:string}> */
    public function conflicts(array $postcodes, ?int $ignoreTerritoryId = null): array
    {
        $found = [];

        Territory::query()->withoutGlobalScopes()->with('tenant:id,name')
            ->when($ignoreTerritoryId, fn ($q) => $q->where('id', '!=', $ignoreTerritoryId))
            ->get()->each(function (Territory $t) use ($postcodes, &$found) {
                foreach ($postcodes as $mine) {
                    foreach ($t->postcodes ?? [] as $theirs) {
                        if (self::overlaps($mine, $theirs)) {
                            $found[] = ['territory' => $t->name.' ('.($t->tenant?->name ?? '—').')', 'postcode' => self::normalise($mine), 'conflicts_with' => self::normalise($theirs)];
                        }
                    }
                }
            });

        return $found;
    }
}
