<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'VillageFunds') }}</title>
        
        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        
        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        
        <style>
            [x-cloak] { display: none !important; }
            .scrollbar-hide::-webkit-scrollbar { display: none; }
            .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        </style>
    </head>
    <body class="h-full text-gray-900 antialiased font-sans" x-data="globalApp()">
        <div class="min-h-full flex flex-col md:flex-row">
            <!-- Sidebar -->
            <aside class="w-full md:w-64 bg-white border-r border-gray-200 flex-shrink-0 z-30">
                <div class="h-full flex flex-col">
                    <div class="h-16 flex items-center px-6 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center shadow-sm">
                                <i class="fa-solid fa-vault text-white text-sm"></i>
                            </div>
                            <span class="font-bold text-gray-900 text-lg tracking-tight">VillageFunds</span>
                        </div>
                    </div>

                    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto scrollbar-hide">
                        <p class="px-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Main Menu</p>
                        
                        <a href="{{ route('dashboard') }}" 
                           class="{{ request()->routeIs('dashboard') ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200">
                            <i class="fa-solid fa-grid-2 mr-3 w-5 text-center"></i>
                            <span>Dashboard</span>
                        </a>

                        {{-- Members viewable by everyone --}}
                        <a href="{{ route('web.members') }}" 
                           class="{{ request()->routeIs('web.members') ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200">
                            <i class="fa-solid fa-users mr-3 w-5 text-center"></i>
                            <span>Members</span>
                        </a>

                        {{-- Savings viewable by everyone --}}
                        <a href="{{ route('web.savings') }}" 
                           class="{{ request()->routeIs('web.savings') ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200">
                            <i class="fa-solid fa-wallet mr-3 w-5 text-center"></i>
                            <span>Savings</span>
                        </a>

                        {{-- Loans viewable by everyone --}}
                        <a href="{{ route('web.loans') }}" 
                           class="{{ request()->routeIs('web.loans') ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200">
                            <i class="fa-solid fa-hand-holding-dollar mr-3 w-5 text-center"></i>
                            <span>Loans</span>
                        </a>

                        <div class="pt-4 mt-4 border-t border-gray-100">
                            <p class="px-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">System</p>
                            @if(in_array(Auth::user()->user_type, ['admin', 'treasurer', 'committee']))
                            <a href="{{ route('web.reports') }}" 
                               class="{{ request()->routeIs('web.reports') ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200">
                                <i class="fa-solid fa-chart-bar mr-3 w-5 text-center"></i>
                                <span>Reports</span>
                            </a>
                            @endif

                            @if(Auth::user()->user_type === 'admin')
                            <a href="{{ route('web.settings') }}" 
                               class="{{ request()->routeIs('web.settings') ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200">
                                <i class="fa-solid fa-gear mr-3 w-5 text-center"></i>
                                <span>Settings</span>
                            </a>
                            @endif
                        </div>
                    </nav>

                    <div class="p-4 border-t border-gray-100 bg-gray-50/50 text-left">
                        <div class="flex items-center gap-3 p-2 rounded-lg">
                            <div class="h-9 w-9 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 font-semibold text-sm border border-primary-200">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate capitalize">{{ Auth::user()->user_type }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="mt-2">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-semibold text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i> Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 md:px-8 sticky top-0 z-20">
                    <div class="flex items-center gap-4">
                        <button class="md:hidden p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <h2 class="text-lg font-semibold text-gray-900">
                            @isset($header) {{ $header }} @else Dashboard @endisset
                        </h2>
                    </div>
                    
                    <div class="flex items-center gap-3 md:gap-5">
                        <div class="hidden sm:flex items-center text-sm font-medium text-gray-500 bg-gray-50 px-3 py-1.5 rounded-full border border-gray-100">
                            <i class="fa-regular fa-calendar-check mr-2 text-primary-500"></i>
                            {{ now()->format('d M Y') }}
                        </div>
                        <button class="relative p-2 text-gray-400 hover:text-gray-600 transition-colors">
                            <i class="fa-regular fa-bell text-xl"></i>
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                        </button>
                    </div>
                </header>

                <main class="flex-1 overflow-y-auto p-4 md:p-8">
                    <div class="max-w-7xl mx-auto">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        <script>
            function globalApp() {
                return {
                    formatCurrency(val) { return new Intl.NumberFormat('th-TH', { style: 'currency', currency: 'THB', minimumFractionDigits: 0 }).format(val || 0); },
                    formatNumber(val) { return new Intl.NumberFormat('th-TH').format(val || 0); }
                }
            }
        </script>
    </body>
</html>
