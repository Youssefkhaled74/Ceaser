<?php

namespace App\Http\Controllers\Api\Vendors;

use App\Models\Blog;
use App\Models\Slider;
use App\Traits\ApiResponse;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\BlogResource;
use App\Http\Resources\API\SliderResource;

class HomeController extends Controller
{
    use ApiResponse;
    public function index()
    {
        $selider = Slider::get();
        
        $allSelider = SliderResource::collection($selider);

        $blogs = Blog::get();
        $allBlogs = BlogResource::collection($blogs);

        $data = [
            'sliders' => $allSelider,
            'blogs' => $allBlogs,
        ];
        return $this->successResponse(200, __('words.slider_return_successfully'), $data);
    }
    public function getVendorNotifications()
    {
        $vendorId = auth()->guard('vendor')->user()->id;
        $notifications = Notification::where('vendor_id', $vendorId)->get();
        return $this->successResponse(200, __('words.notifications_retrieved_successfully'), $notifications);
    }
    public function deleteVendorNotifications($id)
    {
        try {
            $notifications = Notification::where('id', $id)->first();
            if (!$notifications) {
                return $this->errorResponse(404, __('words.no_notifications_found'));
            }
            $notifications->delete();
            return $this->successResponse(200, __('words.deleted_successfully'), $notifications);
        } catch (\Exception $e) {
            return $this->errorResponse(500, __('words.an_error_occurred_while_retrieving_notifications') . ': ' . $e->getMessage());
        }
    }
}
