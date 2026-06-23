<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="min-h-screen bg-[#F8FAFC] font-sans selection:bg-[#0085CC] selection:text-white">
        <!-- Header (same as landing page) -->
        <header class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-xl border-b border-slate-100">
            <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
                <a href="/" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 bg-gradient-to-tr from-[#0085CC] to-[#F4B942] rounded-xl shadow-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 44 46" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="22" cy="23" r="21" stroke="currentColor" stroke-width="3" fill="none"/>
                            <circle cx="22" cy="23" r="3.5" fill="currentColor"/>
                            <line x1="22" y1="2" x2="22" y2="9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            <line x1="22" y1="37" x2="22" y2="44" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            <line x1="1" y1="23" x2="8" y2="23" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            <line x1="36" y1="23" x2="43" y2="23" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-black tracking-tighter text-[#0F172A]">TAWADA.</span>
                </a>
                <nav class="hidden md:flex items-center gap-8">
                    <a href="/#destinations" class="text-sm font-semibold text-slate-500 hover:text-[#0085CC] transition-colors">Destinations</a>
                    <a href="/#how-it-works" class="text-sm font-semibold text-slate-500 hover:text-[#0085CC] transition-colors">How It Works</a>
                    <a href="/#pricing" class="text-sm font-semibold text-slate-500 hover:text-[#0085CC] transition-colors">Pricing</a>
                </nav>
                <div class="flex items-center gap-3">
                    <Link href="/login" class="text-sm font-bold text-black hover:text-[#0085CC] transition-colors px-3 py-2">Log In</Link>
                    <Link href="/register" class="px-5 py-2.5 bg-[#0F172A] text-white text-sm font-bold rounded-xl hover:bg-[#0085CC] hover:-translate-y-0.5 hover:shadow-lg transition-all duration-300">Start Your Journey →</Link>
                </div>
            </div>
        </header>

        <div class="flex min-h-screen relative pt-20">
            <!-- Animated Background Elements -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
                <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-[#0085CC]/10 rounded-full blur-[100px]"></div>
                <div class="absolute bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-[#F4B942]/10 rounded-full blur-[120px]"></div>
            </div>

            <div class="relative z-10 w-full flex items-center justify-center p-6 md:p-10">
                <div class="w-full max-w-md bg-white/90 backdrop-blur-xl border border-white/40 shadow-2xl shadow-[#0085CC]/10 rounded-3xl p-8 sm:p-12">
                    <div class="flex flex-col gap-8">
                        <div class="flex flex-col items-center gap-6">
                            <Link :href="home()" class="flex flex-col items-center gap-3 font-medium group transition-transform hover:scale-105 duration-300">
                                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#0085CC] to-[#F4B942] shadow-xl group-hover:shadow-[#0085CC]/40 transition-all">
                                    <svg class="w-7 h-7 text-white" viewBox="0 0 44 46" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="22" cy="23" r="21" stroke="currentColor" stroke-width="3" fill="none"/>
                                        <circle cx="22" cy="23" r="3.5" fill="currentColor"/>
                                        <line x1="22" y1="2" x2="22" y2="9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                                        <line x1="22" y1="37" x2="22" y2="44" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                                        <line x1="1" y1="23" x2="8" y2="23" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                                        <line x1="36" y1="23" x2="43" y2="23" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <span class="sr-only">Home</span>
                            </Link>

                            <div class="space-y-3 text-center">
                                <h1 class="text-3xl font-black text-[#0F172A] tracking-tight">{{ title }}</h1>
                                <p class="text-center text-base text-slate-500 max-w-[260px] mx-auto leading-relaxed">
                                    {{ description }}
                                </p>
                            </div>
                        </div>

                        <div class="auth-form-wrapper">
                            <slot />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
