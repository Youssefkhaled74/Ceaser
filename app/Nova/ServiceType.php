<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Http\Requests\NovaRequest;
use Spatie\NovaTranslatable\Translatable;

class ServiceType extends Resource
{
    public static $model = \App\Models\ServiceType::class;

    public static function label()
    {
        return __('Service Types');
    }

    public static function singularLabel()
    {
        return __('Service Type');
    }

    public static $title = 'name';

    public static $search = [
        'id',
    ];

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
    
            Translatable::make([
                Text::make(__('Name'), 'name')
                    ->rules('required'),
            ]),
    
            Text::make(__('Arabic Name'), function () {
                return $this->getTranslation('name', 'ar');
            })->onlyOnIndex()->sortable(),
    
            HasMany::make('Services', 'services', 'App\Nova\Services'),
        ];
    }
}