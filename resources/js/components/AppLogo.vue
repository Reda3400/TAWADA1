<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
</script>
<template>
  <Link href="/" class="flex items-center gap-2.5 group">
    <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-gradient-to-tr from-[#0085CC] to-[#F4B942] shadow-lg group-hover:shadow-[#0085CC]/40 transition-all duration-300">
      <AppLogoIcon class="w-5 h-5 text-white" />
    </div>
    <span class="text-xl font-black tracking-tighter text-foreground">TAWADA.</span>
  </Link>
</template>
