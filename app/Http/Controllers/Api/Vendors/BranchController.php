<?php

namespace App\Http\Controllers\Api\Vendors;

use App\Models\Admin;
use Laravel\Nova\URL;
use App\Models\Branch;
use App\Models\Vendor;
use App\Traits\ApiResponse;
use App\Models\BranchUpdate;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Traits\HandlesMediaUploads;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\API\BranchResource;
use App\Http\Resources\API\VendorResource;
use Laravel\Nova\Notifications\NovaNotification;

class BranchController extends Controller
{
    use ApiResponse, HandlesMediaUploads;

    public function index()
    {
        $branches = Branch::where('parent_branche', Auth::guard('vendor')->user()->id)
            ->where('active', 1)
            ->orderBy('main_branch', 'desc')
            ->get();
        return $this->successResponse(200, __('words.all_branches'), BranchResource::collection($branches));
    }
    public function show($id)
    {
        $branch = Branch::where('id', $id)
            ->where('active', 1)
            ->first();
        if (!$branch) {
            return $this->errorResponse(404, __('words.branch_not_found_or_inactive'));
        }
        return $this->successResponse(200, __('words.branch_details'), BranchResource::make($branch));
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // Branch
            'name' => 'required|string|max:255',
            'phone_one' => 'required|string|max:255',
            'phone_two' => 'nullable|string|max:255',
            'address' => 'required|string|max:255',
            'lon' => 'required|string|max:255',
            'lat' => 'required|string|max:255',
            'facebook' => 'nullable|url',
            'whatsapp' => 'nullable|url',
            'twitter' => 'nullable||url',
            'instagram' => 'nullable||url',
            'linkedin' => 'nullable||url',
            'tiktok' => 'nullable||url',
            'website' => 'nullable||url',
            'avaliable_time' => 'required|json',
            'trade_register_image' => 'required|file|mimes:png,jpg,jpeg,gif,svg',
            'tax_card_image' => 'required|file|mimes:png,jpg,jpeg,gif,svg',
            'place_image' => 'required|file|mimes:png,jpg,jpeg,gif,svg',
            'card_image' => 'required|file|mimes:png,jpg,jpeg,gif,svg',
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
        $Vendor = Auth::guard('vendor')->user();
        $data = $request->except('trade_register_image', 'tax_card_image', 'place_image', 'card_image');
        $Branch = $Vendor->branches()->create($data);
        $data['parent_branche'] = $Vendor->id;
        $media = $request->only('trade_register_image', 'tax_card_image', 'place_image', 'card_image');

        if (isset($media['trade_register_image'])) {
            $this->handleMediaUpload($Branch, $media['trade_register_image'], 'trade_register_image');
        }
        if (isset($media['tax_card_image'])) {
            $this->handleMediaUpload($Branch, $media['tax_card_image'], 'tax_card_image');
        }
        if (isset($media['place_image'])) {
            $this->handleMediaUpload($Branch, $media['place_image'], 'place_image');
        }
        if (isset($media['card_image'])) {
            $this->handleMediaUpload($Branch, $media['card_image'], 'card_image');
        }
        return $this->successResponse(201, __('words.branch_created_successfully'), BranchResource::make($Branch));
    }
    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            // Branch
            'name' => 'nullable|string|max:255',
            'phone_one' => 'nullable|string|max:255',
            'phone_two' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'lon' => 'nullable|string|max:255',
            'lat' => 'nullable|string|max:255',
            'facebook' => 'nullable|url',
            'whatsapp' => 'nullable|url',
            'twitter' => 'nullable||url',
            'instagram' => 'nullable||url',
            'linkedin' => 'nullable||url',
            'tiktok' => 'nullable||url',
            'website' => 'nullable||url',
            'avaliable_time' => 'nullable|json',
            'trade_register_image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg',
            'tax_card_image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg',
            'place_image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg',
            'card_image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
        try {
            $data = $request->except('tax_card_image_update', 'place_image_update', 'card_image_update', 'trade_register_image_update');
            $media = $request->only('trade_register_image_update', 'tax_card_image_update', 'place_image_update', 'card_image_update');
            $data['branch_id'] = $id;
            $branch = BranchUpdate::create($data);
            if (isset($media['trade_register_image_update'])) {
                $this->handleMediaUpload($branch, $media['trade_register_image_update'], 'trade_register_image_update');
            }
            if (isset($media['tax_card_image_update'])) {
                $this->handleMediaUpload($branch, $media['tax_card_image_update'], 'tax_card_image_update');
            }
            if (isset($media['place_image_update'])) {
                $this->handleMediaUpload($branch, $media['place_image_update'], 'place_image_update');
            }
            if (isset($media['card_image_update'])) {
                $this->handleMediaUpload($branch, $media['card_image_update'], 'card_image_update');
            }
            return $this->successResponse(201, __('words.your_data_is_being_reviewed_please_wait'));
        } catch (\Exception $e) {
            return $this->errorResponse(500, $e->getMessage());
        }
    }
    public function destroy($id): JsonResponse
    {
        try {
            $branch = Branch::find($id);
            if (! $branch) {
                return $this->errorResponse(404, __('words.branch_not_found'));
            }
            $branch->clearMediaCollection();
            $notification = NovaNotification::make()
            ->message('تم حذف الفرع: ' . $branch->name . ' بواسطة ' . $branch->parentBranch->name)
            ->icon('trash')
            ->type('error')
            ->action('عرض الفروع', "/resources/branches");

        Admin::all()->each(function ($user) use ($notification) {
            $user->notify($notification);
        });
        $message = "The branch {$branch->name} has been deleted. ";
        $message .= "Please review the associated details.";

        // Create the notification
        Notification::create([
            'vendor_id' => $branch->parent_branche,
            'message' => $message,
            'status' => 0,
        ]);
        $branch->delete();
            return $this->successResponse(200, __('words.branch_deleted_successfully'));
        } catch (\Exception $e) {
            return $this->errorResponse(500, $e->getMessage());
        }
    }

    public function makeMainBranch($id)
    {
        dd(public_path('img\logo.png'));
        $vendorId = Auth::guard('vendor')->user()->id;

        $branch = Branch::where('id', $id)
            ->where('parent_branche', $vendorId)
            ->first();

        if (!$branch) {
            return $this->errorResponse(404, __('words.branch_not_found'));
        }

        DB::transaction(function () use ($vendorId, $branch) {
            Branch::where('parent_branche', $vendorId)
                ->where('main_branch', 1)
                ->update(['main_branch' => 0]);
            $branch->update(['main_branch' => 1]);
        });

        return $this->successResponse(200, __('words.main_branch_updated_successfully'));
    }
}
