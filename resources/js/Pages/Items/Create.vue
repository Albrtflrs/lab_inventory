<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { Plus, X, Package } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps({
    categories: Array,
});

const form = useForm({
    name: '',
    category_id: '',
    description: '',
    quantity: 0,
    low_stock_threshold: 5,
});

// ─── Category creation state ──────────────────────────────────────
const showNewCategory = ref(false);
const newCategoryName = ref('');
const isCreatingCategory = ref(false);

const addCategory = async () => {
    if (!newCategoryName.value.trim()) return;
    isCreatingCategory.value = true;
    try {
        const response = await fetch('/categories', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ name: newCategoryName.value.trim() }),
        });

        const data = await response.json();
        console.log('Category creation response:', data); // Debug: check the response

        if (!response.ok) {
            alert(data.message || 'Failed to create category');
            // Optionally close on error: showNewCategory.value = false;
            return;
        }

        // ✅ Success: we have an id
        if (data && data.id) {
            props.categories.push(data);
            form.category_id = data.id;
            newCategoryName.value = '';
            showNewCategory.value = false; // <-- CLOSES THE INPUT
        } else {
            // Fallback: perhaps the response is nested (e.g., { category: { id: ... } })
            const category = data.category || data.data || data;
            if (category && category.id) {
                props.categories.push(category);
                form.category_id = category.id;
                newCategoryName.value = '';
                showNewCategory.value = false;
            } else {
                alert('Unexpected response format from server.');
            }
        }
    } catch (error) {
        console.error('Failed to create category:', error);
        alert('Network error. Please try again.');
        // Optionally close on network error:
        // showNewCategory.value = false;
    } finally {
        isCreatingCategory.value = false;
    }
};

const submit = () => {
    form.post('/items', {
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#2563EB]">Add New Item</h1>
                    <div class="mt-4 sm:mt-0 inline-flex items-center gap-2 self-start sm:self-auto bg-white/40 backdrop-blur-sm border border-white/30 rounded-full px-3 py-1.5 shadow-lg">
                        <Package class="w-4 h-4 text-[#2563EB]" />
                        <span class="text-xs font-medium text-[#2563EB]">New item</span>
                    </div>
                </div>

                <!-- Flash Messages -->
                <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-white/40 backdrop-blur-sm border border-green-200 text-green-800 rounded-lg">
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-white/40 backdrop-blur-sm border border-red-200 text-red-800 rounded-lg">
                    {{ $page.props.flash.error }}
                </div>

                <!-- Form Card -->
                <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 p-6">
                    <form @submit.prevent="submit">

                        <!-- Item Name -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                            <input v-model="form.name" type="text" class="w-full border border-gray-300 rounded-xl px-3 py-2 min-h-[44px] bg-white/80 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:border-transparent" required>
                            <div v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</div>
                        </div>

                        <!-- Category (with inline Add button) -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <div class="flex gap-2">
                                <select v-model="form.category_id" class="flex-1 border border-gray-300 rounded-xl px-3 py-2 min-h-[44px] bg-white/80 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:border-transparent" required>
                                    <option value="">Select Category</option>
                                    <option v-for="category in categories" :key="category.id" :value="category.id">
                                        {{ category.name }}
                                    </option>
                                </select>
                                <button
                                    type="button"
                                    @click="showNewCategory = !showNewCategory"
                                    class="inline-flex items-center px-3 py-2 min-h-[44px] bg-[#2563EB]/10 text-[#2563EB] rounded-xl hover:bg-[#2563EB]/20 transition"
                                    title="Add new category"
                                >
                                    <Plus class="w-5 h-5" />
                                </button>
                            </div>

                            <!-- Inline new category input -->
                            <div v-if="showNewCategory" class="mt-2 flex gap-2">
                                <input
                                    v-model="newCategoryName"
                                    type="text"
                                    placeholder="New category name..."
                                    class="flex-1 border border-gray-300 rounded-xl px-3 py-2 min-h-[44px] bg-white/80 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                                    @keyup.enter="addCategory"
                                />
                                <button
                                    type="button"
                                    @click="addCategory"
                                    :disabled="isCreatingCategory"
                                    class="bg-[#2563EB] text-white px-4 py-2 min-h-[44px] rounded-xl font-medium hover:bg-[#1E40AF] transition shadow-sm disabled:opacity-50"
                                >
                                    {{ isCreatingCategory ? 'Saving...' : 'Save' }}
                                </button>
                                <button
                                    type="button"
                                    @click="showNewCategory = false; newCategoryName = ''"
                                    class="bg-gray-200 text-gray-700 px-3 py-2 min-h-[44px] rounded-xl hover:bg-gray-300 transition"
                                >
                                    <X class="w-5 h-5" />
                                </button>
                            </div>

                            <div v-if="form.errors.category_id" class="text-red-600 text-sm mt-1">{{ form.errors.category_id }}</div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description (Usage & Hazards)</label>
                            <textarea v-model="form.description" rows="4" class="w-full border border-gray-300 rounded-xl px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:border-transparent" placeholder="Describe how to use this equipment and any safety hazards..."></textarea>
                        </div>

                        <!-- Quantity -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                            <input v-model="form.quantity" type="number" min="0" class="w-full border border-gray-300 rounded-xl px-3 py-2 min-h-[44px] bg-white/80 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:border-transparent" required>
                            <div v-if="form.errors.quantity" class="text-red-600 text-sm mt-1">{{ form.errors.quantity }}</div>
                        </div>

                        <!-- Low Stock Threshold -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Low Stock Alert Threshold</label>
                            <input v-model="form.low_stock_threshold" type="number" min="0" class="w-full border border-gray-300 rounded-xl px-3 py-2 min-h-[44px] bg-white/80 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:border-transparent">
                            <p class="text-xs text-gray-500 mt-1">You'll be alerted when quantity drops below this number.</p>
                        </div>

                        <!-- Buttons -->
                        <div class="flex flex-wrap gap-3">
                            <button type="submit" class="bg-[#2563EB] text-white px-6 py-2 min-h-[44px] rounded-xl font-medium hover:bg-[#1E40AF] transition shadow-sm" :disabled="form.processing">
                                {{ form.processing ? 'Saving...' : 'Save Item' }}
                            </button>
                            <Link href="/items" class="bg-gray-200 text-gray-700 px-6 py-2 min-h-[44px] inline-flex items-center rounded-xl font-medium hover:bg-gray-300 transition">
                                Cancel
                            </Link>
                        </div>
                    </form>
                </div>

                <!-- Footer -->
                <div class="text-center mt-6">
                    <p class="text-xs text-gray-400/70 tracking-wide">FelSci • Lab Inventory System v1.0</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>