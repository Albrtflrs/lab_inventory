<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref, onMounted, onUnmounted, watch } from 'vue';
import {
    History,
    Users,
    ChevronDown,
    Menu,
    X,
    LogOut,
} from 'lucide-vue-next';

const page = usePage();
const user = computed(() => page.props.auth.user);
const isTeacher = computed(() => user.value?.role === 'teacher');
const isAdmin = computed(() => user.value?.role === 'admin' || user.value?.role === 'super_admin');
const canManageInventory = computed(() => isTeacher.value || isAdmin.value);

const roleIcon = computed(() => {
    if (isAdmin.value) return '/icons/user.png';
    if (isTeacher.value) return '/icons/teacher.png';
    return '/icons/student.png';
});

const roleLabel = computed(() => {
    if (isAdmin.value) return user.value?.role === 'super_admin' ? 'Super Admin' : 'Admin';
    if (isTeacher.value) return 'Teacher';
    return 'Student';
});

// ─── Grouped nav config ────────────────────────────────────────────
const manageLinks = computed(() => {
    const links = [
        { name: 'items.index', label: 'Inventory', icon: '/icons/inventory.png', match: '/items' },
        { name: 'pending.borrows', label: 'Pending Borrows', icon: '/icons/borrow.png', match: '/pending/borrows' },
        { name: 'pending.returns', label: 'Returns', icon: '/icons/return.png', match: '/pending/returns' },
    ];
    if (isAdmin.value) {
        links.push({ name: 'admin.users.index', label: 'Users', icon: null, match: '/admin/users' });
    }
    return links;
});

const isManageActive = computed(() => manageLinks.value.some((l) => page.url.startsWith(l.match)));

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

// ─── Manage + user menus ───────────────────────────────────────────
const manageOpen = ref(false);
const manageRef = ref(null);
const userMenuOpen = ref(false);
const userMenuRef = ref(null);
const mobileMenuOpen = ref(false);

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
        manageOpen.value = false;
        userMenuOpen.value = false;
        fetchLatest(true);
        fetchUnreadCount();
    }
};

const toggleManage = () => {
    manageOpen.value = !manageOpen.value;
    if (manageOpen.value) {
        dropdownOpen.value = false;
        userMenuOpen.value = false;
    }
};

const toggleUserMenu = () => {
    userMenuOpen.value = !userMenuOpen.value;
    if (userMenuOpen.value) {
        dropdownOpen.value = false;
        manageOpen.value = false;
    }
};

