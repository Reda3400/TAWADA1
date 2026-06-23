<script setup lang="ts">
import { ref, onMounted } from 'vue';
import gsap from 'gsap';
import axios from 'axios';

const emit = defineEmits(['complete']);

const currentStep = ref(0);
const profile = ref({
    from: '',
    to: '',
    intents: [] as string[],
    customIntent: '',
    budget: null as number | null,
    customBudget: null as number | null,
    type: '',
    customType: '',
    answers: {} as Record<string, string>
});

const intentOptions = [
    { id: 'desert', label: 'Desert & Dunes', icon: '🏜️' },
    { id: 'mountains', label: 'Mountains & Valleys', icon: '🏔️' },
    { id: 'beach', label: 'Beach & Coast', icon: '🏖️' },
    { id: 'culture', label: 'Culture & History', icon: '🕌' },
    { id: 'food', label: 'Food & Cuisine', icon: '🍲' },
    { id: 'adventure', label: 'Adventure & Sports', icon: '🪂' },
    { id: 'luxury', label: 'Luxury & Relaxation', icon: '✨' },
    { id: 'photography', label: 'Photography & Art', icon: '📸' },
    { id: 'nature', label: 'Nature & Wildlife', icon: '🌿' },
    { id: 'spiritual', label: 'Spiritual & Wellness', icon: '🧘' }
];

const budgetOptions = [
    { id: 3000, label: '3000 MAD', desc: 'Budget friendly (~$300)' },
    { id: 6000, label: '6000 MAD', desc: 'Comfortable (~$600)' },
    { id: 12000, label: '12000 MAD', desc: 'Premium (~$1,200)' },
    { id: 25000, label: '25000 MAD', desc: 'Luxury (~$2,500)' }
];

const typeOptions = [
    { id: 'solo', label: 'Solo Adventurer', icon: '🎒' },
    { id: 'couple', label: 'Romantic Couple', icon: '💑' },
    { id: 'family', label: 'Family with Kids', icon: '👨‍👩‍👧‍👦' },
    { id: 'friends', label: 'Group of Friends', icon: '🙌' },
    { id: 'business', label: 'Business Traveler', icon: '💼' },
    { id: 'nomad', label: 'Digital Nomad', icon: '💻' },
    { id: 'senior', label: 'Senior Traveler', icon: '👴' }
];

const dynamicQuestions = ref<any[]>([]);
const currentQuestion = ref(0);
const customAnswer = ref('');
const loadingAi = ref(false);

const container = ref<HTMLElement | null>(null);

function animateTransition(callback: () => void) {
    if (!container.value) {
        callback();
        return;
    }
    gsap.to(container.value, {
        opacity: 0,
        y: -20,
        duration: 0.3,
        onComplete: () => {
            callback();
            gsap.fromTo(container.value, 
                { opacity: 0, y: 20 }, 
                { opacity: 1, y: 0, duration: 0.4, ease: "power2.out" }
            );
        }
    });
}

function toggleIntent(id: string) {
    if (profile.value.intents.includes(id)) {
        profile.value.intents = profile.value.intents.filter(i => i !== id);
    } else {
        profile.value.intents.push(id);
    }
}

async function fetchDynamicQuestions() {
    loadingAi.value = true;
    try {
        const response = await axios.post('/api/ai/questions', { profile: profile.value });
        dynamicQuestions.value = response.data;
    } catch (e) {
        // Fallback questions based on user's actual choices
        const from = profile.value.from || 'your start';
        const to = profile.value.to || 'your destination';
        dynamicQuestions.value = [
            { id: 'pace', text: `For your trip from ${from} to ${to}, what pace feels right?`, options: ['Fast — packed itinerary', 'Balanced — mix of activity & rest', 'Relaxed — slow & immersive', 'Luxury — premium pace'] },
            { id: 'accommodation', text: 'What style of stays do you prefer?', options: ['Modern Hotels', 'Traditional Riads', 'Desert Camps & Eco-Lodges', 'Luxury Resorts'] },
            { id: 'transport', text: 'How would you like to travel?', options: ['Private Driver', 'Rental Car', 'Train', 'Guided Tour Vehicle'] },
            { id: 'dining', text: 'What dining experiences interest you?', options: ['Street Food & Markets', 'Traditional Restaurants', 'Fine Dining', 'Cooking Classes'] },
            { id: 'activities', text: 'What activities excite you most?', options: ['Historical Sites', 'Desert Safaris', 'Hiking & Nature', 'Souk Shopping'] }
        ];
    }
    loadingAi.value = false;
}

