<?php

namespace App\Nova;

use App\Nova\Category;
use Laravel\Nova\Fields\ID;

use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Markdown;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\BelongsToMany;
use Spatie\NovaTranslatable\Translatable;
use App\Nova\Actions\ExportProductToExcel;
use Laravel\Nova\Http\Requests\NovaRequest;
use Ebess\AdvancedNovaMediaLibrary\Fields\Media;
use App\Nova\Actions\Category\ProductActionImport;
use App\Nova\Filters\CategoryFilter;
use Laravel\Nova\Fields\Number;

class Product extends Resource
{
    public static $model = \App\Models\Product::class;
    public static function label()
    {
        return __('Product');
    }

    public static function singularLabel()
    {
        return __('Product');
    }

    public static $title = 'name';
    public static $search = [
        'name',
        'bar_code',
        'PartNumber'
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
            ]),
            Text::make(__('Price'), 'price')->sortable()->rules('required'),
            BelongsTo::make(__('Category'), 'category', Category::class)
                ->sortable()
                ->rules('required'),

            Number::make('Amount')->rules('required', 'integer', 'min:1'),

            BelongsToMany::make('Offers', 'offers', Offer::class)
                ->searchable(),

            BelongsTo::make(__('Car'), 'car', Car::class)
                ->sortable()
                ->rules('required'),
            Text::make('Bar-Code', 'bar_code')->rules('required'),
            Text::make(__('Part Number'), 'PartNumber')
                ->rules('nullable', 'digits:2')
                ->help(__('Enter exactly 2 digits (00-99)'))
                ->sortable(),
        ];
    }
    public function cards(NovaRequest $request)
    {
        return [];
    }
    public function filters(NovaRequest $request)
    {
        return [
            new CategoryFilter(),
        ];
    }
    public function lenses(NovaRequest $request)
    {
        return [];
    }
    public function actions(NovaRequest $request)
    {
        return [
            (new ProductActionImport)->standalone()
                ->confirmText(__('words.Upload File to Import Products'))
                ->confirmButtonText(__('words.Yes, Import'))
                ->cancelButtonText(__('words.No, cancel')),
            // (new ExportProductToExcel)->standalone(),
            new \App\Nova\Actions\GenerateQRCodesBatch,
        ];
    }
}
