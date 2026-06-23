<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{ passwordRules: string }>();

defineOptions({
    layout: {
        title: 'Start Your Journey',
        description: 'Create your free TAWADA account and discover Morocco with AI',
    },
});
</script>

<template>
    <Head title="Sign Up — TAWADA" />

    <Form v-bind="store.form()" :reset-on-success="['password','password_confirmation']" v-slot="{ errors, processing }" class="flex flex-col gap-5">

        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-slate-700">Full Name</label>
            <Input id="name" type="text" required autofocus autocomplete="name" name="name" placeholder="Your full name"
                class="h-12 rounded-xl border-slate-200 px-4 focus:border-[#0085CC] focus:ring-2 focus:ring-[#0085CC]/20 transition-all text-base"/>
            <InputError :message="errors.name" />
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-slate-700">Email address</label>
            <Input id="email" type="email" required autocomplete="email" name="email" placeholder="you@example.com"
                class="h-12 rounded-xl border-slate-200 px-4 focus:border-[#0085CC] focus:ring-2 focus:ring-[#0085CC]/20 transition-all text-base"/>
            <InputError :message="errors.email" />
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-slate-700">Password</label>
            <PasswordInput id="password" required autocomplete="new-password" name="password" placeholder="Create a strong password" :passwordrules="passwordRules"
                class="h-12 rounded-xl border-slate-200 px-4 focus:border-[#0085CC] focus:ring-2 focus:ring-[#0085CC]/20 transition-all text-base"/>
            <InputError :message="errors.password" />
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-slate-700">Confirm Password</label>
            <PasswordInput id="password_confirmation" required autocomplete="new-password" name="password_confirmation" placeholder="Repeat your password" :passwordrules="passwordRules"
                class="h-12 rounded-xl border-slate-200 px-4 focus:border-[#0085CC] focus:ring-2 focus:ring-[#0085CC]/20 transition-all text-base"/>
            <InputError :message="errors.password_confirmation" />
        </div>

        <button type="submit" :disabled="processing" data-test="register-user-button"
            class="mt-2 w-full h-14 bg-[#0085CC] hover:bg-[#0070AC] text-white font-bold text-base rounded-xl shadow-lg shadow-[#0085CC]/30 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed disabled:translate-y-0">
            <Spinner v-if="processing" />
            {{ processing ? 'Creating account...' : 'Start Your Journey →' }}
        </button>

        <div class="text-center text-sm text-slate-500 pt-2">
            Already have an account?
            <TextLink :href="login()" class="text-black font-bold hover:text-[#0085CC] transition-colors ml-1">Log in →</TextLink>
        </div>
    </Form>
</template>