async function nextStep() {
    if (currentStep.value === 3) {
        animateTransition(() => { currentStep.value++; });
        await fetchDynamicQuestions();
        return;
    }

    animateTransition(() => {
        if (currentStep.value === 4) {
            if (currentQuestion.value < dynamicQuestions.value.length - 1) {
                currentQuestion.value++;
            } else {
                currentStep.value++;
                generateFinalItinerary();
            }
        } else {
            currentStep.value++;
        }
    });
}

function setBudget(amount: number) {
    profile.value.budget = amount;
    nextStep();
}

function submitCustomBudget() {
    if (profile.value.customBudget) {
        profile.value.budget = profile.value.customBudget;
        nextStep();
    }
}

function setType(type: string) {
    profile.value.type = type;
    nextStep();
}

function submitCustomType() {
    if (profile.value.customType) {
        profile.value.type = profile.value.customType;
        nextStep();
    }
}

function setDynamicAnswer(questionId: string, answer: string) {
    profile.value.answers[questionId] = answer;
    customAnswer.value = '';
    nextStep();
}

function submitCustomAnswer(questionId: string) {
    if (customAnswer.value) {
        profile.value.answers[questionId] = customAnswer.value;
        customAnswer.value = '';
        nextStep();
    }
}

async function generateFinalItinerary() {
    loadingAi.value = true;
    try {
        const response = await axios.post('/api/ai/itinerary', { profile: profile.value });
        emit('complete', response.data);
    } catch (e) {
        const fromCity = profile.value.from || 'Casablanca';
        const toCity = profile.value.to || 'Marrakech';
        const cityCoords: Record<string, [number, number]> = {
            'Casablanca': [33.5731, -7.5898],
            'Marrakech': [31.6295, -7.9811],
            'Fes': [34.0181, -5.0196],
            'Merzouga': [31.0969, -4.0125],
            'Chefchaouen': [35.1688, -5.2636],
            'Essaouira': [31.5085, -9.7595],
            'Ouarzazate': [30.9203, -6.8935],
            'Rabat': [34.0209, -6.8416],
            'Tangier': [35.7673, -5.7998],
            'Imlil': [31.1367, -7.9197],
            'Agadir': [30.4278, -9.5981],
        };
        const fromCoord = cityCoords[fromCity] || [33.5731, -7.5898];
        const toCoord = cityCoords[toCity] || [31.6295, -7.9811];
        
        emit('complete', {
            budget: profile.value.budget,
            type: profile.value.type,
            cities: [fromCity, toCity],
            route_coords: [fromCoord, toCoord],
            summary: `A custom ${profile.value.type || 'amazing'} journey from ${fromCity} to ${toCity}`
        });
    }
}

onMounted(() => {
    gsap.from(container.value, { opacity: 0, y: 30, duration: 0.8, ease: "power3.out" });
});
</script>

