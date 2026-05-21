<?php

namespace App\Http\Controllers\Vendors;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Support\Facades\Validator;
use App\Traits\ApiResponse;

class VoucherController extends Controller
{
    use ApiResponse;
    public function index(Request $request){
        $voucher = Voucher::where('vendor_id', auth()->guard('vendor')->user()->id)->get();
        return $this->successResponse(200, 'All Vouchers', $voucher);
    }
    public function show(Request $request){
        $validator = Validator::make($request->all(), [
            'code' => 'required|exists:vouchers,code',
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, 'Bad Request', $validator->errors());
        }
        $voucher = Voucher::where('code',$request->code)->first();
        return $this->successResponse(200,'Get Voucher',$voucher);
    }
    public function redeem(Request $request){
        $validator = Validator::make($request->all(), [
            'code' => 'required|exists:vouchers,code',
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, 'Bad Request', $validator->errors());
        }
        $voucher = Voucher::where('code',$request->code)->first();
        if($voucher->status == 1){
            return $this->errorResponse(500, 'Voucher already used');
        }
        $voucher->update([
            'vendor_id' => auth()->guard('vendor')->user()->id,
            'status' => 1
        ]);
        return $this->successResponse(200, 'Redeem Code Successfully');
    }

}
