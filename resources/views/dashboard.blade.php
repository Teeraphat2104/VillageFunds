<x-app-layout>
    <x-slot name="header">System Overview</x-slot>

    <div x-data="dashboardApp()" x-init="init()">
        <!-- Stats Grid (Visible to Staff) -->
        @if(in_array(Auth::user()->user_type, ['admin', 'treasurer', 'committee']))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-users text-lg"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Members</p>
                <p class="text-2xl font-bold text-gray-900" x-text="formatNumber(stats.members)"></p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-piggy-bank text-lg"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Savings</p>
                <p class="text-2xl font-bold text-gray-900" x-text="formatCurrency(stats.savings)"></p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-rose-50 text-rose-600 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-hand-holding-dollar text-lg"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Active Loans</p>
                <p class="text-2xl font-bold text-gray-900" x-text="formatCurrency(stats.active_loans)"></p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-chart-line text-lg"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Est. Profit</p>
                <p class="text-2xl font-bold text-gray-900" x-text="formatCurrency(stats.net_profit)"></p>
            </div>
        </div>
        @endif

        @if(Auth::user()->user_type === 'member')
        <div class="bg-white p-8 rounded-2xl border border-primary-100 shadow-sm mb-8">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Welcome back, {{ Auth::user()->name }}</h3>
            <p class="text-gray-500 mb-6">Manage your savings, apply for loans, and track your financial status.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <button @click="openModal('slip')" class="p-4 bg-primary-600 text-white rounded-xl font-bold flex items-center justify-center gap-3">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Upload Payment Slip
                </button>
                <button class="p-4 bg-white border border-gray-200 text-gray-700 rounded-xl font-bold flex items-center justify-center gap-3">
                    <i class="fa-solid fa-receipt"></i> View My History
                </button>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Growth Chart (Staff Only) -->
            @if(in_array(Auth::user()->user_type, ['admin', 'treasurer', 'committee']))
            <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Capital Performance</h3>
                        <p class="text-sm text-gray-500">Monthly net change in savings</p>
                    </div>
                </div>
                <div class="relative h-[300px]">
                    <canvas x-ref="growthCanvas"></canvas>
                </div>
            </div>

            <!-- Quick Actions (Staff Only) -->
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <h3 class="text-base font-semibold text-gray-900 mb-6">Staff Actions</h3>
                <div class="space-y-3">
                    @if(in_array(Auth::user()->user_type, ['admin', 'treasurer', 'committee']))
                        <button @click="openModal('member')" class="w-full inline-flex items-center justify-between px-4 py-3 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-lg transition-colors">
                            <span><i class="fa-solid fa-user-plus mr-3 opacity-80"></i>New Member</span>
                        </button>
                    @endif

                    @if(in_array(Auth::user()->user_type, ['admin', 'treasurer']))
                        <button @click="openModal('saving')" class="w-full inline-flex items-center justify-between px-4 py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-semibold rounded-lg transition-colors">
                            <span><i class="fa-solid fa-arrow-down-long mr-3 text-gray-400"></i>Record Deposit</span>
                        </button>
                    @endif

                    @if(in_array(Auth::user()->user_type, ['admin', 'committee']))
                        <button @click="openModal('loan')" class="w-full inline-flex items-center justify-between px-4 py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-semibold rounded-lg transition-colors">
                            <span><i class="fa-solid fa-file-contract mr-3 text-gray-400"></i>Loan Application</span>
                        </button>
                    @endif

                    @if(in_array(Auth::user()->user_type, ['admin', 'treasurer', 'committee']))
                        <button @click="openModal('verify_slips')" class="w-full inline-flex items-center justify-between px-4 py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-semibold rounded-lg transition-colors">
                            <span><i class="fa-solid fa-receipt mr-3 text-gray-400"></i>Verify Slips</span>
                            <span class="bg-primary-100 text-primary-700 text-[10px] font-bold px-2 py-0.5 rounded-full" x-text="slips.filter(s => s.status === 'pending').length"></span>
                        </button>
                    @endif

                    @if(Auth::user()->user_type === 'admin')
                        <button @click="openModal('dividend')" class="w-full inline-flex items-center justify-between px-4 py-3 bg-amber-50 border border-amber-200 hover:bg-amber-100 text-amber-700 text-sm font-semibold rounded-lg transition-colors mt-4">
                            <span><i class="fa-solid fa-percent mr-3 opacity-80"></i>Distribute Dividends</span>
                        </button>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Registry Table (Staff Only) -->
        @if(in_array(Auth::user()->user_type, ['admin', 'treasurer', 'committee']))
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-base font-semibold text-gray-900">Member Registry</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="bg-white">
                            <th class="px-6 py-3 text-left font-bold text-gray-400 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left font-bold text-gray-400 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left font-bold text-gray-400 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="member in members" :key="member.id">
                            <tr class="hover:bg-gray-50/50">
                                <td class="px-6 py-4 font-mono text-xs text-gray-600" x-text="member.member_code"></td>
                                <td class="px-6 py-4 font-semibold text-gray-900" x-text="member.name"></td>
                                <td class="px-6 py-4">
                                    <span :class="member.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'" class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize" x-text="member.status"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- --- COMPACT MODALS --- -->

        <!-- 1. Member Modal -->
        @if(in_array(Auth::user()->user_type, ['admin', 'treasurer', 'committee']))
        <div x-show="modals.member" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4 py-8">
                <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="modals.member = false"></div>
                <div class="bg-white rounded-xl shadow-xl relative w-full max-w-md overflow-hidden" x-transition>
                    <form @submit.prevent="saveMember()">
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                            <h3 class="text-sm font-bold text-gray-900">New Member</h3>
                            <button type="button" @click="modals.member = false" class="text-gray-400"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                        <div class="p-6 space-y-3">
                            <input type="text" x-model="forms.member.member_code" placeholder="Member Code" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                            <input type="text" x-model="forms.member.name" placeholder="Full Name" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                            <input type="date" x-model="forms.member.join_date" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-2 text-xs">
                            <button type="button" @click="modals.member = false" class="px-4 py-2 font-bold text-gray-500">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg font-bold">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        <!-- 2. Saving Modal -->
        @if(in_array(Auth::user()->user_type, ['admin', 'treasurer']))
        <div x-show="modals.saving" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4 py-8">
                <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="modals.saving = false"></div>
                <div class="bg-white rounded-xl shadow-xl relative w-full max-w-md overflow-hidden" x-transition>
                    <form @submit.prevent="saveSaving()">
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                            <h3 class="text-sm font-bold text-gray-900">Record Deposit</h3>
                            <button type="button" @click="modals.saving = false" class="text-gray-400"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                        <div class="p-6 space-y-3">
                            <select x-model="forms.saving.member_id" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                                <option value="">Select Member</option>
                                <template x-for="m in members" :key="m.id">
                                    <option :value="m.id" x-text="m.name"></option>
                                </template>
                            </select>
                            <input type="number" x-model="forms.saving.amount" placeholder="Amount (THB)" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                            <input type="text" x-model="forms.saving.note" placeholder="Notes" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm">
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-2 text-xs">
                            <button type="button" @click="modals.saving = false" class="px-4 py-2 font-bold text-gray-500">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-bold">Save Deposit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        <!-- 3. Loan Modal -->
        @if(in_array(Auth::user()->user_type, ['admin', 'committee']))
        <div x-show="modals.loan" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4 py-8">
                <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="modals.loan = false"></div>
                <div class="bg-white rounded-xl shadow-xl relative w-full max-w-md overflow-hidden" x-transition>
                    <form @submit.prevent="saveLoan()">
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                            <h3 class="text-sm font-bold text-gray-900">Loan Application</h3>
                            <button type="button" @click="modals.loan = false" class="text-gray-400"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                        <div class="p-6 space-y-3">
                            <select x-model="forms.loan.member_id" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                                <option value="">Select Borrower</option>
                                <template x-for="m in members" :key="m.id">
                                    <option :value="m.id" x-text="m.name"></option>
                                </template>
                            </select>
                            <div class="grid grid-cols-2 gap-3">
                                <input type="number" x-model="forms.loan.loan_amount" placeholder="Amount" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                                <input type="number" x-model="forms.loan.interest_rate" step="0.1" placeholder="Rate (%)" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                            </div>
                            <input type="number" x-model="forms.loan.term_months" placeholder="Term (Months)" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-2 text-xs">
                            <button type="button" @click="modals.loan = false" class="px-4 py-2 font-bold text-gray-500">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-rose-600 text-white rounded-lg font-bold">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        <!-- 4. Member Slip Upload Modal -->
        @if(Auth::user()->user_type === 'member')
        <div x-show="modals.slip" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4 py-8">
                <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="modals.slip = false"></div>
                <div class="bg-white rounded-xl shadow-xl relative w-full max-w-md overflow-hidden" x-transition>
                    <form @submit.prevent="uploadSlip()">
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-primary-50">
                            <h3 class="text-sm font-bold text-primary-900">Upload Payment Slip</h3>
                            <button type="button" @click="modals.slip = false" class="text-primary-400"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center">
                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-300 mb-2 block"></i>
                                <input type="file" @change="handleFile($event)" class="text-xs text-gray-500" required>
                            </div>
                            <select x-model="forms.slip.type" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                                <option value="saving">Monthly Savings</option>
                                <option value="loan_repayment">Loan Repayment</option>
                            </select>
                            <input type="number" x-model="forms.slip.amount" placeholder="Amount (THB)" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-2 text-xs">
                            <button type="button" @click="modals.slip = false" class="px-4 py-2 font-bold text-gray-500">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg font-bold">Upload Slip</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        <!-- 5. Admin Verify Slips Modal -->
        @if(in_array(Auth::user()->user_type, ['admin', 'treasurer', 'committee']))
        <div x-show="modals.verify_slips" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4 py-8">
                <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="modals.verify_slips = false"></div>
                <div class="bg-white rounded-xl shadow-xl relative w-full max-w-lg overflow-hidden" x-transition>
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                        <h3 class="text-sm font-bold text-gray-900">Verify Pending Slips</h3>
                        <button type="button" @click="modals.verify_slips = false" class="text-gray-400"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <div class="p-4 max-h-[60vh] overflow-y-auto space-y-3">
                        <template x-if="slips.filter(s => s.status === 'pending').length === 0">
                            <p class="text-center text-gray-400 text-xs py-10 italic">No slips to verify.</p>
                        </template>
                        <template x-for="slip in slips.filter(s => s.status === 'pending')" :key="slip.id">
                            <div class="flex gap-4 p-3 bg-gray-50 rounded-lg border border-gray-200 items-center">
                                <div class="w-14 h-14 bg-white border rounded overflow-hidden">
                                    <img :src="'/storage/' + slip.file_path" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold text-gray-900 text-xs" x-text="slip.member.name"></p>
                                    <p class="text-xs text-primary-600 font-bold" x-text="formatCurrency(slip.amount)"></p>
                                    <p class="text-[10px] text-gray-400 capitalize" x-text="slip.type"></p>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <button @click="verifySlip(slip.id, 'approved')" class="px-3 py-1 bg-green-600 text-white text-[10px] font-bold rounded">Approve</button>
                                    <button @click="verifySlip(slip.id, 'rejected')" class="px-3 py-1 bg-gray-200 text-gray-700 text-[10px] font-bold rounded">Reject</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- 6. Dividend Modal -->
        @if(Auth::user()->user_type === 'admin')
        <div x-show="modals.dividend" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4 py-8">
                <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="modals.dividend = false"></div>
                <div class="bg-white rounded-xl shadow-xl relative w-full max-w-md overflow-hidden" x-transition>
                    <form @submit.prevent="calculateDividends()">
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-amber-50">
                            <h3 class="text-sm font-bold text-amber-900">Distribute Dividends</h3>
                            <button type="button" @click="modals.dividend = false" class="text-amber-400"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                        <div class="p-6 space-y-3">
                            <input type="number" x-model="forms.dividend.net_profit" placeholder="Total Profit (THB)" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                            <div class="grid grid-cols-2 gap-3">
                                <input type="date" x-model="forms.dividend.period_start" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                                <input type="date" x-model="forms.dividend.period_end" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-2 text-xs font-bold">
                            <button type="button" @click="modals.dividend = false" class="px-4 py-2 text-gray-500">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg">Distribute</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>

    <script>
        function dashboardApp() {
            return {
                stats: { members: 0, savings: 0, active_loans: 0, net_profit: 0 },
                members: [],
                slips: [],
                chartInstance: null,
                modals: { member: false, saving: false, loan: false, slip: false, verify_slips: false, dividend: false },
                
                forms: {
                    member: { member_code: '', name: '', join_date: new Date().toISOString().split('T')[0] },
                    saving: { member_id: '', amount: '', type: 'deposit', note: '', transaction_date: new Date().toISOString().split('T')[0] },
                    loan: { member_id: '', loan_amount: '', interest_rate: 6.0, term_months: 12, start_date: new Date().toISOString().split('T')[0], status: 'active' },
                    dividend: { net_profit: '', period_start: '2026-01-01', period_end: new Date().toISOString().split('T')[0] },
                    slip: { member_id: '{{ Auth::user()->member?->id }}', type: 'saving', amount: '', file: null }
                },

                async init() {
                    @if(in_array(Auth::user()->user_type, ['admin', 'treasurer', 'committee']))
                        await this.fetchData();
                        await this.fetchSlips();
                    @endif
                },

                async fetchData() {
                    try {
                        const reportRes = await fetch('/api/reports/dashboard', { 
                            headers: { 'Accept': 'application/json' } 
                        });
                        if (reportRes.ok) {
                            const reportData = await reportRes.json();
                            this.stats = { members: reportData.metrics.total_members, savings: reportData.metrics.total_savings, active_loans: reportData.metrics.active_loan_portfolio, net_profit: reportData.financials.net_profit_estimate };
                            this.$nextTick(() => { setTimeout(() => { this.initChart(reportData.growth_trends || []); }, 50); });
                        }
                        const memRes = await fetch('/api/members', { 
                            headers: { 'Accept': 'application/json' } 
                        });
                        if (memRes.ok) this.members = await memRes.json();
                    } catch (e) { console.error(e); }
                },

                async fetchSlips() {
                    const res = await fetch('/api/slips', { 
                        headers: { 'Accept': 'application/json' } 
                    });
                    if (res.ok) this.slips = await res.json();
                },

                openModal(type) { 
                    Object.keys(this.modals).forEach(k => this.modals[k] = false);
                    this.modals[type] = true; 
                },

                handleFile(e) { this.forms.slip.file = e.target.files[0]; },

                async uploadSlip() {
                    const formData = new FormData();
                    if (!this.forms.slip.member_id) {
                        alert('Your user account is not linked to a Member record. Please contact admin.');
                        return;
                    }
                    formData.append('member_id', this.forms.slip.member_id); 
                    formData.append('file', this.forms.slip.file);
                    formData.append('type', this.forms.slip.type);
                    formData.append('amount', this.forms.slip.amount);

                    const res = await fetch('/api/slips', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                        body: formData
                    });
                    if (res.ok) {
                        this.modals.slip = false;
                        alert('Slip uploaded successfully!');
                    } else {
                        const err = await res.json();
                        alert(err.message || 'Upload failed');
                    }
                },

                async verifySlip(id, status) {
                    const res = await fetch(`/api/slips/${id}/verify`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                        body: JSON.stringify({ status })
                    });
                    if (res.ok) {
                        await this.fetchSlips();
                        await this.fetchData();
                    }
                },

                async apiPost(url, data) {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                        body: JSON.stringify(data)
                    });
                    if (res.ok) {
                        await this.fetchData();
                        return true;
                    }
                    const err = await res.json();
                    alert(err.message || 'Operation failed');
                    return false;
                },

                async saveMember() { if (await this.apiPost('/api/members', this.forms.member)) this.modals.member = false; },
                async saveSaving() { if (await this.apiPost('/api/savings', this.forms.saving)) this.modals.saving = false; },
                async saveLoan() { if (await this.apiPost('/api/loans', this.forms.loan)) this.modals.loan = false; },
                async calculateDividends() { if (await this.apiPost('/api/dividends/calculate', this.forms.dividend)) this.modals.dividend = false; },

                initChart(growthData) {
                    const canvas = this.$refs.growthCanvas;
                    if (!canvas) return;
                    const ctx = canvas.getContext('2d');
                    if (this.chartInstance) this.chartInstance.destroy();
                    this.chartInstance = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: growthData.map(d => d.month).reverse(),
                            datasets: [{
                                data: growthData.map(d => d.net_change).reverse(),
                                borderColor: '#2563eb',
                                backgroundColor: 'rgba(37, 99, 235, 0.05)',
                                borderWidth: 2, tension: 0.4, fill: true, pointRadius: 3,
                            }]
                        },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
                    });
                },

                formatCurrency(val) { return new Intl.NumberFormat('th-TH', { style: 'currency', currency: 'THB', minimumFractionDigits: 0 }).format(val || 0); },
                formatNumber(val) { return new Intl.NumberFormat('th-TH').format(val || 0); }
            }
        }
    </script>
</x-app-layout>
