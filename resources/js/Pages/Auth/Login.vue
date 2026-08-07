<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    Mail,
    Lock,
    Eye,
    EyeOff,
    ArrowRight,
    Check,
    Beaker,
    GraduationCap,
    Bell,
    Sparkles,
    X,
} from 'lucide-vue-next';

// ─── Props ──────────────────────────────────────────────────────────
defineProps({
    canResetPassword: {
        type: Boolean,
        default: true,
    },
    status: {
        type: String,
        default: null,
    },
});

// ─── State ──────────────────────────────────────────────────────────
const showPassword = ref(false);
const isSubmitting = ref(false);
const showForgotModal = ref(false);

// ─── Login Form ────────────────────────────────────────────────────
const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
});

// ─── Methods ──────────────────────────────────────────────────────
const handleLogin = () => {
    isSubmitting.value = true;
    loginForm.post(route('login'), {
        onFinish: () => {
            isSubmitting.value = false;
            loginForm.reset('password');
        },
        onError: () => {
            isSubmitting.value = false;
        },
    });
};

const togglePassword = () => {
    showPassword.value = !showPassword.value;
};

const toggleForgotModal = () => {
    showForgotModal.value = !showForgotModal.value;
};
</script>

<template>
    <Head title="Login" />

    <!-- Full‑screen background container -->
    <div class="min-h-screen w-full flex flex-col lg:flex-row lg:h-screen font-body relative overflow-x-hidden">
        <!-- Background image (full) -->
        <div class="absolute inset-0 -z-10">
            <img
                src="/loginlogo.avif"
                alt="Lab equipment background"
                class="w-full h-full object-cover"
            />
            <!-- Unified dark overlay -->
            <div class="absolute inset-0 bg-[#0B1E33]/60"></div>
        </div>

        <!-- ─── Full‑width Blue Gradient Fade ─── -->
        <div class="absolute bottom-0 left-0 right-0 h-1/3 pointer-events-none bg-gradient-to-t from-[#2563EB]/30 via-[#2563EB]/10 to-transparent z-0"></div>

        <!-- ─── Brand & Tagline ──────────────────────────────────────────
             Mobile/Tablet: compact header strip, just enough for logo +
             one-line tagline, so it never fights the form card for space.
             Desktop (lg+): original full-height showcase column.
        ─────────────────────────────────────────────────────────────── -->
        <div class="relative w-full lg:w-1/2 flex flex-col justify-center px-4 sm:px-6 md:px-10 lg:px-12 pt-6 pb-3 sm:pt-8 sm:pb-4 lg:py-16 text-white order-1 lg:h-full z-10 shrink-0">
            <div class="max-w-lg mx-auto lg:mx-0 text-center lg:text-left">
                <!-- Brand with school logo -->
                <div class="flex items-center justify-center lg:justify-start gap-2.5 sm:gap-3 mb-1.5 sm:mb-3 lg:mb-5">
                    <img src="/school.png" alt="School" class="h-7 sm:h-8 lg:h-12 w-auto object-contain drop-shadow-lg" />
                    <div class="flex items-center gap-2">
                        <img src="/Logostr.png" alt="FelSci Labventory" class="h-6 sm:h-7 lg:h-10 w-auto object-contain" />
                        <span class="font-display text-sm sm:text-base lg:text-2xl font-semibold tracking-tight">FelSci Labventory</span>
                    </div>
                </div>

                <!-- Tagline: one short line on mobile/tablet, full headline on desktop -->
                <h1 class="font-display text-lg sm:text-xl lg:text-4xl font-bold leading-snug lg:leading-tight tracking-tight">
                    Run your lab <span class="text-[#FFC107]">without guesswork.</span>
                </h1>

                <!-- Description – desktop only -->
                <p class="text-white/80 text-base lg:text-lg mt-3 max-w-sm hidden lg:block">
                    One console for equipment, borrow logs, and reporting — built for teachers and lab staff who need answers fast.
                </p>

                <!-- Feature strip – desktop only -->
                <div class="hidden lg:flex flex-wrap items-center gap-x-4 gap-y-1 mt-5 pt-4 border-t border-white/20 max-w-md">
                    <div v-for="feature in [
                        { icon: Beaker, code: 'EQP', label: 'Equipment management' },
                        { icon: ArrowRight, code: 'B/R', label: 'Borrow & return tracking' },
                        { icon: Bell, code: 'NOTIF', label: 'Real-time notifications' },
                        { icon: GraduationCap, code: 'RPT', label: 'Real-time reports' },
                    ]" :key="feature.code" class="flex items-center gap-1.5">
                        <component :is="feature.icon" class="w-3.5 h-3.5 text-[#FFC107]" />
                        <span class="font-mono text-[10px] text-white/60 uppercase tracking-wider">{{ feature.code }}</span>
                    </div>
                </div>

                <!-- Version badge – desktop only -->
                <div class="hidden lg:flex items-center gap-2 mt-4 text-white/40 font-mono text-[9px] tracking-[0.2em] uppercase">
                    <Check class="w-3 h-3 text-[#FFC107]" />
                    <span>v1.0 — Secure — Real-time</span>
                </div>
            </div>
        </div>

        <!-- ─── Right Column: Glassmorphism Form ────────────────────────── -->
        <div class="relative w-full lg:w-1/2 flex flex-1 items-center justify-center px-4 sm:px-6 md:px-8 lg:px-8 pb-8 sm:pb-10 lg:py-16 order-2 lg:h-full z-10">
            <!-- Glass card -->
            <div class="w-full max-w-[360px] sm:max-w-sm md:max-w-md lg:max-w-sm mx-auto p-6 sm:p-7 md:p-8 lg:p-6 rounded-[28px] sm:rounded-3xl lg:rounded-2xl bg-white/20 backdrop-blur-2xl border border-white/25 shadow-[0_20px_60px_-15px_rgba(0,0,0,0.6)] lg:shadow-2xl lg:shadow-black/30 flex flex-col justify-center">

                <!-- Form title -->
                <div class="text-center mb-4 sm:mb-5 lg:mb-4">
                    <h2 class="font-display text-xl sm:text-2xl lg:text-xl font-semibold text-white tracking-tight">Welcome back</h2>
                    <p class="text-white/60 text-sm sm:text-sm lg:text-xs mt-1">Sign in to reach the inventory floor</p>
                </div>

                <!-- Status Message -->
                <div
                    v-if="status"
                    class="mb-3 sm:mb-4 p-3 bg-white/10 border border-white/20 rounded-xl text-xs sm:text-sm text-white flex items-center gap-2"
                >
                    <Sparkles class="w-4 h-4 text-[#FFC107] flex-shrink-0" />
                    {{ status }}
                </div>

                <!-- Login Form -->
                <form
                    @submit.prevent="handleLogin"
                    class="space-y-4 sm:space-y-4 lg:space-y-3.5 flex-1 flex flex-col justify-center"
                >
                    <!-- Email -->
                    <div>
                        <label for="login-email" class="block font-mono text-[10px] lg:text-[9.5px] tracking-[0.16em] uppercase text-white/50 mb-1.5 lg:mb-1">
                            Email address
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <Mail class="h-4 sm:h-4.5 w-4 sm:w-4.5 text-white/40" />
                            </div>
                            <input
                                id="login-email"
                                type="email"
                                v-model="loginForm.email"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="teacher@school.com"
                                class="w-full pl-10 sm:pl-11 pr-3.5 py-3 sm:py-3 lg:py-2.5 rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder:text-white/40 text-base lg:text-sm focus:outline-none focus:ring-2 focus:ring-[#2563EB]/40 focus:border-[#2563EB] transition-all"
                                :class="{ '!border-red-400 focus:ring-red-400/40': loginForm.errors.email }"
                            />
                        </div>
                        <p v-if="loginForm.errors.email" class="mt-1 text-xs text-red-300">{{ loginForm.errors.email }}</p>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="login-password" class="block font-mono text-[10px] lg:text-[9.5px] tracking-[0.16em] uppercase text-white/50 mb-1.5 lg:mb-1">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <Lock class="h-4 sm:h-4.5 w-4 sm:w-4.5 text-white/40" />
                            </div>
                            <input
                                id="login-password"
                                :type="showPassword ? 'text' : 'password'"
                                v-model="loginForm.password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="w-full pl-10 sm:pl-11 pr-11 py-3 sm:py-3 lg:py-2.5 rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder:text-white/40 text-base lg:text-sm focus:outline-none focus:ring-2 focus:ring-[#2563EB]/40 focus:border-[#2563EB] transition-all"
                                :class="{ '!border-red-400 focus:ring-red-400/40': loginForm.errors.password }"
                            />
                            <button
                                type="button"
                                @click="togglePassword"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-white/40 hover:text-white/70 transition"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            >
                                <Eye v-if="!showPassword" class="h-4 sm:h-4.5 w-4 sm:w-4.5" />
                                <EyeOff v-else class="h-4 sm:h-4.5 w-4 sm:w-4.5" />
                            </button>
                        </div>
                        <p v-if="loginForm.errors.password" class="mt-1 text-xs text-red-300">{{ loginForm.errors.password }}</p>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer text-white/70 text-xs sm:text-sm">
                            <input
                                type="checkbox"
                                v-model="loginForm.remember"
                                class="w-4 h-4 rounded border-white/30 text-[#2563EB] focus:ring-[#2563EB]/50 focus:ring-offset-0 transition"
                            />
                            Remember me
                        </label>
                        <button
                            type="button"
                            @click="toggleForgotModal"
                            class="text-xs sm:text-sm text-[#FFC107] hover:text-[#FFD966] transition"
                        >
                            Forgot password?
                        </button>
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        :disabled="loginForm.processing || isSubmitting"
                        class="w-full py-3.5 sm:py-3.5 lg:py-2.5 px-4 rounded-xl bg-[#2563EB] hover:bg-[#1E40AF] active:bg-[#1E40AF] text-white font-medium text-sm sm:text-base lg:text-sm shadow-lg shadow-[#2563EB]/40 hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2 group disabled:opacity-70"
                    >
                        <span v-if="loginForm.processing || isSubmitting" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                        <span v-else>Sign in</span>
                        <ArrowRight v-if="!loginForm.processing && !isSubmitting" class="w-4 h-4 text-[#FFC107] group-hover:translate-x-1 transition-transform" />
                    </button>
                </form>

                <!-- Footer -->
                <div class="text-center mt-4 lg:mt-4 pt-3 border-t border-white/10">
                    <p class="font-mono text-[8px] tracking-[0.18em] uppercase text-white/30">FelSci — Lab Inventory System v1.0</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ─── Glassmorphism Modal ────────────────────────────────────────── -->
    <div
        v-if="showForgotModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm transition-opacity"
        @click.self="toggleForgotModal"
    >
        <div class="w-full max-w-md bg-white/15 backdrop-blur-xl rounded-2xl border border-white/20 shadow-2xl shadow-black/30 p-6 sm:p-8 text-center transform transition-all duration-300 scale-100">

            <!-- Close button -->
            <div class="flex justify-end -mt-2 -mr-2">
                <button
                    @click="toggleForgotModal"
                    class="p-2 rounded-full hover:bg-white/10 transition-colors"
                    aria-label="Close modal"
                >
                    <X class="w-5 h-5 text-white/60 hover:text-white/90 transition" />
                </button>
            </div>

            <!-- Icon – replaced Key with Logostr.png -->
            <div class="flex justify-center mb-3">
                <div class="w-16 h-16 rounded-full bg-white/60 backdrop-blur-sm border border-white/20 flex items-center justify-center shadow-inner">
                    <img src="/main.png" alt="FelSci Labventory" class="w-10 h-10 object-contain" />
                </div>
            </div>

            <h3 class="text-2xl font-bold text-white mb-2 drop-shadow">Forgot Password?</h3>
            <p class="text-sm text-white/70 mb-5 max-w-xs mx-auto">
                Don't worry – your administrator can reset your password.
            </p>

            <!-- Admin contact -->
            <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl p-4 mb-6 text-left shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5">
                        <Mail class="w-4 h-4 text-[#FFC107]" />
                    </div>
                    <div>
                        <p class="text-xs font-medium text-white/50 uppercase tracking-wider mb-1">Admin Contact</p>
                        <p class="text-sm text-white font-medium">
                            <a href="mailto:admin@school.com" class="text-[#FFC107] hover:text-[#FFD966] transition">
                                admin@school.com
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Back button -->
            <button
                @click="toggleForgotModal"
                class="inline-flex items-center justify-center gap-2 bg-[#2563EB] hover:bg-[#1E40AF] text-white font-medium px-6 py-2.5 rounded-lg transition w-full shadow-md hover:shadow-lg"
            >
                <ArrowRight class="w-4 h-4 rotate-180" />
                Back to Login
            </button>

            <div class="mt-4 text-xs text-white/30">
                FelSci — Lab Inventory System v1.0
            </div>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap');

.font-display {
    font-family: 'Space Grotesk', 'Inter', ui-sans-serif, system-ui, sans-serif;
}
.font-body {
    font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
}
.font-mono {
    font-family: 'IBM Plex Mono', ui-monospace, 'SFMono-Regular', monospace;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px) scale(0.98);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
div[v-if="showForgotModal"] > div {
    animation: fadeInUp 0.3s ease-out forwards;
}

@media (prefers-reduced-motion: reduce) {
    div[v-if="showForgotModal"] > div {
        animation: none !important;
    }
}
</style>