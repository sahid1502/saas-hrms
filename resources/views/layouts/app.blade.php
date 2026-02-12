<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CloudHR')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900" x-data="{ sidebarOpen: false, sidebarHide: false }">
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-gray-900/50 lg:hidden" x-cloak></div>

    <div class="flex h-screen overflow-hidden">
        <aside :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen, 'lg:w-64': !sidebarHide, 'lg:w-20': sidebarHide}"
               class="fixed inset-y-0 left-0 z-50 bg-slate-900 text-white transition-all duration-300 lg:static lg:translate-x-0 flex flex-col">

            <div class="flex h-16 items-center px-6 border-b border-slate-800 shrink-0">
                <div class="bg-indigo-500 p-1.5 rounded-lg shrink-0"><i data-lucide="layers" class="w-6 h-6"></i></div>
                <span x-show="!sidebarHide" class="text-xl font-bold tracking-tight ml-3">CloudHR</span>
            </div>

            <nav class="mt-6 px-4 flex-1 space-y-1 overflow-y-auto">
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="layout-grid" class="w-5 h-5 shrink-0"></i><span x-show="!sidebarHide" class="ml-3">Dashboard</span>
                </a>

                <a href="{{ route('employees.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('employees.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="users" class="w-5 h-5 shrink-0"></i><span x-show="!sidebarHide" class="ml-3">Employees</span>
                </a>
                @endif

                <a href="{{ route('attendance.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('attendance.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="calendar-check" class="w-5 h-5 shrink-0"></i><span x-show="!sidebarHide" class="ml-3">Attendance</span>
                </a>

                <a href="{{ route('leaves.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('leaves.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="clipboard-list" class="w-5 h-5 shrink-0"></i>
                    <span x-show="!sidebarHide" class="ml-3">Leave Requests</span>
                </a>
            </nav>

            <div class="p-4 border-t border-slate-800 bg-slate-900/50">
                <div class="flex items-center mb-4 px-2 overflow-hidden">
                    <div class="w-8 h-8 shrink-0 rounded-full bg-indigo-500 flex items-center justify-center text-xs font-bold text-white">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <div x-show="!sidebarHide" class="ml-3 text-xs truncate">
                        <p class="font-medium text-slate-200">{{ Auth::user()->name }}</p>
                        <p class="text-slate-500 capitalize">{{ Auth::user()->role }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">@csrf
                    <button class="flex w-full items-center px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 rounded-lg transition">
                        <i data-lucide="log-out" class="w-4 h-4 shrink-0"></i><span x-show="!sidebarHide" class="ml-2">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex flex-1 flex-col overflow-hidden">
            <header class="h-16 bg-white border-b flex items-center justify-between px-8 shadow-sm shrink-0">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-500 mr-4"><i data-lucide="menu" class="w-6 h-6"></i></button>
                    <button @click="sidebarHide = !sidebarHide" class="hidden lg:block text-gray-500 hover:bg-gray-100 p-2 rounded-lg"><i data-lucide="align-left" class="w-5 h-5"></i></button>
                    <h2 class="hidden md:block text-lg font-semibold text-gray-700 ml-4">@yield('page_title', 'Enterprise Dashboard')</h2>
                </div>

                <div class="flex items-center space-x-4" x-data="{
                    currentTime: '',
                    init() {
                        this.updateTime();
                        setInterval(() => this.updateTime(), 1000);
                    },
                    updateTime() {
                        const now = new Date();
                        this.currentTime = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
                    }
                }">
                    <div class="flex items-center bg-gray-100 rounded-full px-4 py-1.5 border border-gray-200 shadow-sm">
                        <div class="flex items-center text-indigo-600 font-bold text-xs mr-4 pr-4 border-r border-gray-300">
                            <i data-lucide="clock" class="w-3.5 h-3.5 mr-1.5"></i>
                            <span x-text="currentTime"></span>
                        </div>

                        <span class="text-xs font-medium mr-3 text-gray-500 hidden sm:inline">Shift: 09:00 - 18:00</span>

                        @php
                            $todayLog = \App\Models\Attendance::where('user_id', Auth::id())
                                        ->where('date', date('Y-m-d'))->first();
                        @endphp

                        @if(!$todayLog)
                            <form action="{{ route('attendance.clock-in') }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-green-600 text-white text-[10px] uppercase font-black px-4 py-1 rounded-full hover:bg-green-700 transition">Clock In</button>
                            </form>
                        @elseif($todayLog && !$todayLog->clock_out)
                            <form action="{{ route('attendance.clock-out') }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-red-600 text-white text-[10px] uppercase font-black px-4 py-1 rounded-full hover:bg-red-700 transition">Clock Out</button>
                            </form>
                        @else
                            <div class="flex items-center text-green-600 px-2">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5 mr-1"></i>
                                <span class="text-[10px] uppercase font-bold">Shift Ended</span>
                            </div>
                        @endif
                    </div>
                    <i data-lucide="bell" class="w-5 h-5 text-gray-400 cursor-pointer"></i>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-8">
                @yield('content')
            </main>
        </div>
    </div>
    <script>document.addEventListener('DOMContentLoaded', () => { lucide.createIcons(); });</script>
</body>
</html>
