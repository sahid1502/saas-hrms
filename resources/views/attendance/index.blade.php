@extends('layouts.app')

@section('title', 'Attendance Logs | CloudHR')
@section('page_title', 'Attendance Management')

@section('content')
<div class="max-w-7xl mx-auto">

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded shadow-sm flex items-center">
            <i data-lucide="check-circle" class="w-5 h-5 mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded shadow-sm flex items-center">
            <i data-lucide="alert-circle" class="w-5 h-5 mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Daily Attendance Logs</h3>
            <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Company ID: {{ Auth::user()->company_id }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-500 uppercase text-[11px] font-bold">
                    <tr>
                        <th class="px-6 py-4">Employee</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Clock In</th>
                        <th class="px-6 py-4">Clock Out</th>
                        <th class="px-6 py-4">Total Hours</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($attendances as $record)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-xs font-bold mr-3 text-indigo-600">
                                    {{ substr($record->user->name, 0, 1) }}
                                </div>
                                <span class="font-semibold text-gray-900">{{ $record->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ \Carbon\Carbon::parse($record->date)->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 font-medium">
                            {{ $record->clock_in ? \Carbon\Carbon::parse($record->clock_in)->format('h:i A') : '---' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 font-medium">
                            {{ $record->clock_out ? \Carbon\Carbon::parse($record->clock_out)->format('h:i A') : '---' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-lg font-bold text-xs">
                                {{ $record->total_hours }} hrs
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($record->clock_out)
                                <span class="flex items-center text-green-600 text-xs font-bold">
                                    <i data-lucide="check" class="w-3 h-3 mr-1"></i> Completed
                                </span>
                            @else
                                <span class="flex items-center text-orange-500 text-xs font-bold animate-pulse">
                                    <i data-lucide="clock" class="w-3 h-3 mr-1"></i> On Shift
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                            <i data-lucide="calendar-x" class="w-12 h-12 mx-auto mb-3 opacity-20"></i>
                            No attendance records found for this company.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-100">
            {{ $attendances->links() }}
        </div>
    </div>
</div>
@endsection
