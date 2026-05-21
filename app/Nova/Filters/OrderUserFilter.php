<?php

namespace App\Nova\Filters;

use App\Models\Vendor;
use Laravel\Nova\Filters\Filter;
use Laravel\Nova\Http\Requests\NovaRequest;

class OrderUserFilter extends Filter
{
    public function apply(NovaRequest $request, $query, $value)
    {
        return $query->where('user_id', $value);
    }

    public function options(NovaRequest $request)
    {
        return Vendor::pluck('name', 'id')->toArray();
    }
} 