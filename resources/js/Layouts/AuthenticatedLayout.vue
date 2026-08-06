<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref, onMounted, onUnmounted, watch } from 'vue';
import { History, Users } from 'lucide-vue-next';

const page = usePage();
const user = computed(() => page.props.auth.user);
const isTeacher = computed(() => user.value?.role === 'teacher');
const isAdmin = computed(() => user.value?.role === 'admin' || user.value?.role === 'super_admin');
const canManageInventory = computed(() => isTeacher.value || isAdmin.value);

// ─── Notification System ──────────────────────────────────────────
const unreadCount = ref(0);
const shake = ref(false);
const dropdownOpen = ref(false);
const notifications = ref([]);
const dropdownRef = ref(null);
const offset = ref(0);
const limit = 5;
const total = ref(0);
const loading = ref(false);
let interval = null;

const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content;

const fetchUnreadCount = async () => {
    try {
        const response = await fetch('/notifications/unread-count');
        const data = await response.json();
        if (data.count > unreadCount.value) {
            shake.value = true;
            setTimeout(() => { shake.value = false; }, 600);
        }
        unreadCount.value = data.count;
    } catch (error) {
        console.error('Failed to fetch unread count:', error);
    }
};

const fetchLatest = async (resetOffset = true) => {
    if (resetOffset) offset.value = 0;
    loading.value = true;
    try {
        const response = await fetch(`/notifications/latest?offset=${offset.value}&limit=${limit}`);
        const data = await response.json();
        if (resetOffset) {
            notifications.value = data.data;
        } else {
            notifications.value = [...notifications.value, ...data.data];
        }
        total.value = data.total;
        offset.value = data.offset + data.data.length;
    } catch (error) {
        console.error('Failed to fetch notifications:', error);
    } finally {
        loading.value = false;
    }
};

const toggleDropdown = () => {
    dropdownOpen.value = !dropdownOpen.value;
    if (dropdownOpen.value) {
        fetchLatest(true);
        fetchUnreadCount();
    }
};

const loadMore = () => {
    if (!loading.value && notifications.value.length < total.value) {
        fetchLatest(false);
    }
};

