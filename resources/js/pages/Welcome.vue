<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AiFlow from '../components/AiFlow.vue';
import LeafletMap from '../components/LeafletMap.vue';
import gsap from 'gsap';

const flowStarted = ref(false);
const tripGenerated = ref(false);
const generatedProfile = ref<any>(null);
const currentRoute = ref<Array<[number, number]>>([]);
const mainContainer = ref<HTMLElement | null>(null);
const activeFaq = ref<number | null>(null);

onMounted(() => {
    gsap.from('.hero-item', { y: 60, opacity: 0, duration: 1, stagger: 0.15, ease: 'power4.out', delay: 0.2 });
});

function startFlow() {
    gsap.to(mainContainer.value, {
        opacity: 0, y: -80, duration: 0.5, ease: 'power3.in',
        onComplete: () => { flowStarted.value = true; window.scrollTo(0, 0); }
    });
}

function handleFlowComplete(profile: any) {
    generatedProfile.value = profile;
    tripGenerated.value = true;
    const coords: Array<[number,number]> = profile.route_coords || [[33.5731,-7.5898],[31.6295,-7.9811],[31.0470,-7.1320],[31.0969,-4.0125]];
    let idx = 0;
    const iv = setInterval(() => {
        if (idx < coords.length) { currentRoute.value = [...currentRoute.value, coords[idx]]; idx++; }
        else clearInterval(iv);
    }, 800);
}

const destinations = [
    { name:'Marrakech', tag:'Culture & Souks', img:'https://images.unsplash.com/photo-1597212618440-806262de4f6b?w=600&q=80', desc:'The Red City — ancient medinas, vibrant souks, and world-class riads.' },
    { name:'Chefchaouen', tag:'The Blue Pearl', img:'https://images.unsplash.com/photo-1584473457409-5c2f1af1d1e1?w=600&q=80', desc:'Iconic blue-washed streets in the Rif Mountains.' },
    { name:'Merzouga', tag:'Sahara Desert', img:'https://images.unsplash.com/photo-1489749798305-4fea3ae63d43?w=600&q=80', desc:'Golden Erg Chebbi dunes — camel treks and desert camps.' },
    { name:'Fes', tag:'Ancient & Spiritual', img:'https://images.unsplash.com/photo-1553603227-2358a2448213?w=600&q=80', desc:'The world\'s oldest university and timeless tanneries.' },
    { name:'Essaouira', tag:'Ocean & Culture', img:'https://images.unsplash.com/photo-1590075891029-2b7e1e204f24?w=600&q=80', desc:'Windy Atlantic coast — fresh seafood, art, and surf.' },
    { name:'Casablanca', tag:'Modern Gateway', img:'https://images.unsplash.com/photo-1590075766088-c78e34cfb426?w=600&q=80', desc:'Hassan II Mosque, Art Deco architecture, and urban energy.' },
    { name:'Atlas Mountains', tag:'Nature & Trekking', img:'https://images.unsplash.com/photo-1486915309851-b0cc1f8a0084?w=600&q=80', desc:'Berber villages, waterfalls, and North Africa\'s highest peaks.' },
    { name:'Rabat', tag:'Capital & Heritage', img:'https://images.unsplash.com/photo-1590075891029-2b7e1e204f24?w=600&q=80', desc:'UNESCO-listed Hassan Tower, royal palace, and ocean promenades.' },
];

const testimonials = [
    { name:'Sofia A.', loc:'Madrid, Spain', text:'TAWADA planned our entire 10-day Morocco trip. The AI suggested places we never would have found on our own. The QR pass made everything seamless.', rating:5, img:'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=80' },
    { name:'James K.', loc:'London, UK', text:'I\'ve traveled to 40+ countries and TAWADA is the most impressive travel tool I\'ve ever used. The AI itinerary was perfect for our family.', rating:5, img:'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80' },
    { name:'Yuki T.', loc:'Tokyo, Japan', text:'The attention to detail is incredible. TAWADA knew exactly the kind of authentic Moroccan experience I was looking for. Highly recommended!', rating:5, img:'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&q=80' },
];

