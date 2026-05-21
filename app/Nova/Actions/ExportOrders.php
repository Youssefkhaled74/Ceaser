<?php

namespace App\Nova\Actions;

use App\Exports\OrderExport;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Laravel\Nova\Actions\Action;
use Illuminate\Support\Collection;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Fields\Select;
use Illuminate\Queue\InteractsWithQueue;
use Laravel\Nova\Http\Requests\NovaRequest;
use Illuminate\Support\Facades\Storage;

class ExportOrders extends Action
{
    use InteractsWithQueue, Queueable;

    public $name = 'Export Orders';
    public $standalone = true;

    public function handle(ActionFields $fields, Collection $models)
    {
        $query = \App\Models\Order::query();
        
        // Apply filters from the request
        if (!empty($fields->user_id)) {
            $query->where('user_id', $fields->user_id);
        }

        if (!empty($fields->status)) {
            $query->where('status', $fields->status);
        }

        // Eager load all necessary relationships
        $orders = $query->with([
            'user',
            'orderDetails.product',
            'orderDetails.category'
        ])->get();
        
        if ($orders->isEmpty()) {
            return Action::danger('No orders found with the selected filters.');
        }

        $filename = 'orders_export_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        
        try {
            $export = new OrderExport($orders);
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
        return [
            Select::make('User', 'user_id')
                ->options(User::pluck('name', 'id'))
                ->nullable()
                ->placeholder('Select User'),

            Select::make('Status', 'status')
                ->options([
                    '1' => 'Pending',
                    '2' => 'Completed',
                    '3' => 'Cancelled',
                ])
                ->nullable()
                ->placeholder('Select Status'),
        ];
    }
} 