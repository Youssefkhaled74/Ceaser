<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Models\QRCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class OperationsController extends Controller
{
    use ApiResponse;

    public function scanQrCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|exists:qr_codes,code',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                422, 
                __('words.validation_failed'),
                $validator->errors()
            );
        }

        try {
            DB::beginTransaction();

            $qr = QRCode::where('code', $request->code)->first();
            $vendor = auth('vendor')->user();

            // Check if vendor already scanned this QR
            if ($qr->vendor_scanned) {
                return $this->errorResponse(
                    422, 
                    __('words.qr_code_already_scanned_by_vendor')
                );
            }

            // Update QR code with vendor scan details
            $qr->update([
                'vendor_id' => $vendor->id,
                'vendor_scanned' => true,
                'vendor_scanned_at' => now(),
            ]);

            // Check if all required parties have scanned
            if ($qr->user_scanned && $qr->technician_scanned && $qr->vendor_scanned) {
                $qr->update([
                    'status' => 1,
                    'scanned_at' => now()
                ]);
            }

            // Add points to vendor's wallet
            $vendor->addPoints($qr->vendor_points);

            DB::commit();

            $result = [
                "total_wallet_points" => $vendor->wallet_points,
                "earned_points" => $qr->vendor_points,
                "scan_status" => [
                    "user_scanned" => $qr->user_scanned,
                    "technician_scanned" => $qr->technician_scanned,
                    "vendor_scanned" => true,
                    "fully_activated" => $qr->status == 1
                ],
                "product" => [
                    "name" => $qr->product->name,
                    "code" => $qr->product->bar_code
                ]
            ];

            return $this->successResponse(
                200, 
                __('words.qr_code_scanned_successfully'), 
                $result
            );

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Vendor QR Scan Error: ' . $e->getMessage());
            return $this->errorResponse(
                500, 
                __('words.error_processing_scan')
            );
        }
    }

    public function getWallet()
    {
        try {
            $vendor = auth('vendor')->user();
            
            // Get recent scans (last 5)
            $recentScans = QRCode::where('vendor_id', $vendor->id)
                ->where('vendor_scanned', true)
                ->orderBy('vendor_scanned_at', 'desc')
                ->take(5)
                ->get()
                ->map(function ($qr) {
                    return [
                        'code' => $qr->code,
                        'points' => $qr->vendor_points,
                        'scanned_at' => $qr->vendor_scanned_at->format('Y-m-d H:i:s'),
                        'product_name' => $qr->product->name ?? 'N/A'
                    ];
                });

            // Get total scans count
            $totalScans = QRCode::where('vendor_id', $vendor->id)
                ->where('vendor_scanned', true)
                ->count();

            $walletData = [
                'current_balance' => $vendor->wallet_points,
                'total_scans' => $totalScans,
                'recent_activities' => $recentScans,
                'vendor_info' => [
                    'id' => $vendor->id,
                    'name' => $vendor->name,
                    'email' => $vendor->email,
                ]
            ];

            return $this->successResponse(
                200,
                'Wallet details retrieved successfully',
                $walletData
            );

        } catch (\Exception $e) {
            \Log::error('Vendor Wallet Error: ' . $e->getMessage());
            return $this->errorResponse(
                500,
                'Error retrieving wallet details'
            );
        }
    }

    public function getTransactionHistory(Request $request)
    {
        try {
            $vendor = auth('vendor')->user();
            
            $query = QRCode::where('vendor_id', $vendor->id)
                ->where('vendor_scanned', true)
                ->with('product')
                ->orderBy('vendor_scanned_at', 'desc');

            // Optional pagination
            $perPage = $request->get('per_page', 10);
            $transactions = $query->paginate($perPage);

            $formattedTransactions = $transactions->map(function ($qr) {
                return [
                    'id' => $qr->id,
                    'code' => $qr->code,
                    'points' => $qr->vendor_points,
                    'scanned_at' => $qr->vendor_scanned_at->format('Y-m-d H:i:s'),
                    'product' => [
                        'id' => $qr->product->id ?? null,
                        'name' => $qr->product->name ?? 'N/A',
                    ]
                ];
            });

            $response = [
                'transactions' => $formattedTransactions,
                'pagination' => [
                    'total' => $transactions->total(),
                    'per_page' => $transactions->perPage(),
                    'current_page' => $transactions->currentPage(),
                    'last_page' => $transactions->lastPage(),
                ]
            ];

            return $this->successResponse(
                200,
                'Transaction history retrieved successfully',
                $response
            );

        } catch (\Exception $e) {
            \Log::error('Vendor Transaction History Error: ' . $e->getMessage());
            return $this->errorResponse(
                500,
                'Error retrieving transaction history'
            );
        }
    }
	    public function getUserProducts(Request $request)
    {
        try {
            $user = auth()->guard('user')->user();
            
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
            Log::error('Get User Products Error: ' . $e->getMessage() . ' in file ' . $e->getFile() . ' on line ' . $e->getLine() . ' with trace: ' . $e->getTraceAsString());
            return $this->errorResponse(
                500,
                'Error retrieving user products' . $e->getMessage() . ' in file ' . $e->getFile() . ' on line ' . $e->getLine() . ' with trace: ' . $e->getTraceAsString()  
            );
        }
    }
}
