<script setup>
import { computed } from 'vue';
import { PhCheckCircle } from '@phosphor-icons/vue';

const props = defineProps({
    selected: Boolean,
    title: String,
    description: String,
    price: Number,
    isFeature: Boolean // Si true, affiche le prix comme "+ XXX€"
});

defineEmits(['select']);
</script>

<template>
    <div 
        @click="$emit('select')"
        class="group relative p-6 rounded-2xl border cursor-pointer transition-all duration-300 overflow-hidden"
        :class="[
            selected 
                ? 'bg-brand-primary/10 border-brand-primary shadow-[0_0_30px_rgba(14,165,233,0.2)]' 
                : 'bg-white/5 border-white/10 hover:border-white/30 hover:bg-white/10'
        ]"
    >
        <div class="absolute top-4 right-4 text-brand-primary transition-transform duration-300" :class="selected ? 'scale-100' : 'scale-0'">
            <PhCheckCircle weight="fill" class="w-6 h-6" />
        </div>

        <div class="flex flex-col h-full justify-between gap-4">
            <div>
                <div class="mb-3 text-brand-primary group-hover:scale-110 transition-transform duration-500 origin-left">
                    <slot name="icon" />
                </div>
                <h3 class="text-lg font-bold text-white mb-1">{{ title }}</h3>
                <p class="text-sm text-slate-400 leading-relaxed">{{ description }}</p>
            </div>
            
            <div class="pt-4 border-t border-white/5">
                <span class="text-sm font-mono text-brand-primary">
                    {{ isFeature ? '+' : '' }}{{ price }} €
                </span>
            </div>
        </div>
    </div>
</template>