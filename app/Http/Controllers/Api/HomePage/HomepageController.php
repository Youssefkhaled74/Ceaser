<?php

namespace App\Http\Controllers\Api\HomePage;

use Exception;
use App\Models\Winch;
use App\Models\Branch;
use App\Models\Slider;
use App\Models\Vendor;
use App\Models\Services;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\WinchResource;
use App\Http\Resources\API\BranchResource;
use App\Http\Resources\API\SliderResource;
use App\Http\Resources\API\VendorResource;
use App\Http\Resources\API\ServiceResource;
use Illuminate\Support\Facades\Validator;
use Outl1ne\NovaSettings\Models\Settings;

class HomepageController extends Controller
{
    use ApiResponse;
    public function Homepageold(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lat' => 'required|string|max:255',
            'lon' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request') , $validator->errors());
        }

        try {
            $user = auth()->user();
            if (!$user) {
                return $this->errorResponse(404, __('words.user_not_found'));
            }

            $userFavoriteBranches = $user ? $user->favoriteBranches()->pluck('branch_id')->toArray() : [];

            $space = 5000;
            $lon = $request->lon ?? 0;
            $lat = $request->lat ?? 0;

            $winsh = Winch::query()
                ->select(
                    'winches.*',
                    DB::raw("6371000 * acos(cos(radians($lat))
                    * cos(radians(lat))
                    * cos(radians(lon) - radians($lon))
                    + sin(radians($lat))
                    * sin(radians(lat))) AS distance")
                )
                ->having('distance', '<', $space)
                ->orderBy('distance');

            $limit = $request->limit ?? 10;

            $slider = Slider::query();
            $vendor = Vendor::query();
            $service = Services::query();
            $branch = Branch::query()->get();
            $slidrt = $limit !== 'all' ? $slider->limit((int) $limit)->get() : $slider->get();
            $winsh = $limit !== 'all' ? $winsh->limit((int) $limit)->get() : $winsh->get();
            $vendor = $limit !== 'all' ? $vendor->limit((int) $limit)->get() : $vendor->get();
            $service = $limit !== 'all' ? $service->limit((int) $limit)->get() : $service->get();

            $userLat = $request->lat;
            $userLon = $request->lon;
            $radius = 5000;

            $NearbyWinsh = $this->getNearbyLocations($userLat, $userLon, $radius, Winch::class);
            $NearbyBranch = $this->getNearbyLocations($userLat, $userLon, $radius, Branch::class);
            $NearbyService = $this->getNearbyLocations($userLat, $userLon, $radius, Services::class);

            $vendorsWithBranches = $vendor->map(function ($vendorItem) use ($branch, $userFavoriteBranches) {
                $filteredBranches = $branch->filter(function ($branchItem) use ($vendorItem) {
                    return $branchItem->active == 1 && $branchItem->parent_branche == $vendorItem->id;
                });
                $branchCollection = $filteredBranches->map(function ($branchItem) use ($userFavoriteBranches) {
                    return array_merge(
                        (new BranchResource($branchItem))->toArray(request()),
                        ['is_favorite' => in_array($branchItem->id, $userFavoriteBranches) ? 1 : 0]
                    );
                });
			        $branchCollection = $branchCollection->values();
                return [
                    'vendor' => new VendorResource($vendorItem),
                    'branches' => $branchCollection, // Flattened structure
                ];
            });

            $result = [
                'slider' => SliderResource::collection($slidrt),
                'winsh' => WinchResource::collection($winsh),
                'vendors' => $vendorsWithBranches,
                'service' => ServiceResource::collection($service),
                'Nearby_places' => collect([
                    'winsh' => WinchResource::collection($NearbyWinsh),
                    'branch' => BranchResource::collection($NearbyBranch),
                    'service' => ServiceResource::collection($NearbyService),
                ])
            ];

            return $this->successResponse(200, __('words.data_retrieved_successfully'), $result);
        } catch (Exception $e) {
            return $this->errorResponse(500, __('words.an_error_occurred') . ': ' . $e->getMessage());
        }
    }

    public function HomepageOld2(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lat' => 'required|string|max:255',
            'lon' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }

        try {
            $user = auth()->user();
            if (!$user) {
                return $this->errorResponse(404, __('words.user_not_found'));
            }

            $userFavoriteBranches = $user ? $user->favoriteBranches()->pluck('branch_id')->toArray() : [];

            $space = 5000;
            $lon = $request->lon ?? 0;
            $lat = $request->lat ?? 0;

          //  $winsh = Winch::query()
            //    ->select(
          //          'winches.*',
         //           DB::raw("6371000 * acos(cos(radians($lat))
        //            * cos(radians(lat))
         //           * cos(radians(lon) - radians($lon))
                  //  + sin(radians($lat))
         //           * sin(radians(lat))) AS distance")
         //       )
         //       ->having('distance', '<', $space)
         //       ->orderBy('distance');

            $limit = $request->limit ?? 10;

            $slider = Slider::query();
            $vendor = Vendor::query();
            $service = Services::query();
			$winsh = Winch::query();
            $branch = Branch::query()->get();

            $slidrt = $limit !== 'all' ? $slider->limit((int) $limit)->get() : $slider->get();
            $winsh = $limit !== 'all' ? $winsh->limit((int) $limit)->get() : $winsh->get();
            $vendor = $limit !== 'all' ? $vendor->limit((int) $limit)->get() : $vendor->get();
            $service = $limit !== 'all' ? $service->limit((int) $limit)->get() : $service->get();

            $userLat = $request->lat;
            $userLon = $request->lon;
            $radius = 5000;

            $NearbyWinsh = $this->getNearbyLocations($userLat, $userLon, $radius, Winch::class);
            $NearbyBranch = $this->getNearbyLocations($userLat, $userLon, $radius, Branch::class);
            $NearbyService = $this->getNearbyLocations($userLat, $userLon, $radius, Services::class);

            // Filter out vendors where is_tofekeya == true or is_shown == true
            $vendorsWithBranches = $vendor
                ->reject(function ($vendorItem) {
                    return $vendorItem->is_tofekeya == true || $vendorItem->is_shown == true;
                })
                ->map(function ($vendorItem) use ($branch, $userFavoriteBranches) {
                    $filteredBranches = $branch->filter(function ($branchItem) use ($vendorItem) {
                        return $branchItem->active == 1 && $branchItem->parent_branche == $vendorItem->id;
                    });

                    $branchCollection = $filteredBranches->map(function ($branchItem) use ($userFavoriteBranches) {
                        return array_merge(
                            (new BranchResource($branchItem))->toArray(request()),
                            ['is_favorite' => in_array($branchItem->id, $userFavoriteBranches) ? 1 : 0]
                        );
                    });

                    $branchCollection = $branchCollection->values();

                    return [
                        'vendor' => new VendorResource($vendorItem),
                        'branches' => $branchCollection, 
                    ];
                });
			//dd($NearbyWinsh);

            $result = [
                'slider' => SliderResource::collection($slidrt),
                'winsh' => WinchResource::collection($winsh),
                'vendors' => $vendorsWithBranches,
                'service' => ServiceResource::collection($service),
                'Nearby_places' => collect([
                    'winsh' => WinchResource::collection($NearbyWinsh),
                    'branch' => BranchResource::collection($NearbyBranch),
                    'service' => ServiceResource::collection($NearbyService),
                ])
            ];

            return $this->successResponse(200, __('words.data_retrieved_successfully'), $result);
        } catch (Exception $e) {
            return $this->errorResponse(500, __('words.an_error_occurred') . ': ' . $e->getMessage());
        }
    }
	
