<?php
namespace App\Nova;
use Laravel\Nova\Resource;
use Ghanem\GoogleMap\GHMap;
use Laravel\Nova\Fields\ID;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Text;
use App\Nova\Actions\CustomButtonAction;
use App\Nova\Actions\RedirectToCustomPage;
use Laravel\Nova\Http\Requests\NovaRequest;
use App\CustomButtonField\CustomButtonField;
use Laravel\Nova\Actions\Action;
use Ebess\AdvancedNovaMediaLibrary\Fields\Media;

class Winch extends Resource
{

    public static $model = \App\Models\Winch::class;
    public static function label()
    {
        return __('Winch');
    }

    public static function singularLabel()
    {
        return __('Winch');
    }

    public static $title = 'title';

    public static $search = [
        'name',
    ];

    public static function authorizedToCreate(Request $request)
    {
        return false;
    }

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Name')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('Phone')
                ->sortable()
                ->rules('required', 'max:255'),

            // Remove lat and lon explicitly from the create form
            Text::make('Latitude', 'lat')
                ->hideWhenCreating()
                ->hideWhenUpdating()
                ->hideFromDetail(),

            Text::make('Longitude', 'lon')
                ->hideWhenCreating()
                ->hideWhenUpdating()
                ->hideFromDetail(),
            // Map Display with Coordinates Binding
            GHMap::make('Map')
                ->latitude('lat') // Bind to latitude
                ->longitude('lon') // Bind to longitude
                ->zoom(12) // Optional: Set a default zoom level
                ->hideFromIndex(),

            // Media Field
            Media::make(__('Images'))->withResponsiveImages(),

        ];
    }

    public static function clickAction()
    {
        return 'edit';
    }

    public function authorizedToUpdate(Request $request)
    {
        return false;
    }
    public function authorizedToReplicate(Request $request)
    {
        return false;
    }

    public function actions(NovaRequest $request)
    {
        return [
            (new RedirectToCustomPage)
                ->withoutConfirmation()
                ->standalone()
                ->showOnIndex()
                ->showOnDetail(),
            Action::openInNewTab('Edit This Winch', function ($winch) {
                return route('winch.edit', $winch);
            })->sole()
                ->withoutConfirmation(),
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


}
