<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { UserPlus, Trash2, Edit, Shield, UserCog, GraduationCap, User, Briefcase, Star } from 'lucide-vue-next';

const props = defineProps({
    users: Object,
});

const deleteUser = (id) => {
    if (confirm('Are you sure you want to delete this user?')) {
        router.delete(`/admin/users/${id}`);
    }
};

const getRoleBadgeClass = (role) => {
    const classes = {
        student: 'bg-blue-100 text-blue-800',
        teacher: 'bg-green-100 text-green-800',
        admin: 'bg-purple-100 text-purple-800',
        super_admin: 'bg-red-100 text-red-800',
    };
    return classes[role] || 'bg-gray-100 text-gray-800';
};

const getRoleIcon = (role) => {
    if (role === 'student') return GraduationCap;
    if (role === 'teacher') return User;
    if (role === 'admin') return Briefcase;
    if (role === 'super_admin') return Star;
    return Shield;
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="relative min-h-screen py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Header -->
                <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
                    <div class="flex items-center gap-3">
                        <UserCog class="w-8 h-8 text-[#2563EB]" />
                        <h1 class="text-2xl font-bold text-[#0F172A]">User Management</h1>
                    </div>
                    <Link
                        href="/admin/users/create"
                        class="inline-flex items-center gap-2 bg-[#2563EB] hover:bg-[#1E40AF] text-white px-4 py-2 rounded-lg text-sm font-medium transition"
                    >
                        <UserPlus class="w-4 h-4" />
                        Add User
                    </Link>
                </div>

                <!-- Flash Messages -->
                <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    {{ $page.props.flash.error }}
                </div>

                <!-- Users Table -->
                <div class="bg-white rounded-xl shadow-sm border border-[#E2E8F0] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-[#E2E8F0]">
                            <thead class="bg-[#F8FAFC]">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wide">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wide">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wide">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wide">Joined</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wide">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E2E8F0]">
                                <tr v-for="user in users.data" :key="user.id" class="hover:bg-[#F8FAFC] transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-[#EFF4FE] text-[#2563EB] text-xs font-semibold flex items-center justify-center flex-shrink-0">
                                                {{ user.name.charAt(0).toUpperCase() }}
                                            </div>
                                            <span class="text-sm font-medium text-[#0F172A]">{{ user.name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-[#64748B]">{{ user.email }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs rounded-full font-medium" :class="getRoleBadgeClass(user.role)">
                                            <component :is="getRoleIcon(user.role)" class="w-3.5 h-3.5" />
                                            {{ user.role.replace('_', ' ').toUpperCase() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-[#64748B]">{{ new Date(user.created_at).toLocaleDateString() }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <Link
                                                :href="`/admin/users/${user.id}/edit`"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#EFF4FE] text-[#2563EB] rounded-lg text-sm hover:bg-[#DBEAFE] transition"
                                            >
                                                <Edit class="w-3.5 h-3.5" />
                                                Edit
                                            </Link>
                                            <button
                                                v-if="user.id !== $page.props.auth.user.id"
                                                @click="deleteUser(user.id)"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#FEF2F2] text-[#DC2626] rounded-lg text-sm hover:bg-[#FEE2E2] transition"
                                            >
                                                <Trash2 class="w-3.5 h-3.5" />
                                                Delete
                                            </button>
                                            <span v-else class="text-xs text-[#94A3B8]">(You)</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="users.data.length === 0">
                                    <td colspan="5" class="px-6 py-8 text-center text-[#64748B]">
                                        No users found.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 bg-[#F8FAFC] border-t border-[#E2E8F0]">
                        <div class="flex flex-wrap justify-between items-center gap-4">
                            <span class="text-sm text-[#64748B]">
                                Showing {{ users.from || 0 }} to {{ users.to || 0 }} of {{ users.total }} users
                            </span>
                            <div class="flex gap-2">
                                <Link
                                    v-for="link in users.links"
                                    :key="link.label"
                                    :href="link.url || '#'"
                                    class="px-3 py-1.5 rounded-lg text-sm transition"
                                    :class="{
                                        'bg-[#2563EB] text-white': link.active,
                                        'bg-[#E2E8F0] text-[#0F172A] hover:bg-[#CBD5E1]': !link.active && link.url,
                                        'text-[#94A3B8] cursor-not-allowed': !link.url,
                                    }"
                                    v-html="link.label"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center mt-6">
                    <p class="text-xs text-[#94A3B8]/80 tracking-wide">FelSci • Lab Inventory System v1.0</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>