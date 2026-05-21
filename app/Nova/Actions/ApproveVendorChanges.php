<?php

namespace App\Nova\Actions;

use App\Models\Vendor;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Illuminate\Support\Collection;

class ApproveVendorChanges extends Action
{
    public function handle(ActionFields $fields, Collection $models)
    {
        foreach ($models as $model) {
            $vendor = Vendor::find($model->vendor_id);

            if ($vendor) {
                $mediaItem = $model->getFirstMedia('vendor_update_image');
                if ($mediaItem) {
                    if ($vendor->hasMedia('vendor_image')) {
                        $vendor->clearMediaCollection('vendor_image');
                    }
                    $vendor->addMedia($mediaItem->getPath())
                    ->preservingOriginal()
                    ->toMediaCollection('vendor_image');
                }

                $vendor->update([
                    'name' => $model->name ?? $vendor->name,
                    'email' => $model->email ?? $vendor->email,
                    'phone' => $model->phone ?? $vendor->phone,
                    'type' => $model->type ?? $vendor->type,
                ]);

                if ($model->email) {
                    $vendor->update(['verifed_email' => null]);
                }
                if ($model->phone) {
                    $vendor->update(['verifed_phone' => null]);
                }

                $model->status = 1;
                $model->save();
            }
        }

        return Action::message('Changes approved successfully.');
    }

    public function name()
    {
        return 'Approve Vendor Changes';
    }
}