<template>
    <div class="w-full max-w-3xl mx-auto p-6 md:p-10 bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl shadow-[#0085CC]/10 border border-slate-100" ref="container">
        
        <div class="flex gap-1.5 mb-8">
            <div v-for="s in 5" :key="s" class="h-1.5 flex-1 rounded-full transition-all duration-500"
                :class="s-1 <= currentStep ? 'bg-[#0085CC]' : 'bg-slate-200'"></div>
        </div>

        <!-- Step 0: Origin and Destination -->
        <div v-if="currentStep === 0" class="flex flex-col gap-6">
            <h2 class="text-3xl font-black text-[#0F172A] tracking-tight">Where to?</h2>
            <p class="text-slate-500 text-lg">Tell us where you are starting and where you want to go in Morocco.</p>
            
            <div class="flex flex-col gap-4 mt-2">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Departing from</label>
                    <input v-model="profile.from" type="text" placeholder="e.g. Casablanca, Marrakech, Tangier..." class="w-full p-4 rounded-xl border border-slate-200 focus:border-[#0085CC] focus:ring-2 focus:ring-[#0085CC]/20 outline-none transition text-lg font-medium" />
                </div>
                <div class="flex justify-center -my-2 z-10 relative">
                    <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-400 border-4 border-white">↓</div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Dream Destination</label>
                    <input v-model="profile.to" type="text" placeholder="e.g. Marrakech, Merzouga, Chefchaouen..." class="w-full p-4 rounded-xl border border-slate-200 focus:border-[#F4B942] focus:ring-2 focus:ring-[#F4B942]/20 outline-none transition text-lg font-medium" />
                </div>
            </div>

            <button 
                @click="nextStep"
                :disabled="!profile.from || !profile.to"
                class="mt-6 px-8 py-4 bg-[#0F172A] text-white rounded-xl font-bold text-lg hover:bg-[#0085CC] hover:-translate-y-1 hover:shadow-xl hover:shadow-[#0085CC]/30 disabled:opacity-50 disabled:hover:translate-y-0 disabled:hover:shadow-none transition-all w-full md:w-auto self-end"
            >
                Continue →
            </button>
        </div>

        <!-- Step 1: Intents -->
        <div v-if="currentStep === 1" class="flex flex-col gap-6">
            <h2 class="text-3xl font-black text-[#0F172A] tracking-tight">What's your vibe?</h2>
            <p class="text-slate-500 text-lg">Select all that apply — our AI will craft the perfect route just for you.</p>
            
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mt-2">
                <button 
                    v-for="opt in intentOptions" :key="opt.id"
                    @click="toggleIntent(opt.id)"
                    class="flex flex-col items-center justify-center p-3 rounded-2xl border-2 transition-all duration-300"
                    :class="profile.intents.includes(opt.id) ? 'border-[#0085CC] bg-[#0085CC]/5 text-[#0085CC] shadow-md shadow-[#0085CC]/10' : 'border-slate-100 hover:border-slate-300 bg-white text-slate-700 hover:shadow-sm'"
                >
                    <span class="text-3xl mb-1">{{ opt.icon }}</span>
                    <span class="font-medium text-xs">{{ opt.label }}</span>
                </button>
            </div>
            
            <div class="mt-2">
                <label class="block text-sm font-semibold text-slate-500 mb-2">Or describe your dream trip:</label>
                <input v-model="profile.customIntent" type="text" placeholder="e.g. Star Wars filming locations, best surfing spots, photography tour..." class="w-full p-4 rounded-xl border border-slate-200 focus:border-[#0085CC] focus:ring-2 focus:ring-[#0085CC]/20 outline-none transition" />
            </div>

            <button 
                @click="nextStep"
                :disabled="profile.intents.length === 0 && !profile.customIntent"
                class="mt-2 px-8 py-4 bg-[#0F172A] text-white rounded-xl font-bold text-lg hover:bg-[#0085CC] disabled:opacity-50 transition-all w-full md:w-auto self-end"
            >
                Continue →
            </button>
        </div>

        <!-- Step 2: Budget -->
        <div v-if="currentStep === 2" class="flex flex-col gap-6">
            <h2 class="text-3xl font-black text-[#0F172A] tracking-tight">What is your total budget?</h2>
            <p class="text-slate-500 text-lg">This helps our AI recommend the right hotels, activities, and transport for you.</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mt-2">
                <button 
                    v-for="opt in budgetOptions" :key="opt.id"
                    @click="setBudget(opt.id)"
                    class="flex flex-col items-center justify-center p-6 rounded-2xl border-2 border-slate-100 hover:border-[#0085CC] hover:bg-[#0085CC]/5 hover:shadow-md transition-all text-left"
                >
                    <span class="text-2xl font-bold text-[#0F172A] mb-1">{{ opt.label }}</span>
                    <span class="text-sm text-slate-500">{{ opt.desc }}</span>
                </button>
            </div>
            
            <div class="mt-2 flex gap-3">
                <input v-model.number="profile.customBudget" type="number" placeholder="Custom amount (MAD)" class="flex-1 p-4 rounded-xl border border-slate-200 focus:border-[#0085CC] focus:ring-2 focus:ring-[#0085CC]/20 outline-none transition font-bold" />
                <button @click="submitCustomBudget" :disabled="!profile.customBudget" class="px-8 bg-[#0F172A] hover:bg-[#0085CC] transition-colors text-white rounded-xl font-bold disabled:opacity-50">Set</button>
            </div>
        </div>

        <!-- Step 3: Traveler Type -->
        <div v-if="currentStep === 3" class="flex flex-col gap-6">
            <h2 class="text-3xl font-black text-[#0F172A] tracking-tight">Who is traveling?</h2>
            <p class="text-slate-500 text-lg">We'll tailor the route, pace, and recommendations to your group.</p>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-2">
                <button 
                    v-for="opt in typeOptions" :key="opt.id"
                    @click="setType(opt.id)"
                    class="flex flex-col items-center justify-center p-5 rounded-2xl border-2 border-slate-100 hover:border-[#F4B942] hover:bg-[#F4B942]/5 hover:shadow-md transition-all text-slate-700"
                >
                    <span class="text-4xl mb-2">{{ opt.icon }}</span>
                    <span class="font-medium text-sm">{{ opt.label }}</span>
                </button>
            </div>
            
            <div class="mt-2 flex gap-3">
                <input v-model="profile.customType" type="text" placeholder="Custom group (e.g. Corporate team of 10)" class="flex-1 p-4 rounded-xl border border-slate-200 focus:border-[#F4B942] focus:ring-2 focus:ring-[#F4B942]/20 outline-none transition font-bold" />
                <button @click="submitCustomType" :disabled="!profile.customType" class="px-8 bg-[#0F172A] hover:bg-[#F4B942] transition-colors text-white rounded-xl font-bold disabled:opacity-50">Set</button>
            </div>
        </div>

        <!-- Step 4: AI Dynamic Questions -->
        <div v-if="currentStep === 4" class="flex flex-col gap-6">
            <div class="flex items-center gap-3 mb-2">
                <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-[#0085CC] to-[#F4B942] flex items-center justify-center text-white font-bold animate-pulse text-xs">AI</div>
                <span class="text-sm font-bold text-[#0085CC] uppercase tracking-wider">
                    {{ loadingAi ? 'AI is generating personalized questions...' : 'AI Refinement' }}
                </span>
            </div>
            
            <div v-if="loadingAi" class="py-10 text-center">
                <div class="w-12 h-12 border-4 border-slate-100 border-t-[#0085CC] rounded-full animate-spin mx-auto mb-4"></div>
                <p class="text-slate-500">Analyzing your choices and generating smart follow-up questions...</p>
            </div>
            
            <div v-else-if="dynamicQuestions.length > 0">
                <div class="flex items-center justify-between mb-4">
                    <div class="text-xs text-slate-400 font-medium">Question {{ currentQuestion + 1 }} of {{ dynamicQuestions.length }}</div>
                    <div class="flex gap-1">
                        <span v-for="(_, i) in dynamicQuestions" :key="i" 
                            class="w-2 h-2 rounded-full transition-all duration-300"
                            :class="i === currentQuestion ? 'bg-[#0085CC] w-4' : 'bg-slate-200'"></span>
                    </div>
                </div>
                <h2 class="text-3xl font-black text-[#0F172A] tracking-tight mb-6 leading-tight">{{ dynamicQuestions[currentQuestion].text }}</h2>
                <div class="flex flex-col gap-3">
                    <button 
                        v-for="opt in dynamicQuestions[currentQuestion].options" :key="opt"
                        @click="setDynamicAnswer(dynamicQuestions[currentQuestion].id, opt)"
                        class="p-5 rounded-xl border border-slate-200 text-left text-lg font-medium hover:border-[#0085CC] hover:bg-[#0085CC]/5 hover:shadow-md transition-all text-slate-700"
                    >
                        {{ opt }}
                    </button>
                </div>
                
                <div class="mt-6 flex gap-3">
                    <input v-model="customAnswer" type="text" placeholder="Or type your own answer..." class="flex-1 p-4 rounded-xl border border-slate-200 focus:border-[#0085CC] focus:ring-2 focus:ring-[#0085CC]/20 outline-none transition font-bold" />
                    <button @click="submitCustomAnswer(dynamicQuestions[currentQuestion].id)" :disabled="!customAnswer" class="px-8 bg-[#0F172A] hover:bg-[#0085CC] transition-colors text-white rounded-xl font-bold disabled:opacity-50">Set</button>
                </div>
            </div>

            <div v-else class="text-center py-8">
                <p class="text-slate-500">No additional questions. Generating your itinerary...</p>
            </div>
        </div>

        <!-- Step 5: Generating -->
        <div v-if="currentStep === 5" class="flex flex-col items-center justify-center py-10 text-center">
            <div class="w-24 h-24 border-4 border-slate-100 border-t-[#0085CC] rounded-full animate-spin mb-8"></div>
            <h2 class="text-3xl font-black text-[#0F172A] mb-4">Crafting your perfect itinerary</h2>
            <p class="text-slate-500 text-lg max-w-md mx-auto">Our AI is analyzing your choices — <span class="font-bold text-[#0F172A]">{{ profile.intents.join(', ') || profile.customIntent }}</span> — matching hotels, activities, and building the optimal route from <span class="font-bold text-[#0F172A]">{{ profile.from }}</span> to <span class="font-bold text-[#0F172A]">{{ profile.to }}</span>...</p>
            <div class="mt-8 flex gap-2">
                <span v-for="i in 3" :key="i" class="w-3 h-3 rounded-full bg-[#0085CC] animate-bounce" :style="{ animationDelay: `${i * 0.2}s` }"></span>
            </div>
        </div>

    </div>
</template>
