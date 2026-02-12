@extends('layouts.app')

@section('title', 'Edit Employee | CloudHR')
@section('page_title', 'Update Employee Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('employees.index') }}" class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-700 transition">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i>
            Back to Directory
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-50 bg-gray-50/50">
            <h3 class="text-lg font-bold text-gray-900">Edit Profile: {{ $employee->name }}</h3>
        </div>

        <form action="{{ route('employees.update', $employee->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="p-4 mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg shadow-sm">
                    <div class="flex items-center mb-2">
                        <i data-lucide="alert-circle" class="w-5 h-5 mr-2"></i>
                        <span class="font-bold">Please fix the following:</span>
                    </div>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $employee->name) }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 outline-none focus:ring-2 focus:ring-indigo-500 transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $employee->email) }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 outline-none focus:ring-2 focus:ring-indigo-500 transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Department</label>
                    <select name="department" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                        <option value="Operations" {{ $employee->department == 'Operations' ? 'selected' : '' }}>Operations</option>
                        <option value="Development" {{ $employee->department == 'Development' ? 'selected' : '' }}>Development</option>
                        <option value="Marketing" {{ $employee->department == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                        <option value="HR" {{ $employee->department == 'HR' ? 'selected' : '' }}>HR</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Joining Date</label>
                    <input type="date" name="joining_date" value="{{ old('joining_date', $employee->joining_date) }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 outline-none focus:ring-2 focus:ring-indigo-500 transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Employee Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                        <option value="Active" {{ $employee->status == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ $employee->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="pt-8 border-t border-gray-100 flex justify-end space-x-4">
                <a href="{{ route('employees.index') }}" class="px-6 py-2.5 text-gray-500 font-bold hover:text-gray-700 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-indigo-600 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition transform hover:-translate-y-0.5">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