const toggleMobileMenu = () => {
    mobileMenuOpen.value = !mobileMenuOpen.value;
    dropdownOpen.value = false;
    manageOpen.value = false;
    userMenuOpen.value = false;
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
    if (manageRef.value && !manageRef.value.contains(event.target)) {
        manageOpen.value = false;
    }
    if (userMenuRef.value && !userMenuRef.value.contains(event.target)) {
        userMenuOpen.value = false;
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

watch(() => page.url, () => {
    mobileMenuOpen.value = false;
});
</script>

<template>
    <div class="min-h-screen bg-gradient-to-b from-white via-cyan-100 via-30% via-blue-200 via-60% to-blue-900">
        <!-- Navigation -->
        <header class="sticky top-0 z-50 bg-white/85 backdrop-blur-md border-b border-white/40 shadow-sm">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo: icon + wordmark visible at every breakpoint -->
                    <Link href="/dashboard" class="flex items-center gap-1.5 sm:gap-2 hover:opacity-80 transition py-2 shrink-0 min-w-0">
                        <img src="/Logostr.png" alt="FelSci Labventory Logo" class="h-8 sm:h-9 md:h-10 w-auto object-contain shrink-0" />
                        <span class="font-bold text-sm sm:text-base md:text-lg text-[#2563EB] tracking-tight truncate">
                            FelSci Labventory
                        </span>
                    </Link>

                    <!-- Desktop Nav -->
                    <nav class="hidden md:flex items-center gap-1">
                        <Link
                            :href="route('dashboard')"
                            class="nav-link"
                            :class="{ 'nav-link-active': $page.url.startsWith('/dashboard') }"
                        >
                            <img src="/icons/dashboard.png" alt="" class="w-[18px] h-[18px] object-contain" />
                            <span>Dashboard</span>
                        </Link>

                        <!-- Teacher / Admin: grouped Manage menu -->
                        <div v-if="canManageInventory" ref="manageRef" class="relative">
                            <button
                                type="button"
                                @click="toggleManage"
                                class="nav-link"
                                :class="{ 'nav-link-active': isManageActive }"
                                :aria-expanded="manageOpen"
                            >
                                <img src="/icons/inventory.png" alt="" class="w-[18px] h-[18px] object-contain" />
                                <span>Manage</span>
                                <ChevronDown class="w-3.5 h-3.5 transition-transform" :class="{ 'rotate-180': manageOpen }" />
                            </button>

                            <div
                                v-if="manageOpen"
                                class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-1.5 z-50"
                            >
                                <Link
                                    v-for="link in manageLinks"
                                    :key="link.name"
                                    :href="route(link.name)"
                                    class="flex items-center gap-2.5 px-3.5 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-[#2563EB] transition"
                                    :class="{ 'text-[#2563EB] font-semibold bg-blue-50/60': $page.url.startsWith(link.match) }"
                                >
                                    <img v-if="link.icon" :src="link.icon" alt="" class="w-5 h-5 object-contain" />
                                    <Users v-else class="w-5 h-5 text-[#FFC107]" />
                                    <span>{{ link.label }}</span>
                                </Link>
                            </div>
                        </div>

                        <!-- Student: direct actions -->
                        <template v-else>
                            <Link
                                :href="route('borrow.create')"
                                class="nav-link"
                                :class="{ 'nav-link-active': $page.url.startsWith('/borrow') }"
                            >
                                <img src="/icons/borrow.png" alt="" class="w-[18px] h-[18px] object-contain" />
                                <span>Borrow</span>
                            </Link>
                            <Link
                                :href="route('return.create')"
                                class="nav-link"
                                :class="{ 'nav-link-active': $page.url.startsWith('/return') }"
                            >
                                <img src="/icons/return.png" alt="" class="w-[18px] h-[18px] object-contain" />
                                <span>Return</span>
                            </Link>
                        </template>

                        <Link
                            :href="route('history')"
                            class="nav-link"
                            :class="{ 'nav-link-active': $page.url.startsWith('/history') }"
                        >
                            <History class="w-[18px] h-[18px] text-[#2563EB]" stroke-width="2" />
                            <span>History</span>
                        </Link>
                    </nav>

                    <!-- Right side -->
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <!-- Notification Bell -->
                        <div ref="dropdownRef" class="relative">
                            <button
                                @click="toggleDropdown"
                                class="relative p-2.5 rounded-lg hover:bg-blue-50 transition min-h-[44px] min-w-[44px] flex items-center justify-center"
                                title="Notifications"
                                :aria-expanded="dropdownOpen"
                            >
                                <img
                                    src="/icons/notification.png"
                                    alt="Notifications"
                                    class="w-6 h-6 object-contain"
                                    :class="{ 'animate-shake': shake }"
                                />
                                <span
                                    v-if="unreadCount > 0"
                                    class="absolute top-1 right-1 bg-red-500 text-white text-[10px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center px-1 ring-2 ring-white"
                                >
                                    {{ unreadCount > 99 ? '99+' : unreadCount }}
                                </span>
                            </button>

                            <div
                                v-if="dropdownOpen"
                                class="absolute right-0 mt-2 w-80 max-h-[420px] overflow-y-auto bg-white rounded-xl shadow-2xl border border-gray-100 z-50"
                            >
                                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100 sticky top-0 bg-white rounded-t-xl z-10">
                                    <span class="text-sm font-semibold text-gray-900">Notifications</span>
                                    <button
                                        v-if="unreadCount > 0"
                                        @click="markAllRead"
                                        class="text-xs text-[#2563EB] hover:underline font-medium"
                                    >
                                        Mark all read
                                    </button>
                                </div>

                                <div v-if="notifications.length === 0" class="py-10 text-center text-gray-400 text-sm">
                                    You're all caught up
                                </div>

                                <div v-for="notif in notifications" :key="notif.id" class="border-b border-gray-100 last:border-0">
                                    <Link
                                        :href="notif.link || '#'"
                                        @click="handleNotificationClick(notif)"
                                        class="block px-4 py-3 hover:bg-gray-50 transition"
                                        :class="{ 'bg-blue-50/70': !notif.is_read }"
                                    >
                                        <div class="flex items-start gap-3">
                                            <span
                                                class="mt-1.5 inline-block w-1.5 h-1.5 rounded-full shrink-0"
                                                :class="notif.is_read ? 'bg-gray-300' : 'bg-[#FFC107]'"
                                            ></span>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-800">{{ notif.title }}</p>
                                                <p class="text-sm text-gray-600 truncate">{{ notif.message }}</p>
                                                <p class="text-xs text-gray-400 mt-1">{{ formatDate(notif.created_at) }}</p>
                                            </div>
                                        </div>
                                    </Link>
                                </div>

                                <div v-if="notifications.length < total" class="border-t border-gray-100 px-4 py-2 text-center">
                                    <button
                                        @click="loadMore"
                                        :disabled="loading"
                                        class="text-sm text-[#2563EB] hover:underline font-medium disabled:opacity-50"
                                    >
                                        {{ loading ? 'Loading...' : 'Load more' }}
                                    </button>
                                </div>

                                <div class="border-t border-gray-100 px-4 py-2 text-center">
                                    <Link :href="route('notifications.index')" class="text-sm text-[#2563EB] hover:underline font-medium">
                                        View all notifications
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <!-- User menu (name + role + logout, consolidated) -->
                        <div ref="userMenuRef" class="relative hidden sm:block">
                            <!-- ========== MODIFIED: container w-8, image w-7 ========== -->
                            <button
                                type="button"
                                @click="toggleUserMenu"
                                class="flex items-center gap-2 pl-2 pr-2.5 py-1.5 rounded-lg hover:bg-blue-50 transition"
                                :aria-expanded="userMenuOpen"
                            >
                                <span class="w-8 h-8 rounded-full bg-white ring-1 ring-gray-200 flex items-center justify-center shrink-0 overflow-hidden">
                                    <img :src="roleIcon" :alt="roleLabel" class="w-7 h-7 object-contain" />
                                </span>
                                <span class="text-left leading-tight">
                                    <span class="block text-sm font-medium text-gray-800 max-w-[120px] truncate">{{ user?.name }}</span>
                                    <span class="block text-xs text-gray-500">{{ roleLabel }}</span>
                                </span>
                                <ChevronDown class="w-3.5 h-3.5 text-gray-400 transition-transform" :class="{ 'rotate-180': userMenuOpen }" />
                            </button>

                            <div
                                v-if="userMenuOpen"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-1.5 z-50"
                            >
                                <Link
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                    class="w-full flex items-center gap-2.5 px-3.5 py-2.5 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition"
                                >
                                    <LogOut class="w-4 h-4" />
                                    <span>Log out</span>
                                </Link>
                            </div>
                        </div>

                        <!-- Mobile menu toggle -->
                        <button
                            type="button"
                            @click="toggleMobileMenu"
                            class="md:hidden p-2.5 rounded-lg hover:bg-blue-50 transition min-h-[44px] min-w-[44px] flex items-center justify-center"
                            :aria-expanded="mobileMenuOpen"
                            aria-label="Toggle menu"
                        >
                            <X v-if="mobileMenuOpen" class="w-6 h-6 text-gray-700" />
                            <Menu v-else class="w-6 h-6 text-gray-700" />
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div v-if="mobileMenuOpen" class="md:hidden py-3 border-t border-gray-200/60">
                    <div class="flex flex-col gap-0.5">
                        <Link :href="route('dashboard')" class="mobile-link" :class="{ 'mobile-link-active': $page.url.startsWith('/dashboard') }">
                            <img src="/icons/dashboard.png" alt="" class="w-5 h-5 object-contain" /> Dashboard
                        </Link>

                        <template v-if="canManageInventory">
                            <p class="px-3 pt-3 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wide">Manage</p>
                            <Link
                                v-for="link in manageLinks"
                                :key="link.name"
                                :href="route(link.name)"
                                class="mobile-link"
                                :class="{ 'mobile-link-active': $page.url.startsWith(link.match) }"
                            >
                                <img v-if="link.icon" :src="link.icon" alt="" class="w-5 h-5 object-contain" />
                                <Users v-else class="w-5 h-5 text-[#FFC107]" />
                                {{ link.label }}
                            </Link>
                        </template>
                        <template v-else>
                            <Link :href="route('borrow.create')" class="mobile-link" :class="{ 'mobile-link-active': $page.url.startsWith('/borrow') }">
                                <img src="/icons/borrow.png" alt="" class="w-5 h-5 object-contain" /> Borrow
                            </Link>
                            <Link :href="route('return.create')" class="mobile-link" :class="{ 'mobile-link-active': $page.url.startsWith('/return') }">
                                <img src="/icons/return.png" alt="" class="w-5 h-5 object-contain" /> Return
                            </Link>
                        </template>

                        <Link :href="route('history')" class="mobile-link" :class="{ 'mobile-link-active': $page.url.startsWith('/history') }">
                            <History class="w-5 h-5 text-[#2563EB]" /> History
                        </Link>
                    </div>

                    <!-- ========== MODIFIED: container w-8, image w-7 ========== -->
                    <div class="pt-3 mt-3 border-t border-gray-200/60 flex items-center justify-between px-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-full bg-white ring-1 ring-gray-200 flex items-center justify-center overflow-hidden">
                                <img :src="roleIcon" :alt="roleLabel" class="w-7 h-7 object-contain" />
                            </span>
                            <span class="leading-tight">
                                <span class="block text-sm font-medium text-gray-800">{{ user?.name }}</span>
                                <span class="block text-xs text-gray-500">{{ roleLabel }}</span>
                            </span>
                        </div>
                        <Link :href="route('logout')" method="post" as="button" class="flex items-center gap-1.5 text-sm text-red-600 font-medium px-3 py-2">
                            <LogOut class="w-4 h-4" /> Log out
                        </Link>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="py-6">
            <div class="container mx-auto px-4">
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

<style scoped>
.nav-link {
    @apply relative flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-[#2563EB] hover:bg-blue-50/70 transition;
}
.nav-link-active {
    @apply text-[#2563EB] bg-blue-50;
}
.nav-link-active::after {
    content: '';
    position: absolute;
    left: 10px;
    right: 10px;
    bottom: -1px;
    height: 2px;
    border-radius: 2px;
    background: #2563eb;
}
.mobile-link {
    @apply flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-700 hover:bg-blue-50;
}
.mobile-link-active {
    @apply text-[#2563EB] bg-blue-50 font-semibold;
}

.animate-shake {
    animation: shake 0.5s ease-in-out;
}
@keyframes shake {
    0%, 100% { transform: rotate(0deg); }
    10%, 30%, 50%, 70%, 90% { transform: rotate(-10deg); }
    20%, 40%, 60%, 80% { transform: rotate(10deg); }
}

@media (prefers-reduced-motion: reduce) {
    .animate-shake { animation: none; }
}
</style>