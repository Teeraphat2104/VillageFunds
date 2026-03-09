<x-app-layout>
    <x-slot name="header">Member Management</x-slot>

    <div x-data="memberPage()" x-init="init()">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Registered Members</h3>
                <p class="text-sm text-gray-500">Manage all village fund participants here.</p>
            </div>
            <button @click="showAddModal = true" class="px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-bold shadow-sm">
                <i class="fa-solid fa-plus mr-2"></i> Add Member
            </button>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden text-left">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Member Name</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Phone</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="member in members" :key="member.id">
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-gray-600" x-text="member.member_code"></td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900" x-text="member.name"></td>
                                <td class="px-6 py-4 text-sm text-gray-500" x-text="member.phone || '-'"></td>
                                <td class="px-6 py-4">
                                    <span :class="member.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'" 
                                          class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize" 
                                          x-text="member.status"></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button class="text-gray-400 hover:text-primary-600 transition-colors"><i class="fa-solid fa-pen-to-square"></i></button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Member Modal -->
        <div x-show="showAddModal" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4 py-8">
                <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showAddModal = false"></div>
                <div class="bg-white rounded-xl shadow-xl relative w-full max-w-md overflow-hidden">
                    <form @submit.prevent="saveMember()">
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                            <h3 class="text-sm font-bold text-gray-900">Add New Member</h3>
                            <button type="button" @click="showAddModal = false"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                        <div class="p-6 space-y-3">
                            <input type="text" x-model="form.member_code" placeholder="Member Code" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                            <input type="text" x-model="form.name" placeholder="Full Name" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                            <input type="text" x-model="form.phone" placeholder="Phone Number" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm">
                            <input type="date" x-model="form.join_date" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm" required>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-2 text-xs">
                            <button type="button" @click="showAddModal = false" class="px-4 py-2 font-bold text-gray-500">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg font-bold">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function memberPage() {
            return {
                members: [],
                showAddModal: false,
                form: { member_code: '', name: '', phone: '', join_date: new Date().toISOString().split('T')[0] },

                async init() {
                    this.fetchMembers();
                },

                async fetchMembers() {
                    const res = await fetch('/api/members', {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) {
                        this.members = await res.json();
                    }
                },

                async saveMember() {
                    const res = await fetch('/api/members', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify(this.form)
                    });
                    if (res.ok) {
                        this.showAddModal = false;
                        this.fetchMembers();
                        this.form = { member_code: '', name: '', phone: '', join_date: new Date().toISOString().split('T')[0] };
                    }
                }
            }
        }
    </script>
</x-app-layout>
