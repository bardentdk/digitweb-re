<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { PhCurrencyEur, PhUsers, PhTrendUp, PhClock } from '@phosphor-icons/vue';

// Données statiques pour l'instant (à dynamiser plus tard avec un AdminController)
const stats = [
    { label: 'Revenu Mensuel', value: '12,450 €', icon: PhCurrencyEur, color: 'text-emerald-400', bg: 'bg-emerald-400/10' },
    { label: 'Nouveaux Clients', value: '+18', icon: PhUsers, color: 'text-blue-400', bg: 'bg-blue-400/10' },
    { label: 'Taux Conversion', value: '24.5%', icon: PhTrendUp, color: 'text-brand-primary', bg: 'bg-brand-primary/10' },
    { label: 'Devis en attente', value: '7', icon: PhClock, color: 'text-orange-400', bg: 'bg-orange-400/10' },
];
</script>

<template>
    <AdminLayout>
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-white">Vue d'ensemble</h1>
            <p class="text-slate-400 text-sm">Bienvenue dans le cockpit de pilotage Digitweb.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div v-for="stat in stats" :key="stat.label" class="bg-[#0f172a] p-6 rounded-xl border border-white/5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" :class="stat.bg">
                    <component :is="stat.icon" weight="fill" class="w-6 h-6" :class="stat.color" />
                </div>
                <div>
                    <div class="text-2xl font-bold text-white font-mono">{{ stat.value }}</div>
                    <div class="text-xs text-slate-500 uppercase font-semibold">{{ stat.label }}</div>
                </div>
            </div>
        </div>

        <div class="bg-[#0f172a] rounded-xl border border-white/5 p-8 text-center border-dashed">
            <p class="text-slate-500">Les graphiques de performance seront intégrés ici.</p>
        </div>
    </AdminLayout>
</template>