<?php

namespace App\Nova\Actions;

use App\Models\Branch;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Illuminate\Support\Collection;

class ApproveBranchChanges extends Action
{
    public function handle(ActionFields $fields, Collection $models)
    {
        foreach ($models as $model) {
            $vendor = Branch::find($model->branch_id);

            if ($vendor) {
                $media_trade_register_image_update = $model->getFirstMedia('trade_register_image_update');
                if ($media_trade_register_image_update) {
                    if ($vendor->hasMedia('trade_register_image')) {
                        $vendor->clearMediaCollection('trade_register_image');
                    }
                    $vendor->addMedia($media_trade_register_image_update->getPath())
                    ->preservingOriginal()
                    ->toMediaCollection('trade_register_image');
                }
                $media_place_image_update = $model->getFirstMedia('place_image_update');
                if ($media_place_image_update) {
                    if ($vendor->hasMedia('place_image')) {
                        $vendor->clearMediaCollection('place_image');
                    }
                    $vendor->addMedia($media_place_image_update->getPath())
                    ->preservingOriginal()
                    ->toMediaCollection('place_image');
                }
                $media_tax_card_image_update = $model->getFirstMedia('tax_card_image_update');
                if ($media_tax_card_image_update) {
                    if ($vendor->hasMedia('tax_card_image')) {
                        $vendor->clearMediaCollection('tax_card_image');
                    }
                    $vendor->addMedia($media_tax_card_image_update->getPath())
                    ->preservingOriginal()
                    ->toMediaCollection('tax_card_image');
                }
                $media_card_image_update = $model->getFirstMedia('card_image_update');
                if ($media_card_image_update) {
                    if ($vendor->hasMedia('card_image')) {
                        $vendor->clearMediaCollection('card_image');
                    }
                    $vendor->addMedia($media_card_image_update->getPath())
                    ->preservingOriginal()
                    ->toMediaCollection('card_image');
                }

                $vendor->update([
                    'name' => $model->name ?? $vendor->name,
                    'phone_one' => $model->phone_one ?? $vendor->phone_one,
                    'phone_two' => $model->phone_two ?? $vendor->phone_two,
                    'address' => $model->address ?? $vendor->address,
                    'lon' => $model->lon ?? $vendor->lon,
                    'lat' => $model->lat ?? $vendor->lat,
                    'facebook' => $model->facebook ?? $vendor->facebook,
                    'whatsapp' => $model->whatsapp ?? $vendor->whatsapp,
                    'twitter' => $model->twitter ?? $vendor->twitter,
                    'instagram' => $model->instagram ?? $vendor->instagram,
                    'linkedin' => $model->linkedin ?? $vendor->linkedin,
                    'tiktok' => $model->tiktok ?? $vendor->tiktok,
                    'website' => $model->website ?? $vendor->website,
                    'avaliable_time' => $model->avaliable_time ?? $vendor->avaliable_time,
                ]);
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
