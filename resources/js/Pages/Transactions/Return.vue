<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';

defineProps({
    borrowedItems: Array,
    pendingReturns: Array,
});

const form = useForm({
    transaction_id: null,
});

const submit = (transactionId) => {
    form.transaction_id = transactionId;
    form.post('/return', {
        onSuccess: () => {
            form.reset('transaction_id');
        },
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Header – no icon, only title and status badge -->
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#2563EB]">Return Items</h1>
                    <div class="mt-4 sm:mt-0 inline-flex items-center gap-2 self-start sm:self-auto bg-white/40 backdrop-blur-sm border border-white/30 rounded-full px-3 py-1.5 shadow-lg">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span class="text-xs font-medium text-[#2563EB]">Return requests</span>
                    </div>
                </div>

                <!-- Flash Messages -->
                <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-white/40 backdrop-blur-sm border border-green-200 text-green-800 rounded-lg">
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-white/40 backdrop-blur-sm border border-red-200 text-red-800 rounded-lg">
                    {{ $page.props.flash.error }}
                </div>

                <!-- Pending Returns Box -->
                <div v-if="pendingReturns && pendingReturns.length > 0" class="mb-6 p-4 bg-yellow-50/80 backdrop-blur-sm border border-yellow-200/60 rounded-xl shadow-sm">
                    <h3 class="text-sm font-semibold text-yellow-800 mb-2">⏳ Your Pending Return Requests</h3>
                    <ul class="divide-y divide-yellow-200/50">
                        <li v-for="item in pendingReturns" :key="item.id" class="py-2 text-sm text-gray-700 flex justify-between">
                            <span>{{ item.item.name }} - {{ item.quantity }} item(s)</span>
                            <span class="text-xs bg-yellow-100/80 px-2 py-1 rounded-full text-yellow-700">Pending Approval</span>
                        </li>
                    </ul>
                    <p class="text-xs text-yellow-700 mt-2">These return requests are waiting for the teacher to approve them.</p>
                </div>

                <!-- Main Card -->
                <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden">
                    <div class="p-6">
                        <!-- Borrowed Items Table -->
                        <div v-if="borrowedItems && borrowedItems.length > 0" class="overflow-x-auto">
                            <table class="w-full divide-y divide-gray-200/50">
                                <thead class="bg-white/20">
                                    <tr>
                                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Item</th>
                                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Category</th>
                                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Qty</th>
                                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Borrowed On</th>
                                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200/30">
                                    <tr v-for="transaction in borrowedItems" :key="transaction.id" class="hover:bg-white/10 transition-colors">
                                        <td class="px-4 sm:px-6 py-4 text-sm text-gray-800 font-medium">{{ transaction.item.name }}</td>
                                        <td class="px-4 sm:px-6 py-4 text-sm text-gray-600">{{ transaction.item.category?.name || 'Uncategorized' }}</td>
                                        <td class="px-4 sm:px-6 py-4 text-sm font-mono tabular-nums text-gray-700">{{ transaction.quantity }}</td>
                                        <td class="px-4 sm:px-6 py-4 text-sm text-gray-600">{{ new Date(transaction.borrowed_at).toLocaleDateString() }}</td>
                                        <td class="px-4 sm:px-6 py-4">
                                            <button 
                                                @click="submit(transaction.id)"
                                                class="bg-[#2563EB] text-white px-4 py-2 min-h-[44px] rounded-xl text-sm font-medium hover:bg-[#1E40AF] transition shadow-sm"
                                                :disabled="form.processing"
                                            >
                                                Request Return
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Empty State -->
                        <div v-if="(!borrowedItems || borrowedItems.length === 0) && (!pendingReturns || pendingReturns.length === 0)" class="flex flex-col items-center justify-center text-center py-8">
                            <div class="p-3 bg-gray-100/60 rounded-full mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-gray-800">You don't have any borrowed items to return!</p>
                            <p class="text-sm text-gray-600 mt-1">Go to the <Link href="/borrow" class="text-[#2563EB] hover:underline font-medium">Borrow</Link> page to request equipment.</p>
                        </div>

                        <div v-if="(!borrowedItems || borrowedItems.length === 0) && pendingReturns && pendingReturns.length > 0" class="text-center py-4">
                            <p class="text-gray-600 text-sm">Your return requests are pending approval by the teacher.</p>
                        </div>
                    </div>
                </div>

                <!-- Tip Box -->
                <div class="mt-6 bg-white/40 backdrop-blur-sm border border-[#2563EB]/30 rounded-xl p-4">
                    <p class="text-sm text-gray-700"><strong class="text-[#2563EB]">Tip:</strong> Always return equipment in good condition. Report any damages to the laboratory staff.</p>
                </div>

                <!-- Footer -->
                <div class="text-center mt-6">
                    <p class="text-xs text-gray-400/70 tracking-wide">FelSci • Lab Inventory System v1.0</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>