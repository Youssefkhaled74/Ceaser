<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;

use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Markdown;
use Spatie\NovaTranslatable\Translatable;
use Laravel\Nova\Http\Requests\NovaRequest;
use Ebess\AdvancedNovaMediaLibrary\Fields\Media;

class Blog extends Resource
{
    public static $model = \App\Models\Blog::class;
    public static function label()
    {
        return __('Blog');
    }

    public static function singularLabel()
    {
        return __('Blog');
    }

    public static $title = 'title';
    public static $search = [
        'title',
    ];
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Text::make(__('Title'), function () {
                return app()->getLocale() === 'ar' ? $this->getTranslation('title', 'ar') : $this->getTranslation('title', 'en');
            })->sortable()->hideWhenCreating()->hideWhenUpdating(),
            Translatable::make([
                Text::make(__('Title'), 'title')
                    ->rules('required')->hideFromIndex(),
                Markdown::make(__('Description'), 'description')
                    ->rules('required')->alwaysShow()->hideFromIndex(),
            ]),
            Media::make(__('Images'))->withResponsiveImages(),
            Markdown::make(__('Description'), function () {
                return app()->getLocale() === 'ar' ? $this->getTranslation('description', 'ar') : $this->getTranslation('description', 'en');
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
    public function actions(NovaRequest $request)
    {
        return [];
    }
}
