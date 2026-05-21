<?php

namespace App\Http\Controllers\Api\Admin;

use Exception;
use App\Models\Offer;
use App\Models\Order;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\API\OrderResource;
use Illuminate\Support\Facades\Validator;
use Outl1ne\NovaSettings\Models\Settings;

class OrderController extends Controller
{
    use ApiResponse;
    public function indexOld()
    {
        try {
            $limit = $request->limit ?? 10;
            $orderQuery = Order::query()->where('user_id', Auth::guard('vendor')->user()->id);
            $order = $limit !== 'all' ? $orderQuery->limit((int) $limit)->get() : $orderQuery->get();

            $result = [
                'order' => OrderResource::collection($order),
            ];

            return $this->successResponse(200, __('words.order_return_successfully'), $result);
        } catch (Exception $e) {
            return $this->errorResponse(500, __('an_error_occurred') . $e->getMessage());
        }
    }

	public function index(Request $request)
	{
		try {
			$limit = $request->limit ?? 10;
			$status = $request->status;

			$orderQuery = Order::query()
				->where('user_id', Auth::guard('vendor')->user()->id);

			if (!is_null($status)) {
				$orderQuery->where('status', $status);
			}

			$orders = $orderQuery->orderBy('created_at', 'desc')
				->paginate($limit === 'all' ? $orderQuery->count() : (int) $limit);

			$result = [
				'order' => OrderResource::collection($orders),
				'meta'  => [
					'total'         => $orders->total(),
					'per_page'      => $orders->perPage(),
					'current_page'  => $orders->currentPage(),
					'last_page'     => $orders->lastPage(),
				]
			];

			return $this->successResponse(200, __('words.order_return_successfully'), $result);

		} catch (Exception $e) {
			return $this->errorResponse(500, __('words.an_error_occurred') . ': ' . $e->getMessage());
		}
	}


    public function show($id)
    {
        try {
            $order = Order::where('user_id', Auth::guard('vendor')->user()->id)
                ->where('id', $id)->first();
            if (! $order) {
                return $this->errorResponse(404, __('words.no_order_found'));
            }
            $result = [
                'order' => OrderResource::make($order),
            ];
            return $this->successResponse(200, __('words.order_return_successfully'), $result);
        } catch (Exception $e) {
            return $this->errorResponse(500, __('words.an_error_occurred') . $e->getMessage());
        }
    }

    public function storeOld(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'branch_id' => 'required|exists:branches,id',
            'order_details' => 'required|array',
            'order_details.*.product_id' => 'required_without:order_details.*.offer_id|exists:products,id',
            'order_details.*.quantity' => 'required_without:order_details.*.offer_quantity|integer|min:1',
            'order_details.*.offer_id' => 'required_without:order_details.*.product_id|exists:offers,id',
            'order_details.*.offer_quantity' => 'required_with:order_details.*.offer_id|integer|min:1',
            'order_details.*.category_id' => 'required|exists:categories,id',
            'order_details.*.car_id' => 'nullable',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }

        $remaining_days = Settings::where('key', 'remaining_days')->first()->value ?? 0;
        $order = Order::create([
            'user_id' => Auth::guard('vendor')->user()->id,
            'remaining_days' =>  $remaining_days,
            'status' => '1',
            'branch_id' => $request->branch_id,
        ]);

