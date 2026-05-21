<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;

use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Markdown;
use Spatie\NovaTranslatable\Translatable;
use Laravel\Nova\Http\Requests\NovaRequest;
use Ebess\AdvancedNovaMediaLibrary\Fields\Media;
use Laravel\Nova\Fields\BelongsTo;

class OrderDetails extends Resource
{
    public static $model = \App\Models\OrderDetails::class;
    public static function label()
    {
        return __('OrderDetails');
    }

    public static function singularLabel()
    {
        return __('OrderDetails');
    }

    public static $title = 'name';
    public static $search = [];
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make(__('Category'), 'category', Category::class)->display('name')->hideWhenCreating()->hideWhenUpdating(),
            BelongsTo::make(__('Car'), 'car', Car::class)->display('name')->hideWhenCreating()->hideWhenUpdating(),
            BelongsTo::make(__('Product'), 'product', Product::class)->display('name')->hideWhenCreating()->hideWhenUpdating(),
            Text::make(__('Quantity'), 'quantity')->rules('required')->hideWhenCreating()->hideWhenUpdating(),
            Text::make(__('Price'), function () {
                return $this->product ? $this->product->price : null;
            })->hideWhenCreating()->hideWhenUpdating(),
            Text::make(__('Total Price'), function () {
                return $this->product ? $this->product->price * $this->quantity : null;
            })->hideWhenCreating()->hideWhenUpdating(),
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

    public static function authorizedToCreate(\Illuminate\Http\Request $request)
    {
        return false;
    }
}
