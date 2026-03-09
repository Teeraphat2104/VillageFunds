<x-app-layout>
    <x-slot name="header">Loan Portfolio</x-slot>

    <div x-data="loansPage()" x-init="init()">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Active Loans</h3>
                <p class="text-sm text-gray-500">Manage member loan applications and repayments.</p>
            </div>
            <button @click="showModal = true" class="px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-bold shadow-sm">
                <i class="fa-solid fa-plus mr-2"></i> New Loan
            </button>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden text-left">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Member</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Rate</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Term</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="loan in loans" :key="loan.id">
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900" x-text="loan.member.name"></td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-900" x-text="formatCurrency(loan.loan_amount)"></td>
                                <td class="px-6 py-4 text-sm text-gray-500" x-text="loan.interest_rate + '%'"></td>
                                <td class="px-6 py-4 text-sm text-gray-500" x-text="loan.term_months + ' months'"></td>
                                <td class="px-6 py-4">
                                    <span :class="{
                                        'bg-blue-100 text-blue-700': loan.status === 'pending',
                                        'bg-green-100 text-green-700': loan.status === 'active',
                                        'bg-gray-100 text-gray-700': loan.status === 'closed'
                                    }" class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize" x-text="loan.status"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Loan Modal -->
        <div x-show="showModal" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4 py-8">
                <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showModal = false"></div>
                <div class="bg-white rounded-xl shadow-xl relative w-full max-w-md overflow-hidden">
                    <form @submit.prevent="saveLoan()">
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                            <h3 class="text-sm font-bold text-gray-900">New Loan Application</h3>
                            <button type="button" @click="showModal = false"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                        <div class="p-6 space-y-3">
                            <select x-model="form.member_id" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                                <option value="">Select Borrower</option>
                                <template x-for="m in members" :key="m.id">
                                    <option :value="m.id" x-text="m.name"></option>
                                </template>
                            </select>
                            <div class="grid grid-cols-2 gap-3">
                                <input type="number" x-model="form.loan_amount" placeholder="Amount" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                                <input type="number" x-model="form.interest_rate" step="0.1" placeholder="Rate (%)" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                            </div>
                            <input type="number" x-model="form.term_months" placeholder="Term (Months)" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                            <input type="date" x-model="form.start_date" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-2 text-xs font-bold">
                            <button type="button" @click="showModal = false" class="px-4 py-2 text-gray-500">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function loansPage() {
            return {
                loans: [],
                members: [],
                showModal: false,
                form: { member_id: '', loan_amount: '', interest_rate: 6.0, term_months: 12, start_date: new Date().toISOString().split('T')[0], status: 'active' },

                async init() {
                    this.fetchLoans();
                    this.fetchMembers();
                },

                async fetchLoans() {
                    const res = await fetch('/api/loans', {
                        headers: { 'Accept': 'application/json' }
                    });
                    this.loans = await res.json();
                },

                async fetchMembers() {
                    const res = await fetch('/api/members', {
                        headers: { 'Accept': 'application/json' }
                    });
                    this.members = await res.json();
                },

                async saveLoan() {
                    const res = await fetch('/api/loans', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify(this.form)
                    });
                    if (res.ok) {
                        this.showModal = false;
                        this.fetchLoans();
                        this.form = { member_id: '', loan_amount: '', interest_rate: 6.0, term_months: 12, start_date: new Date().toISOString().split('T')[0], status: 'active' };
                    }
                }
            }
        }
    </script>
</x-app-layout>
