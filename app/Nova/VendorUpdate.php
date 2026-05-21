<?php

namespace App\Nova;

use App\Nova\Vendor;
use Laravel\Nova\Fields\ID;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Http\Requests\NovaRequest;
use Ebess\AdvancedNovaMediaLibrary\Fields\Media;

class VendorUpdate extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\VendorUpdate>
     */
    public static $model = \App\Models\VendorUpdate::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'name',
    ];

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
            BelongsTo::make('Vendor', 'vendor', Vendor::class)->display('name'),
            Text::make(__('name'),'name')->sortable()->hideWhenCreating()->hideWhenUpdating(),
            Text::make(__('email'),'email')->sortable()->hideWhenCreating()->hideWhenUpdating(),
            Text::make(__('phone'),'phone')->sortable()->hideWhenCreating()->hideWhenUpdating(),
            Select::make(__('Type'), 'type')
            ->options([
                '1' => __('dstributor'),
                '2' => __('merchant'),
            ])
            ->displayUsingLabels()
            ->sortable()
            ->hideWhenCreating(),
            Media::make(__('Images'), 'vendor_update_image')
            ->withResponsiveImages()
            ->hideWhenCreating()
            ->hideWhenUpdating(),
            Boolean::make(__('Status'), 'status')->sortable()->hideWhenCreating()->hideWhenUpdating()->trueValue(1)->falseValue(0),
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
            new \App\Nova\Actions\ApproveVendorChanges,
        ];
    }

    public function authorizedToUpdate(Request $request)
    {
        return false;
    }

    public function authorizedToReplicate(Request $request)
    {
        return false;
    }

    public static function authorizedToCreate(Request $request)
    {
        return false;
    }
}
