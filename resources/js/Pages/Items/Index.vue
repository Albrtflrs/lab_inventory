<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    items: Array,
    categories: Array,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const categoryFilter = ref(props.filters?.category || '');
const statusFilter = ref(props.filters?.status || '');

let debounceTimeout = null;

watch(search, (value) => {
    clearTimeout(debounceTimeout);
    debounceTimeout = setTimeout(() => {
        applyFilters();
    }, 300);
});

watch([categoryFilter, statusFilter], () => {
    applyFilters();
});

const applyFilters = () => {
    router.get(
        route('items.index'),
        {
            search: search.value,
            category: categoryFilter.value,
            status: statusFilter.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Header – no icon, just title and status badge -->
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#2563EB]">Laboratory Inventory</h1>
                    <div class="mt-4 sm:mt-0 flex flex-wrap gap-3 items-center">
                        <span class="inline-flex items-center gap-2 self-start sm:self-auto bg-white/40 backdrop-blur-sm border border-white/30 rounded-full px-3 py-1.5 shadow-lg">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                            <span class="text-xs font-medium text-[#2563EB]">All items</span>
                        </span>
                        <Link
                            v-if="['teacher', 'admin', 'super_admin'].includes($page.props.auth.user.role)"
                            href="/items/create"
                            class="inline-flex items-center gap-2 bg-[#2563EB] text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-[#1E40AF] transition shadow-sm"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add New Item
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

                <!-- Search & Filter Bar (glass) -->
                <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 p-4 mb-6">
                    <div class="flex flex-wrap gap-4">
                        <div class="flex-1 min-w-[200px]">
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                                </svg>
                                <input
                                    v-model="search"
                                    type="text"
                                    placeholder="Search by name..."
                                    class="w-full border border-gray-300 rounded-xl pl-9 pr-3 py-2 min-h-[44px] bg-white/80 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                                />
                            </div>
                        </div>
                        <div class="min-w-[150px] flex-1 sm:flex-none">
                            <select
                                v-model="categoryFilter"
                                class="w-full border border-gray-300 rounded-xl px-3 py-2 min-h-[44px] bg-white/80 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                            >
                                <option value="">All Categories</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                    {{ cat.name }}
                                </option>
                            </select>
                        </div>
                        <div class="min-w-[150px] flex-1 sm:flex-none">
                            <select
                                v-model="statusFilter"
                                class="w-full border border-gray-300 rounded-xl px-3 py-2 min-h-[44px] bg-white/80 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                            >
                                <option value="">All Status</option>
                                <option value="in_stock">In Stock</option>
                                <option value="low">Low Stock</option>
                                <option value="out_of_stock">Out of Stock</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Items Table (glass) -->
                <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200/50">
                            <thead class="bg-white/20">
                                <tr>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[25%]">Name</th>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[20%]">Category</th>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[10%]">Qty</th>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[20%]">Status</th>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[25%]">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200/30">
                                <tr
                                    v-for="item in items"
                                    :key="item.id"
                                    class="hover:bg-white/10 transition-colors"
                                    :class="{'bg-red-50/30': item.quantity <= item.low_stock_threshold && item.quantity > 0}"
                                >
                                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-800 font-medium">{{ item.name }}</td>
                                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-600">{{ item.category?.name || 'Uncategorized' }}</td>
                                    <td class="px-4 sm:px-6 py-4 text-sm font-mono tabular-nums font-medium" :class="{'text-red-600': item.quantity <= item.low_stock_threshold}">
                                        {{ item.quantity }}
                                    </td>
                                    <td class="px-4 sm:px-6 py-4">
                                        <span v-if="item.status === 'in_stock'" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-blue-50/80 text-[#2563EB] font-medium whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB]"></span>
                                            In Stock
                                        </span>
                                        <span v-else-if="item.status === 'low'" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-yellow-50/80 text-yellow-700 font-medium whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-600"></span>
                                            Low Stock
                                        </span>
                                        <span v-else class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-red-50/80 text-red-700 font-medium whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                            Out of Stock
                                        </span>
                                    </td>
                                    <td class="px-4 sm:px-6 py-4">
                                        <div class="flex flex-wrap items-center gap-1 sm:gap-2">
                                            <!-- View -->
                                            <Link :href="`/items/${item.id}`"
                                                  class="inline-flex items-center px-2 sm:px-3 py-2 min-h-[44px] bg-gray-100/80 text-gray-700 rounded-lg hover:bg-gray-200/80 transition text-xs sm:text-sm">
                                                View
                                            </Link>

                                            <!-- Teacher Actions -->
                                            <template v-if="$page.props.auth.user.role === 'teacher'">
                                                <Link :href="`/items/${item.id}/edit`"
                                                      class="inline-flex items-center px-2 sm:px-3 py-2 min-h-[44px] bg-blue-50/80 text-[#2563EB] rounded-lg hover:bg-blue-100/80 transition text-xs sm:text-sm">
                                                    Edit
                                                </Link>
                                                <Link
                                                    :href="`/items/${item.id}`"
                                                    method="delete"
                                                    as="button"
                                                    class="inline-flex items-center px-2 sm:px-3 py-2 min-h-[44px] bg-red-50/80 text-red-700 rounded-lg hover:bg-red-100/80 transition text-xs sm:text-sm"
                                                    @click="() => confirm('Are you sure you want to delete this item?')"
                                                >
                                                    Delete
                                                </Link>
                                            </template>

                                            <!-- Student Actions -->
                                            <template v-else>
                                                <Link
                                                    v-if="item.quantity > 0"
                                                    href="/borrow"
                                                    class="inline-flex items-center px-2 sm:px-3 py-2 min-h-[44px] bg-blue-50/80 text-[#2563EB] rounded-lg hover:bg-blue-100/80 transition text-xs sm:text-sm"
                                                >
                                                    Borrow
                                                </Link>
                                                <span v-else class="px-2 sm:px-3 py-2 min-h-[44px] inline-flex items-center text-gray-400 text-xs sm:text-sm bg-gray-100/60 rounded-lg">
                                                    Unavailable
                                                </span>
                                            </template>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Empty State -->
                        <div v-if="items.length === 0" class="flex flex-col items-center justify-center text-center py-14 px-6">
                            <div class="p-3 bg-gray-100/60 rounded-full mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-1.414 1.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-1.414-1.414A1 1 0 006.586 13H4" />
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-gray-800">No items found</p>
                            <p class="text-sm text-gray-600 mt-1">Try adjusting your search or filters.</p>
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