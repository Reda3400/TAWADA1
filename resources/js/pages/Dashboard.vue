<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import { ref, onMounted } from 'vue';
import gsap from 'gsap';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
        ],
    },
});

const container = ref<HTMLElement | null>(null);
onMounted(() => {
    gsap.from('.dash-item', { y: 30, opacity: 0, duration: 0.5, stagger: 0.1, ease: 'power3.out' });
});
</script>

<template>
    <Head title="Dashboard" />

    <div ref="container" class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4 md:p-8">
        <!-- Welcome Header -->
        <div class="dash-item">
            <h1 class="text-3xl font-black text-foreground tracking-tight">Your Travel Dashboard</h1>
            <p class="text-muted-foreground mt-2">Manage your trips, view your travel pass, and explore new destinations.</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-4">
            <div class="dash-item p-6 rounded-xl bg-gradient-to-br from-[#0085CC]/10 to-transparent border border-[#0085CC]/20">
                <div class="text-3xl mb-3">🗺️</div>
                <div class="text-2xl font-black text-foreground">0</div>
                <div class="text-sm text-muted-foreground font-medium mt-1">Active Trips</div>
            </div>
            <div class="dash-item p-6 rounded-xl bg-gradient-to-br from-[#F4B942]/10 to-transparent border border-[#F4B942]/20">
                <div class="text-3xl mb-3">📱</div>
                <div class="text-2xl font-black text-foreground">0</div>
                <div class="text-sm text-muted-foreground font-medium mt-1">QR Travel Passes</div>
            </div>
            <div class="dash-item p-6 rounded-xl bg-gradient-to-br from-green-500/10 to-transparent border border-green-500/20">
                <div class="text-3xl mb-3">⭐</div>
                <div class="text-2xl font-black text-foreground">0</div>
                <div class="text-sm text-muted-foreground font-medium mt-1">Reviews Given</div>
            </div>
            <div class="dash-item p-6 rounded-xl bg-gradient-to-br from-purple-500/10 to-transparent border border-purple-500/20">
                <div class="text-3xl mb-3">💎</div>
                <div class="text-2xl font-black text-foreground">Free</div>
                <div class="text-sm text-muted-foreground font-medium mt-1">Current Plan</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="dash-item grid md:grid-cols-2 gap-4">
            <Link href="/" class="p-8 rounded-xl border border-sidebar-border/70 hover:border-[#0085CC]/30 hover:shadow-lg transition-all duration-300 flex items-center gap-6 group">
                <div class="w-16 h-16 rounded-2xl bg-[#0085CC]/10 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform">
                    🚀
                </div>
                <div>
                    <h3 class="text-xl font-bold text-foreground mb-1">Plan a New Trip</h3>
                    <p class="text-sm text-muted-foreground">Let our AI create a personalized Morocco itinerary</p>
                </div>
                <svg class="w-6 h-6 text-muted-foreground ml-auto group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </Link>
            <div class="p-8 rounded-xl border border-sidebar-border/70 hover:border-[#F4B942]/30 hover:shadow-lg transition-all duration-300 flex items-center gap-6 group cursor-pointer">
                <div class="w-16 h-16 rounded-2xl bg-[#F4B942]/10 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform">
                    📱
                </div>
                <div>
                    <h3 class="text-xl font-bold text-foreground mb-1">Your QR Travel Pass</h3>
                    <p class="text-sm text-muted-foreground">Access your digital pass for hotels and transport</p>
                </div>
                <svg class="w-6 h-6 text-muted-foreground ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="dash-item relative flex-1 rounded-xl border border-sidebar-border/70 p-8 md:min-h-min">
            <div class="text-center py-12">
                <div class="text-6xl mb-6">🇲🇦</div>
                <h2 class="text-2xl font-black text-foreground mb-3">Welcome to TAWADA</h2>
                <p class="text-muted-foreground max-w-md mx-auto leading-relaxed">Your AI-powered Morocco travel OS. Plan your first trip to discover personalized itineraries, book hotels and activities, and get your digital QR Travel Pass.</p>
                <Link href="/" class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-[#0085CC] text-white rounded-xl font-bold hover:bg-[#0070AC] transition-all shadow-lg shadow-[#0085CC]/30">
                    Start Planning →
                </Link>
            </div>
        </div>
    </div>
</template>
