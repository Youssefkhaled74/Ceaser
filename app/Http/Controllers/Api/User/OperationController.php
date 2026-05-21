<?php

namespace App\Http\Controllers\Api\User;

use Log;
use App\Models\User;
use App\Models\QRCode;
use App\Models\Voucher;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Outl1ne\NovaSettings\Models\Settings;

class OperationController extends Controller
{
    use ApiResponse;
    public function __construct()
    {
        $this->middleware('auth:user');
    }
    public function index(Request $request)
    {
        $voucher = Voucher::where('user_id', auth()->guard('user')->user()->id)->first();
        return $this->successResponse(200, __('words.all_vouchers'), $voucher);
    }
    public function qrSancOld(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|exists:qr_codes,code',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), __('words.validation_failed'));
        }

        try {
            DB::beginTransaction();

            $qr = QRCode::where('code', $request->code)->first();
            $user = User::find($request->user()->id);

            if ($qr->user_scanned) {
                return $this->errorResponse(422, __('words.qr_code_already_scanned_by_user'));
            }

            $warrantyDays = $qr->product?->category?->warranty_days ?? $qr->category?->warranty_days ?? 365;

            $qr->update([
                'user_id' => $user->id,
                'user_scanned' => true,
                'user_scanned_at' => now(),
                'warranty_at' => now()->addDays($warrantyDays)
            ]);

            if ($qr->user_scanned && $qr->technician_scanned && $qr->vendor_scanned) {
                $qr->update([
                    'status' => 1,
                    'scanned_at' => now()
                ]);
            }

            $user->update([
                'point' => $user->point + $qr->user_points
            ]);

            DB::commit();

            $qr->refresh();

            $result = [
                "total_user_points" => $user->point,
                "earned_points" => $qr->user_points,
                "scan_status" => [
                    "user_scanned" => true,
                    "technician_scanned" => $qr->technician_scanned,
                    "vendor_scanned" => $qr->vendor_scanned,
                    "fully_activated" => $qr->status == 1
                ],
                "warranty_info" => [
                    "start_date" => $qr->user_scanned_at->format('Y-m-d'),
                    "days" => $warrantyDays,
                    "end_date" => $qr->warranty_at->format('Y-m-d')
                ],
                "product" => [
                    "name" => $qr->product->name ?? 'No Product',
                    "code" => $qr->product->bar_code ??'No code'
                ]
            ];

            return $this->successResponse(
                200, 
                __('words.qr_code_scanned_successfully'), 
                $result
            );

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('QR Scan Error: ' . $e->getMessage());
            return $this->errorResponse(
                500, 
                __('words.error_processing_scan'. $e->getMessage())
            );
        }
    }
	
	
	public function qrSanc(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'code' => 'required|exists:qr_codes,code',
		]);

		if ($validator->fails()) {
			return $this->errorResponse(422, __('words.bad_request'), __('words.validation_failed'));
		}

		try {
			DB::beginTransaction();

			$qr = QRCode::where('code', $request->code)->first();
			$user = User::find($request->user()->id);

			if ($qr->user_scanned) {
				return $this->errorResponse(422, __('words.qr_code_already_scanned_by_user'));
			}

			$warrantyDays = $qr->product?->category?->warranty_days ?? $qr->category?->warranty_days ?? 365;

			$qr->update([
				'user_id' => $user->id,
				'user_scanned' => true,
				'user_scanned_at' => now(),
				'warranty_at' => now()->addDays($warrantyDays)
			]);

			if ($qr->user_scanned && $qr->technician_scanned && $qr->vendor_scanned) {
				$qr->update([
					'status' => 1,
					'scanned_at' => now()
				]);
			}

			$user->update([
				'point' => $user->point + $qr->user_points
			]);

			DB::commit();

			$qr->refresh();

		$result = [
				"title"       => __('words.qrcode-title'),
				"sub_title"   => __('words.qrcode-sub_title'),
				"description" => __('words.qrcode-description'),

				"total_user_points" => $user->point,
				"earned_points" => $qr->user_points,
				"scan_status" => [
					"user_scanned" => true,
					"technician_scanned" => $qr->technician_scanned,
					"vendor_scanned" => $qr->vendor_scanned,
					"fully_activated" => $qr->status == 1
				],
				"warranty_info" => [
					"start_date" => $qr->user_scanned_at->format('Y-m-d'),
					"days" => $warrantyDays,
					"end_date" => $qr->warranty_at->format('Y-m-d')
				],
				"product" => [
					"name" => $qr->product->name ?? 'No Product',
					"code" => $qr->product->bar_code ?? 'No code'
				]
			];

			return $this->successResponse(
				200, 
				__('words.qr_code_scanned_successfully'), 
				$result
			);

		} catch (\Exception $e) {
			DB::rollBack();
			Log::error('QR Scan Error: ' . $e->getMessage());
			return $this->errorResponse(
				500, 
				__('words.error_processing_scan' . $e->getMessage())
			);
		}
	}

    public function generateVoucher(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'points' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), __('Validation Failed'));
        }

        $user = $request->user();

        if ($user->point < $request->points) {
            return $this->errorResponse(422, __('words.not_enough_points'));
        }

        $voucherValue = Settings::where('key', 'voucher_value')->first()->value;

        Voucher::create([
            'user_id' => $user->id,
            'points' => $request->points,
            'code' => rand(100000, 999999),
            'value' => $request->points * $voucherValue,
        ]);

        $user->update(['point' => $user->point - $request->points]);

        return $this->successResponse(200, __('words.voucher_generated_successfully'));
    }
    public function qrSancForActive(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|exists:qr_codes,code',
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), __('words.validation_failed'));
        }
        $qr = QRCode::where('code', $request->code)->first();
        if ($qr->status == 1) {
            return $this->errorResponse(422, __('words.qr_code_already_scanned'));
        }
        $qr->update(['status' => 1, 'user_id' => $request->user()->id]);
        return $this->successResponse(200, __('words.qr_code_scanned_successfully'));
    }
	    public function getUserProducts(Request $request)
    {
        try {
            $user = auth('api')->user();
            
            if (!$user) {
                return $this->errorResponse(401, 'Unauthorized');
            }

            $query = QRCode::where('user_id', $user->id)
                ->where('user_scanned', true)
                ->with(['product' => function($query) {
                    $query->with('category');
                }])
                ->orderBy('user_scanned_at', 'desc');

            // Optional pagination
            $perPage = $request->get('per_page', 10);
            $products = $query->paginate($perPage);

            $formattedProducts = $products->map(function ($qr) {
                $warrantyStatus = $qr->warranty_at && now()->lt($qr->warranty_at) ? 'Valid' : 'Expired';
                
                return [
                    'qr_code' => $qr->code,
                    'scanned_at' => $qr->user_scanned_at->format('Y-m-d H:i:s'),
                    'warranty' => [
                        'status' => $warrantyStatus,
                        'expiry_date' => $qr->warranty_at?->format('Y-m-d'),
                        'days_remaining' => $warrantyStatus === 'Valid' ? now()->diffInDays($qr->warranty_at) : 0
                    ],
                    'product' => [
                        'id' => $qr->product->id,
                        'name' => $qr->product->name,
                        'category' => [
                            'id' => $qr->product->category->id ?? null,
                            'name' => $qr->product->category->name ?? 'N/A'
                        ],
                        'bar_code' => $qr->product->bar_code ?? null
                    ]
                ];
            });

            $response = [
                'products' => $formattedProducts,
                'pagination' => [
                    'total' => $products->total(),
                    'per_page' => $products->perPage(),
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                ]
            ];

            return $this->successResponse(
                200,
                'User products retrieved successfully',
                $response
            );

        } catch (\Exception $e) {
            Log::error('Get User Products Error: ' . $e->getMessage());
            return $this->errorResponse(
                500,
                'Error retrieving user products'
            );
        }
    }
}
