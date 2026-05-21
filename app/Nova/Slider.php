<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Http\Requests\NovaRequest;
use Ebess\AdvancedNovaMediaLibrary\Fields\Media;

class Slider extends Resource
{
    public static $model = \App\Models\Slider::class;
    public static $title = 'id';
    public static function label()
    {
        return __('Slider');
    }
    public static function singularLabel()
    {
        return __('Slider');
    }
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Media::make(__('Images'),'images')->withResponsiveImages()->rules('required'),
        ];
    }
    public function cards(NovaRequest $request)
    {
        return [];
    }
    public function filters(NovaRequest $request)
    {
        return [];
    }
    public function lenses(NovaRequest $request)
    {
        return [];
    }
    public function actions(NovaRequest $request)
    {
        return [];
    }
}
