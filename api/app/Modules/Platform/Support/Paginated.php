<?php

namespace App\Modules\Platform\Support;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

/** Consistent paginated JSON for the admin data tables. */
class Paginated
{
    public static function perPage(Request $request): int
    {
        return max(1, min((int) $request->input('per_page', 15), 100));
    }

    public static function sort(Request $request, array $allowed, string $default = 'id', string $defaultDir = 'desc'): array
    {
        $col = in_array($request->input('sort'), $allowed, true) ? $request->input('sort') : $default;
        $dir = strtolower((string) $request->input('dir', $defaultDir)) === 'asc' ? 'asc' : 'desc';

        return [$col, $dir];
    }

    public static function from(LengthAwarePaginator $p, ?callable $map = null): array
    {
        $items = collect($p->items());

        return [
            'data' => ($map ? $items->map($map) : $items)->values(),
            'meta' => [
                'current_page' => $p->currentPage(),
                'last_page' => $p->lastPage(),
                'per_page' => $p->perPage(),
                'total' => $p->total(),
            ],
        ];
    }
}
