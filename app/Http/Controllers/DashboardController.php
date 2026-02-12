<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance; // We will create this later
use App\Models\Leave;      // We will create this later
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $companyId = $user->company_id;

        // --- ROLE BASED REDIRECT ---
        // If the logged-in user is a regular employee,
        // they shouldn't see admin stats. Redirect them to Attendance.
        if ($user->role === 'employee') {
            return redirect()->route('attendance.index');
        }

        // --- ADMIN LOGIC (Runs only if role is admin) ---
        $today = Carbon::today()->toDateString();

        // 1. Fetch Latest Employees for the table
        $employees = Employee::where('company_id', $companyId)
                             ->latest()
                             ->take(5)
                             ->get();

        // 2. Fetch Stats
        $totalEmployees = Employee::where('company_id', $companyId)->count();

        // Count how many people clocked in today
        $presentToday = Attendance::where('company_id', $companyId)
                                  ->where('date', $today)
                                  ->count();

        // Count pending leave requests
        $pendingLeaves = Leave::where('company_id', $companyId)
                              ->where('status', 'Pending')
                              ->count();

        return view('dashboard', compact('totalEmployees', 'presentToday', 'pendingLeaves', 'user', 'employees'));
    }
}
