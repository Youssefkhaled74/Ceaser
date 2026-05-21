<?php

namespace App\Services\API;

use App\Models\Branch;
use App\Models\Vendor;
use Ichtrojan\Otp\Otp;
use Illuminate\Support\Facades\DB;
use App\Traits\HandlesMediaUploads;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\API\VendorResource;
use App\Models\VendorUpdate;

class VendorService
{
    use HandlesMediaUploads, ApiResponse;
    public function createVendor(array $data, $media)
    {
        return DB::transaction(function () use ($data, $media) {
            $vendor_data =
                collect($data)->only('name', 'email', 'phone', 'type','is_tofekeya', 'is_shown')->toArray();
            $vendor_data['password'] = Hash::make($data['password']);
            $Vendor = Vendor::create($vendor_data);

            $branch_data = collect($data)->only('phone_one', 'phone_two', 'address', 'lon', 'lat', 'facebook', 'twitter', 'instagram', 'linkedin', 'website', 'avaliable_time', 'tiktok', 'whatsapp')->toArray();
            $branch_data['parent_branche'] = $Vendor->id;
            $branch_data['main_branch'] = 1;
            $branch_data['name'] = $data['branch_name'];
            $Branch = Branch::create($branch_data);

            if (!empty($media['trade_register_image'])) {
                $this->handleMediaUpload($Branch, $media['trade_register_image'], 'trade_register_image');
            }
            if (!empty($media['tax_card_image'])) {
                $this->handleMediaUpload($Branch, $media['tax_card_image'], 'tax_card_image');
            }
            if (!empty($media['place_image'])) {
                $this->handleMediaUpload($Branch, $media['place_image'], 'place_image');
            }
            if (!empty($media['card_image'])) {
                $this->handleMediaUpload($Branch, $media['card_image'], 'card_image');
            }
            if (!empty($media['image'])) {
                $this->handleMediaUpload($Vendor, $media['image'], 'vendor_image');
            }
            return $Vendor;
        });
    }
    public function updateVendor(array $data, $id, $media){
        return DB::transaction(function () use ($data, $id, $media) {
            // $Vendor = Vendor::findOrFail($id);
            // if(isset($data['email'])){
            //     $data['verifed_email'] = null;
            // }
            // $data['is_active'] = 0;
            // $updated = $Vendor->update($data);
            // if (!$updated) {
            //     return false;
            // }
            // if (isset($media['image'])) {
            //     $dd = $this->updateMedia($Vendor, $media['image'], 'vendor_image');
            // }
            // return $Vendor;
            $Vendor = VendorUpdate::create([
                'vendor_id' => $id,
                'name' => $data['name'] ?? null,
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'type' => $data['type'] ?? null,
            ]);
            if (isset($media['image'])) {
                $this->handleMediaUpload($Vendor, $media['image'], 'vendor_update_image');
            }
            return $Vendor;
        });
    }
    public function deleteVendor($data){
        $this->deleteMedia($data, 'vendor_image');

        foreach ($data->branches as $branch) {
            $branch->clearMediaCollection();
        }
        $data->branches()->delete();
        $data->delete();
        return true;
    }
    public function getVendor($Vendor)
    {
        $Vendor = Vendor::findOrFail($Vendor);
        return  VendorResource::make($Vendor);
    }
}