        foreach ($request->order_details as $orderDetail) {
            if (isset($orderDetail['offer_id'])) {
                // Handle offer-based order detail
                $offer = Offer::with('products')->findOrFail($orderDetail['offer_id']);
                if ($offer->products->isEmpty()) {
                    $order->delete();
                    return $this->errorResponse(404, __('words.offer_has_no_products'));
                }

                foreach ($offer->products as $product) {
                    $order->orderDetails()->create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $product->pivot->quantity * $orderDetail['offer_quantity'],
                        'category_id' => $orderDetail['category_id'],
                        'car_id' => $orderDetail['car_id'] ?? null, 
                    ]);
                }
            } else {
                // Handle regular product order detail
                $order->orderDetails()->create([
                    'order_id' => $order->id,
                    'product_id' => $orderDetail['product_id'],
                    'quantity' => $orderDetail['quantity'],
                    'category_id' => $orderDetail['category_id'],
                    'car_id' => $orderDetail['car_id'] ?? null, 
                ]);
            }
        }

        return $this->successResponse(200, __('words.order_created_successfully'), OrderResource::make($order));
    }
	
	
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'branch_id' => 'required|exists:branches,id',
        'order_details' => 'required|array',
        'order_details.*.product_id' => 'required_without:order_details.*.offer_id|exists:products,id',
        'order_details.*.quantity' => 'required_without:order_details.*.offer_quantity|integer|min:1',
        'order_details.*.offer_id' => 'required_without:order_details.*.product_id|exists:offers,id',
        'order_details.*.offer_quantity' => 'required_with:order_details.*.offer_id|integer|min:1',
        'order_details.*.category_id' => 'required|exists:categories,id',
        'order_details.*.car_id' => 'sometimes|nullable',   
    ]);

    if ($validator->fails()) {
        return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
    }

    $remaining_days = Settings::where('key', 'remaining_days')->first()->value ?? 0;
    $order = Order::create([
        'user_id' => Auth::guard('vendor')->user()->id,
        'remaining_days' => $remaining_days,
        'status' => '1',
        'branch_id' => $request->branch_id,
    ]);

    foreach ($request->order_details as $orderDetail) {
        // معالجة car_id - إذا كانت null أو غير صحيحة أو 0، نجعلها 1
        $carId = $orderDetail['car_id'] ?? null;
        
        // تحويل القيم غير الصحيحة إلى 1
        if ($carId === null || $carId === '' || $carId === 'null' || 
            $carId === 'unknown' || $carId === 0 || $carId === '0') {
            $carId = 1;
        }

        if (isset($orderDetail['offer_id'])) {
            // Handle offer-based order detail
            $offer = Offer::with('products')->findOrFail($orderDetail['offer_id']);
            if ($offer->products->isEmpty()) {
                $order->delete();
                return $this->errorResponse(404, __('words.offer_has_no_products'));
            }

            foreach ($offer->products as $product) {
                $order->orderDetails()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $product->pivot->quantity * $orderDetail['offer_quantity'],
                    'category_id' => $orderDetail['category_id'],
                    'car_id' => $carId,
                ]);
            }
        } else {
            // Handle regular product order detail
            $order->orderDetails()->create([
                'order_id' => $order->id,
                'product_id' => $orderDetail['product_id'],
                'quantity' => $orderDetail['quantity'],
                'category_id' => $orderDetail['category_id'],
                'car_id' => $carId,
            ]);
        }
    }

    return $this->successResponse(200, __('words.order_created_successfully'), OrderResource::make($order));
}
    public function destroy($id)
    {
        try {
            $order = Order::where('user_id', Auth::guard('vendor')->user()->id)
                ->where('id', $id)->first();
            if (! $order) {
                return $this->errorResponse(404, message: __('words.order_not_found'));
            }
            // $order->orderDetails()->delete();
            // $order->delete();
            $order->update(['status' => '3']);
            return $this->successResponse(200, __('words.order_deleted_successfully'));
        } catch (Exception $e) {
            return $this->errorResponse(500, __('word.an_error_occurred') . $e->getMessage());
        }
    }


    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'branch_id' => 'required|exists:branches,id',
            'order_details' => 'required|array',
            'order_details.*.product_id' => 'required|exists:products,id',
            'order_details.*.quantity' => 'required|integer|min:1',
            'order_details.*.category_id' => 'required|exists:categories,id',
            'order_details.*.car_id' => 'required|exists:cars,id',
        ]);
    
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
    
        $order = Order::find($id);
        
        if (!$order) {
            return $this->errorResponse(404, __('words.order_not_found'));
        }
    
        if ($order->status != 1) {
            return $this->errorResponse(403, __('words.order_cannot_be_modified'));
        }
    
        // تحديث بيانات الطلب نفسه
        $order->update([
            'branch_id' => $request->branch_id,
        ]);
    
        // تحديث أو إضافة تفاصيل الطلب
        foreach ($request->order_details as $orderDetail) {
            $existingDetail = $order->orderDetails()->where('product_id', $orderDetail['product_id'])->first();
    
            if ($existingDetail) {
                // تحديث التفاصيل الموجودة
                $existingDetail->update([
                    'quantity' => $orderDetail['quantity'],
                    'category_id' => $orderDetail['category_id'],
                    'car_id' => $orderDetail['car_id'],
                ]);
            } else {
                // إضافة تفاصيل جديدة
                $order->orderDetails()->create([
                    'order_id' => $order->id,
                    'product_id' => $orderDetail['product_id'],
                    'quantity' => $orderDetail['quantity'],
                    'category_id' => $orderDetail['category_id'],
                    'car_id' => $orderDetail['car_id'],
                ]);
            }
        }
    
        return $this->successResponse(200, __('words.order_updated_successfully'), OrderResource::make($order));
    }

    public function storeOfferOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'branch_id' => 'required|exists:branches,id',
            'offer_id' => 'required|exists:offers,id',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }

        $offer = Offer::with('products')->findOrFail($request->offer_id);

        if ($offer->products->isEmpty()) {
            return $this->errorResponse(404, __('words.offer_has_no_products'));
        }

        $remaining_days = Settings::where('key', 'remaining_days')->first()->value ?? 0;
        $order = Order::create([
            'user_id' => Auth::guard('vendor')->user()->id,
            'remaining_days' => $remaining_days,
            'status' => '1', // Assuming '1' means 'pending' or 'active'
            'branch_id' => $request->branch_id,
        ]);

        foreach ($offer->products as $product) {
            $order->orderDetails()->create([
                'product_id' => $product->id,
                'quantity' => $product->pivot->quantity, // Quantity from offer_product pivot table
                'category_id' => $product->category_id,
                'car_id' => $product->car_id,
            ]);
        }

        // Load the orderDetails relationship to include in the response
        $order->load('orderDetails');

        return $this->successResponse(200, __('words.order_created_successfully'), OrderResource::make($order));
    }

    public function cancelOrder(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return $this->errorResponse(404, __('words.order_not_found'));
        }

        if ($order->status != 1) {
            return $this->errorResponse(403, __('words.order_cannot_be_canceled'));
        }

        $order->update([
            'status' => 'canceled',
            'is_canceled' => 1,
            'canceled_by' => Auth::guard('vendor')->user()->id,
            'note' => $request->note ?? null,
        ]);

        return $this->successResponse(200, __('words.order_canceled_successfully'), OrderResource::make($order));
    }

}
