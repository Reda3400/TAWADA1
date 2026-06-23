<script setup lang="ts">
import type { HTMLAttributes } from 'vue';
defineOptions({ inheritAttrs: false });
type Props = { className?: HTMLAttributes['class'] };
defineProps<Props>();
</script>
<template>
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 44 46" :class="className" v-bind="$attrs">
    <defs>
      <linearGradient id="gil" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0%" stop-color="#0085CC"/>
        <stop offset="100%" stop-color="#F4B942"/>
      </linearGradient>
    </defs>
    <circle cx="22" cy="23" r="21" stroke="url(#gil)" stroke-width="3" fill="none"/>
    <circle cx="22" cy="23" r="9" fill="url(#gil)" opacity="0.15"/>
    <circle cx="22" cy="23" r="3.5" fill="url(#gil)"/>
    <line x1="22" y1="2" x2="22" y2="9" stroke="#0085CC" stroke-width="3" stroke-linecap="round"/>
    <line x1="22" y1="37" x2="22" y2="44" stroke="#0085CC" stroke-width="3" stroke-linecap="round"/>
    <line x1="1" y1="23" x2="8" y2="23" stroke="#0085CC" stroke-width="3" stroke-linecap="round"/>
    <line x1="36" y1="23" x2="43" y2="23" stroke="#0085CC" stroke-width="3" stroke-linecap="round"/>
    <line x1="6.5" y1="7.5" x2="11.5" y2="12.5" stroke="#F4B942" stroke-width="2.5" stroke-linecap="round"/>
    <line x1="32.5" y1="33.5" x2="37.5" y2="38.5" stroke="#F4B942" stroke-width="2.5" stroke-linecap="round"/>
    <line x1="37.5" y1="7.5" x2="32.5" y2="12.5" stroke="#F4B942" stroke-width="2.5" stroke-linecap="round"/>
    <line x1="11.5" y1="33.5" x2="6.5" y2="38.5" stroke="#F4B942" stroke-width="2.5" stroke-linecap="round"/>
  </svg>
</template>
