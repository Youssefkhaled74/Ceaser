<?php

namespace App\Nova\Actions;

use App\Models\QRCode;
use App\Models\QRCodeBatch;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Http\Requests\NovaRequest;

class GenerateQRCodesWithBatch extends Action
{
    use InteractsWithQueue, Queueable;

    public $name = 'Generate Category Bar Code';
    // public $onlyOnIndex = true;
     public function handle(ActionFields $fields, Collection $models)
    {
        $count = $fields->count ?? 1;

        $batch = QRCodeBatch::create([
            'name' => 'Batch - ' . now()->format('Ymd-His'),
            'description' => 'Generated from category action on ' . now()->toDateTimeString(),
        ]);

        $totalGenerated = 0;

        foreach ($models as $category) {
            for ($i = 0; $i < $count; $i++) {
                QRCode::create([
                    'category_id'        => $category->id,
                    'product_id'         => null,
                    'points'             => (
                        ($fields->user_points ?? 0) +
                        ($fields->technician_points ?? 0) +
                        ($fields->vendor_points ?? 0)
                    ),
                    'user_points'        => $fields->user_points ?? 0,
                    'technician_points'  => $fields->technician_points ?? 0,
                    'vendor_points'      => $fields->vendor_points ?? 0,
                    'warranty_at'        => $fields->warranty_at ?? now()->addYear(),
                    'batch_id'           => $batch->id,
                ]);
                $totalGenerated++;
            }
        }

        return Action::message("✅ $totalGenerated QR Codes created in batch: {$batch->name}");
    }

    public function fields(NovaRequest $request)
    {
        return [
            Number::make('Count')
                ->min(1)
                ->step(1)
                ->default(1)
                ->rules('required', 'integer', 'min:1'),

            Number::make('User Points', 'user_points')
                ->min(0)
                ->step(1)
                ->default(0)
                ->rules('nullable', 'integer', 'min:0'),

            Number::make('Technician Points', 'technician_points')
                ->min(0)
                ->step(1)
                ->default(0)
                ->rules('nullable', 'integer', 'min:0'),

            Number::make('Vendor Points', 'vendor_points')
                ->min(0)
                ->step(1)
                ->default(0)
                ->rules('nullable', 'integer', 'min:0'),

            Date::make('Warranty Expires At', 'warranty_at')
                ->default(now()->addYear())
                ->rules('required', 'date'),
        ];
    }
}
