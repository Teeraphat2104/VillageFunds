<x-app-layout>
    <x-slot name="header">System Settings</x-slot>

    <div class="max-w-4xl mx-auto text-left">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm divide-y divide-gray-100">
            <div class="p-8">
                <h3 class="text-lg font-bold text-gray-900 mb-1">Fund Configuration</h3>
                <p class="text-sm text-gray-500 mb-6">General rules and parameters for the village fund.</p>
                
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 block">Default Interest Rate (%)</label>
                            <input type="number" value="6.0" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm font-semibold text-gray-700">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 block">Min. Monthly Deposit (THB)</label>
                            <input type="number" value="100" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg outline-none text-sm font-semibold text-gray-700">
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <h3 class="text-lg font-bold text-gray-900 mb-1">User Management</h3>
                <p class="text-sm text-gray-500 mb-6">Manage system administrators and staff roles.</p>
                
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 font-bold">T</div>
                        <div>
                            <p class="text-sm font-bold text-gray-900">Test Admin</p>
                            <p class="text-xs text-gray-500">admin@example.com</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-0.5 bg-primary-100 text-primary-700 rounded-full text-[10px] font-bold uppercase">System Admin</span>
                </div>
            </div>

            <div class="p-8 flex justify-end bg-gray-50/50">
                <button class="px-6 py-2 bg-primary-600 text-white rounded-lg text-sm font-bold shadow-sm shadow-primary-200 hover:bg-primary-700 transition-colors">Save Changes</button>
            </div>
        </div>
    </div>
</x-app-layout>
