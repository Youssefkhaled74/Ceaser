<?php

namespace App\Http\Controllers\Api\Admin;

use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\MaintenanceCenter;
use App\Http\Controllers\Controller;
use App\Http\Resources\MaintenanceCenterResource;
use Illuminate\Support\Facades\Validator;

class MaintenanceCenterController extends Controller
{
    use ApiResponse;
    public function index(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'per_page' => 'nullable|integer|min:1'
            ]);

            if ($validator->fails()) {
                return $this->errorResponse(422, $validator->errors()->first());
            }

            $perPage = $request->get('per_page', 10);
            $latitude = $request->get('latitude');
            $longitude = $request->get('longitude');

            $query = MaintenanceCenter::query();

            // Calculate distance and sort by nearest if coordinates are provided
            if ($latitude && $longitude) {
                $query->select('*')
                    ->selectRaw('
                        ( 6371 * acos( cos( radians(?) ) *
                        cos( radians( latitude ) ) *
                        cos( radians( longitude ) - radians(?) ) +
                        sin( radians(?) ) *
                        sin( radians( latitude ) ) ) ) AS distance', 
                        [$latitude, $longitude, $latitude]
                    )
                    ->orderBy('distance', 'asc'); // Sort by nearest first
            } else {
                $query->latest(); // Default sorting if no coordinates
            }

            $maintenanceCenters = $query->paginate($perPage);

            return $this->successResponse(200, 
                __('words.maintenance_centers_retrieved_successfully'), 
                [
                    'maintenance_centers' => MaintenanceCenterResource::collection($maintenanceCenters),
                    'pagination' => [
                        'total' => $maintenanceCenters->total(),
                        'per_page' => $maintenanceCenters->perPage(),
                        'current_page' => $maintenanceCenters->currentPage(),
                        'last_page' => $maintenanceCenters->lastPage(),
                        'from' => $maintenanceCenters->firstItem(),
                        'to' => $maintenanceCenters->lastItem(),
                    ],
                    'current_location' => $latitude && $longitude ? [
                        'latitude' => (float)$latitude,
                        'longitude' => (float)$longitude,
                    ] : null
                ]
            );
        } catch (\Exception $e) {
            return $this->errorResponse(500, __('words.an_error_occurred') . $e->getMessage());
        }
    }

    public function getTimeSlots($id)
    {
        try {
            $maintenanceCenter = MaintenanceCenter::find($id);

            if (!$maintenanceCenter) {
                return $this->errorResponse(404, __('words.maintenance_center_not_found'));
            }

            $timeSlots = $maintenanceCenter->timeSlots;

            return $this->successResponse(200, __('words.time_slots_retrieved_successfully'), $timeSlots);
        } catch (\Exception $e) {
            return $this->errorResponse(500, __('words.an_error_occurred') . $e->getMessage());
        }
    }
}
