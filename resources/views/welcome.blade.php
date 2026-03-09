<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VillageFunds — Digital Community Finance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-white text-slate-900 antialiased">
    <nav class="flex items-center justify-between px-8 py-6 max-w-7xl mx-auto">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-emerald-500 rounded-lg shadow-lg shadow-emerald-500/20">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="font-bold text-xl tracking-tight">VillageFunds</span>
        </div>
        <div class="flex items-center gap-6">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-slate-600 hover:text-emerald-600 transition-colors">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-slate-600 hover:text-emerald-600 transition-colors">Sign In</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-slate-900 text-white px-6 py-3 rounded-xl text-sm font-bold hover:bg-slate-800 transition-all shadow-lg shadow-slate-900/10">Get Started</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-8 py-20">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <h1 class="text-6xl font-extrabold text-slate-900 leading-[1.1] mb-8">
                    Modern Finance for <span class="text-emerald-500 underline decoration-emerald-200 underline-offset-8">Community.</span>
                </h1>
                <p class="text-xl text-slate-500 leading-relaxed mb-12 max-w-lg">
                    Transform your manual records into a secure digital ledger. Automated savings, fair loans, and transparent dividends.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('register') }}" class="bg-emerald-500 text-white px-10 py-5 rounded-2xl font-bold text-lg hover:bg-emerald-600 transition-all shadow-xl shadow-emerald-500/25 text-center">Start a Fund</a>
                    <a href="#features" class="bg-white border border-slate-200 text-slate-700 px-10 py-5 rounded-2xl font-bold text-lg hover:bg-slate-50 transition-all text-center">Platform Overview</a>
                </div>
            </div>
            <div class="relative">
                <div class="bg-emerald-50 rounded-[3rem] p-12 relative overflow-hidden">
                    <div class="absolute -right-20 -top-20 w-64 h-64 bg-white/50 rounded-full blur-3xl"></div>
                    <div class="space-y-6 relative z-10">
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-emerald-100">
                            <p class="text-slate-400 text-xs font-bold uppercase mb-1">Current Balance</p>
                            <p class="text-3xl font-bold text-emerald-600 tracking-tight">฿ 1,240,500.00</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                                <p class="text-slate-400 text-xs font-bold uppercase mb-1">Active Members</p>
                                <p class="text-2xl font-bold text-slate-900">124</p>
                            </div>
                            <div class="bg-slate-900 p-6 rounded-2xl shadow-xl">
                                <p class="text-emerald-400 text-xs font-bold uppercase mb-1">Dividends</p>
                                <p class="text-2xl font-bold text-white tracking-tight">฿ 45,200</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
