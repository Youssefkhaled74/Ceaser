<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TimeSlot;

class DashboardController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('maintenance')->user();
        $maintenanceCenter = $admin->maintenanceCenter;
        $userRequests = $admin->userRequests()
            ->with(['user'])
            ->latest()
            ->paginate(10);

        return view('maintenance.dashboard', compact('maintenanceCenter', 'userRequests'));
    }
	public function indexTimeSlots()
    {
        $maintenanceCenter = Auth::guard('maintenance')->user()->maintenanceCenter;
        $timeSlots = $maintenanceCenter->timeSlots;
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('maintenance.time_slots', compact('maintenanceCenter', 'timeSlots', 'daysOfWeek'));
    }
	public function store(Request $request)
    {
        $maintenanceCenter = Auth::guard('maintenance')->user()->maintenanceCenter;

        $validated = $request->validate([
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        // Check if the day already has a time slot
        $existingSlot = TimeSlot::where('maintenance_center_id', $maintenanceCenter->id)
            ->where('day', $validated['day'])
            ->first();

        if ($existingSlot) {
            return redirect()->back()->withErrors(['day' => 'A time slot for this day already exists.']);
        }

        TimeSlot::create([
            'maintenance_center_id' => $maintenanceCenter->id,
            'day' => $validated['day'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
        ]);

        return redirect()->back()->with('success', 'Time slot added successfully.');
    }
	public function update(Request $request, TimeSlot $timeSlot)
    {
        $maintenanceCenter = Auth::guard('maintenance')->user()->maintenanceCenter;

        if ($timeSlot->maintenance_center_id !== $maintenanceCenter->id) {
            return redirect()->back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $validated = $request->validate([
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $timeSlot->update([
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
        ]);

        return redirect()->back()->with('success', 'Time slot updated successfully.');
    }
	public function destroy(TimeSlot $timeSlot)
{
    $maintenanceCenter = Auth::guard('maintenance')->user()->maintenanceCenter;

    if ($timeSlot->maintenance_center_id !== $maintenanceCenter->id) {
        return redirect()->back()->withErrors(['error' => 'Unauthorized action.']);
    }

    $timeSlot->delete();

    return redirect()->back()->with('success', 'Time slot deleted successfully.');
}
} 