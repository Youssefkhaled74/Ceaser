<?php

namespace App\Nova\Filters;

use Laravel\Nova\Filters\Filter;
use Laravel\Nova\Http\Requests\NovaRequest;

class UserScanFilter extends Filter
{
    public $component = 'select-filter';

    public $name = 'Scan Status';

    public function apply(NovaRequest $request, $query, $value)
    {
        return match ($value) {
            'scanned' => $query->whereHas('qrCodes', fn($q) => $q->where('user_scanned', true)),
            'not_scanned' => $query->whereDoesntHave('qrCodes', fn($q) => $q->where('user_scanned', true)),
            'warranty_activated' => $query->whereHas('qrCodes', fn($q) => $q->where('status', true)),
            'warranty_valid' => $query->whereHas('qrCodes', fn($q) => $q->where('warranty_at', '>=', now())),
            'warranty_expired' => $query->whereHas('qrCodes', fn($q) => $q->where('warranty_at', '<', now())),
            default => $query,
        };
    }

    public function options(NovaRequest $request)
    {
        return [
            'Has Scanned' => 'scanned',
            'Has Not Scanned' => 'not_scanned',
            'Warranty Activated' => 'warranty_activated',
            'Warranty Valid' => 'warranty_valid',
            'Warranty Expired' => 'warranty_expired',
        ];
    }
}
