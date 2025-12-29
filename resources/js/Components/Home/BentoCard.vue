<script setup>
import { ref } from 'vue';

const props = defineProps({
    title: String,
    subtitle: String,
    delay: { type: Number, default: 0 }
});

const cardRef = ref(null);

// Effet de suivi de la souris pour la lueur (Mouse Follower Glow)
const handleMouseMove = (e) => {
    const rect = cardRef.value.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    cardRef.value.style.setProperty('--mouse-x', `${x}px`);
    cardRef.value.style.setProperty('--mouse-y', `${y}px`);
};
</script>

<template>
    <div 
        ref="cardRef"
        @mousemove="handleMouseMove"
        class="bento-card group relative overflow-hidden rounded-3xl bg-white/5 border border-white/10 p-8 backdrop-blur-sm transition-transform duration-500 hover:-translate-y-1"
        :style="{ transitionDelay: `${delay}ms` }"
    >
        <div class="pointer-events-none absolute -inset-px opacity-0 group-hover:opacity-100 transition-opacity duration-300"
             style="background: radial-gradient(600px circle at var(--mouse-x) var(--mouse-y), rgba(14, 165, 233, 0.15), transparent 40%);">
        </div>

        <div class="relative z-10 h-full flex flex-col">
            <div class="mb-4 text-brand-primary">
                <slot name="icon" />
            </div>
            <h3 class="text-xl font-bold text-white mb-2">{{ title }}</h3>
            <p class="text-sm text-slate-400 leading-relaxed">{{ subtitle }}</p>
            
            <div class="mt-auto pt-6 flex justify-end opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform group-hover:translate-x-0 translate-x-4">
                <slot name="action" />
            </div>
        </div>

        <div class="absolute inset-0 z-0 opacity-20 mix-blend-overlay group-hover:opacity-30 transition-opacity">
            <slot name="bg" />
        </div>
    </div>
</template>

<style scoped>
.bento-card::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    border-radius: 24px;
    padding: 1px;
    background: linear-gradient(to bottom right, rgba(255,255,255,0.1), rgba(255,255,255,0.02));
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    pointer-events: none;
}
</style>