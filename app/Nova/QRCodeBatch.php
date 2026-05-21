<?php

namespace App\Nova;

use App\Nova\Actions\PrintBatchQRCodes;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class QRCodeBatch extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\QRCodeBatch>
     */
    public static $model = \App\Models\QRCodeBatch::class;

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
        'id',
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
            Text::make('Name')->sortable(),
            Textarea::make('Description'),
            DateTime::make('Created At', 'created_at')->sortable(),
            HasMany::make('QRCodes', 'qrcodes', \App\Nova\QRCode::class),
            Text::make('Print All QR Codes', function () {
                $url = route('print.qrcode.batch', ['batchId' => $this->id]);

                                return <<<HTML
                        <a href="{$url}"
                        target="_blank"
                        style="color:green; font-weight:bold; text-decoration:none; padding:6px 12px; border:1px solid green; border-radius:5px;">
                            Print All Bar Codes
                        </a>
                    HTML;
            })->asHtml()->onlyOnDetail(),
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
            // new PrintBatchQRCodes
        ];
    }
}
