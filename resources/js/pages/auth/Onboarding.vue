<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import gsap from 'gsap';

const page = usePage();
const user = page.props.auth?.user as any;
const userName = user?.name || 'Traveler';

const steps = [
  { icon: '🗺️', title: 'Create Your First Trip', desc: 'Tell our AI where you want to go and what you love. Get a personalized itinerary in seconds.', action: '/', actionLabel: 'Plan a Trip' },
  { icon: '📱', title: 'Get Your QR Travel Pass', desc: 'After booking, receive a unified QR pass for hotels, transport, and activities — no paper needed.', action: '/', actionLabel: 'See How It Works' },
  { icon: '⭐', title: 'Explore Destinations', desc: 'Discover 50+ Moroccan cities from the Atlantic to the Sahara. Each with curated hotels, restaurants, and tours.', action: '/#destinations', actionLabel: 'Explore Now' },
  { icon: '💎', title: 'Go Pro for Premium Features', desc: 'Unlimited itineraries, priority booking, offline maps, and 24/7 support starting at just 199 MAD/mo.', action: '/#pricing', actionLabel: 'View Pricing' },
];

const container = ref<HTMLElement | null>(null);
onMounted(() => {
  gsap.from('.onboard-item', { y: 40, opacity: 0, duration: 0.6, stagger: 0.12, ease: 'power3.out', delay: 0.3 });
});
</script>

<template>
  <Head title="Welcome to TAWADA" />
  <div class="min-h-screen bg-[#F8FAFC] font-sans selection:bg-[#0085CC] selection:text-white">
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
        <div class="flex items-center gap-3">
          <Link href="/" class="px-5 py-2.5 bg-[#0F172A] text-white text-sm font-bold rounded-xl hover:bg-[#0085CC] transition-all">Dashboard</Link>
        </div>
      </div>
    </header>

    <main class="pt-20">
      <section class="relative min-h-[85vh] flex items-center justify-center px-6 overflow-hidden">
        <div class="absolute inset-0 pointer-events-none">
          <div class="absolute top-0 left-[5%] w-[500px] h-[500px] bg-[#0085CC]/10 rounded-full blur-[120px]"></div>
          <div class="absolute bottom-0 right-[5%] w-[600px] h-[600px] bg-[#F4B942]/10 rounded-full blur-[140px]"></div>
        </div>
        <div ref="container" class="relative z-10 max-w-5xl mx-auto text-center">
          <div class="onboard-item inline-block px-4 py-1.5 rounded-full bg-green-50 border border-green-200 text-green-700 text-sm font-bold mb-8">
            ✅ Account created successfully!
          </div>
          <h1 class="onboard-item text-5xl md:text-7xl font-black tracking-tight leading-[1.05] mb-6">
            Welcome, <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#0085CC] to-[#F4B942]">{{ userName }}</span>!
          </h1>
          <p class="onboard-item text-xl md:text-2xl text-slate-500 max-w-2xl mx-auto mb-12 leading-relaxed">
            Your AI-powered Morocco travel OS is ready. Plan, book, and explore — all from one dashboard.
          </p>

          <div class="onboard-item grid md:grid-cols-2 lg:grid-cols-4 gap-5 max-w-5xl mx-auto mb-16">
            <div v-for="(step, i) in steps" :key="i" class="bg-white rounded-2xl border border-slate-100 p-6 text-left hover:shadow-xl hover:border-[#0085CC]/20 transition-all duration-500 group">
              <div class="text-4xl mb-4 group-hover:scale-110 transition-transform duration-300">{{ step.icon }}</div>
              <h3 class="text-lg font-bold text-[#0F172A] mb-2">{{ step.title }}</h3>
              <p class="text-sm text-slate-500 mb-4 leading-relaxed">{{ step.desc }}</p>
              <Link :href="step.action" class="text-sm font-bold text-[#0085CC] hover:text-[#0F172A] transition-colors inline-flex items-center gap-1">
                {{ step.actionLabel }} →
              </Link>
            </div>
          </div>

          <div class="onboard-item flex flex-col sm:flex-row items-center justify-center gap-4">
            <Link href="/" class="group px-10 py-5 bg-[#0085CC] text-white rounded-2xl font-bold text-xl shadow-[0_10px_40px_-10px_rgba(0,133,204,0.5)] hover:shadow-[0_20px_50px_-10px_rgba(0,133,204,0.6)] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3">
              Plan My First Trip
              <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </Link>
            <Link href="/#destinations" class="px-8 py-5 bg-white text-[#0F172A] border border-slate-200 rounded-2xl font-bold text-xl hover:border-slate-300 transition-all">
              Explore Destinations
            </Link>
          </div>
        </div>
      </section>
    </main>
  </div>
</template>
