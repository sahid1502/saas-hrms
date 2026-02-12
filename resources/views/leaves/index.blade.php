@extends('layouts.app')
@section('content')

<div class="space-y-6">
    @if(Auth::user()->role === 'employee')
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold mb-4">Apply for Leave</h3>
        <form action="{{ route('leaves.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <select name="leave_type" class="rounded-lg border-gray-300">
                <option>Sick Leave</option>
                <option>Casual Leave</option>
            </select>
            <input type="date" name="start_date" class="rounded-lg border-gray-300" required>
            <input type="date" name="end_date" class="rounded-lg border-gray-300" required>
            <textarea name="reason" placeholder="Reason" class="md:col-span-3 rounded-lg border-gray-300"></textarea>
            <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold">Submit</button>
        </form>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50 flex justify-between">
            <h3 class="font-bold text-gray-800">
                {{ Auth::user()->role === 'admin' ? 'All Employee Requests' : 'My Leave Requests' }}
            </h3>
        </div>
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                <tr>
                    @if(Auth::user()->role === 'admin') <th class="px-6 py-3">Employee</th> @endif
                    <th class="px-6 py-3">Type</th>
                    <th class="px-6 py-3">Dates</th>
                    <th class="px-6 py-3">Status</th>
                    @if(Auth::user()->role === 'admin') <th class="px-6 py-3 text-right">Actions</th> @endif
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($leaves as $leave)
                <tr>
                    @if(Auth::user()->role === 'admin')
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $leave->user->name }}</td>
                    @endif
                    <td class="px-6 py-4">{{ $leave->leave_type }}</td>
                    <td class="px-6 py-4 text-sm">{{ $leave->start_date }} to {{ $leave->end_date }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-bold
                            {{ $leave->status == 'Approved' ? 'bg-green-100 text-green-700' : ($leave->status == 'Rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ $leave->status }}
                        </span>
                    </td>
                    @if(Auth::user()->role === 'admin' && $leave->status === 'Pending')
                    <td class="px-6 py-4 text-right space-x-2">
                        <form action="{{ route('leaves.status', $leave->id) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="Approved">
                            <button class="text-green-600 font-bold text-xs hover:underline">Approve</button>
                        </form>
                        <form action="{{ route('leaves.status', $leave->id) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="Rejected">
                            <button class="text-red-600 font-bold text-xs hover:underline">Reject</button>
                        </form>
                    </td>
                    @elseif(Auth::user()->role === 'admin')
                    <td class="px-6 py-4 text-right text-gray-400 text-xs italic">Processed</td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
