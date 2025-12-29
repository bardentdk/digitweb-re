<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { PhWarning, PhHouse } from '@phosphor-icons/vue';

const props = defineProps({ status: Number });

const title = {
    503: 'Service Indisponible',
    500: 'Erreur Serveur',
    404: 'Page Introuvable',
    403: 'Accès Interdit',
}[props.status] || 'Erreur Inconnue';

const description = {
    503: 'Nos systèmes sont en maintenance. Veuillez réessayer plus tard.',
    500: 'Une anomalie critique est survenue dans la matrice.',
    404: 'Le lien que vous avez suivi semble brisé ou la page a été déplacée.',
    403: 'Vos accréditations ne vous permettent pas d\'accéder à cette zone sécurisée.',
}[props.status] || 'Une erreur inattendue s\'est produite.';
</script>

<template>
    <Head :title="title" />
    <div class="min-h-screen bg-[#0f172a] flex items-center justify-center p-6 relative overflow-hidden">
        
        <div class="absolute inset-0 flex items-center justify-center opacity-5 pointer-events-none select-none overflow-hidden">
            <span class="text-[40vw] font-bold text-white leading-none font-mono">{{ status }}</span>
        </div>

        <div class="relative z-10 max-w-lg text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-white/5 border border-white/10 mb-8 animate-bounce">
                <PhWarning class="w-10 h-10 text-brand-primary" weight="duotone" />
            </div>

            <h1 class="text-6xl font-bold text-white mb-4 font-mono">{{ status }}</h1>
            <h2 class="text-2xl font-bold text-brand-primary mb-6">{{ title }}</h2>
            <p class="text-slate-400 mb-10 text-lg leading-relaxed">{{ description }}</p>

            <Link href="/" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-[#0f172a] font-bold rounded-full hover:bg-slate-200 transition-colors shadow-lg shadow-white/10">
                <PhHouse weight="fill" class="w-5 h-5" /> Retour à la base
            </Link>
        </div>
    </div>
</template>