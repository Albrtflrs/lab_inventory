<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Plus, Pencil, Trash2 } from 'lucide-vue-next';

const props = defineProps({
    categories: Array,
});
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#2563EB]">Manage Categories</h1>
                    <Link href="/admin/categories/create" class="inline-flex items-center gap-2 bg-[#2563EB] text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-[#1E40AF] transition shadow-sm">
                        <Plus class="w-4 h-4" />
                        Add Category
                    </Link>
                </div>

                <!-- Flash Messages -->
                <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-white/40 backdrop-blur-sm border border-green-200 text-green-800 rounded-lg">
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-white/40 backdrop-blur-sm border border-red-200 text-red-800 rounded-lg">
                    {{ $page.props.flash.error }}
                </div>

                <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200/50">
                            <thead class="bg-white/20">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Items Count</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200/30">
                                <tr v-for="cat in categories" :key="cat.id" class="hover:bg-white/10 transition-colors">
                                    <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ cat.name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ cat.items_count ?? 0 }}</td>
                                    <td class="px-6 py-4 flex flex-wrap gap-2">
                                        <Link :href="`/admin/categories/${cat.id}/edit`" class="inline-flex items-center gap-1 px-3 py-2 bg-blue-50/80 text-[#2563EB] rounded-lg hover:bg-blue-100/80 transition text-sm">
                                            <Pencil class="w-4 h-4" />
                                            Edit
                                        </Link>
                                        <Link :href="`/admin/categories/${cat.id}`" method="delete" as="button" class="inline-flex items-center gap-1 px-3 py-2 bg-red-50/80 text-red-700 rounded-lg hover:bg-red-100/80 transition text-sm" @click="confirm('Delete this category? This cannot be undone.')">
                                            <Trash2 class="w-4 h-4" />
                                            Delete
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>