const faqs = [
    { q:'How does TAWADA\'s AI work?', a:'Our AI, powered by NVIDIA NIM, asks you a few questions about your travel style, budget, and interests. It then generates a fully personalized multi-day itinerary with hotels, restaurants, activities, and transport — all mapped out in real time.' },
    { q:'Is TAWADA only for Morocco?', a:'Yes! TAWADA is exclusively built for Morocco. Our AI has deep knowledge of 50+ Moroccan cities, from the Atlantic coast to the Sahara Desert, ensuring hyper-local, authentic recommendations.' },
    { q:'How do I book through TAWADA?', a:'Once your AI itinerary is generated, you can book each item — hotels, tours, transport — directly through our platform. After booking, you receive a unified QR Travel Pass for hassle-free check-ins.' },
    { q:'What is the QR Travel Pass?', a:'The QR Travel Pass is your all-in-one digital pass. After booking, each service (hotel, activity, transport) is linked to a single QR code that you can scan on arrival. No more paper tickets or multiple apps.' },
    { q:'Can I customize my itinerary?', a:'Absolutely. TAWADA starts with an AI-generated base itinerary, and you can tweak every element — swap hotels, change activities, adjust the route — until it\'s perfect.' },
    { q:'Is my payment secure?', a:'Yes. All payments are processed through our secure payment gateway. Your financial information is never stored on our servers, and we support major credit cards and mobile payment options.' },
];
</script>

