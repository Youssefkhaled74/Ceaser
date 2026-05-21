<?php

namespace App\Nova;

use Ghanem\GoogleMap\GHMap;
use Laravel\Nova\Fields\ID;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\Textarea;
use App\Nova\Actions\RedirectToCustomPage;
use Davidpiesse\NovaGoogleMaps\GoogleMaps;
use Laravel\Nova\Http\Requests\NovaRequest;
use App\Nova\Actions\CreateMaintenanceCenter;

class MaintenanceCenter extends Resource
{
    public static $model = \App\Models\MaintenanceCenter::class;

    public static $title = 'name';

    public static $search = [
        'id',
        'name',
        'mobile',
    ];

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Name')
                ->rules('required', 'max:255'),

            Number::make('Latitude')
                ->rules('required', 'numeric', 'between:-90,90'),

            Number::make('Longitude')
                ->rules('required', 'numeric', 'between:-180,180'),

            Text::make('Mobile')
                ->rules('required', 'max:20'),

            Textarea::make('Note')
                ->nullable(),

            HasMany::make('Time Slots', 'timeSlots', TimeSlot::class),
        ];
    }
    public static function authorizedToCreate(Request $request)
    {
        return false;
    }


    public function actions(NovaRequest $request)
    {
        return [
            (new CreateMaintenanceCenter)
                ->withoutConfirmation()
                ->standalone()
                ->showOnIndex()
                ->showOnDetail(),
            Action::openInNewTab('Mantanuce Center', function ($winch) {
                return route('winch.edit', $winch);
            })->sole()
                ->withoutConfirmation(),
        ];
    }
}
