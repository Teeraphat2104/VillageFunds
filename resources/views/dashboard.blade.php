<x-app-layout>
    <x-slot name="header">Dashboard Terminal</x-slot>

    <div x-data="dashboardApp()" x-init="init()">
        <!-- Overview -->
        <div class="space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Members</p>
                    <p class="text-3xl font-black text-slate-900" x-text="stats.members"></p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Savings</p>
                    <p class="text-3xl font-black text-emerald-600" x-text="formatCurrency(stats.savings)"></p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Active Loans</p>
                    <p class="text-3xl font-black text-rose-600" x-text="formatCurrency(stats.active_loans)"></p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Est. Profit</p>
                    <p class="text-3xl font-black text-amber-600" x-text="formatCurrency(stats.net_profit)"></p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 bg-white p-8 rounded-3xl shadow-sm border border-slate-200 text-left">
                    <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2 italic">
                        <i class="fa-solid fa-chart-line text-emerald-500"></i> Capital Trajectory
                    </h3>
                    <canvas id="growthChart" height="120"></canvas>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 text-left">
                    <h3 class="text-lg font-bold text-slate-800 mb-6">Operations</h3>
                    <div class="space-y-3">
                        <button @click="showAddMember = true" class="w-full bg-slate-900 text-white p-4 rounded-2xl font-bold hover:bg-slate-800 transition-all flex items-center justify-between group">
                            <span>Register Member</span>
                            <i class="fa-solid fa-plus group-hover:rotate-90 transition-transform"></i>
                        </button>
                        <button class="w-full bg-white border border-slate-200 text-slate-700 p-4 rounded-2xl font-bold hover:bg-slate-50 transition-all flex items-center justify-between">
                            <span>Deposit Entry</span>
                            <i class="fa-solid fa-piggy-bank"></i>
                        </button>
                        <button class="w-full bg-white border border-slate-200 text-slate-700 p-4 rounded-2xl font-bold hover:bg-slate-50 transition-all flex items-center justify-between">
                            <span>Loan Apply</span>
                            <i class="fa-solid fa-hand-holding-dollar"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Registry -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden text-left">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-slate-800 italic">Global Registry</h3>
                    <div class="flex gap-2">
                        <button @click="fetchData()" class="p-2 text-slate-400 hover:text-emerald-600 transition-colors"><i class="fa-solid fa-arrows-rotate"></i></button>
                    </div>
                </div>
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Identity</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Verification</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white italic">
                        <template x-for="member in members" :key="member.id">
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-mono text-sm font-bold text-slate-900" x-text="member.member_code"></td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold text-slate-700" x-text="member.name"></span>
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="member.status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700'" class="px-3 py-1 text-[10px] font-black rounded-full uppercase" x-text="member.status"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Registration Modal -->
        <div x-show="showAddMember" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showAddMember = false" x-transition.opacity></div>
                <div class="bg-white rounded-[2.5rem] shadow-2xl relative w-full max-w-lg p-10 border border-slate-100 text-left" x-transition.scale.origin.bottom>
                    <form @submit.prevent="saveMember()">
                        <div class="flex justify-between items-center mb-8 italic">
                            <h3 class="text-2xl font-bold text-slate-900 uppercase tracking-tighter">New Entry</h3>
                            <button type="button" @click="showAddMember = false" class="text-slate-400 hover:text-slate-600 transition-colors"><i class="fa-solid fa-xmark text-xl"></i></button>
                        </div>
                        <div class="space-y-5 text-left">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Reference</label>
                                <input type="text" x-model="newMember.member_code" class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none transition-all font-mono" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Legal Name</label>
                                <input type="text" x-model="newMember.name" class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none transition-all" required>
                            </div>
                            <div class="grid grid-cols-2 gap-5 text-left">
                                <div>
                                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Contact</label>
                                    <input type="text" x-model="newMember.phone" class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Entry Date</label>
                                    <input type="date" x-model="newMember.join_date" class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none transition-all" required>
                                </div>
                            </div>
                        </div>
                        <div class="mt-10 flex flex-row-reverse gap-4 text-left">
                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white px-8 py-4 rounded-2xl font-bold transition-all shadow-lg shadow-emerald-500/20 active:scale-95 flex items-center gap-2">
                                <i class="fa-solid fa-check"></i> Append Record
                            </button>
                            <button type="button" @click="showAddMember = false" class="text-slate-400 font-bold px-6 py-4 hover:text-slate-600 transition-colors">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function dashboardApp() {
            return {
                showAddMember: false,
                stats: { members: 0, savings: 0, active_loans: 0, net_profit: 0 },
                members: [],
                newMember: { member_code: '', name: '', phone: '', join_date: new Date().toISOString().split('T')[0], status: 'active' },
                chartInstance: null,
                initialChartData: null,

                async init() {
                    await this.fetchData();
                    this.initChart();
                },

                async fetchData() {
                    try {
                        const reportRes = await fetch('/api/reports/dashboard');
                        const reportData = await reportRes.json();
                        this.stats.members = reportData.metrics.total_members;
                        this.stats.savings = reportData.metrics.total_savings;
                        this.stats.active_loans = reportData.metrics.active_loan_portfolio;
                        this.stats.net_profit = reportData.financials.net_profit_estimate;
                        const memRes = await fetch('/api/members');
                        this.members = await memRes.json();
                        if (this.chartInstance && reportData.growth_trends) {
                            this.updateChart(reportData.growth_trends);
                        } else {
                            this.initialChartData = reportData.growth_trends;
                        }
                    } catch (e) { console.error('Ledger Fail', e); }
                },

                async saveMember() {
                    const res = await fetch('/api/members', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                        body: JSON.stringify(this.newMember)
                    });
                    if (res.ok) {
                        this.showAddMember = false;
                        this.newMember = { member_code: '', name: '', phone: '', join_date: new Date().toISOString().split('T')[0], status: 'active' };
                        await this.fetchData();
                    }
                },

                initChart() {
                    const ctx = document.getElementById('growthChart')?.getContext('2d');
                    if (!ctx || !this.initialChartData) return;
                    this.chartInstance = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: this.initialChartData.map(d => d.month).reverse(),
                            datasets: [{
                                data: this.initialChartData.map(d => d.net_change).reverse(),
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.05)',
                                borderWidth: 3,
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#fff',
                                pointBorderColor: '#10b981',
                                pointBorderWidth: 2
                            }]
                        },
                        options: { 
                            responsive: true,
                            plugins: { legend: { display: false } }, 
                            scales: { 
                                y: { beginAtZero: true, grid: { color: '#f8fafc' } }, 
                                x: { grid: { display: false } } 
                            } 
                        }
                    });
                },

                updateChart(newData) {
                    this.chartInstance.data.labels = newData.map(d => d.month).reverse();
                    this.chartInstance.data.datasets[0].data = newData.map(d => d.net_change).reverse();
                    this.chartInstance.update();
                },

                formatCurrency(val) {
                    return new Intl.NumberFormat('th-TH', { style: 'currency', currency: 'THB' }).format(val);
                }
            }
        }
    </script>
</x-app-layout>
