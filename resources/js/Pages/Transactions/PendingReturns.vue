<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    pendingReturns: Array,
});

const approveForm = useForm({});
const rejectForm = useForm({});

const hasPending = computed(() => props.pendingReturns && props.pendingReturns.length > 0);

function initials(name) {
    if (!name) return '?';
    return name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((n) => n[0].toUpperCase())
        .join('');
}

const approve = (transactionId) => {
    if (confirm('Approve this return request? The stock will be increased.')) {
        approveForm.post(`/approve/return/${transactionId}`);
    }
};

const reject = (transactionId) => {
    if (confirm('Reject this return request?')) {
        rejectForm.post(`/reject/return/${transactionId}`);
    }
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Header – no icon, just title and status badge -->
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#2563EB]">Pending Return Requests</h1>
                    <div class="mt-4 sm:mt-0 flex flex-wrap gap-3 items-center">
                        <span class="inline-flex items-center gap-2 self-start sm:self-auto bg-white/40 backdrop-blur-sm border border-white/30 rounded-full px-3 py-1.5 shadow-lg">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-yellow-500"></span>
                            </span>
                            <span class="text-xs font-medium text-[#2563EB]">{{ pendingReturns.length }} pending</span>
                        </span>
                        <Link href="/dashboard" class="text-sm text-[#2563EB] hover:text-[#1E40AF] font-medium">
                            &larr; Back to Dashboard
                        </Link>
                    </div>
                </div>

                <!-- Flash Messages -->
                <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-white/40 backdrop-blur-sm border border-green-200 text-green-800 rounded-lg">
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-white/40 backdrop-blur-sm border border-red-200 text-red-800 rounded-lg">
                    {{ $page.props.flash.error }}
                </div>

                <!-- Table Card -->
                <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden">
                    <div v-if="hasPending" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200/50">
                            <thead class="bg-white/20">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Item</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Qty</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Requested</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200/30">
                                <tr
                                    v-for="transaction in pendingReturns"
                                    :key="transaction.id"
                                    class="hover:bg-white/10 transition-colors"
                                >
                                    <td class="px-6 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-blue-50/80 text-[#2563EB] text-xs font-semibold flex items-center justify-center flex-shrink-0">
                                                {{ initials(transaction.user.name) }}
                                            </div>
                                            <span class="text-sm text-gray-800 font-medium">{{ transaction.user.name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3.5 text-sm text-gray-700">{{ transaction.item.name }}</td>
                                    <td class="px-6 py-3.5 text-sm text-gray-600">{{ transaction.item.category?.name || 'N/A' }}</td>
                                    <td class="px-6 py-3.5 text-sm font-mono tabular-nums text-gray-700">{{ transaction.quantity }}</td>
                                    <td class="px-6 py-3.5 text-sm text-gray-600 font-mono">{{ new Date(transaction.created_at).toLocaleString() }}</td>
                                    <td class="px-6 py-3.5">
                                        <div class="flex flex-wrap gap-2">
                                            <button
                                                @click="approve(transaction.id)"
                                                class="bg-[#2563EB] text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-[#1E40AF] transition min-h-[44px] shadow-sm"
                                                :disabled="approveForm.processing"
                                            >
                                                Approve Return
                                            </button>
                                            <button
                                                @click="reject(transaction.id)"
                                                class="bg-red-600 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-red-700 transition min-h-[44px] shadow-sm"
                                                :disabled="rejectForm.processing"
                                            >
                                                Reject
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-else class="flex flex-col items-center justify-center text-center py-14 px-6">
                        <div class="p-3 bg-gray-100/60 rounded-full mb-3">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-gray-800">No pending return requests</p>
                        <p class="text-sm text-gray-600 mt-1">All caught up!</p>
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