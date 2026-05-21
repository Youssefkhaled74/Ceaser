<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Boolean;
use App\Nova\Actions\VendorOrdersReport;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Http\Requests\NovaRequest;
use Ebess\AdvancedNovaMediaLibrary\Fields\Media;

class Vendor extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Vendor>
     */
    public static $model = \App\Models\Vendor::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'id';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'name',
    ];
    public static function authorizedToCreate(Request $request)
    {
        return false;
    }
    /**
     * Get the fields displayed by the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Text::make(__('name'), 'name')->sortable()->hideWhenCreating()->hideWhenUpdating(),
            Text::make(__('email'), 'email')->sortable()->hideWhenCreating()->hideWhenUpdating(),
            Text::make(__('phone'), 'phone')->sortable()->hideWhenCreating()->hideWhenUpdating(),
            // Text::make(__('type'), 'type')
            // ->sortable()
            //     ->hideWhenCreating()
            //     ->displayUsing(function ($type) {
            //         return $type == 1 ? __('merchant') : __('dstributor');
            //     }),
            Select::make(__('Type'), 'type')
                ->options([
                    '1' => __('dstributor'),
                    '2' => __('merchant'),
                ])
                ->displayUsingLabels()
                ->sortable()
                ->hideWhenCreating(),
Image::make('Personal Card', 'personal_card')
    ->rules('nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048')
    ->disk('public')
    ->path('app/public/vendors/personal_cards')
    ->prunable()
    ->hideWhenCreating(),
            Boolean::make(__('is_active'), 'is_active')->sortable()->hideWhenCreating()->trueValue('1')->falseValue('0'),
            Media::make(__('Images'), 'vendor_image')->withResponsiveImages()->hideWhenCreating()->hideWhenUpdating(),
            Text::make('Report', function () {
                return '<a href="' . route('vendor.orders.report', ['vendor_id' => $this->id]) . '" class="btn btn-primary btn-sm" target="_blank">Print Report</a>';
            })->asHtml()
                ->hideWhenCreating()
                ->hideWhenUpdating(),
        ];
    }

    /**
     * Get the cards available for the request.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function cards(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function filters(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function lenses(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */

    public function actions(NovaRequest $request)
    {
        return [
            (new VendorOrdersReport),
        ];
    }
}
