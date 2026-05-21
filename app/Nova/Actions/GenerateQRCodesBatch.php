<?php

namespace App\Nova\Actions;

use App\Models\QRCode;
use App\Models\QRCodeBatch;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\Heading;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\ActionFields;
use Illuminate\Contracts\Queue\ShouldQueue;
use Laravel\Nova\Http\Requests\NovaRequest;
use Illuminate\Support\Str;

class GenerateQRCodesBatch extends Action implements ShouldQueue
{
    use Queueable;

    public $name = 'Generate QR Codes';

    /**
     * Fields shown to the user when triggering the action.
     */
    public function fields(NovaRequest $request)
    {
        return [
            Heading::make('Generate N codes per selected product'),

            Number::make('Count')
                ->min(1)
                ->step(1)
                ->default(1)
                ->rules('required', 'integer', 'min:1'),

            Date::make('Warranty Expires At', 'warranty_at')
                ->default(now()->addYear())
                ->rules('required', 'date'),

            Number::make('User Points', 'user_points')
                ->default(0)
                ->rules('required', 'numeric'),

            Number::make('Technician Points', 'technician_points')
                ->default(0)
                ->rules('required', 'numeric'),

            Number::make('Vendor Points', 'vendor_points')
                ->default(0)
                ->rules('required', 'numeric'),
        ];
    }

    /**
     * Executes the batch generation logic.
     */
    public function handle(ActionFields $fields, Collection $products)
    {
        $totalCreated = 0;

        // Create batch
        $batch = QRCodeBatch::create([
            'name' => 'Batch - ' . now()->format('Ymd-His'),
            'description' => 'Generated on ' . now()->toDateTimeString(),
        ]);

        foreach ($products as $product) {
            // ✅ We pass 'count' and let the QRCode model handle all generation
            QRCode::create([
                'product_id'         => $product->id,
                'warranty_at'        => $fields->warranty_at,
                'status'             => false,
                'user_points'        => $fields->user_points,
                'technician_points'  => $fields->technician_points,
                'vendor_points'      => $fields->vendor_points,
                'points'             => (
                    $fields->user_points +
                    $fields->technician_points +
                    $fields->vendor_points
                ),
                'count'              => $fields->count,
                'batch_id' => $batch->id, // set batch
            ]);

            $totalCreated += $fields->count;
        }

        return Action::message("✅ Successfully generated {$totalCreated} QR code(s).");
    }
}
