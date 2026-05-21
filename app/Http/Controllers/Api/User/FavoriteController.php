<?php

namespace App\Http\Controllers\Api\User;

use App\Models\User;
use App\Models\Branch;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\BranchResource;

class FavoriteController extends Controller
{
    use ApiResponse;

    public function addToFavorites($branchId)
    {
        if (!auth()->guard('user')->check()) {
            return $this->errorResponse(404, __('words.user.not_found'));
        }

        $user = auth()->guard('user')->user();

        $branch = Branch::findOrFail($branchId);
            

        if (!$branch) {
            return $this->errorResponse(404, __('words.branch.not_found'));
        }

        if ($user->favoriteBranches()->where('branch_id', $branchId)->exists()) {
            
            $user->favoriteBranches()->detach($branch);
            return $this->successResponse(200, __('words.branch.remove'));
        } else {
            $user->favoriteBranches()->attach($branch);
            return $this->successResponse(200, __('words.branch.add'));
        }
    }
    
    public function getFavorites()
    {
        if (!auth()->guard('user')->check()) {
            return $this->errorResponse(404, __('words.user.not_found'));
        }
        $user = auth()->guard('user')->user();
        $favorites = $user->favoriteBranches;

        return $this->successResponse(200, __('words.branch.return') , BranchResource::collection($favorites));

    }
}
