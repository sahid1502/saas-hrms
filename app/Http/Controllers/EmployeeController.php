<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\User;

class EmployeeController extends Controller
{
    public function index() {
        $employees = Employee::where('company_id', auth()->user()->company_id)->get();
        return view('employees.index', compact('employees'));
    }
    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees,email',
            'department' => 'required',
            'joining_date' => 'required|date'
        ]);

        $user = User::create([
            'company_id' => auth()->user()->company_id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt('123456'), // Default password
            'role' => 'employee',           // Make sure your users table has a role column
        ]);

        // 2. Create the Employee HR Profile
        Employee::create([
            'user_id' => $user->id,
            'company_id' => auth()->user()->company_id,
            'name' => $request->name,
            'email' => $request->email,
            'department' => $request->department,
            'joining_date' => $request->joining_date,
            'status' => 'Active'
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee added successfully!');
    }
    public function create()
    {
        return view('employees.create');
    }
    public function edit($id)
    {
        $employee = Employee::where('company_id', auth()->user()->company_id)
                            ->findOrFail($id);

        return view('employees.edit', compact('employee'));
    }
    public function update(Request $request, $id)
    {
        $employee = Employee::where('company_id', auth()->user()->company_id)
                            ->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $id,
            'department' => 'required',
            'joining_date' => 'required|date',
            'status' => 'required|in:Active,Inactive'
        ]);

        $employee->update($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');
    }
    public function destroy($id)
    {
        $employee = Employee::where('company_id', auth()->user()->company_id)
                            ->findOrFail($id);

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully!');
    }
}