<template>
    <Head title="TAWADA | AI Travel Agent for Morocco" />
    <div class="min-h-screen bg-[#F8FAFC] text-[#0F172A] font-sans selection:bg-[#0085CC] selection:text-white">

        <!-- HEADER -->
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
                    <a href="#destinations" class="text-sm font-semibold text-slate-500 hover:text-[#0085CC] transition-colors">Destinations</a>
                    <a href="#how-it-works" class="text-sm font-semibold text-slate-500 hover:text-[#0085CC] transition-colors">How It Works</a>
                    <a href="#features" class="text-sm font-semibold text-slate-500 hover:text-[#0085CC] transition-colors">Features</a>
                    <a href="#partners" class="text-sm font-semibold text-slate-500 hover:text-[#0085CC] transition-colors">For Partners</a>
                    <a href="#pricing" class="text-sm font-semibold text-slate-500 hover:text-[#0085CC] transition-colors">Pricing</a>
                </nav>
                <div class="flex items-center gap-3">
                    <Link href="/login" class="text-sm font-bold text-black hover:text-[#0085CC] transition-colors px-3 py-2">Log In</Link>
                    <Link href="/register" class="px-5 py-2.5 bg-[#0F172A] text-white text-sm font-bold rounded-xl hover:bg-[#0085CC] hover:-translate-y-0.5 hover:shadow-lg transition-all duration-300">Start Your Journey →</Link>
                </div>
            </div>
        </header>

        <main class="pt-20">

            <!-- === LANDING === -->
            <div v-if="!flowStarted" ref="mainContainer">

                <!-- HERO -->
                <section class="relative min-h-[88vh] flex items-center justify-center overflow-hidden px-6">
                    <div class="absolute inset-0 z-0 pointer-events-none">
                        <div class="absolute top-10 left-[5%] w-[500px] h-[500px] bg-[#0085CC]/15 rounded-full blur-[120px]"></div>
                        <div class="absolute bottom-0 right-[5%] w-[600px] h-[600px] bg-[#F4B942]/15 rounded-full blur-[140px]"></div>
                    </div>
                    <div class="relative z-10 max-w-5xl mx-auto text-center">
                        <div class="hero-item inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-[#0085CC]/20 shadow mb-8">
                            <span class="w-2 h-2 rounded-full bg-[#0085CC] animate-pulse"></span>
                            <span class="text-sm font-bold text-[#0085CC] uppercase tracking-widest">AI-Powered · Morocco Only</span>
                        </div>
                        <h1 class="hero-item text-6xl md:text-8xl font-black tracking-tight leading-[1.05] mb-8">
                            Discover Morocco.<br/>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#0085CC] to-[#F4B942]">Perfectly Curated.</span>
                        </h1>
                        <p class="hero-item text-xl md:text-2xl text-slate-500 max-w-3xl mx-auto mb-12 leading-relaxed">
                            The world's first AI travel agent built exclusively for Morocco. Hyper-personalized itineraries, real bookings, and your digital QR travel pass — all in one platform.
                        </p>
                        <div class="hero-item flex flex-col sm:flex-row items-center justify-center gap-4">
                            <button @click="startFlow" class="group px-10 py-5 bg-[#0085CC] text-white rounded-2xl font-bold text-xl shadow-[0_10px_40px_-10px_rgba(0,133,204,0.5)] hover:shadow-[0_20px_50px_-10px_rgba(0,133,204,0.6)] hover:-translate-y-1 transition-all duration-300 w-full sm:w-auto flex items-center justify-center gap-3">
                                Plan My Trip Now
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                            <a href="#how-it-works" class="px-8 py-5 bg-white text-[#0F172A] border border-slate-200 rounded-2xl font-bold text-xl hover:border-slate-300 transition-all duration-300 w-full sm:w-auto text-center">
                                How It Works
                            </a>
                        </div>
                        <!-- Trusted by badge -->
                        <div class="hero-item mt-16 flex flex-wrap justify-center gap-10 text-center">
                            <div><div class="text-3xl font-black text-[#0085CC]">50+</div><div class="text-sm text-slate-500 font-medium mt-1">Cities Covered</div></div>
                            <div class="w-px bg-slate-200 hidden sm:block"></div>
                            <div><div class="text-3xl font-black text-[#0085CC]">300+</div><div class="text-sm text-slate-500 font-medium mt-1">Verified Hotels</div></div>
                            <div class="w-px bg-slate-200 hidden sm:block"></div>
                            <div><div class="text-3xl font-black text-[#0085CC]">12K+</div><div class="text-sm text-slate-500 font-medium mt-1">Happy Travelers</div></div>
                            <div class="w-px bg-slate-200 hidden sm:block"></div>
                            <div><div class="text-3xl font-black text-[#0085CC]">4.9★</div><div class="text-sm text-slate-500 font-medium mt-1">Average Rating</div></div>
                        </div>
                    </div>
                </section>

                <!-- FEATURES BANNER -->
                <section id="features" class="py-20 bg-white border-y border-slate-100 px-6">
                    <div class="max-w-7xl mx-auto">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                            <div v-for="f in [
                                {icon:'🧠', title:'NVIDIA AI Engine', desc:'Powered by NVIDIA NIM for hyper-personalized travel planning'},
                                {icon:'🗺️', title:'Live Map Routes', desc:'Interactive Leaflet maps with real-time route drawing'},
                                {icon:'📱', title:'QR Travel Pass', desc:'Unified digital pass for hotels, transport & activities'},
                                {icon:'💳', title:'Seamless Booking', desc:'Book everything in one click with secure payments'},
                            ]" :key="f.title" class="text-center p-6">
                                <div class="text-4xl mb-4">{{ f.icon }}</div>
                                <h3 class="font-bold text-[#0F172A] mb-2">{{ f.title }}</h3>
                                <p class="text-sm text-slate-500 leading-relaxed">{{ f.desc }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- HOW IT WORKS -->
                <section id="how-it-works" class="py-28 bg-[#F8FAFC] px-6">
                    <div class="max-w-7xl mx-auto">
                        <div class="text-center mb-20">
                            <h2 class="text-4xl md:text-5xl font-black text-[#0F172A] mb-5">From idea to itinerary in minutes.</h2>
                            <p class="text-xl text-slate-500 max-w-2xl mx-auto">Our AI learns your style and crafts a full trip — hotels, restaurants, activities, transport, and map — automatically.</p>
                        </div>
                        <div class="grid md:grid-cols-4 gap-6">
                            <div v-for="(step, i) in [
                                {n:'01', icon:'💬', t:'1. Tell the AI', d:'Answer a few smart, adaptive questions about your travel style, budget, and interests.'},
                                {n:'02', icon:'🧠', t:'2. AI Builds Your Profile', d:'Our NVIDIA NIM-powered AI generates a unique traveler profile based on your exact answers.'},
                                {n:'03', icon:'🗺️', t:'3. Trip is Generated', d:'A complete multi-day itinerary appears with a live Leaflet map route drawn in real time.'},
                                {n:'04', icon:'📱', t:'4. Book & Get QR Pass', d:'Book everything in one click and receive a unified QR pass for hotel, transport, and activities.'},
                            ]" :key="i" class="relative p-8 rounded-3xl bg-white border border-slate-100 hover:shadow-xl hover:border-[#0085CC]/20 transition-all duration-500 group">
                                <div class="text-5xl mb-5 group-hover:scale-110 transition-transform duration-300">{{ step.icon }}</div>
                                <div class="text-xs font-black text-[#0085CC] tracking-widest uppercase mb-3">Step {{ step.n }}</div>
                                <h3 class="text-xl font-bold text-[#0F172A] mb-3">{{ step.t }}</h3>
                                <p class="text-slate-500 leading-relaxed text-sm">{{ step.d }}</p>
                            </div>
                        </div>
                        <div class="text-center mt-12">
                            <button @click="startFlow" class="inline-flex items-center gap-2 px-8 py-4 bg-[#0085CC] text-white rounded-xl font-bold text-lg hover:bg-[#0070AC] transition-all shadow-lg shadow-[#0085CC]/30">
                                Try It Now — It's Free
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>
                    </div>
                </section>

                <!-- DESTINATIONS -->
                <section id="destinations" class="py-28 bg-[#0F172A] px-6 text-white">
                    <div class="max-w-7xl mx-auto">
                        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                            <div>
                                <h2 class="text-4xl md:text-5xl font-black mb-4">Discover Morocco's Finest.</h2>
                                <p class="text-slate-400 text-xl max-w-xl">From the Atlantic coast to the Sahara dunes, TAWADA knows every corner of the kingdom.</p>
                            </div>
                            <button @click="startFlow" class="shrink-0 px-8 py-4 bg-[#0085CC] text-white rounded-xl font-bold hover:bg-[#0070AC] transition-colors">Plan Your Trip →</button>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div v-for="city in destinations.slice(0,8)" :key="city.name" class="relative rounded-2xl overflow-hidden h-72 group cursor-pointer" @click="startFlow">
                                <img :src="city.img" :alt="city.name" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"/>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                                <div class="absolute bottom-4 left-4 right-4">
                                    <div class="font-black text-white text-xl">{{ city.name }}</div>
                                    <div class="text-xs text-slate-300 font-medium">{{ city.tag }}</div>
                                    <div class="text-xs text-slate-400 mt-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">{{ city.desc }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- TESTIMONIALS -->
                <section class="py-28 bg-white px-6">
                    <div class="max-w-7xl mx-auto">
                        <div class="text-center mb-16">
                            <h2 class="text-4xl md:text-5xl font-black text-[#0F172A] mb-5">Loved by Travelers Worldwide.</h2>
                            <p class="text-xl text-slate-500 max-w-2xl mx-auto">Hear from explorers who discovered Morocco through TAWADA.</p>
                        </div>
                        <div class="grid md:grid-cols-3 gap-8">
                            <div v-for="t in testimonials" :key="t.name" class="bg-[#F8FAFC] rounded-3xl p-8 border border-slate-100 hover:shadow-xl transition-shadow duration-500">
                                <div class="flex gap-1 mb-4">
                                    <span v-for="s in t.rating" :key="s" class="text-[#F4B942] text-lg">★</span>
                                </div>
                                <p class="text-slate-700 leading-relaxed mb-6">"{{ t.text }}"</p>
                                <div class="flex items-center gap-3">
                                    <img :src="t.img" :alt="t.name" class="w-10 h-10 rounded-full object-cover"/>
                                    <div>
                                        <div class="font-bold text-[#0F172A] text-sm">{{ t.name }}</div>
                                        <div class="text-xs text-slate-500">{{ t.loc }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- FOR PARTNERS -->
                <section id="partners" class="py-28 bg-[#F8FAFC] px-6">
                    <div class="max-w-7xl mx-auto">
                        <div class="grid md:grid-cols-2 gap-16 items-center">
                            <div>
                                <div class="inline-block px-3 py-1 rounded-full bg-[#F4B942]/10 text-[#F4B942] text-xs font-black uppercase tracking-widest mb-6">For Partners</div>
                                <h2 class="text-4xl md:text-5xl font-black text-[#0F172A] mb-6 leading-tight">Grow your business with AI-driven bookings.</h2>
                                <p class="text-slate-500 text-lg mb-8 leading-relaxed">Join 300+ hotels, restaurants, guides, and transport operators on TAWADA. Our AI recommends your business to perfectly matched travelers.</p>
                                <ul class="space-y-4 mb-10">
                                    <li v-for="f in ['Partner dashboard with real-time analytics','AI-powered booking recommendations','QR code check-in validation','Instant payment processing','Free listing — only pay per booking']" :key="f" class="flex items-center gap-3 text-slate-700 font-medium">
                                        <span class="w-6 h-6 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-sm">✓</span>
                                        {{ f }}
                                    </li>
                                </ul>
                                <Link href="/register" class="inline-flex items-center gap-2 px-8 py-4 bg-[#F4B942] text-[#0F172A] rounded-xl font-bold text-lg hover:bg-[#F4B942]/90 hover:-translate-y-1 transition-all shadow-lg shadow-[#F4B942]/30">
                                    Join as a Partner →
                                </Link>
                            </div>
                            <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-xl">
                                <div class="space-y-4">
                                    <div v-for="stat in [
                                        {label:'Monthly Travelers', val:'12,000+', icon:'👥'},
                                        {label:'Avg. Booking Value', val:'2,400 MAD', icon:'💰'},
                                        {label:'Partner Rating', val:'4.9 / 5.0', icon:'⭐'},
                                        {label:'Commission Rate', val:'8% only', icon:'📊'},
                                    ]" :key="stat.label" class="flex items-center justify-between p-5 bg-[#F8FAFC] rounded-2xl border border-slate-100 shadow-sm">
                                        <div class="flex items-center gap-4">
                                            <span class="text-2xl">{{ stat.icon }}</span>
                                            <span class="font-semibold text-slate-600">{{ stat.label }}</span>
                                        </div>
                                        <span class="font-black text-[#0F172A] text-lg">{{ stat.val }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- PRICING -->
                <section id="pricing" class="py-28 bg-white px-6">
                    <div class="max-w-7xl mx-auto text-center">
                        <h2 class="text-4xl md:text-5xl font-black text-[#0F172A] mb-5">Simple, transparent pricing.</h2>
                        <p class="text-xl text-slate-500 mb-4">Start free. Upgrade when you're ready.</p>
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 text-sm font-semibold text-slate-600 mb-16">
                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                            No hidden fees · Cancel anytime
                        </div>
                        <div class="grid md:grid-cols-4 gap-6 max-w-6xl mx-auto">
                            <!-- Free -->
                            <div class="p-6 bg-[#F8FAFC] rounded-3xl border border-slate-100 text-left flex flex-col">
                                <div class="text-3xl font-black text-[#0F172A] mb-1">Free</div>
                                <div class="text-sm text-slate-500 mb-6">For first-time explorers</div>
                                <div class="text-4xl font-black text-[#0F172A] mb-8">0 MAD</div>
                                <ul class="space-y-3 mb-8 flex-1">
                                    <li v-for="f in ['1 AI itinerary','Basic map view','Community recommendations','Email support']" :key="f" class="flex items-center gap-3 text-sm text-slate-700"><span class="w-5 h-5 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xs shrink-0">✓</span>{{ f }}</li>
                                </ul>
                                <button @click="startFlow" class="w-full py-3.5 border-2 border-[#0F172A] text-[#0F172A] rounded-xl font-bold text-sm hover:bg-[#0F172A] hover:text-white transition-all">Get Started Free</button>
                            </div>
                            <!-- Explorer -->
                            <div class="p-6 bg-[#F8FAFC] rounded-3xl border border-slate-100 text-left flex flex-col">
                                <div class="text-3xl font-black text-[#0F172A] mb-1">Explorer</div>
                                <div class="text-sm text-slate-500 mb-6">For occasional travelers</div>
                                <div class="text-4xl font-black text-[#0F172A] mb-2">99 MAD<span class="text-base font-normal text-slate-400">/mo</span></div>
                                <div class="text-xs text-slate-400 mb-8">≈ $10 USD</div>
                                <ul class="space-y-3 mb-8 flex-1">
                                    <li v-for="f in ['5 AI itineraries','Full map with routing','Hotel & activity booking','QR Travel Pass','Priority email support']" :key="f" class="flex items-center gap-3 text-sm text-slate-700"><span class="w-5 h-5 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xs shrink-0">✓</span>{{ f }}</li>
                                </ul>
                                <Link href="/register" class="w-full py-3.5 border-2 border-[#0F172A] text-[#0F172A] rounded-xl font-bold text-sm hover:bg-[#0F172A] hover:text-white transition-all block text-center">Start Free Trial</Link>
                            </div>
                            <!-- Pro -->
                            <div class="p-6 bg-[#0F172A] rounded-3xl border-2 border-[#0085CC] text-left flex flex-col relative overflow-hidden scale-105 shadow-2xl">
                                <div class="absolute top-3 right-3 px-3 py-1 bg-[#0085CC] text-white text-xs font-black rounded-full">BEST VALUE</div>
                                <div class="text-3xl font-black text-white mb-1">Pro</div>
                                <div class="text-sm text-slate-400 mb-6">For serious travelers</div>
                                <div class="text-4xl font-black text-white mb-2">199 MAD<span class="text-base font-normal text-slate-400">/mo</span></div>
                                <div class="text-xs text-slate-500 mb-8">≈ $20 USD</div>
                                <ul class="space-y-3 mb-8 flex-1">
                                    <li v-for="f in ['Unlimited AI itineraries','QR Travel Pass generation','Priority hotel booking','Offline map access','24/7 priority support','AI concierge service']" :key="f" class="flex items-center gap-3 text-sm text-slate-300"><span class="w-5 h-5 rounded-full bg-[#F4B942]/20 text-[#F4B942] flex items-center justify-center text-xs shrink-0">✓</span>{{ f }}</li>
                                </ul>
                                <Link href="/register" class="w-full py-3.5 bg-[#0085CC] text-white rounded-xl font-bold text-sm text-center hover:bg-[#0070AC] transition-all shadow-lg shadow-[#0085CC]/30 block">Start Pro Trial →</Link>
                            </div>
                            <!-- Premium -->
                            <div class="p-6 bg-[#F8FAFC] rounded-3xl border border-slate-100 text-left flex flex-col">
                                <div class="text-3xl font-black text-[#0F172A] mb-1">Premium</div>
                                <div class="text-sm text-slate-500 mb-6">For luxury travelers</div>
                                <div class="text-4xl font-black text-[#0F172A] mb-2">499 MAD<span class="text-base font-normal text-slate-400">/mo</span></div>
                                <div class="text-xs text-slate-400 mb-8">≈ $50 USD</div>
                                <ul class="space-y-3 mb-8 flex-1">
                                    <li v-for="f in ['Everything in Pro','Dedicated travel concierge','VIP airport transfers','Luxury hotel upgrades','Private tour guides','Early access to new features']" :key="f" class="flex items-center gap-3 text-sm text-slate-700"><span class="w-5 h-5 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xs shrink-0">✓</span>{{ f }}</li>
                                </ul>
                                <Link href="/register" class="w-full py-3.5 bg-gradient-to-r from-[#0085CC] to-[#F4B942] text-white rounded-xl font-bold text-sm hover:opacity-90 transition-all block text-center">Go Premium →</Link>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- FAQ -->
                <section class="py-28 bg-[#F8FAFC] px-6">
                    <div class="max-w-3xl mx-auto">
                        <h2 class="text-4xl md:text-5xl font-black text-[#0F172A] mb-5 text-center">Frequently Asked Questions.</h2>
                        <p class="text-xl text-slate-500 text-center mb-16">Everything you need to know about TAWADA.</p>
                        <div class="space-y-4">
                            <div v-for="(faq, i) in faqs" :key="i" class="bg-white rounded-2xl border border-slate-100 overflow-hidden transition-all duration-300" :class="activeFaq === i ? 'shadow-lg border-[#0085CC]/20' : 'hover:shadow-md'">
                                <button @click="activeFaq = activeFaq === i ? null : i" class="w-full flex justify-between items-center p-6 text-left">
                                    <span class="font-bold text-[#0F172A] text-lg">{{ faq.q }}</span>
                                    <svg class="w-5 h-5 text-slate-400 transition-transform duration-300 shrink-0 ml-4" :class="activeFaq === i ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div v-show="activeFaq === i" class="px-6 pb-6">
                                    <p class="text-slate-600 leading-relaxed">{{ faq.a }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- CTA BANNER -->
                <section class="py-20 bg-[#0F172A] px-6">
                    <div class="max-w-4xl mx-auto text-center">
                        <h2 class="text-4xl md:text-5xl font-black text-white mb-6">Ready to Explore Morocco?</h2>
                        <p class="text-xl text-slate-400 mb-10 max-w-2xl mx-auto">Join thousands of travelers who have discovered the magic of Morocco with TAWADA. Your AI-powered journey starts here.</p>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                            <button @click="startFlow" class="px-10 py-5 bg-[#0085CC] text-white rounded-2xl font-bold text-xl shadow-[0_10px_40px_-10px_rgba(0,133,204,0.5)] hover:shadow-[0_20px_50px_-10px_rgba(0,133,204,0.6)] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3">
                                Plan My Trip Now
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                            <Link href="/register" class="px-8 py-5 bg-white/10 backdrop-blur-sm text-white border border-white/20 rounded-2xl font-bold text-xl hover:bg-white/20 transition-all">Create Free Account</Link>
                        </div>
                    </div>
                </section>

                <!-- FOOTER -->
                <footer class="bg-[#0F172A] text-white py-16 px-6 border-t border-slate-800">
                    <div class="max-w-7xl mx-auto">
                        <div class="grid md:grid-cols-4 gap-12 mb-16 text-left">
                            <div>
                                <div class="flex items-center gap-2.5 mb-6">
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
                                    <span class="text-2xl font-black tracking-tighter">TAWADA.</span>
                                </div>
                                <p class="text-slate-400 text-sm leading-relaxed">The AI Travel OS for Morocco. Discover, plan, and book your perfect Moroccan journey — all from one platform.</p>
                            </div>
                            <div>
                                <h4 class="font-bold text-white mb-6 text-sm uppercase tracking-widest">Explore</h4>
                                <div class="flex flex-col gap-3">
                                    <a href="#destinations" class="text-slate-400 text-sm hover:text-white transition-colors">Destinations</a>
                                    <a href="#how-it-works" class="text-slate-400 text-sm hover:text-white transition-colors">How It Works</a>
                                    <a href="#features" class="text-slate-400 text-sm hover:text-white transition-colors">Features</a>
                                    <a href="#pricing" class="text-slate-400 text-sm hover:text-white transition-colors">Pricing</a>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold text-white mb-6 text-sm uppercase tracking-widest">Company</h4>
                                <div class="flex flex-col gap-3">
                                    <a href="#partners" class="text-slate-400 text-sm hover:text-white transition-colors">For Partners</a>
                                    <Link href="/login" class="text-slate-400 text-sm hover:text-white transition-colors">Log In</Link>
                                    <Link href="/register" class="text-slate-400 text-sm hover:text-white transition-colors">Sign Up</Link>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold text-white mb-6 text-sm uppercase tracking-widest">Support</h4>
                                <div class="flex flex-col gap-3">
                                    <span class="text-slate-400 text-sm">help@tawada.ma</span>
                                    <span class="text-slate-400 text-sm">+212 5XX-XXXXXX</span>
                                    <span class="text-slate-400 text-sm">24/7 Priority Support (Pro)</span>
                                </div>
                            </div>
                        </div>
                        <div class="pt-8 border-t border-slate-800 text-center text-slate-500 text-sm">
                            © 2025 TAWADA. All rights reserved. Made with ❤️ for Morocco.
                        </div>
                    </div>
                </footer>

            </div>

            <!-- AI FLOW -->
            <div v-else-if="!tripGenerated" class="min-h-[90vh] bg-[#F8FAFC] flex flex-col items-center justify-center px-6 py-16">
                <div class="w-full">
                    <div class="max-w-2xl mx-auto mb-8">
                        <button @click="flowStarted = false" class="flex items-center gap-2 text-slate-500 hover:text-[#0F172A] transition-colors font-semibold">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Back to Home
                        </button>
                    </div>
                    <AiFlow @complete="handleFlowComplete" />
                </div>
            </div>

            <!-- RESULT OVERLAY -->
            <div v-else class="fixed inset-0 z-[200] flex">
                <button @click="tripGenerated=false; flowStarted=false; currentRoute=[]" class="absolute top-4 right-4 z-[210] w-10 h-10 bg-white rounded-full shadow-xl flex items-center justify-center hover:bg-slate-50 transition-colors">
                    <svg class="w-5 h-5 text-[#0F172A]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <!-- Map -->
                <div class="flex-1 relative">
                    <LeafletMap :route-points="currentRoute" />
                </div>
                <!-- Sidebar -->
                <div class="w-full max-w-sm bg-white shadow-2xl border-l border-slate-100 overflow-y-auto flex flex-col p-8">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-bold mb-6 self-start">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        Itinerary Ready
                    </div>
                    <h2 class="text-2xl font-black text-[#0F172A] mb-1">{{ generatedProfile?.summary || 'Your Morocco Journey' }}</h2>
                    <p class="text-slate-500 text-sm mb-6">{{ (generatedProfile?.cities || []).join(' → ') }}</p>

                    <div class="space-y-3 mb-8">
                        <div class="flex justify-between p-4 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-slate-500 font-medium text-sm">Budget</span>
                            <span class="font-black text-[#0085CC]">{{ generatedProfile?.budget || '—' }} <span class="text-xs">MAD</span></span>
                        </div>
                        <div class="flex justify-between p-4 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-slate-500 font-medium text-sm">Profile</span>
                            <span class="font-bold text-[#0F172A] capitalize">{{ generatedProfile?.type || '—' }}</span>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="flex-1 space-y-3 mb-8">
                        <div v-for="(city, i) in (generatedProfile?.cities || [])" :key="i" class="flex gap-4 items-start">
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-black shrink-0" :class="i===0 ? 'bg-[#0085CC]' : i===(generatedProfile?.cities?.length-1) ? 'bg-[#F4B942]' : 'bg-slate-300'">{{ i+1 }}</div>
                                <div v-if="i < generatedProfile.cities.length-1" class="w-0.5 h-8 bg-slate-200 mt-1"></div>
                            </div>
                            <div class="pb-4">
                                <div class="font-bold text-[#0F172A]">{{ city }}</div>
                                <div class="text-xs text-slate-400">Day {{ i+1 }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Auth CTA -->
                    <div class="p-5 bg-slate-50 border border-slate-200 rounded-2xl text-center">
                        <h3 class="font-bold text-[#0F172A] mb-1">Save & Book Your Trip</h3>
                        <p class="text-xs text-slate-500 mb-4">Create a free account to book, get your QR pass, and save this itinerary.</p>
                        <div class="flex gap-3">
                            <Link href="/login" class="flex-1 py-2.5 border border-slate-300 rounded-xl text-sm font-bold text-black hover:bg-slate-100 transition-colors text-center">Log In</Link>
                            <Link href="/register" class="flex-1 py-2.5 bg-[#0085CC] text-white rounded-xl text-sm font-bold hover:bg-[#0070AC] transition-colors text-center">Sign Up Free</Link>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</template>

<style>
.leaflet-container { font-family: inherit !important; }
.leaflet-popup-content-wrapper { border-radius: 12px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.15); }
</style>
