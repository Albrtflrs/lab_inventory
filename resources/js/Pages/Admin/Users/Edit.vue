<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';
import { Mail, Lock, User, Shield, ArrowLeft } from 'lucide-vue-next';

const props = defineProps({
    user: Object,
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    role: props.user.role,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.put(`/admin/users/${props.user.id}`, {
        onSuccess: () => {
            form.reset('password', 'password_confirmation');
        },
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="relative min-h-screen py-8">
            <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Back Link -->
                <Link href="/admin/users" class="inline-flex items-center gap-2 text-[#64748B] hover:text-[#2563EB] transition mb-6">
                    <ArrowLeft class="w-4 h-4" />
                    Back to Users
                </Link>

                <!-- Card -->
                <div class="bg-white rounded-xl shadow-sm border border-[#E2E8F0] p-6">
                    <div class="flex items-center gap-3 mb-6">
                        <User class="w-8 h-8 text-[#2563EB]" />
                        <h1 class="text-2xl font-bold text-[#0F172A]">Edit User</h1>
                    </div>

                    <form @submit.prevent="submit" class="space-y-5">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-medium text-[#0F172A] mb-1">Full Name</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <User class="w-4 h-4 text-[#94A3B8]" />
                                </div>
                                <input
                                    type="text"
                                    v-model="form.name"
                                    required
                                    placeholder="John Doe"
                                    class="w-full pl-10 pr-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                                    :class="{ 'border-red-500': form.errors.name }"
                                />
                            </div>
                            <p v-if="form.errors.name" class="mt-1 text-sm text-red-500">{{ form.errors.name }}</p>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-[#0F172A] mb-1">Email Address</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <Mail class="w-4 h-4 text-[#94A3B8]" />
                                </div>
                                <input
                                    type="email"
                                    v-model="form.email"
                                    required
                                    placeholder="john@school.com"
                                    class="w-full pl-10 pr-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                                    :class="{ 'border-red-500': form.errors.email }"
                                />
                            </div>
                            <p v-if="form.errors.email" class="mt-1 text-sm text-red-500">{{ form.errors.email }}</p>
                        </div>

                        <!-- Password (optional) -->
                        <div>
                            <label class="block text-sm font-medium text-[#0F172A] mb-1">New Password <span class="text-[#94A3B8] text-xs font-normal">(leave blank to keep current)</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <Lock class="w-4 h-4 text-[#94A3B8]" />
                                </div>
                                <input
                                    type="password"
                                    v-model="form.password"
                                    placeholder="Leave blank to keep current"
                                    class="w-full pl-10 pr-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                                    :class="{ 'border-red-500': form.errors.password }"
                                />
                            </div>
                            <p v-if="form.errors.password" class="mt-1 text-sm text-red-500">{{ form.errors.password }}</p>
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label class="block text-sm font-medium text-[#0F172A] mb-1">Confirm New Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <Lock class="w-4 h-4 text-[#94A3B8]" />
                                </div>
                                <input
                                    type="password"
                                    v-model="form.password_confirmation"
                                    placeholder="••••••••"
                                    class="w-full pl-10 pr-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                                    :class="{ 'border-red-500': form.errors.password_confirmation }"
                                />
                            </div>
                            <p v-if="form.errors.password_confirmation" class="mt-1 text-sm text-red-500">{{ form.errors.password_confirmation }}</p>
                        </div>

                        <!-- Role -->
                        <div>
                            <label class="block text-sm font-medium text-[#0F172A] mb-1">Role</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <Shield class="w-4 h-4 text-[#94A3B8]" />
                                </div>
                                <select
                                    v-model="form.role"
                                    class="w-full pl-10 pr-3 py-2 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                                    :class="{ 'border-red-500': form.errors.role }"
                                >
                                    <option value="student">Student</option>
                                    <option value="teacher">Teacher</option>
                                    <option value="admin">Admin</option>
                                    <option value="super_admin">Super Admin</option>
                                </select>
                            </div>
                            <p v-if="form.errors.role" class="mt-1 text-sm text-red-500">{{ form.errors.role }}</p>
                        </div>

                        <!-- Submit -->
                        <div class="flex gap-3 pt-3">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="flex-1 py-2.5 px-4 bg-[#2563EB] hover:bg-[#1E40AF] text-white font-medium rounded-lg transition disabled:opacity-70"
                            >
                                {{ form.processing ? 'Updating...' : 'Update User' }}
                            </button>
                            <Link
                                href="/admin/users"
                                class="py-2.5 px-4 bg-[#E2E8F0] hover:bg-[#CBD5E1] text-[#0F172A] font-medium rounded-lg transition text-center"
                            >
                                Cancel
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>