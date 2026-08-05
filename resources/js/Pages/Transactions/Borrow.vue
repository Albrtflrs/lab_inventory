<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';

defineProps({
    items: Array,
    pendingBorrows: Array,
});

const form = useForm({
    item_id: '',
    quantity: 1,
});

const submit = () => {
    form.post('/borrow', {
        onSuccess: () => {
            form.reset('item_id', 'quantity');
        },
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#2563EB]">Borrow Equipment</h1>
                    <div class="mt-4 sm:mt-0 inline-flex items-center gap-2 self-start sm:self-auto bg-white/40 backdrop-blur-sm border border-white/30 rounded-full px-3 py-1.5 shadow-lg">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span class="text-xs font-medium text-[#2563EB]">Ready to borrow</span>
                    </div>
                </div>

                <!-- Flash Messages -->
                <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-white/40 backdrop-blur-sm border border-green-200 text-green-800 rounded-lg">
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-white/40 backdrop-blur-sm border border-red-200 text-red-800 rounded-lg">
                    {{ $page.props.flash.error }}
                </div>

                <!-- Pending Borrows Box -->
                <div v-if="pendingBorrows && pendingBorrows.length > 0" class="mb-6 p-4 bg-yellow-50/80 backdrop-blur-sm border border-yellow-200/60 rounded-xl shadow-sm">
                    <h3 class="text-sm font-semibold text-yellow-800 mb-2">⏳ Your Pending Borrow Requests</h3>
                    <ul class="divide-y divide-yellow-200/50">
                        <li v-for="item in pendingBorrows" :key="item.id" class="py-2 text-sm text-gray-700 flex justify-between">
                            <span>{{ item.item.name }} - {{ item.quantity }} item(s)</span>
                            <span class="text-xs bg-yellow-100/80 px-2 py-1 rounded-full text-yellow-700">Pending Approval</span>
                        </li>
                    </ul>
                    <p class="text-xs text-yellow-700 mt-2">These requests are waiting for the teacher to approve them.</p>
                </div>

                <!-- Main Card -->
                <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden">
                    <div class="p-6">
                        <p class="text-sm text-gray-600 mb-6">Select an item below to request borrowing it. Your request will need teacher approval.</p>

                        <form @submit.prevent="submit">
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Select Item</label>
                                <select v-model="form.item_id" class="w-full border border-gray-300 rounded-xl px-3 py-2 min-h-[44px] bg-white/80 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:border-transparent" required>
                                    <option value="">Choose an item...</option>
                                    <option 
                                        v-for="item in items" 
                                        :key="item.id" 
                                        :value="item.id"
                                    >
                                        {{ item.name }} ({{ item.category?.name || 'Uncategorized' }}) - {{ item.quantity }} available
                                    </option>
                                </select>
                                <div v-if="form.errors.item_id" class="text-red-600 text-sm mt-1">{{ form.errors.item_id }}</div>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                                <input 
                                    v-model="form.quantity" 
                                    type="number" 
                                    min="1" 
                                    class="w-full border border-gray-300 rounded-xl px-3 py-2 min-h-[44px] bg-white/80 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:border-transparent" 
                                    required
                                >
                                <p class="text-xs text-gray-500 mt-1">Enter the number of items you want to borrow.</p>
                                <div v-if="form.errors.quantity" class="text-red-600 text-sm mt-1">{{ form.errors.quantity }}</div>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <button 
                                    type="submit" 
                                    class="bg-[#2563EB] text-white px-6 py-2 min-h-[44px] rounded-xl font-medium hover:bg-[#1E40AF] transition shadow-sm"
                                    :disabled="form.processing"
                                >
                                    {{ form.processing ? 'Submitting...' : 'Submit Borrow Request' }}
                                </button>
                                <Link href="/items" class="bg-gray-200 text-gray-700 px-6 py-2 min-h-[44px] inline-flex items-center rounded-xl font-medium hover:bg-gray-300 transition">
                                    Cancel
                                </Link>
                            </div>
                        </form>

                        <div v-if="items.length === 0" class="mt-6 p-4 bg-yellow-50/80 backdrop-blur-sm border border-yellow-200/60 rounded-xl">
                            <p class="text-yellow-700">No items are currently available for borrowing. Please check back later.</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Tip -->
                <div class="mt-6 bg-white/40 backdrop-blur-sm border border-[#2563EB]/30 rounded-xl p-4">
                    <h2 class="text-sm font-semibold text-[#2563EB]">Need to return something?</h2>
                    <p class="text-sm text-gray-700">Go to the <Link href="/return" class="text-[#2563EB] hover:underline font-medium">Return</Link> page to see your borrowed items.</p>
                </div>

                <!-- Footer -->
                <div class="text-center mt-6">
                    <p class="text-xs text-gray-400/70 tracking-wide">FelSci • Lab Inventory System v1.0</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>