<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'VillageFunds') }}</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="h-full text-slate-900 antialiased" x-data="globalApp()">
        <div class="min-h-full flex">
            <!-- Sidebar -->
            <aside class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 bg-slate-900 shadow-2xl z-20">
                <div class="flex flex-col flex-1 min-h-0">
                    <div class="flex items-center h-20 flex-shrink-0 px-6 bg-slate-950 gap-3 border-b border-slate-800">
                        <div class="p-2 bg-emerald-500 rounded-lg shadow-lg shadow-emerald-500/20">
                            <i class="fa-solid fa-vault text-white text-xl"></i>
                        </div>
                        <div>
                            <span class="text-white font-bold text-lg block leading-tight">VillageFunds</span>
                            <span class="text-slate-500 text-xs font-medium uppercase tracking-wider">v2.0 System</span>
                        </div>
                    </div>
                    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                        <a href="{{ route('dashboard') }}" 
                           class="{{ request()->routeIs('dashboard') ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} group flex items-center px-4 py-3 text-sm font-bold rounded-xl transition-all duration-200">
                            <i class="fa-solid fa-chart-pie mr-3 w-5 text-center"></i>
                            <span>Dashboard</span>
                        </a>
                        <a href="#" class="text-slate-400 hover:bg-slate-800 hover:text-white group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200">
                            <i class="fa-solid fa-address-book mr-3 w-5 text-center"></i>
                            <span>Registry</span>
                        </a>
                        <a href="#" class="text-slate-400 hover:bg-slate-800 hover:text-white group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200">
                            <i class="fa-solid fa-file-invoice-dollar mr-3 w-5 text-center"></i>
                            <span>Ledger</span>
                        </a>
                        <a href="#" class="text-slate-400 hover:bg-slate-800 hover:text-white group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200">
                            <i class="fa-solid fa-briefcase mr-3 w-5 text-center"></i>
                            <span>Capital</span>
                        </a>
                    </nav>
                    <div class="p-4 bg-slate-950 border-t border-slate-800">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="h-10 w-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold border-2 border-emerald-500">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="overflow-hidden text-left">
                                <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-emerald-500">Administrator</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full py-2.5 bg-slate-800 hover:bg-rose-500 text-slate-400 hover:text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="md:pl-64 flex flex-col flex-1 bg-slate-50 min-h-screen">
                <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-8 sticky top-0 z-10 shadow-sm">
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                        @isset($header) {{ $header }} @else System Area @endisset
                    </h2>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-slate-500">{{ now()->format('l, d F Y') }}</span>
                        <a href="{{ route('profile.edit') }}" class="text-slate-400 hover:text-emerald-600 transition-colors">
                            <i class="fa-solid fa-gear text-lg"></i>
                        </a>
                    </div>
                </header>

                <main class="p-8 flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
        <script>
            function globalApp() {
                return {
                    formatCurrency(val) {
                        return new Intl.NumberFormat('th-TH', { style: 'currency', currency: 'THB' }).format(val);
                    }
                }
            }
        </script>
    </body>
</html>
