<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { Pencil } from 'lucide-vue-next';

const props = defineProps({
    category: Object,
});

const form = useForm({
    name: props.category.name,
});

const submit = () => {
    form.put(`/admin/categories/${props.category.id}`);
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#2563EB]">Edit Category</h1>
                    <div class="mt-4 sm:mt-0 inline-flex items-center gap-2 self-start sm:self-auto bg-white/40 backdrop-blur-sm border border-white/30 rounded-full px-3 py-1.5 shadow-lg">
                        <Pencil class="w-4 h-4 text-[#2563EB]" />
                        <span class="text-xs font-medium text-[#2563EB]">Editing</span>
                    </div>
                </div>

                <div class="bg-white/40 backdrop-blur-sm rounded-2xl shadow-lg border border-white/30 p-6">
                    <form @submit.prevent="submit">
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category Name</label>
                            <input v-model="form.name" type="text" class="w-full border border-gray-300 rounded-xl px-3 py-2 min-h-[44px] bg-white/80 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:border-transparent" required>
                            <div v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</div>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <button type="submit" class="bg-[#2563EB] text-white px-6 py-2 min-h-[44px] rounded-xl font-medium hover:bg-[#1E40AF] transition shadow-sm" :disabled="form.processing">
                                {{ form.processing ? 'Updating...' : 'Update Category' }}
                            </button>
                            <Link href="/admin/categories" class="bg-gray-200 text-gray-700 px-6 py-2 min-h-[44px] inline-flex items-center rounded-xl font-medium hover:bg-gray-300 transition">
                                Cancel
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>