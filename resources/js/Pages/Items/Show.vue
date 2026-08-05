<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Package, AlertTriangle, Pencil, HandPlatter, Undo2 } from 'lucide-vue-next';

const props = defineProps({
    item: Object,
});

const formatDescription = (text) => {
    if (!text) return 'No description available for this item.';
    return text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>');
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-[#2563EB]">{{ item.name }}</h1>
                        <p class="text-sm text-gray-600 mt-1">{{ item.category?.name || 'Uncategorized' }}</p>
                    </div>
                    <div class="mt-4 sm:mt-0 inline-flex items-center gap-2 self-start sm:self-auto bg-white/40 backdrop-blur-sm border border-white/30 rounded-full px-3 py-1.5 shadow-lg">
                        <Package class="w-4 h-4 text-[#2563EB]" />
                        <span class="text-xs font-medium text-[#2563EB]">Item details</span>
                    </div>
                </div>

                <!-- Main Card -->
                <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden">
                    <!-- Body -->
                    <div class="p-6 space-y-6">
                        <!-- Status & Quantity -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Quantity</h3>
                                <p class="text-lg font-semibold" :class="{'text-red-600': item.quantity <= item.low_stock_threshold}">
                                    {{ item.quantity }} available
                                </p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Status</h3>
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
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="border-t border-gray-200/50 pt-4">
                            <h2 class="text-lg font-semibold text-gray-800 mb-3 flex items-center gap-2">
                                <span class="p-1 bg-[#2563EB]/10 rounded-lg">
                                    <AlertTriangle class="w-4 h-4 text-[#2563EB]" />
                                </span>
                                Usage & Safety Information
                            </h2>
                            <div v-if="item.description" class="bg-white/60 rounded-lg p-4 whitespace-pre-wrap text-gray-700" v-html="formatDescription(item.description)"></div>
                            <div v-else class="bg-gray-100/60 rounded-lg p-4 text-gray-500 text-center">
                                No safety information available for this item.
                            </div>
                        </div>

                        <!-- Safety Warning (if applicable) -->
                        <div v-if="item.description?.includes('Hazard') || item.description?.includes('Warning')" 
                             class="border-l-4 border-red-500 bg-red-50/80 p-4 rounded-r-lg">
                            <div class="flex items-start">
                                <AlertTriangle class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" />
                                <div class="ml-3">
                                    <p class="text-sm text-red-700 font-medium">Safety Warning</p>
                                    <p class="text-sm text-red-600">This item has safety hazards. Please read the description carefully before use.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="border-t border-gray-200/50 pt-4 flex flex-wrap gap-3">
                            <Link 
                                v-if="$page.props.auth.user.role === 'teacher'"
                                :href="`/items/${item.id}/edit`" 
                                class="inline-flex items-center gap-2 bg-[#2563EB] text-white px-4 py-2 min-h-[44px] rounded-xl font-medium hover:bg-[#1E40AF] transition shadow-sm"
                            >
                                <Pencil class="w-4 h-4" />
                                Edit Item
                            </Link>
                            <Link 
                                v-else-if="item.quantity > 0"
                                href="/borrow" 
                                class="inline-flex items-center gap-2 bg-[#2563EB] text-white px-4 py-2 min-h-[44px] rounded-xl font-medium hover:bg-[#1E40AF] transition shadow-sm"
                            >
                                <HandPlatter class="w-4 h-4" />
                                Borrow This Item
                            </Link>
                            <Link 
                                href="/items" 
                                class="inline-flex items-center gap-2 bg-gray-200 text-gray-700 px-4 py-2 min-h-[44px] rounded-xl font-medium hover:bg-gray-300 transition"
                            >
                                <ArrowLeft class="w-4 h-4" />
                                Back to Inventory
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Tip Box -->
                <div class="mt-6 bg-white/40 backdrop-blur-sm border border-[#2563EB]/30 rounded-xl p-4">
                    <h3 class="text-sm font-semibold text-[#2563EB] flex items-center gap-2">
                        <AlertTriangle class="w-4 h-4" />
                        Lab Safety Tip
                    </h3>
                    <p class="text-sm text-gray-700 mt-1">
                        Always read the safety instructions before using any laboratory equipment. 
                        If you're unsure about how to use an item, ask your teacher or laboratory staff for guidance.
                    </p>
                </div>

                <!-- Footer -->
                <div class="text-center mt-6">
                    <p class="text-xs text-gray-400/70 tracking-wide">FelSci • Lab Inventory System v1.0</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>