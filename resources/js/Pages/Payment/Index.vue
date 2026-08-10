<script setup>
import { Head } from '@inertiajs/vue3';
import { Lock, Mail, Phone, MapPin, Smartphone, Send } from 'lucide-vue-next';

// ─── Your Contact Details ──────────────────────────────────────────
const contact = {
    name: 'Albert Flores',
    email: 'haeows@gmail.com',
    phone: '09941825862',
    address: 'Kalibo, Aklan, Philippines',
};

const paymentMethods = [
    { icon: Smartphone, label: 'GCash', details: '0994 182 5862' },
];

const features = [
    'Full Inventory Management',
    'Borrow & Return Tracking',
    'Real-time Notifications',
    'Transaction History',
    'QR Code Scanning',
    'Email Alerts',
];
</script>

<template>
    <Head title="Payment Required" />

    <div class="relative min-h-screen flex items-center justify-center p-4 overflow-hidden">
        <!-- Background -->
        <div
            class="fixed inset-0 -z-10 bg-cover bg-center bg-no-repeat"
            style="background-image: url('/loginlogo.avif');"
            aria-hidden="true"
        ></div>
        <div class="fixed inset-0 -z-10 bg-[#0B1E33]/70 backdrop-blur-sm" aria-hidden="true"></div>

        <!-- Floating particles -->
        <div class="fixed inset-0 -z-5 pointer-events-none overflow-hidden opacity-20">
            <div class="floating-molecule m1"></div>
            <div class="floating-molecule m2"></div>
            <div class="floating-molecule m3"></div>
        </div>

        <!-- ─── Main Card ────────────────────────────────────────────────── -->
        <div class="w-full max-w-2xl bg-white/10 backdrop-blur-xl rounded-3xl border border-white/20 shadow-2xl p-8 sm:p-10 animate-fadeInUp">

            <!-- Header -->
            <div class="flex items-center gap-4 mb-6">
                <div class="w-14 h-14 rounded-full bg-yellow-500/20 border border-yellow-500/40 flex items-center justify-center flex-shrink-0">
                    <Lock class="w-7 h-7 text-yellow-500" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Access Restricted</h1>
                    <p class="text-white/60 text-sm">Please complete payment to unlock the system</p>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-white/10 my-6"></div>

            <!-- ─── Big "Pay the Developer" Message ────────────────────────── -->
            <div class="text-center py-6">
                <h2 class="text-4xl sm:text-5xl font-bold text-yellow-500 tracking-tight drop-shadow-lg">
                    Pay the Developer
                </h2>
                <p class="text-white/70 text-lg mt-2">One-time payment to access the system</p>
            </div>

            <!-- ─── Features (What you get) ─────────────────────────────────── -->
            <div class="bg-white/5 rounded-xl p-6 mb-6 border border-white/10">
                <h3 class="text-white/70 text-sm font-semibold uppercase tracking-wide mb-4 flex items-center gap-2">
                    <Send class="w-4 h-4" />
                    What You Get
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    <div
                        v-for="feature in features"
                        :key="feature"
                        class="text-white/80 text-xs flex items-center gap-1.5"
                    >
                        <span class="text-yellow-500">✦</span>
                        {{ feature }}
                    </div>
                </div>
            </div>

            <!-- ─── Payment Methods ──────────────────────────────────────────── -->
            <div class="bg-white/5 rounded-xl p-6 mb-6 border border-white/10">
                <h3 class="text-white/70 text-sm font-semibold uppercase tracking-wide mb-4 flex items-center gap-2">
                    💳 Payment Method
                </h3>
                <div class="space-y-3">
                    <div
                        v-for="method in paymentMethods"
                        :key="method.label"
                        class="flex items-center gap-4 p-3 rounded-lg bg-white/5 border border-white/10 hover:bg-white/10 transition"
                    >
                        <component :is="method.icon" class="w-5 h-5 text-yellow-500 flex-shrink-0" />
                        <div>
                            <p class="text-white font-medium text-sm">{{ method.label }}</p>
                            <p class="text-white/50 text-sm font-mono">{{ method.details }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ─── Contact Developer ────────────────────────────────────────── -->
            <div class="bg-white/5 rounded-xl p-6 mb-6 border border-white/10">
                <h3 class="text-white/70 text-sm font-semibold uppercase tracking-wide mb-4 flex items-center gap-2">
                    📬 Contact Developer
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 text-white/80 text-sm">
                        <span class="text-yellow-500 font-semibold w-8">Name:</span>
                        <span>{{ contact.name }}</span>
                    </div>
                    <div class="flex items-center gap-3 text-white/80 text-sm">
                        <Mail class="w-4 h-4 text-yellow-500 flex-shrink-0" />
                        <a :href="`mailto:${contact.email}`" class="hover:text-yellow-500 transition">
                            {{ contact.email }}
                        </a>
                    </div>
                    <div class="flex items-center gap-3 text-white/80 text-sm">
                        <Phone class="w-4 h-4 text-yellow-500 flex-shrink-0" />
                        <a :href="`tel:${contact.phone}`" class="hover:text-yellow-500 transition">
                            {{ contact.phone }}
                        </a>
                    </div>
                    <div class="flex items-center gap-3 text-white/80 text-sm">
                        <MapPin class="w-4 h-4 text-yellow-500 flex-shrink-0" />
                        <span>{{ contact.address }}</span>
                    </div>
                </div>
            </div>

            <!-- ─── Footer Actions ────────────────────────────────────────────── -->
            <div class="flex flex-col sm:flex-row gap-3">
                <button
                    disabled
                    class="flex-1 py-3 px-6 rounded-lg bg-yellow-500/40 cursor-not-allowed text-white/50 font-medium"
                >
                    ⏳ Awaiting Payment
                </button>
                <a
                    :href="`mailto:${contact.email}?subject=Payment%20Confirmation%20-%20Lab%20Inventory`"
                    class="inline-flex items-center justify-center gap-2 py-3 px-6 rounded-lg border border-white/20 hover:bg-white/10 text-white font-medium transition"
                >
                    <Mail class="w-4 h-4" />
                    Notify Developer
                </a>
            </div>

            <!-- Footer -->
            <div class="text-center mt-6 text-white/30 text-xs">
                FelSci Labventory System v1.0 • Secure • One-time Payment
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-fadeInUp {
    animation: fadeInUp 0.6s ease-out forwards;
}

.floating-molecule {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.04);
    backdrop-filter: blur(2px);
    border: 1px solid rgba(255, 255, 255, 0.05);
    animation: float 10s ease-in-out infinite;
    pointer-events: none;
}
.m1 { width: 140px; height: 140px; top: 5%; left: 5%; }
.m2 { width: 90px; height: 90px; bottom: 10%; right: 8%; animation-delay: 3s; }
.m3 { width: 60px; height: 60px; top: 40%; left: 80%; animation-delay: 6s; }

@keyframes float {
    0%, 100% { transform: translate(0, 0) scale(1) rotate(0deg); }
    33% { transform: translate(20px, -30px) scale(1.05) rotate(5deg); }
    66% { transform: translate(-10px, -20px) scale(0.95) rotate(-3deg); }
}

@media (max-width: 640px) {
    .floating-molecule { display: none; }
}

@media (prefers-reduced-motion: reduce) {
    .animate-fadeInUp,
    .floating-molecule {
        animation: none !important;
    }
}
</style>