<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Markdown;
use Spatie\NovaTranslatable\Translatable;
use App\Nova\Actions\ExportCategoryToExcel;
use Laravel\Nova\Http\Requests\NovaRequest;
use App\Nova\Actions\Category\CategoryImport;
use App\Nova\Actions\Category\UpdateCategoryImport;
use App\Nova\Actions\GenerateQRCodesWithBatch;
use App\Nova\Actions\PrintCategoryProducts;
use Ebess\AdvancedNovaMediaLibrary\Fields\Media;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Exp;

class Category extends Resource
{
    public static $model = \App\Models\Category::class;

    public static function label()
    {
        return __('Category');
    }

    public static function singularLabel()
    {
        return __('Category');
    }

    public static $title = 'name';

    public static $search = [
        'name',
        'type',
        'code',
    ];

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            Text::make(__('Name'), function () {
                return app()->getLocale() === 'ar' ? $this->getTranslation('name', 'ar') : $this->getTranslation('name', 'en');
            })->sortable()->hideWhenCreating()->hideWhenUpdating()->hideFromDetail(),

            Translatable::make([
                Text::make(__('name'), 'name')
                    ->rules('required')->hideFromIndex(),
            ]),

            Text::make(__('Code'), 'code')
                ->rules('required', 'digits:2')
                ->help(__('Enter exactly 2 digits (00-99)'))
                ->sortable(),

            Select::make(__('Type'), 'type')
                ->options([
                    'product' => __('Product'),
                    'service' => __('Service'),
                ])
                ->default('product')
                ->sortable()
                ->rules('required', 'in:product,service'),

            Text::make('Print QR Codes', function () {
                return '<a href="' . route('print.category.qrcodes', ['category' => $this->id]) . '"
                    class="btn btn-primary btn-sm" target="_blank">
                    <i class="fas fa-qrcode"></i> Print QR Codes
                </a>';
            })->asHtml()->onlyOnIndex(),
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
        return [
            (new CategoryImport)->standalone()
                ->confirmText(__('words.Upload File to Import Categories'))
                ->confirmButtonText(__('words.Yes, Import'))
                ->cancelButtonText(__('words.No, cancel')),
            new PrintCategoryProducts(),
            (new GenerateQRCodesWithBatch)
                // ->withoutConfirmation()
                // ->standalone()
                // ->showOnIndex()
                // ->showOnDetail(),
            // (new ExportCategoryToExcel)->standalone(),
            // (new UpdateCategoryImport)->standalone()
            // ->confirmText('Upload File to Import Categories')
            // ->confirmButtonText('Yes, Import')
            // ->cancelButtonText('No, cancel'),
        ];
    }
}
