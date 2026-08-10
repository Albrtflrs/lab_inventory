<script setup>
import { Head } from '@inertiajs/vue3';
import { Construction, Clock, Mail, Phone } from 'lucide-vue-next';
</script>

<template>
    <Head title="Under Construction" />

    <div class="relative min-h-screen flex items-center justify-center p-4 overflow-hidden">
        <!-- Background -->
        <div
            class="fixed inset-0 -z-10 bg-cover bg-center bg-no-repeat"
            style="background-image: url('/loginlogo.avif');"
            aria-hidden="true"
        ></div>
        <div class="fixed inset-0 -z-10 bg-[#0B1E33]/70 backdrop-blur-sm" aria-hidden="true"></div>

        <div class="w-full max-w-md bg-white/10 backdrop-blur-xl rounded-3xl border border-white/20 shadow-2xl p-8 sm:p-10 text-center">
            <!-- Icon -->
            <div class="flex justify-center mb-6">
                <div class="w-20 h-20 rounded-full bg-yellow-500/20 border border-yellow-500/40 flex items-center justify-center">
                    <Construction class="w-10 h-10 text-yellow-500" />
                </div>
            </div>

            <h1 class="text-3xl font-bold text-white mb-2">Under Construction</h1>
            <p class="text-white/70 text-sm mb-6">
                This site is currently being built. Please check back soon!
            </p>

            <!-- Contact -->
            <div class="bg-white/5 rounded-xl p-4 mb-6 border border-white/10 text-left space-y-2">
                <p class="text-white/60 text-xs font-semibold uppercase tracking-wide">Contact Developer</p>
                <div class="flex items-center gap-3 text-white/80 text-sm">
                    <Mail class="w-4 h-4 text-yellow-500" />
                    <a href="mailto:dev@felsci.com" class="hover:text-yellow-500 transition">haeows@gmail.com</a>
                </div>
                <div class="flex items-center gap-3 text-white/80 text-sm">
                    <Phone class="w-4 h-4 text-yellow-500" />
                    <a href="tel:+639123456789" class="hover:text-yellow-500 transition">+63 994 182 5862</a>
                </div>
            </div>

            <div class="flex items-center justify-center gap-2 text-white/30 text-xs">
                <Clock class="w-3 h-3" />
                <span>Expected launch: Coming Soon</span>
            </div>
        </div>
    </div>
</template>