<?php
namespace App\Http\Controllers;

use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Start the query with SaaS Isolation
        $query = Leave::where('company_id', $user->company_id);

        // ROLE FILTER:
        // If not admin, filter by user_id so they only see their own
        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        $leaves = $query->with('user')->latest()->get();

        return view('leaves.index', compact('leaves', 'user'));
    }

    // Status Update for Admin
    public function updateStatus(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $leave = Leave::where('company_id', Auth::user()->company_id)->findOrFail($id);
        $leave->update(['status' => $request->status]);

        return back()->with('success', 'Status updated to ' . $request->status);
    }
}