public function Homepage(Request $request)
{
    $validator = Validator::make($request->all(), [
        'lat'          => 'required|string|max:255',
        'lon'          => 'required|string|max:255',
        'type'         => 'nullable|string|in:slider,winsh,vendors,service,Nearby_places',
        'keyword'      => 'nullable|string|max:255',
        'per_page'     => 'nullable|integer|min:1|max:100',
        'page'         => 'nullable|integer|min:1',
        'vendor_type'  => 'nullable|in:1,2' 
    ]);

    if ($validator->fails()) {
        return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
    }

    try {
        $user         = auth()->user();
        $type         = $request->input('type');
        $lat          = $request->lat;
        $lon          = $request->lon;
        $keyword      = $request->keyword;
        $perPage      = $request->per_page ?? 10;
        $currentPage  = $request->page ?? 1;
        $radius       = 5000;
        $vendorType   = $request->vendor_type; // ✅ قراءة نوع الفلتر

        $result = [];
        $getAll = empty($type);

        $paginate = function($query, $perPage, $currentPage) {
            return $query->paginate($perPage, ['*'], 'page', $currentPage);
        };

        if ($getAll || $type === 'slider') {
            $sliderQuery = Slider::query();
            $sliders = $paginate($sliderQuery, $perPage, $currentPage);
            $result['slider'] = [
                'data' => SliderResource::collection($sliders),
                'meta' => [
                    'total'         => $sliders->total(),
                    'per_page'      => $sliders->perPage(),
                    'current_page'  => $sliders->currentPage(),
                    'last_page'     => $sliders->lastPage(),
                ]
            ];
        }

        if ($getAll || $type === 'winsh') {
            $winshQuery = Winch::query();

            if ($keyword) {
                $winshQuery->where('name', 'like', "%{$keyword}%");
            }

            $winches = $paginate($winshQuery, $perPage, $currentPage);
            $result['winsh'] = [
                'data' => WinchResource::collection($winches),
                'meta' => [
                    'total'         => $winches->total(),
                    'per_page'      => $winches->perPage(),
                    'current_page'  => $winches->currentPage(),
                    'last_page'     => $winches->lastPage(),
                ]
            ];
        }

        if ($getAll || $type === 'vendors') {
            $branchQuery = Branch::where('active', 1)
                ->whereHas('parentBranch', function ($query) use ($vendorType) {
                    if ($vendorType) {
                        $query->where('type', $vendorType); // ✅ فلتر حسب القيمة
                    } else {
                        $query->whereIn('type', [1, 2]); // ✅ فلتر افتراضي
                    }
                })
                ->with(['parentBranch' => function ($query) {
                    $query->select('id', 'name', 'type');
                }]);

            if ($keyword) {
                $branchQuery->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                      ->orWhere('address', 'like', "%{$keyword}%");
                });
            }

            $branches = $paginate($branchQuery, $perPage, $currentPage);

            $branchCollection = $branches->map(function ($branchItem) use ($user) {
                $isFavorite = 0;

                if ($user) {
                    $isFavorite = $user->favoriteBranches()
                        ->where('branch_id', $branchItem->id)
                        ->exists() ? 1 : 0;
                }

                $vendorData = null;
                if ($branchItem->parentBranch) {
                    $vendorData = [
                        'vendor_id'   => $branchItem->parentBranch->id,
                        'vendor_name' => $branchItem->parentBranch->name,
                    ];
                }

                return array_merge(
                    (new BranchResource($branchItem))->toArray(request()),
                    [
                        'is_favorite' => $isFavorite,
                        'vendor_info' => $vendorData
                    ]
                );
            });

            $result['branches'] = [
                'data' => $branchCollection,
                'meta' => [
                    'total'         => $branches->total(),
                    'per_page'      => $branches->perPage(),
                    'current_page'  => $branches->currentPage(),
                    'last_page'     => $branches->lastPage(),
                ]
            ];
        }

        if ($getAll || $type === 'service') {
            $serviceQuery = Services::query();

            if ($keyword) {
                $serviceQuery->where(function ($q) use ($keyword) {
                    $q->where('name->en', 'like', "%{$keyword}%")
                      ->orWhere('name->ar', 'like', "%{$keyword}%")
                      ->orWhere('description', 'like', "%{$keyword}%");
                });
            }

            $services = $paginate($serviceQuery, $perPage, $currentPage);
            $result['service'] = [
                'data' => ServiceResource::collection($services),
                'meta' => [
                    'total'         => $services->total(),
                    'per_page'      => $services->perPage(),
                    'current_page'  => $services->currentPage(),
                    'last_page'     => $services->lastPage(),
                ]
            ];
        }

		if ($getAll || $type === 'Nearby_places') {
			// WINCH
			$nearbyWinchQuery = Winch::select('*', DB::raw("6371000 * acos(cos(radians($lat))
				* cos(radians(lat))
				* cos(radians(lon) - radians($lon))
				+ sin(radians($lat))
				* sin(radians(lat))) AS distance"))
				->having('distance', '<', $radius)
				->orderBy('distance');

			if ($keyword) {
				$nearbyWinchQuery->where('name', 'like', "%{$keyword}%");
			}

			$nearbyWinsh = $nearbyWinchQuery->get();

			// BRANCH
			$nearbyBranchQuery = Branch::select('*', DB::raw("6371000 * acos(cos(radians($lat))
				* cos(radians(lat))
				* cos(radians(lon) - radians($lon))
				+ sin(radians($lat))
				* sin(radians(lat))) AS distance"))
				->having('distance', '<', $radius)
				->orderBy('distance');

			if ($keyword) {
				$nearbyBranchQuery->where(function ($q) use ($keyword) {
					$q->where('name', 'like', "%{$keyword}%")
					  ->orWhere('address', 'like', "%{$keyword}%");
				});
			}

			$nearbyBranch = $nearbyBranchQuery->get();

			// SERVICE
			$nearbyServiceQuery = Services::select('*', DB::raw("6371000 * acos(cos(radians($lat))
				* cos(radians(lat))
				* cos(radians(lon) - radians($lon))
				+ sin(radians($lat))
				* sin(radians(lat))) AS distance"))
				->having('distance', '<', $radius)
				->orderBy('distance');

			if ($keyword) {
				$nearbyServiceQuery->where(function ($q) use ($keyword) {
					$q->where('name->en', 'like', "%{$keyword}%")
					  ->orWhere('name->ar', 'like', "%{$keyword}%")
					  ->orWhere('address', 'like', "%{$keyword}%");
				});
			}

			$nearbyService = $nearbyServiceQuery->get();

			$result['Nearby_places'] = [
				'winsh'   => WinchResource::collection($nearbyWinsh),
				'branch'  => BranchResource::collection($nearbyBranch),
				'service' => ServiceResource::collection($nearbyService),
			];
		}


        return $this->successResponse(200, __('words.data_retrieved_successfully'), $result);
    } catch (Exception $e) {
        return $this->errorResponse(500, __('words.an_error_occurred') . ': ' . $e->getMessage());
    }
}


    public function getSettings()
    {
        try {
            $settings = Settings::all();
            $result = [
                'settings' => $settings,
            ];
            return $this->successResponse(200, __('words.settings_retrieved_successfully'), $result);
        } catch (Exception $e) {
            return $this->errorResponse(500, __('words.an_error_occurred') . ': ' . $e->getMessage());
        }
    }
    
    public function searchServicesByName(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation_failed') , $validator->errors());
        }
        $name = $request->name;
        $services = Services::where('name', 'like', '%' . $name . '%')->get();
        return ServiceResource::collection($services);
        return $this->successResponse(200, __('words.services_retrieved_successfully'), $result);
    }

    public function getNearbyBranches(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lat' => 'required|numeric',
            'lon' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation_failed'), $validator->errors());
        }

        try {
            $userLon = $request->lon ?? 0;
            $userLat = $request->lat ?? 0;
            $radius = 5000;

            $user = auth()->guard('user')->user();

            $NearbyBranch = $this->getNearbyLocations($userLat, $userLon, $radius, Branch::class)
                ->filter(function ($branch) {
                    return $branch && $branch->active === 1;
                });

            if ($NearbyBranch->isEmpty()) {
                return $this->errorResponse(404, __('words.no_nearby_branches_found'));
            }

            $userFavoriteBranches = $user && method_exists($user, 'favoriteBranches')
                ? $user->favoriteBranches()->pluck('branch_id')->toArray()
                : [];

            $branchCollection = $NearbyBranch->map(function ($branchItem) use ($userFavoriteBranches) {
                return array_merge(
                    (new BranchResource($branchItem))->toArray(request()),
                    ['is_favorite' => in_array($branchItem->id, $userFavoriteBranches) ? 1 : 0]
                );
            });
			        $branchCollection = $branchCollection->values();


                    return $this->successResponse(200, __('words.nearby_branches_retrieved_successfully'), $branchCollection);
                } catch (Exception $e) {
                    return $this->errorResponse(500, __('words.an_error_occurred') . ': ' . $e->getMessage());
                }
    }

    private function getNearbyLocations($userLat, $userLon, $radius, $NVar)
    {
        return $NVar::select(
            '*',
            DB::raw("6371000 * acos(cos(radians($userLat))
        * cos(radians(lat))
        * cos(radians(lon) - radians($userLon))
        + sin(radians($userLat))
        * sin(radians(lat))) AS distance")
        )
            ->having('distance', '<', $radius)
            ->orderBy('distance')
            ->get();
    }
	
	
	
}
