<?php

namespace App\Nova\Filters;

use Laravel\Nova\Filters\Filter;
use Laravel\Nova\Http\Requests\NovaRequest;

class QRCodeBatchFilter extends Filter
{
    /**
     * The filter's component.
     *
     * @var string
     */
    public $component = 'select-filter';

    public $name = 'Batch';

    public function apply(NovaRequest $request, $query, $value)
    {
        return $query->where('batch_id', $value);
    }

    public function options(NovaRequest $request)
    {
        return \App\Models\QRCodeBatch::orderBy('created_at', 'desc')
            ->pluck('name')
            ->toArray();
    }
}
