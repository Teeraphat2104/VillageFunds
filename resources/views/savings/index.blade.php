<x-app-layout>
    <x-slot name="header">Savings Ledger</x-slot>

    <div x-data="savingsPage()" x-init="init()">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Savings History</h3>
                <p class="text-sm text-gray-500">Track all member deposits and withdrawals.</p>
            </div>
            <button @click="showModal = true" class="px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-bold shadow-sm">
                <i class="fa-solid fa-plus mr-2"></i> Record Deposit
            </button>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden text-left">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Member</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="item in history" :key="item.id">
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4 text-xs text-gray-500 font-mono" x-text="item.transaction_date"></td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900" x-text="item.member.name"></td>
                                <td class="px-6 py-4">
                                    <span :class="item.type === 'deposit' ? 'text-green-600 bg-green-50' : 'text-rose-600 bg-rose-50'" 
                                          class="px-2 py-0.5 rounded text-[10px] font-bold uppercase" 
                                          x-text="item.type"></span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-bold" 
                                    :class="item.type === 'deposit' ? 'text-gray-900' : 'text-rose-600'"
                                    x-text="formatCurrency(item.amount)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Record Modal -->
        <div x-show="showModal" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4 py-8">
                <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showModal = false"></div>
                <div class="bg-white rounded-xl shadow-xl relative w-full max-w-md overflow-hidden">
                    <form @submit.prevent="saveSaving()">
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                            <h3 class="text-sm font-bold text-gray-900">Record Transaction</h3>
                            <button type="button" @click="showModal = false"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                        <div class="p-6 space-y-3">
                            <select x-model="form.member_id" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                                <option value="">Select Member</option>
                                <template x-for="m in members" :key="m.id">
                                    <option :value="m.id" x-text="m.name"></option>
                                </template>
                            </select>
                            <div class="grid grid-cols-2 gap-3">
                                <select x-model="form.type" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm">
                                    <option value="deposit">Deposit</option>
                                    <option value="withdraw">Withdraw</option>
                                </select>
                                <input type="number" x-model="form.amount" placeholder="Amount" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                            </div>
                            <input type="date" x-model="form.transaction_date" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-2 text-xs font-bold">
                            <button type="button" @click="showModal = false" class="px-4 py-2 text-gray-500">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function savingsPage() {
            return {
                history: [],
                members: [],
                showModal: false,
                form: { member_id: '', amount: '', type: 'deposit', transaction_date: new Date().toISOString().split('T')[0] },

                async init() {
                    this.fetchHistory();
                    this.fetchMembers();
                },

                async fetchHistory() {
                    const res = await fetch('/api/savings', {
                        headers: { 'Accept': 'application/json' }
                    });
                    this.history = await res.json();
                },

                async fetchMembers() {
                    const res = await fetch('/api/members', {
                        headers: { 'Accept': 'application/json' }
                    });
                    this.members = await res.json();
                },

                async saveSaving() {
                    const res = await fetch('/api/savings', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify(this.form)
                    });
                    if (res.ok) {
                        this.showModal = false;
                        this.fetchHistory();
                        this.form = { member_id: '', amount: '', type: 'deposit', transaction_date: new Date().toISOString().split('T')[0] };
                    }
                }
            }
        }
    </script>
</x-app-layout>
