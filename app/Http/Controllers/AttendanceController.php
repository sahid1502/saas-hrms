<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function clockIn()
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();
        // Check if already clocked in today
        $existing = Attendance::where('user_id', $user->id)
                              ->where('date', $today)
                              ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You have already clocked in today!');
        }

        Attendance::create([
            'company_id' => $user->company_id,
            'user_id' => $user->id,
            'date' => $today,
            'clock_in' => Carbon::now()->toDateTimeString(),
        ]);

        return redirect()->back()->with('success', 'Clocked in successfully!');
    }

    public function clockOut()
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
                                ->where('date', $today)
                                ->whereNotNull('clock_in')
                                ->whereNull('clock_out')
                                ->first();

        if (!$attendance) {
            return redirect()->back()->with('error', 'No active clock-in found for today.');
        }

        $clockOutTime = Carbon::now();
        $clockInTime = Carbon::parse($attendance->clock_in);

        // Calculate total hours
        $totalMinutes = $clockOutTime->diffInMinutes($clockInTime);
        $totalHours = round($totalMinutes / 60, 2);

        $attendance->update([
            'clock_out' => Carbon::now()->toDateTimeString(),
            'total_hours' => $totalHours,
        ]);

        return redirect()->back()->with('success', "Clocked out! Total hours: $totalHours");
    }
    public function index()
    {
        $attendances = Attendance::where('company_id', auth()->user()->company_id)
            ->with('user') // Assuming user relationship exists
            ->latest('date')
            ->paginate(10);

        return view('attendance.index', compact('attendances'));
    }
}
