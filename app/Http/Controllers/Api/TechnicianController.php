<?php

namespace App\Http\Controllers\API;

use App\Models\Technician;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\QRCode;
use Illuminate\Support\Facades\DB;

class TechnicianController extends Controller
{
    use ApiResponse;

    public function __construct()
    {
        $this->middleware('auth:technician', ['except' => ['login', 'register']]);
    }
	public function login(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'email' => 'required|email',
			'password' => 'required|string|min:8',
		]);

		if ($validator->fails()) {
			return $this->errorResponse(
				422,
				'Validation error',
				$validator->errors()
			);
		}

		$technician = Technician::where('email', $request->email)->first();

		if (!$technician) {
			return $this->errorResponse(404, 'Invalid credentials');
		}

		if ($technician->is_active == 0) {
			return $this->errorResponse(
				403,
				'Your account is not activated yet. Please wait for approval.'
			);
		}

		if (!$token = auth('technician')->attempt($validator->validated())) {
			return $this->errorResponse(
				404,
				'Invalid credentials'
			);
		}

		$technician = auth('technician')->user();

		return $this->successResponse(200, 'Login successful', [
			'access_token' => $token,
			'token_type' => 'bearer',
			'expires_in' => auth('technician')->factory()->getTTL() * 60,
			'technician' => [
				'id' => $technician->id,
				'name' => $technician->name,
				'email' => $technician->email,
				'wallet_points' => $technician->wallet_points,
				'is_active' => $technician->is_active,
			],
		]);
	}


     public function register(Request $request)
     {
         $validator = Validator::make($request->all(), [
             'name' => 'required|string|max:255',
             'email' => 'required|string|email|max:255|unique:technicians',
             'password' => 'required|string|min:8',
         ]);

         if ($validator->fails()) {
             return response()->json($validator->errors(), 400);
         }

         $technician = Technician::create([
             'name' => $request->name,
             'email' => $request->email,
             'password' => Hash::make($request->password),
			 'is_active' =>  0,
         ]);

         return response()->json([
             'message' => 'Technician successfully registered',
             'technician' => $technician
         ], 201);
     }

    // Show authenticated technician profile
	public function profile()
	{
		$technician = auth('technician')->user();

		return $this->successResponse(200, 'Technician profile retrieved successfully', [
			'id' => $technician->id,
			'name' => $technician->name,
			'email' => $technician->email,
			'wallet_points' => $technician->wallet_points,
			'is_active' => $technician->is_active,
		]);
	}

	// Logout technician
	public function logout()
	{
		auth('technician')->logout();

		return $this->successResponse(200, 'Logged out successfully');
	}


    public function scanQrCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|exists:qr_codes,code',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, 'Validation failed', $validator->errors());
        }

        try {
            DB::beginTransaction();

            $qr = QRCode::where('code', $request->code)->first();
            $technician = auth('technician')->user();

            if ($qr->technician_scanned) {
                return $this->errorResponse(422, 'QR code already scanned by a technician');
            }

            $qr->technician_id = $technician->id;
            $qr->technician_scanned = true;
            $qr->technician_scanned_at = now();
            $qr->save();

            $qr->updateScanStatus();

            $technician->wallet_points += $qr->technician_points;
            $technician->save();

            DB::commit();

            return $this->successResponse(200, 'QR code scanned successfully', [
                'points_earned' => $qr->technician_points,
                'new_balance' => $technician->wallet_points,
                'scan_status' => [
                    'user_scanned' => $qr->user_scanned,
                    'technician_scanned' => true,
                    'vendor_scanned' => $qr->vendor_scanned,
                    'fully_scanned' => $qr->isFullyScanned()
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse(500, 'Error processing scan');
        }
    }

    /**
     * Get technician's wallet details
     */
    public function getWallet()
    {
        try {
            $technician = auth('technician')->user();
            
            // Get recent scans (last 5)
            $recentScans = QRCode::where('technician_id', $technician->id)
                ->where('status', 1)
                ->orderBy('scanned_at', 'desc')
                ->take(5)
                ->get()
                ->map(function ($qr) {
                    return [
                        'code' => $qr->code,
                        'points' => $qr->points,
                        'scanned_at' => $qr->scanned_at,
                        'product_name' => $qr->product->name ?? 'N/A'
                    ];
                });

            // Get total scans count
            $totalScans = QRCode::where('technician_id', $technician->id)
                ->where('status', 1)
                ->count();

            $walletData = [
                'current_balance' => $technician->wallet_points,
                'total_scans' => $totalScans,
                'recent_activities' => $recentScans,
                'technician_info' => [
                    'id' => $technician->id,
                    'name' => $technician->name,
                    'email' => $technician->email,
                ]
            ];

            return $this->successResponse(
                200,
                'Wallet details retrieved successfully',
                $walletData
            );

        } catch (\Exception $e) {
            \Log::error('Wallet Error: ' . $e->getMessage());
            return $this->errorResponse(
                500,
                'Error retrieving wallet details'
            );
        }
    }

    /**
     * Get technician's transaction history
     */
    public function getTransactionHistory(Request $request)
    {
        try {
            $technician = auth('technician')->user();
            
            $query = QRCode::where('technician_id', $technician->id)
                ->where('status', 1)
                ->with('product')
                ->orderBy('scanned_at', 'desc');

            // Optional pagination
            $perPage = $request->get('per_page', 10);
            $transactions = $query->paginate($perPage);

            $formattedTransactions = $transactions->map(function ($qr) {
                return [
                    'id' => $qr->id,
                    'code' => $qr->code,
                    'points' => $qr->points,
                    'scanned_at' => $qr->scanned_at,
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
            \Log::error('Transaction History Error: ' . $e->getMessage());
            return $this->errorResponse(
                500,
                'Error retrieving transaction history'
            );
        }
    }

    // protected function createNewToken($token)
    // {
    //     return response()->json([
    //         'access_token' => $token,
    //         'token_type' => 'bearer',
    //         'expires_in' => auth('technician')->factory()->getTTL() * 60,
    //         'technician' => auth('technician')->user()
    //     ]);
    // }
}
