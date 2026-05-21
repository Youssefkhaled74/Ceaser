<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Http\Requests\NovaRequest;
use Ebess\AdvancedNovaMediaLibrary\Fields\Media;

class BranchUpdate extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\BranchUpdate>
     */
    public static $model = \App\Models\BranchUpdate::class;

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
            Text::make(__('phone_one'), 'phone_one')->sortable()->hideWhenCreating()->hideWhenUpdating(),
            Text::make(__('phone_two'), 'phone_two')->sortable()->hideWhenCreating()->hideWhenUpdating(),
            Text::make(__('address'), 'address')->sortable()->hideWhenCreating()->hideWhenUpdating(),
            Text::make(__('lon'), 'lon')->sortable()->hideWhenCreating()->hideWhenUpdating(),
            Text::make(__('lat'), 'lat')->sortable()->hideWhenCreating()->hideWhenUpdating(),
            Text::make(__('facebook'), 'facebook')->sortable()->hideWhenCreating()->hideWhenUpdating()->hideFromIndex(),
            Text::make(__('whatsapp'), 'whatsapp')->sortable()->hideWhenCreating()->hideWhenUpdating()->hideFromIndex(),
            Text::make(__('twitter'), 'twitter')->sortable()->hideWhenCreating()->hideWhenUpdating()->hideFromIndex(),
            Text::make(__('instagram'), 'instagram')->sortable()->hideWhenCreating()->hideWhenUpdating()->hideFromIndex(),
            Text::make(__('linkedin'), 'linkedin')->sortable()->hideWhenCreating()->hideWhenUpdating()->hideFromIndex(),
            Text::make(__('tiktok'), 'tiktok')->sortable()->hideWhenCreating()->hideWhenUpdating()->hideFromIndex(),
            Text::make(__('website'), 'website')->sortable()->hideWhenCreating()->hideWhenUpdating()->hideFromIndex(),
            Text::make(__('Available Time'), 'avaliable_time')
            ->displayUsing(function ($value) {
                $data = json_decode($value, true);
                if (!$data) {
                    return 'No available times';
                }

                return collect($data)->map(function ($time) {
                    $days = [
                        1 => 'Saturday',
                        2 => 'Sunday',
                        3 => 'Monday',
                        4 => 'Tuesday',
                        5 => 'Wednesday',
                        6 => 'Thursday',
                        7 => 'Friday',
                    ];

                    $day = $days[$time['day']] ?? 'N/A';

                    // Format time (convert array to readable string)
                    $from = isset($time['from']) ? $time['from'][0] . ':' . str_pad($time['from'][1], 2, '0', STR_PAD_LEFT) . ' AM' : 'N/A';
                    $end = isset($time['end']) ? $time['end'][0] . ':' . str_pad($time['end'][1], 2, '0', STR_PAD_LEFT) . ' PM' : 'N/A';

                    // Weekend flag
                    $weekend = $time['weekend'] === "1" ? 'Yes' : 'No';

                    return "Day: <strong>$day</strong>, From: <strong>$from</strong>, To: <strong>$end</strong>, Weekend: <strong>$weekend</strong>";
                })->implode('<br>');
            })
                ->asHtml()
                ->hideWhenCreating()
                ->hideWhenUpdating()
                ->sortable(),
                Media::make(__('Trade Register Image'), 'trade_register_image_update')
                ->withResponsiveImages()
                ->hideWhenCreating()
                ->hideWhenUpdating()
                ->hideFromIndex(),
                
                Media::make(__('Tax Card Image'), 'tax_card_image_update')
                ->withResponsiveImages()
                ->hideWhenCreating()
                ->hideWhenUpdating()
                ->hideFromIndex(),
                
                Media::make(__('Place Image'), 'place_image_update')
                ->withResponsiveImages()
                ->hideWhenCreating()
                ->hideWhenUpdating()
                ->hideFromIndex(),
                
                Media::make(__('Card Image'), 'card_image_update')
                ->withResponsiveImages()
                ->hideWhenCreating()
                ->hideWhenUpdating()
                ->hideFromIndex(),

                Boolean::make(__('status'), 'status')->sortable()->hideWhenCreating()->trueValue('1')->falseValue('0'),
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
            new Actions\ApproveBranchChanges,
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
