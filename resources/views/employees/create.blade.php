@extends('layouts.app')

@section('title', 'Onboard Employee | CloudHR')
@section('page_title', 'Employee Onboarding')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('employees.index') }}" class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-700 transition">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i>
            Back to Directory
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-gray-50 bg-gray-50/50">
            <h3 class="text-xl font-bold text-gray-900">Employee Information</h3>
            <p class="text-sm text-gray-500 mt-1">Please fill in the details to create a new employee record for your organization.</p>
        </div>

        <form action="{{ route('employees.store') }}" method="POST" class="p-8 space-y-8">
            @csrf

            @if ($errors->any())
                <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </span>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                            placeholder="e.g. John Doe">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                            placeholder="john.doe@company.com">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Department</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <i data-lucide="briefcase" class="w-4 h-4"></i>
                        </span>
                        <select name="department" required
                            class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition appearance-none bg-white">
                            <option value="">Select Department</option>
                            <option value="Operations" {{ old('department') == 'Operations' ? 'selected' : '' }}>Operations</option>
                            <option value="Development" {{ old('department') == 'Development' ? 'selected' : '' }}>Development</option>
                            <option value="Marketing" {{ old('department') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                            <option value="HR" {{ old('department') == 'HR' ? 'selected' : '' }}>HR Management</option>
                            <option value="Sales" {{ old('department') == 'Sales' ? 'selected' : '' }}>Sales</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Joining Date</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <i data-lucide="calendar" class="w-4 h-4"></i>
                        </span>
                        <input type="date" name="joining_date" value="{{ old('joining_date') }}" required
                            class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-gray-100 flex items-center justify-end space-x-4">
                <a href="{{ route('employees.index') }}" class="px-6 py-3 text-sm font-bold text-gray-500 hover:text-gray-700 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-indigo-600 text-white px-10 py-3 rounded-xl text-sm font-bold hover:bg-indigo-700 shadow-indigo-200 shadow-lg transition transform hover:-translate-y-0.5">
                    Confirm & Save
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