const markAsRead = async (id) => {
    try {
        const response = await fetch(`/notifications/${id}/mark-read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
        });
        if (!response.ok) throw new Error(`Failed to mark as read: ${response.status}`);
        await fetchUnreadCount();
        await fetchLatest(true);
    } catch (error) {
        console.error('Failed to mark as read:', error);
    }
};

const markAllRead = async () => {
    try {
        const response = await fetch('/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
        });
        if (!response.ok) throw new Error(`Failed to mark all as read: ${response.status}`);
        await fetchUnreadCount();
        await fetchLatest(true);
    } catch (error) {
        console.error('Failed to mark all as read:', error);
    }
};

const handleNotificationClick = (notif) => {
    if (notif.type === 'borrow_request' || notif.type === 'return_request') {
        return;
    }
    markAsRead(notif.id);
};

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
};

const handleClickOutside = (event) => {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
        dropdownOpen.value = false;
    }
};

onMounted(() => {
    fetchUnreadCount();
    interval = setInterval(fetchUnreadCount, 30000);
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    if (interval) clearInterval(interval);
    document.removeEventListener('click', handleClickOutside);
});

watch(() => page.props, () => {
    fetchUnreadCount();
}, { deep: true });
</script>

<template>
    <!-- ─── White → Cyan → Blue → Dark Blue gradient background ── -->
    <div class="min-h-screen bg-gradient-to-b from-white via-cyan-100 via-30% via-blue-200 via-60% to-blue-900">
        <!-- Navigation -->
        <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-sm border-b border-white/20 shadow-sm">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <Link href="/dashboard" class="flex items-center gap-2 hover:opacity-80 transition py-2">
                        <img
                            src="/Logostr.png"
                            alt="FelSci Labventory Logo"
                            class="h-12 w-auto object-contain"
                        />
                        <span class="font-bold text-xl text-[#2563EB] hidden sm:inline">
                            FelSci Labventory
                        </span>
                    </Link>

                    <!-- Navigation Links (Desktop) -->
                    <div class="hidden md:flex items-center space-x-1 lg:space-x-3">
                        <!-- Dashboard -->
                        <Link
                            :href="route('dashboard')"
                            class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-gray-700 hover:text-[#2563EB] transition"
                            :class="{ 'text-[#2563EB] font-bold': $page.url.startsWith('/dashboard') }"
                        >
                            <img src="/icons/dashboard.png" alt="Dashboard" class="w-8 h-8 object-contain" />
                            <span class="text-sm font-medium">Dashboard</span>
                        </Link>

                        <!-- Inventory Management -->
                        <template v-if="canManageInventory">
                            <Link
                                :href="route('items.index')"
                                class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-gray-700 hover:text-[#2563EB] transition"
                                :class="{ 'text-[#2563EB] font-bold': $page.url.startsWith('/items') }"
                            >
                                <img src="/icons/inventory.png" alt="Inventory" class="w-8 h-8 object-contain" />
                                <span class="text-sm font-medium">Inventory</span>
                            </Link>
                            <Link
                                :href="route('pending.borrows')"
                                class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-gray-700 hover:text-[#2563EB] transition"
                                :class="{ 'text-[#2563EB] font-bold': $page.url.startsWith('/pending/borrows') }"
                            >
                                <img src="/icons/borrow.png" alt="Pending" class="w-8 h-8 object-contain" />
                                <span class="text-sm font-medium">Pending</span>
                            </Link>
                            <Link
                                :href="route('pending.returns')"
                                class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-gray-700 hover:text-[#2563EB] transition"
                                :class="{ 'text-[#2563EB] font-bold': $page.url.startsWith('/pending/returns') }"
                            >
                                <img src="/icons/return.png" alt="Returns" class="w-8 h-8 object-contain" />
                                <span class="text-sm font-medium">Returns</span>
                            </Link>
                            <!-- History -->
                            <Link
                                :href="route('history')"
                                class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-gray-700 hover:text-[#2563EB] transition"
                                :class="{ 'text-[#2563EB] font-bold': $page.url.startsWith('/history') }"
                            >
                                <span class="relative inline-block w-5 h-5 overflow-hidden flex-shrink-0">
                                    <History class="w-5 h-5 absolute inset-0 translate-x-[1px] translate-y-[1px] text-[#FFC107]" stroke-width="2" />
                                    <History class="w-5 h-5 absolute inset-0 text-[#2563EB]" stroke-width="2" />
                                </span>
                                <span class="text-sm font-medium">History</span>
                            </Link>
                            <!-- Users (Admin only) -->
                            <Link
                                v-if="isAdmin"
                                :href="route('admin.users.index')"
                                class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-gray-700 hover:text-[#2563EB] transition"
                                :class="{ 'text-[#2563EB] font-bold': $page.url.startsWith('/admin/users') }"
                            >
                                <Users class="w-5 h-5" />
                                <span class="text-sm font-medium">Users</span>
                            </Link>
                        </template>

                        <!-- Students -->
                        <template v-else>
                            <Link
                                :href="route('borrow.create')"
                                class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-gray-700 hover:text-[#2563EB] transition"
                                :class="{ 'text-[#2563EB] font-bold': $page.url.startsWith('/borrow') }"
                            >
                                <img src="/icons/borrow.png" alt="Borrow" class="w-8 h-8 object-contain" />
                                <span class="text-sm font-medium">Borrow</span>
                            </Link>
                            <Link
                                :href="route('return.create')"
                                class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-gray-700 hover:text-[#2563EB] transition"
                                :class="{ 'text-[#2563EB] font-bold': $page.url.startsWith('/return') }"
                            >
                                <img src="/icons/return.png" alt="Return" class="w-8 h-8 object-contain" />
                                <span class="text-sm font-medium">Return</span>
                            </Link>
                            <!-- History -->
                            <Link
                                :href="route('history')"
                                class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-gray-700 hover:text-[#2563EB] transition"
                                :class="{ 'text-[#2563EB] font-bold': $page.url.startsWith('/history') }"
                            >
                                <span class="relative inline-block w-5 h-5 overflow-hidden flex-shrink-0">
                                    <History class="w-5 h-5 absolute inset-0 translate-x-[1px] translate-y-[1px] text-[#FFC107]" stroke-width="2" />
                                    <History class="w-5 h-5 absolute inset-0 text-[#2563EB]" stroke-width="2" />
                                </span>
                                <span class="text-sm font-medium">History</span>
                            </Link>
                        </template>
                    </div>

                    <!-- Right side -->
                    <div class="flex items-center space-x-2 sm:space-x-4">
                        <!-- Notification Bell -->
                        <div ref="dropdownRef" class="relative">
                            <button
                                @click="toggleDropdown"
                                class="relative p-2 rounded-lg hover:bg-white/30 transition min-h-[44px] min-w-[44px] flex items-center justify-center"
                                title="Notifications"
                            >
                                <img
                                    src="/icons/notification.png"
                                    alt="Notifications"
                                    class="w-8 h-8 object-contain"
                                />
                                <span
                                    v-if="unreadCount > 0"
                                    class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] font-bold rounded-full min-w-[20px] h-5 flex items-center justify-center px-1.5 ring-2 ring-white"
                                >
                                    {{ unreadCount > 99 ? '99+' : unreadCount }}
                                </span>
                            </button>

                            <!-- Dropdown – solid white -->
                            <div
                                v-if="dropdownOpen"
                                class="absolute right-0 mt-2 w-80 max-h-[420px] overflow-y-auto bg-white rounded-xl shadow-2xl border border-gray-200 z-50"
                            >
                                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100 sticky top-0 bg-white rounded-t-xl z-10">
                                    <span class="text-sm font-semibold text-[#2563EB]">Notifications</span>
                                    <button
                                        v-if="unreadCount > 0"
                                        @click="markAllRead"
                                        class="text-xs text-[#FFC107] hover:text-[#FFD966] font-medium"
                                    >
                                        Mark all read
                                    </button>
                                </div>

                                <div v-if="notifications.length === 0" class="py-8 text-center text-gray-400 text-sm">
                                    No notifications
                                </div>

                                <div v-for="notif in notifications" :key="notif.id" class="border-b border-gray-100 last:border-0">
                                    <Link
                                        :href="notif.link || '#'"
                                        @click="handleNotificationClick(notif)"
                                        class="block px-4 py-3 hover:bg-gray-50 transition"
                                        :class="{ 'bg-blue-50': !notif.is_read }"
                                    >
                                        <div class="flex items-start gap-3">
                                            <div class="flex-shrink-0 mt-0.5">
                                                <span v-if="!notif.is_read" class="inline-block w-2 h-2 rounded-full bg-[#FFC107]"></span>
                                                <span v-else class="inline-block w-2 h-2 rounded-full bg-gray-300"></span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-800">{{ notif.title }}</p>
                                                <p class="text-sm text-gray-600 truncate">{{ notif.message }}</p>
                                                <p class="text-xs text-gray-400 mt-1">{{ formatDate(notif.created_at) }}</p>
                                            </div>
                                        </div>
                                    </Link>
                                </div>

                                <!-- Load More -->
                                <div v-if="notifications.length < total" class="border-t border-gray-100 px-4 py-2 text-center">
                                    <button
                                        @click="loadMore"
                                        :disabled="loading"
                                        class="text-sm text-[#FFC107] hover:text-[#FFD966] font-medium disabled:opacity-50"
                                    >
                                        {{ loading ? 'Loading...' : 'Load more' }}
                                    </button>
                                </div>

                                <div class="border-t border-gray-100 px-4 py-2 text-center">
                                    <Link :href="route('notifications.index')" class="text-sm text-[#FFC107] hover:text-[#FFD966] font-medium">
                                        View all notifications
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <!-- User Name -->
                        <span class="text-sm font-medium text-gray-800 hidden sm:inline">
                            {{ user?.name }}
                        </span>

                        <!-- Role Icon -->
                        <span class="hidden sm:inline-flex items-center">
                            <img
                                v-if="isTeacher || isAdmin"
                                src="/icons/teacher.png"
                                alt="Teacher"
                                class="w-6 h-6 object-contain"
                            />
                            <img
                                v-else
                                src="/icons/student.png"
                                alt="Student"
                                class="w-6 h-6 object-contain"
                            />
                        </span>

                        <!-- Logout Button -->
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="text-sm text-gray-700 hover:text-[#2563EB] font-medium transition px-3 py-2 min-h-[44px] inline-flex items-center gap-1"
                            title="Logout"
                        >
                            <img
                                src="/icons/logout.png"
                                alt="Logout"
                                class="w-8 h-8 object-contain"
                            />
                            <span class="hidden sm:inline">Logout</span>
                        </Link>
                    </div>
                </div>

                <!-- Mobile Menu (simplified) -->
                <div v-if="mobileMenuOpen" class="md:hidden py-4 border-t border-gray-200/30">
                    <div class="flex flex-col space-y-2">
                        <Link :href="route('dashboard')" class="px-4 py-2 text-gray-800 hover:bg-white/30 rounded">Dashboard</Link>
                        <Link v-if="canManageInventory" :href="route('items.index')" class="px-4 py-2 text-gray-800 hover:bg-white/30 rounded">Inventory</Link>
                        <!-- ... add other links as needed ... -->
                    </div>
                    <div class="pt-2 mt-2 border-t border-gray-200/30">
                        <p class="text-sm text-gray-800 px-4">{{ user?.name }}</p>
                        <div class="flex items-center gap-1.5 px-4 mt-1">
                            <img v-if="isTeacher || isAdmin" src="/icons/teacher.png" alt="Teacher" class="w-6 h-6 object-contain" />
                            <img v-else src="/icons/student.png" alt="Student" class="w-6 h-6 object-contain" />
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="py-6">
            <div class="container mx-auto px-4">
                <!-- Flash Messages -->
                <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-white/80 backdrop-blur-sm border border-green-200 text-green-800 rounded-lg">
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-white/80 backdrop-blur-sm border border-red-200 text-red-800 rounded-lg">
                    {{ $page.props.flash.error }}
                </div>
                <slot />
            </div>
        </main>
    </div>
</template>

<script>
export default {
    data() {
        return {
            mobileMenuOpen: false,
        };
    },
};
</script>

<style scoped>
.animate-shake {
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {
    0%, 100% { transform: rotate(0deg); }
    10%, 30%, 50%, 70%, 90% { transform: rotate(-10deg); }
    20%, 40%, 60%, 80% { transform: rotate(10deg); }
}
</style>