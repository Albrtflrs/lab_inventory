<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Package, AlertTriangle, CalendarDays, Award, BarChart, Clock, Users, TrendingUp, ChevronRight } from 'lucide-vue-next';

const props = defineProps({
    totalItems: Number,
    lowStockCount: Number,
    totalBorrowsToday: Number,
    recentTransactions: Array,
    lowStockItems: Array,
    inStockItems: Array,
    topBorrowers: Array,
    mostBorrowedItems: Array,
    borrowCountThisMonth: Number,
    returnCountThisMonth: Number,
    pendingBorrows: Number,
    pendingReturns: Number,
    dailyStats: Array,
});

const hasLowStock = computed(() => props.lowStockCount > 0);

function initials(name) {
    if (!name) return '?';
    return name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((n) => n[0].toUpperCase())
        .join('');
}

function formatDate(value) {
    return new Date(value).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-[#2563EB] drop-shadow-md">Dashboard</h1>
                    </div>
                    <div class="mt-4 sm:mt-0 inline-flex items-center gap-2 self-start sm:self-auto bg-white/40 backdrop-blur-sm border border-white/30 rounded-full px-3 py-1.5 shadow-lg">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span class="text-xs font-medium text-[#2563EB]">Inventory synced</span>
                    </div>
                </div>

                <!-- Low Stock Alert Banner -->
                <Link v-if="hasLowStock" href="/items?status=low" class="block mb-6">
                    <div class="flex items-start gap-3 p-4 bg-yellow-50/80 backdrop-blur-sm border border-yellow-200/60 rounded-xl shadow-lg hover:shadow-xl transition cursor-pointer">
                        <div class="flex-shrink-0 p-2 bg-yellow-100/80 rounded-lg">
                            <AlertTriangle class="w-5 h-5 text-yellow-700" />
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">Low stock alert</p>
                            <p class="text-sm text-gray-600 mt-0.5">{{ lowStockCount }} item{{ lowStockCount === 1 ? '' : 's' }} running low. Click to view.</p>
                        </div>
                        <ChevronRight class="w-5 h-5 text-yellow-600 ml-auto self-center" />
                    </div>
                </Link>

                <!-- Stats Cards (clickable) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
                    <!-- Total Items → /items -->
                    <Link href="/items" class="block">
                        <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg p-6 border border-white/30 hover:shadow-xl transition cursor-pointer">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="p-2 bg-[#2563EB]/10 rounded-lg">
                                    <Package class="w-5 h-5 text-[#2563EB]" />
                                </div>
                                <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">Total Items</p>
                            </div>
                            <p class="text-3xl font-bold text-[#2563EB] mt-1 font-mono tabular-nums">{{ totalItems }}</p>
                        </div>
                    </Link>

                    <!-- Low Stock → /items?status=low -->
                    <Link href="/items?status=low" class="block">
                        <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg p-6 border border-white/30 hover:shadow-xl transition cursor-pointer">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="p-2 bg-[#2563EB]/10 rounded-lg">
                                    <AlertTriangle class="w-5 h-5 text-[#2563EB]" />
                                </div>
                                <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">Low Stock Items</p>
                            </div>
                            <p class="text-3xl font-bold mt-1 font-mono tabular-nums" :class="hasLowStock ? 'text-yellow-600' : 'text-[#2563EB]'">{{ lowStockCount }}</p>
                        </div>
                    </Link>

                    <!-- Borrows Today → /history (or /history?date=today) -->
                    <Link href="/history" class="block">
                        <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg p-6 border border-white/30 hover:shadow-xl transition cursor-pointer">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="p-2 bg-[#2563EB]/10 rounded-lg">
                                    <CalendarDays class="w-5 h-5 text-[#2563EB]" />
                                </div>
                                <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">Borrows Today</p>
                            </div>
                            <p class="text-3xl font-bold text-[#2563EB] mt-1 font-mono tabular-nums">{{ totalBorrowsToday }}</p>
                        </div>
                    </Link>
                </div>

                <!-- ─── Inventory Overview ────────────────────────── -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8">
                    <!-- Low Stock Items (clickable item rows) -->
                    <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden">
                        <div class="px-6 py-4 border-b border-white/20 flex items-center justify-between">
                            <h2 class="text-base font-semibold text-[#2563EB] flex items-center gap-2">
                                <AlertTriangle class="w-4 h-4 text-yellow-600" />
                                Low Stock Items
                            </h2>
                            <Link href="/items?status=low" class="text-xs text-[#2563EB] hover:underline flex items-center gap-1">
                                View all <ChevronRight class="w-3 h-3" />
                            </Link>
                        </div>
                        <div v-if="lowStockItems.length > 0" class="divide-y divide-white/10">
                            <Link v-for="item in lowStockItems" :key="item.id" :href="`/items/${item.id}`" class="block px-6 py-3 flex justify-between items-center hover:bg-white/10 transition cursor-pointer">
                                <div>
                                    <p class="text-sm font-medium text-gray-800">{{ item.name }}</p>
                                    <p class="text-xs text-gray-500">{{ item.category?.name || 'Uncategorized' }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-mono text-red-600">{{ item.quantity }}</span>
                                    <span class="text-xs text-gray-400">/ {{ item.low_stock_threshold }}</span>
                                </div>
                            </Link>
                        </div>
                        <div v-else class="text-center py-8 text-gray-500 text-sm">
                            No low stock items
                        </div>
                    </div>

                    <!-- In Stock Items -->
                    <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden">
                        <div class="px-6 py-4 border-b border-white/20 flex items-center justify-between">
                            <h2 class="text-base font-semibold text-[#2563EB] flex items-center gap-2">
                                <Package class="w-4 h-4 text-green-600" />
                                Available Items
                            </h2>
                            <Link href="/items" class="text-xs text-[#2563EB] hover:underline flex items-center gap-1">
                                View all <ChevronRight class="w-3 h-3" />
                            </Link>
                        </div>
                        <div v-if="inStockItems.length > 0" class="divide-y divide-white/10">
                            <Link v-for="item in inStockItems" :key="item.id" :href="`/items/${item.id}`" class="block px-6 py-3 flex justify-between items-center hover:bg-white/10 transition cursor-pointer">
                                <div>
                                    <p class="text-sm font-medium text-gray-800">{{ item.name }}</p>
                                    <p class="text-xs text-gray-500">{{ item.category?.name || 'Uncategorized' }}</p>
                                </div>
                                <span class="text-sm font-mono text-green-600">{{ item.quantity }}</span>
                            </Link>
                        </div>
                        <div v-else class="text-center py-8 text-gray-500 text-sm">
                            No items available
                        </div>
                    </div>
                </div>

                <!-- ─── Advanced Analytics ──────────────────────────── -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8">
                    <!-- Top Borrowers -->
                    <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden">
                        <div class="px-6 py-4 border-b border-white/20 flex items-center justify-between">
                            <h2 class="text-base font-semibold text-[#2563EB] flex items-center gap-2">
                                <Award class="w-4 h-4 text-yellow-500" />
                                Top Borrowers This Month
                            </h2>
                            <Link href="/history" class="text-xs text-[#2563EB] hover:underline flex items-center gap-1">
                                View all <ChevronRight class="w-3 h-3" />
                            </Link>
                        </div>
                        <div v-if="topBorrowers.length > 0" class="divide-y divide-white/10">
                            <div v-for="(record, index) in topBorrowers" :key="record.user.id" class="px-6 py-3 flex justify-between items-center hover:bg-white/10 transition">
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-bold text-gray-400 w-6">{{ index + 1 }}</span>
                                    <div class="w-8 h-8 rounded-full bg-[#2563EB]/10 text-[#2563EB] text-xs font-semibold flex items-center justify-center flex-shrink-0">
                                        {{ initials(record.user.name) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ record.user.name }}</p>
                                        <p class="text-xs text-gray-500">{{ record.borrow_count }} borrows</p>
                                    </div>
                                </div>
                                <span class="text-sm font-mono text-[#2563EB] font-semibold">{{ record.total_items }} items</span>
                            </div>
                        </div>
                        <div v-else class="text-center py-8 text-gray-500 text-sm">
                            No borrows this month
                        </div>
                    </div>

                    <!-- Most Borrowed Items -->
                    <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden">
                        <div class="px-6 py-4 border-b border-white/20 flex items-center justify-between">
                            <h2 class="text-base font-semibold text-[#2563EB] flex items-center gap-2">
                                <TrendingUp class="w-4 h-4 text-blue-500" />
                                Most Borrowed Items
                            </h2>
                            <Link href="/history" class="text-xs text-[#2563EB] hover:underline flex items-center gap-1">
                                View all <ChevronRight class="w-3 h-3" />
                            </Link>
                        </div>
                        <div v-if="mostBorrowedItems.length > 0" class="divide-y divide-white/10">
                            <div v-for="(record, index) in mostBorrowedItems" :key="record.item.id" class="px-6 py-3 flex justify-between items-center hover:bg-white/10 transition">
                                <div>
                                    <p class="text-sm font-medium text-gray-800">{{ record.item.name }}</p>
                                    <p class="text-xs text-gray-500">{{ record.item.category?.name || 'Uncategorized' }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm font-mono text-[#2563EB] font-semibold">{{ record.borrow_count }}x</span>
                                    <p class="text-xs text-gray-500">{{ record.total_quantity }} items</p>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-center py-8 text-gray-500 text-sm">
                            No borrows this month
                        </div>
                    </div>
                </div>

                <!-- ─── Daily Activity Chart ──────────────────────────── -->
                <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden mb-8">
                    <div class="px-6 py-4 border-b border-white/20 flex items-center justify-between">
                        <h2 class="text-base font-semibold text-[#2563EB] flex items-center gap-2">
                            <BarChart class="w-4 h-4 text-green-500" />
                            Weekly Activity
                        </h2>
                        <Link href="/history" class="text-xs text-[#2563EB] hover:underline flex items-center gap-1">
                            View history <ChevronRight class="w-3 h-3" />
                        </Link>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-end h-32 gap-2">
                            <div v-for="day in dailyStats" :key="day.date" class="flex-1 flex flex-col items-center">
                                <div class="w-full flex flex-col items-center gap-1">
                                    <span class="text-xs font-medium text-gray-600">{{ day.borrows }}</span>
                                    <div class="w-full bg-[#2563EB]/20 rounded-t" :style="{ height: (day.borrows / Math.max(...dailyStats.map(d => d.borrows), 1)) * 80 + 'px' }">
                                        <div class="w-full bg-[#2563EB] rounded-t" :style="{ height: '100%', maxHeight: '100%' }"></div>
                                    </div>
                                </div>
                                <span class="text-xs text-gray-500 mt-1">{{ day.label }}</span>
                            </div>
                        </div>
                        <div class="flex justify-center gap-4 mt-4 text-xs text-gray-500">
                            <span class="flex items-center gap-1"><span class="w-3 h-3 bg-[#2563EB] rounded"></span> Borrows</span>
                            <span class="flex items-center gap-1"><span class="w-3 h-3 bg-green-500 rounded"></span> Returns</span>
                        </div>
                        <div class="mt-2 text-center text-sm text-gray-600">
                            <span class="font-semibold">{{ borrowCountThisMonth }}</span> borrows & <span class="font-semibold">{{ returnCountThisMonth }}</span> returns this month
                        </div>
                    </div>
                </div>

                <!-- ─── Pending Approvals (clickable) ──────────────── -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">
                    <Link href="/pending/borrows" class="block">
                        <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 p-6 flex items-center justify-between hover:shadow-xl transition cursor-pointer">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Pending Borrow Requests</p>
                                <p class="text-2xl font-bold text-[#2563EB]">{{ pendingBorrows }}</p>
                            </div>
                            <div class="p-3 bg-yellow-50/80 rounded-lg">
                                <Clock class="w-6 h-6 text-yellow-600" />
                            </div>
                        </div>
                    </Link>
                    <Link href="/pending/returns" class="block">
                        <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 p-6 flex items-center justify-between hover:shadow-xl transition cursor-pointer">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Pending Return Requests</p>
                                <p class="text-2xl font-bold text-[#2563EB]">{{ pendingReturns }}</p>
                            </div>
                            <div class="p-3 bg-blue-50/80 rounded-lg">
                                <Users class="w-6 h-6 text-blue-600" />
                            </div>
                        </div>
                    </Link>
                </div>

                <!-- Recent Transactions -->
                <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden">
                    <div class="flex justify-between items-center px-6 py-4 border-b border-white/20">
                        <h2 class="text-base font-semibold text-[#2563EB]">Recent Transactions</h2>
                        <Link href="/history" class="text-sm text-[#2563EB] hover:text-[#1d4ed8] font-medium">View all &rarr;</Link>
                    </div>

                    <div v-if="recentTransactions && recentTransactions.length > 0" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-white/20">
                            <thead class="bg-white/10">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Item</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                <tr v-for="transaction in recentTransactions" :key="transaction.id" class="hover:bg-white/10 transition-colors">
                                    <td class="px-6 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-[#2563EB]/10 text-[#2563EB] text-xs font-semibold flex items-center justify-center flex-shrink-0">
                                                {{ initials(transaction.user.name) }}
                                            </div>
                                            <span class="text-sm text-gray-800 font-medium">{{ transaction.user.name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3.5 text-sm text-gray-700">{{ transaction.item.name }}</td>
                                    <td class="px-6 py-3.5">
                                        <span v-if="transaction.type === 'borrow'" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-blue-50/80 text-[#2563EB] font-medium backdrop-blur-sm border border-blue-200/50">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB]"></span> Borrow
                                        </span>
                                        <span v-else class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-yellow-50/80 text-yellow-700 font-medium backdrop-blur-sm border border-yellow-200/50">
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-600"></span> Return
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-sm text-gray-400 font-mono">{{ formatDate(transaction.created_at) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-else class="flex flex-col items-center justify-center text-center py-14 px-6">
                        <div class="p-3 bg-[#2563EB]/10 rounded-full mb-3">
                            <svg class="w-6 h-6 text-[#2563EB]/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-gray-700">No transactions yet</p>
                        <p class="text-sm text-gray-400 mt-1">Borrow and return activity will show up here.</p>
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