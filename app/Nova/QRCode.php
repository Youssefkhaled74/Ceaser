<?php

namespace App\Nova;

use Laravel\Nova\Panel;
use Laravel\Nova\Fields\ID;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Badge;
use Laravel\Nova\Fields\Hidden;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Select;
use App\Nova\Actions\GenerateQRCode;
use App\Nova\Actions\GenerateQRCodesWithBatch;
use Laravel\Nova\Fields\CustomField;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Laravel\Nova\Http\Requests\NovaRequest;
use App\Nova\Actions\RedirectToQrCodePagePrint;
use App\Nova\Filters\CategoryFilter;
use App\Nova\Filters\QRCodeBatchFilter;
use Laravel\Nova\Fields\Heading;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeGenerator;
use Picqer\Barcode\BarcodeGeneratorSVG;

class QRCode extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\QRCode>
     */
    public static $model = \App\Models\QRCode::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'code';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'code',
    ];
    public function actions(NovaRequest $request)
    {
        return [
            (new RedirectToQrCodePagePrint)
                ->withoutConfirmation()
                ->standalone()
                ->showOnIndex()
                ->showOnDetail(),
            // new GenerateQRCodesWithBatch,
            (new GenerateQRCodesWithBatch)
                // ->withoutConfirmation()
                ->standalone()
                ->showOnIndex()
                ->showOnDetail(),
        ];
    }

    public function fields(Request $request)
    {
        return [
            Hidden::make('Points', 'points')
                ->default(function ($request) {
                    return $request->user_points ?? 0;
                }),

            Number::make('User Points', 'user_points')
                ->sortable()
                ->step(0.01)
                ->rules('required', 'numeric')
                ->hideFromIndex(),

            Number::make('Technician Points', 'technician_points')
                ->sortable()
                ->step(0.01)
                ->rules('required', 'numeric')
                ->hideFromIndex(),

            Number::make('Vendor Points', 'vendor_points')
                ->sortable()
                ->step(0.01)
                ->rules('required', 'numeric')
                ->hideFromIndex(),

            Number::make('Count', 'count')
                ->onlyOnForms()
                ->withMeta(['value' => 1])
                ->rules('required', 'numeric')
                ->min(1),

            Badge::make('Status')->map([
                0 => 'warning',
                1 => 'success',
            ])->labels([
                0 => 'Incomplete',
                1 => 'Fully Scanned',
            ])->hideWhenCreating(),

            BelongsTo::make('Batch', 'batch', \App\Nova\QRCodeBatch::class)->nullable(),

            // Text::make('QR Code', function () {
            //     $qrCode = QrCodeGenerator::format('svg')
            //         ->size(40)
            //         ->generate($this->code);

            //     return $qrCode .
            //         '<br><a href="' . route('print.qrcode.single', ['id' => $this->id]) . '" class="btn btn-primary btn-sm" target="_blank">Print QR Code</a>';
            // })->asHtml()


            // Text::make('Barcode', function () {
            //     // $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
            //     $generator = new BarcodeGeneratorSVG();
            //     $barcode = base64_encode($generator->getBarcode($this->code, $generator::TYPE_CODE_128));

            //     return $barcode .
            //         '<br><a href="' . route('print.qrcode.single', ['id' => $this->id]) . '" class="btn btn-primary btn-sm" target="_blank">Print Bar Code</a>';
            // })->asHtml()->hideWhenCreating()
            //     ->hideWhenUpdating(),
            ######
            // Text::make('Barcode', function () {
            //     $generator = new BarcodeGeneratorSVG();
            //     $barcodeSvg = $generator->getBarcode($this->code, $generator::TYPE_CODE_128);
            //     $barcodeBase64 = 'data:image/svg+xml;base64,' . base64_encode($barcodeSvg);

            //         return '
            //                 <img src="' . $barcodeBase64 . '" style="max-height: 60px; display:block; margin-bottom:8px;" />
            //                 <a href="' . route('print.qrcode.single', ['id' => $this->id]) . '" class="btn btn-primary btn-sm" style="color: green; text-decoration: none; font-weight: bold; border: 1px solid green; padding: 3px 8px; border-radius: 4px; display: inline-block;"
            //                 target="_blank">Print Bar Code</a>
            //             ';
            //     })->asHtml()
            //         ->hideWhenCreating()
            //         ->hideWhenUpdating(),
            ######
            //     Text::make('Barcode', function () {
            //         $generator = new BarcodeGeneratorSVG();
            //         $barcodeSvg = $generator->getBarcode($this->code, $generator::TYPE_CODE_128);

            //         return '
            // <div style="max-height: 60px; margin-bottom:8px;">' . $barcodeSvg . '</div>
            // <div style="font-weight:bold; text-align:center;">' . $this->code . '</div>
            // <a href="' . route('print.qrcode.single', ['id' => $this->id]) . '"
            //    class="btn btn-primary btn-sm"
            //    target="_blank"
            //    style="color: green; text-decoration: none; font-weight: bold; border: 1px solid green; padding: 3px 8px; border-radius: 4px; display: inline-block;">
            //     Print Bar Code
            // </a>';
            //     })->asHtml()
            //         ->hideWhenCreating()
            //         ->hideWhenUpdating(),
            Text::make('Barcode', function () {
                if (!$this->code) {
                    return '<span style="color: red; font-weight: bold;">Code not generated yet</span>';
                }
                $generator = new \Picqer\Barcode\BarcodeGeneratorSVG();
                $code = $this->code; // This should already be in format: yy + category_code + 6 random digits
                $barcodeSvg = $generator->getBarcode($code, $generator::TYPE_CODE_128);

                $printUrl = route('print.qrcode.single', ['id' => $this->id]);

                return <<<HTML
                        <div style="margin-bottom:8px;">{$barcodeSvg}</div>
                        <!-- <div style="font-weight:bold; font-size:14px; text-align:center; margin-bottom:4px;">{$code}</div> -->
                        <a href="{$printUrl}"
                        target="_blank"
                        style="color:green; font-weight:bold; text-decoration:none; padding:5px 10px; border-radius:4px; border:1px solid green; display:inline-block;">
                            Print Barcode
                        </a>
                    HTML;
            })->asHtml()->hideWhenCreating()->hideWhenUpdating(),
            //     return '<img src="data:image/png;base64,' . $barcode . '" height="50" /><br>' .
            //         '<a href="' . route('print.qrcode.single', ['id' => $this->id]) . '" class="btn btn-primary btn-sm" target="_blank">Print Barcode</a>';
            // })->asHtml()
            //     ->hideWhenCreating()
            //     ->hideWhenUpdating(),

            Text::make('Scanning Progress', function () {
                $scanned = collect([
                    'User' => $this->user_scanned,
                    'Technician' => $this->technician_scanned,
                    'Vendor' => $this->vendor_scanned,
                ])->filter()->count();

                return "{$scanned}/3 Scanned";
            })->onlyOnIndex(),

            Text::make('Code', 'code')->hideWhenCreating(),

            BelongsTo::make('Product')
                ->searchable()
                // ->rules('required')
                ->nullable(),
            BelongsTo::make('Category', 'category', \App\Nova\Category::class)
                ->searchable(),
            // BelongsTo::make('Product')
            //     ->searchable()
            //     ->rules('required'),

            new Panel('Scanning Details', [
                Boolean::make('User Scanned')->readonly(),
                Boolean::make('Technician Scanned')->readonly(),
                Boolean::make('Vendor Scanned')->readonly(),

                DateTime::make('User Scanned At')->readonly()->hideFromIndex(),
                DateTime::make('Technician Scanned At')->readonly()->hideFromIndex(),
                DateTime::make('Vendor Scanned At')->readonly()->hideFromIndex(),

                BelongsTo::make('User')->readonly()->hideFromIndex(),
                BelongsTo::make('Technician')->readonly()->hideFromIndex(),
                BelongsTo::make('Vendor')->readonly()->hideFromIndex(),
            ]),

            Date::make('Warranty At')
                ->rules('required', 'date', 'after_or_equal:today')
                ->min(now()->toDateString())
                ->resolveUsing(function ($value) {
                    return $value ?? now()->addDay()->format('Y-m-d');
                }),
        ];
    }

    protected function scanningFields()
    {
        return [
            // DateTime::make('Created At')
            //     ->format('DD/MM/YYYY HH:mm:ss')
            //     ->hideWhenCreating()
            //     ->hideWhenUpdating()
            //     ->sortable(),

            Number::make('Points Awarded', function () {
                return $this->points;
            })->hideWhenCreating()
                ->hideWhenUpdating(),

            Text::make('Scanner Details', function () {
                if (!$this->status) {
                    return 'Not scanned yet';
                }

                $scanner = $this->user_id ? $this->user : $this->technician;
                $type = $this->user_id ? 'Customer' : 'Technician';

                return "{$type}: {$scanner->name}<br>
                        Email: {$scanner->email}<br>
                        Scanned at: {$this->scanned_at}";
            })->asHtml()
                ->onlyOnDetail(),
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
        return [
            new QRCodeBatchFilter,
            new CategoryFilter(),

        ];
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
}
