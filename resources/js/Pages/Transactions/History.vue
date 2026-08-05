<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    transactions: Object,
});
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#2563EB]">Transaction History</h1>
                    <div class="mt-4 sm:mt-0 inline-flex items-center gap-2 self-start sm:self-auto bg-white/40 backdrop-blur-sm border border-white/30 rounded-full px-3 py-1.5 shadow-lg">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span class="text-xs font-medium text-[#2563EB]">All records</span>
                    </div>
                </div>

                <!-- History Table -->
                <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200/50">
                            <thead class="bg-white/20">
                                <tr>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[15%]">User</th>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[18%]">Item</th>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide hidden sm:table-cell w-[15%]">Category</th>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[12%]">Type</th>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[8%]">Qty</th>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[15%]">Status</th>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[17%]">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200/30">
                                <tr
                                    v-for="transaction in transactions.data"
                                    :key="transaction.id"
                                    class="hover:bg-white/10 transition-colors"
                                >
                                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-800 font-medium">{{ transaction.user.name }}</td>
                                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-800">{{ transaction.item.name }}</td>
                                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-600 hidden sm:table-cell">{{ transaction.item.category?.name || 'N/A' }}</td>
                                    <td class="px-4 sm:px-6 py-4">
                                        <span v-if="transaction.type === 'borrow'" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-blue-50/80 text-[#2563EB] font-medium whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB]"></span>
                                            Borrow
                                        </span>
                                        <span v-else class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-yellow-50/80 text-yellow-700 font-medium whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-600"></span>
                                            Return
                                        </span>
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 text-sm font-mono tabular-nums font-medium text-gray-700">{{ transaction.quantity }}</td>
                                    <td class="px-4 sm:px-6 py-4">
                                        <span v-if="transaction.status === 'approved'" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-yellow-50/80 text-yellow-700 font-medium whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-600"></span>
                                            Active
                                        </span>
                                        <span v-else-if="transaction.status === 'returned'" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-blue-50/80 text-[#2563EB] font-medium whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB]"></span>
                                            Returned
                                        </span>
                                        <span v-else-if="transaction.status === 'pending'" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-gray-100/80 text-gray-600 font-medium whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span>
                                            Pending
                                        </span>
                                        <span v-else-if="transaction.status === 'rejected'" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-red-50/80 text-red-700 font-medium whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                            Rejected
                                        </span>
                                        <span v-else class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-gray-100/80 text-gray-600 font-medium whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span>
                                            {{ transaction.status }}
                                        </span>
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-600">
                                        {{ new Date(transaction.created_at).toLocaleDateString() }}
                                        <br class="sm:hidden">
                                        <span class="text-xs hidden sm:inline">{{ new Date(transaction.created_at).toLocaleTimeString() }}</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Empty State -->
                        <div v-if="transactions.data.length === 0" class="flex flex-col items-center justify-center text-center py-14 px-6">
                            <div class="p-3 bg-gray-100/60 rounded-full mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-gray-800">No transactions recorded</p>
                            <p class="text-sm text-gray-600 mt-1">Borrow and return activity will appear here.</p>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="px-4 sm:px-6 py-4 bg-white/20 border-t border-gray-200/30">
                        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                            <span class="text-sm text-gray-600">
                                Showing {{ transactions.from || 0 }} to {{ transactions.to || 0 }} of {{ transactions.total }} entries
                            </span>
                            <div class="flex flex-wrap gap-1 sm:gap-2">
                                <Link 
                                    v-for="link in transactions.links" 
                                    :key="link.label"
                                    :href="link.url || '#'"
                                    class="inline-flex items-center justify-center px-3 sm:px-4 py-2 min-h-[44px] rounded-xl text-sm font-medium transition"
                                    :class="{
                                        'bg-[#2563EB] text-white shadow-sm': link.active,
                                        'bg-gray-200/60 text-gray-700 hover:bg-gray-300/60': !link.active && link.url,
                                        'text-gray-400 cursor-not-allowed opacity-50': !link.url,
                                    }"
                                    v-html="link.label"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center mt-6">
                    <p class="text-xs text-gray-400/70 tracking-wide">FelSci • Lab Inventory System v1.0</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>