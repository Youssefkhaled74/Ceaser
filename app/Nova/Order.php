<?php

namespace App\Nova;

use App\Nova\Actions\ExportOrder;
use App\Nova\Actions\ExportOrders;
use App\Nova\Filters\OrderUserFilter;
use App\Nova\Filters\OrderStatusFilter;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Http\Requests\NovaRequest;

class Order extends Resource
{
    public static $model = \App\Models\Order::class;

    public static function label()
    {
        return __('Order');
    }

    public static function singularLabel()
    {
        return __('Order');
    }

    public static $title = 'name';
    public static $search = [];

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make(__('User'), 'user', User::class)->hideWhenCreating()->hideWhenUpdating()->display('name'),
            BelongsTo::make(__('Branch'), 'branch', Branch::class)->hideWhenCreating()->hideWhenUpdating()->display('name'),
            Select::make(__('Status'), 'status')->options([
                '1' => 'Pending',
                '2' => 'Completed',
                '3' => 'Cancelled',
            ])->displayUsingLabels()->hideWhenCreating(),
            HasMany::make(__('Order Details'), 'orderDetails', OrderDetails::class),
        ];
    }

    public function cards(NovaRequest $request)
    {
        return [];
    }

    public function filters(NovaRequest $request)
    {
        return [
            new OrderUserFilter,
            new OrderStatusFilter,
        ];
    }

    public function lenses(NovaRequest $request)
    {
        return [];
    }

    public function actions(NovaRequest $request)
    {
        return [
            ExportOrder::make()->standalone(false),
            ExportOrders::make()->standalone(true),
        ];
    }

    public static function authorizedToCreate(\Illuminate\Http\Request $request)
    {
        return false;
    }
}
