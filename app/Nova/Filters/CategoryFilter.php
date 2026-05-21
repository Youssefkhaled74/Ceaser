<?php

namespace App\Nova\Filters;

use App\Models\Category;
use Laravel\Nova\Filters\Filter;
use Laravel\Nova\Http\Requests\NovaRequest;

class CategoryFilter extends Filter
{
    /**
     * The filter's component.
     *
     * @var string
     */
    public $component = 'select-filter';

    public $name = 'Category';

    public function apply(NovaRequest $request, $query, $value)
    {
        return $query->where('category_id', $value);
    }

    public function options(NovaRequest $request)
    {
        return Category::pluck('id', 'name')->toArray(); 
    }
}
