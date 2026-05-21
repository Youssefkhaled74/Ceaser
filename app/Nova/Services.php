<?php

namespace App\Nova;

use Ghanem\GoogleMap\GHMap;

use Laravel\Nova\Fields\ID;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\Markdown;
use Spatie\NovaTranslatable\Translatable;
use App\Nova\Actions\RedirectToCustomPageS;

use Laravel\Nova\Http\Requests\NovaRequest;
use Ebess\AdvancedNovaMediaLibrary\Fields\Media;
use Laravel\Nova\Fields\BelongsTo;

class Services extends Resource
{
    public static $model = \App\Models\Services::class;

    public static $search = [
        'name',
    ];
    public static function label()
    {
        return __('Services');
    }

    public function authorizedToUpdate(Request $request)
    {
        return false;
    }
    public static function authorizedToCreate(Request $request)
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
            (new RedirectToCustomPageS)
                ->withoutConfirmation()
                ->standalone()
                ->showOnIndex()
                ->showOnDetail(),
            Action::openInNewTab('Edit This Service', function ($service) {
                return route('service.edit', $service);
            })->sole()
                ->withoutConfirmation(),
        ];
    }
    public static function singularLabel()
    {
        return __('Services');
    }

    public static $title = 'name';
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            
            Text::make(__('Arabic Name'), function () {
                return $this->getTranslation('name', 'ar');
            })->sortable(),

            Text::make(__('English Name'), function () {
                return $this->getTranslation('name', 'en');
            })->sortable(),

            BelongsTo::make(__('Service Type'), 'serviceType', 'App\Nova\ServiceType')
                ->display(function ($serviceType) {
                    return $serviceType->getTranslation('name', 'ar');
                })
                ->rules('required'),

            Text::make(__('Address'), 'address')->rules('required'),

            Translatable::make([
                Text::make(__('Name'), 'name')
                    ->rules('required')->hideFromIndex(),
                Markdown::make(__('Description'), 'description')
                    ->rules('required')->alwaysShow()->hideFromIndex(),
            ]),

            Number::make(__('Phone'), 'phone')->sortable()->rules('required'),

            GHMap::make('Map')
                ->latitude('lat')
                ->longitude('lon')
                // ->zoom('zoom')
                ->hideFromIndex(),

            Media::make(__('Images'))->withResponsiveImages(),

            Markdown::make(__('Description'), function () {
                return app()->getLocale() === 'ar' 
                    ? $this->getTranslation('description', 'ar') 
                    : $this->getTranslation('description', 'en');
            })->sortable()->hideWhenCreating()->hideWhenUpdating()->alwaysShow(),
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
