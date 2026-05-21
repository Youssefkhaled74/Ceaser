<?php

namespace App\Nova\Actions;

use App\Exports\OrderExport;
use Illuminate\Bus\Queueable;
use Laravel\Nova\Actions\Action;
use Illuminate\Support\Collection;
use Laravel\Nova\Fields\ActionFields;
use Illuminate\Queue\InteractsWithQueue;
use Laravel\Nova\Http\Requests\NovaRequest;
use Illuminate\Support\Facades\Storage;

class ExportOrder extends Action
{
    use InteractsWithQueue, Queueable;

    public $name = 'Export Order';

    public function handle(ActionFields $fields, Collection $models)
    {
        $order = $models->first();
        
        if (!$order) {
            return Action::danger('No order selected.');
        }

        // Eager load necessary relationships
        $order->load([
            'user',
            'orderDetails.product',
            'orderDetails.category'
        ]);

        $filename = 'order_' . $order->id . '_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        
        try {
            $export = new OrderExport(collect([$order]));
            $tempFile = $export->export($filename);
            
            // Copy to public storage for download
            $exportPath = 'exports/' . $filename;
            Storage::disk('public')->put($exportPath, file_get_contents($tempFile));
            
            // Clean up temp file
            @unlink($tempFile);
            
            // Return download response with full URL
            $fullUrl = config('app.url') . '/storage/' . $exportPath;
            return Action::download($fullUrl, $filename);
        } catch (\Exception $e) {
            return Action::danger('Failed to generate export: ' . $e->getMessage());
        }
    }

    public function fields(NovaRequest $request)
    {
        return [];
    }
} 