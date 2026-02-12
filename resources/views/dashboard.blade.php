@extends('layouts.app')

@section('title', 'Dashboard | CloudHR')
@section('page_title', 'Enterprise Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border shadow-sm">
            <p class="text-gray-500 text-sm font-medium">Total Staff</p>
            <div class="flex items-end justify-between mt-2">
                <h3 class="text-3xl font-bold">{{ $totalEmployees ?? 0 }}</h3>
                <span class="text-green-500 text-sm font-bold flex items-center"><i data-lucide="trending-up" class="w-4 h-4 mr-1"></i> 100%</span>
            </div>
        </div>
        </div>

    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Recent Employees</h3>
            <a href="{{ route('employees.create') }}" class="text-indigo-600 text-sm font-semibold hover:underline">+ Add Employee</a>
        </div>
        <table class="w-full text-left text-sm">
            </table>
    </div>
@endsection
