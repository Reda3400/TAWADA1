<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Welcome back',
        description: 'Log in to your TAWADA account to access your journeys',
    },
});

defineProps<{ status?: string; canResetPassword: boolean }>();
</script>

<template>
    <Head title="Log In — TAWADA" />

    <div v-if="status" class="mb-4 text-center text-sm font-semibold text-green-600 bg-green-50 rounded-xl p-3">{{ status }}</div>

    <Form v-bind="store.form()" :reset-on-success="['password']" v-slot="{ errors, processing }" class="flex flex-col gap-5">
        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-slate-700">Email address</label>
            <Input id="email" type="email" name="email" required autofocus autocomplete="email" placeholder="you@example.com"
                class="h-12 rounded-xl border-slate-200 px-4 focus:border-[#0085CC] focus:ring-2 focus:ring-[#0085CC]/20 transition-all text-base"/>
            <InputError :message="errors.email" />
        </div>

        <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between">
                <label class="text-sm font-bold text-slate-700">Password</label>
                <TextLink v-if="canResetPassword" :href="request()" class="text-sm font-semibold text-black hover:text-[#0085CC] transition-colors">Forgot password?</TextLink>
            </div>
            <PasswordInput id="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                class="h-12 rounded-xl border-slate-200 px-4 focus:border-[#0085CC] focus:ring-2 focus:ring-[#0085CC]/20 transition-all text-base"/>
            <InputError :message="errors.password" />
        </div>

        <button type="submit" :disabled="processing"
            class="mt-2 w-full h-14 bg-[#0F172A] hover:bg-[#0085CC] text-white font-bold text-base rounded-xl shadow-lg hover:shadow-[#0085CC]/30 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed disabled:translate-y-0">
            <Spinner v-if="processing" />
            {{ processing ? 'Logging in...' : 'Log In to TAWADA' }}
        </button>

        <div class="text-center text-sm text-slate-500 pt-2">
            Don't have an account?
            <TextLink :href="register()" class="text-black font-bold hover:text-[#0085CC] transition-colors ml-1">Create one free →</TextLink>
        </div>
    </Form>
</template>
