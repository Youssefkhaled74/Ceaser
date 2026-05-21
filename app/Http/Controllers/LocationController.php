<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceCenter;
use App\Models\Winch;
use App\Models\Services;
use Illuminate\Http\Request;
use App\Traits\HandlesMediaUploads;

class LocationController extends Controller
{
    use HandlesMediaUploads;
    // Handle the form submission and save data to the database
    public function store(Request $request)
    {
        $Winch = Winch::create([
            'name' => $request->nameFromUser,
            'phone' => $request->phone,
            'lat' => $request->latitude,
            'lon' => $request->longitude,
        ]);
        $media = $request->only('image');
        // dd($media);
        $this->handleMediaUpload($Winch, $media, 'images');
        //return redirect()->to('http://127.0.0.1:8000/nova/resources/winches')->with('success', 'Winch saved successfully!');
        return redirect()->to(env("APP_URL") . 'nova/resources/winches')->with('success', 'Winch saved successfully!');
    }
    public function store_s(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'nameFromUserEn' => 'required|string|max:255',
            'nameFromUserAr' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'phone' => 'required|string',
            'service_type_id' => 'required|exists:service_types,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $service = new Services();
            
            $service->name = [
                'en' => $request->input('nameFromUserEn'),
                'ar' => $request->input('nameFromUserAr'),
            ];

            $service->description = $request->input('description');
            $service->address = $request->input('address');
            $service->lat = $request->input('latitude');
            $service->lon = $request->input('longitude');
            $service->phone = $request->input('phone');
            $service->service_type_id = $request->input('service_type_id');

            if ($request->hasFile('image')) {
                $media = $request->only('image');
                $this->handleMediaUpload($service, $media, 'images');
            }

            $service->save();

            // Fixed redirect - using request's root URL
            return redirect($request->root() . '/nova/resources/services')
                ->with('success', __('Service created successfully!'));

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', __('Error creating service: ') . $e->getMessage());
        }
    }
    public function editService($id)
    {
        $service = Services::findOrFail($id);
        return view('update_service', ['service' => $service->toArray()]);
    }
    public function updateService(Request $request, $id)
    {
        try {
            // Validate the request
            $validated = $request->validate([
                'nameFromUserEn' => 'required|string|max:255',
                'nameFromUserAr' => 'required|string|max:255',
                'description' => 'required|string',
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
                'address' => 'required|string',
                'phone' => 'required|string|max:20',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'service_type_id' => 'required|exists:service_types,id'
            ]);

            // Find the service or throw 404
            $service = Services::findOrFail($id);

            // Update basic information
            $service->name = [
                'en' => $request->input('nameFromUserEn'),
                'ar' => $request->input('nameFromUserAr'),
            ];

            $service->description = [
                'en' => $request->input('description'),
                'ar' => $request->input('description') // You might want to add Arabic description field
            ];

            // Update location information
            $service->lat = $request->input('latitude');
            $service->lon = $request->input('longitude');
            $service->address = $request->input('address');
            $service->phone = $request->input('phone');
            $service->service_type_id = $request->input('service_type_id');

            // Handle image upload if present
            if ($request->hasFile('image')) {
                try {
                    // Clear old media first
                    $service->clearMediaCollection('images');
                    
                    // Add new media
                    $service->addMediaFromRequest('image')
                        ->usingName($service->name['en'])
                        ->usingFileName(time() . '_' . $request->file('image')->getClientOriginalName())
                        ->toMediaCollection('images');
                } catch (\Exception $e) {
                    return back()
                        ->withInput()
                        ->with('error', __('Error uploading image: ') . $e->getMessage());
                }
            }

            // Save the service
            $service->save();

            // Redirect with success message
            return redirect()
                ->to(config('app.url') . '/nova/resources/services')
                ->with('success', __('Service updated successfully!'));

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', __('Error updating service: ') . $e->getMessage());
        }
    }

    public function editWinch($id)
    {
        $winch = Winch::findOrFail($id);
        return view('update_winch', ['winch' => $winch->toArray()]);
    }
    public function updateWinch(Request $request, $id)
    {
        $winch = Winch::findOrFail($id);
        $winch->name = $request->input('nameFromUser');
        $winch->lat = $request->input('latitude');
        $winch->lon = $request->input('longitude');
        $winch->phone = $request->input('phone');
        $media = $request->only('image');
        // Remove old media
        $winch->clearMediaCollection('images');
        // Replace 'photos' with your collection name
        // Add the new photo
        $winch->addMediaFromRequest('image')->toMediaCollection('images');
        // $this->handleMediaUpload($winch, $media, 'images');
        // dd($media);
        $winch->save();

        //return redirect()->to('http://127.0.0.1:8000/nova/resources/winches')->with('success', 'Services saved successfully!');
        return redirect()->to(env("APP_URL") . 'nova/resources/services')->with('success', 'Services saved successfully!');
    }
    public function store_mc(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'mobile' => 'required|string|max:20',
            'note' => 'nullable|string',
        ]);

        try {
            $Mc = new MaintenanceCenter();
            $Mc->name = $request->input('name');
            $Mc->latitude = $request->input('latitude');
            $Mc->longitude = $request->input('longitude');
            $Mc->mobile = $request->input('mobile');
            $Mc->note = $request->input('note');
            $Mc->save();

            // Fix the redirect URL
            return redirect('/nova/resources/maintenance-centers')->with('success', 'Maintenance Center saved successfully!');
            
            // Alternative ways to redirect:
            // return redirect()->route('nova.pages.maintenance-centers');
            // return redirect(config('nova.path') . '/resources/maintenance-centers');
        } catch (\Exception $e) {
            // Add error handling
            return back()
                ->withInput()
                ->with('error', 'Error saving Maintenance Center: ' . $e->getMessage());
        }
    }
}
