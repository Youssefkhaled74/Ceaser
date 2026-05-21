<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use App\Nova\Metrics\NewCars;

use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Markdown;
use App\Nova\Actions\ExportCarToExcel;
use Spatie\NovaTranslatable\Translatable;
use Laravel\Nova\Http\Requests\NovaRequest;
use App\Nova\Actions\Category\CarActionImport;
use Ebess\AdvancedNovaMediaLibrary\Fields\Media;

class Car extends Resource
{
    public static $model = \App\Models\Car::class;
    public static function label()
    {
        return __('Car');
    }

    public static function singularLabel()
    {
        return __('Car');
    }

    public static $title = 'name';
    public static $search = [
        'name',
    ];
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Text::make(__('Name'), function () {
                return app()->getLocale() === 'ar' ? $this->getTranslation('name', 'ar') : $this->getTranslation('name', 'en');
            })->sortable()->hideWhenCreating()->hideWhenUpdating()->hideFromDetail(),
            Translatable::make([
                Text::make(__('name'), 'name')
                    ->rules('required')->hideFromIndex(),
            ])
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
        return [
            (new CarActionImport)->standalone()
            ->confirmText(__('words.Upload File to Import Cars'))
            ->confirmButtonText(__('words.Yes, Import'))
            ->cancelButtonText(__('words.No, cancel')),
            // (new ExportCarToExcel)->standalone(),
        ];
    }
}
