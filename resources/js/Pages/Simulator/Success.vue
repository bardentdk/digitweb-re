<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { PhPaperPlaneTilt, PhEnvelopeOpen, PhHouse } from '@phosphor-icons/vue';
</script>

<template>
    <Head title="Devis envoyé" />

    <div class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
        <div class="max-w-lg w-full bg-white rounded-2xl shadow-xl p-8 text-center border border-slate-100">
            
            <div class="mb-6 flex justify-center">
                <div class="rounded-full bg-sky-100 p-5 animate-pulse">
                    <PhPaperPlaneTilt :size="54" weight="fill" class="text-brand-primary" />
                </div>
            </div>

            <h1 class="text-2xl font-bold text-slate-800 mb-3">Estimation envoyée ! 🚀</h1>
            
            <p class="text-slate-600 mb-8 leading-relaxed">
                Votre simulation a bien été prise en compte.<br>
                Une proposition détaillée vient de vous être envoyée par email.
            </p>

            <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 mb-8 text-left flex gap-4">
                <div class="bg-white p-2 rounded-lg h-fit shadow-sm">
                    <PhEnvelopeOpen :size="24" class="text-blue-500" />
                </div>
                <div>
                    <h3 class="font-bold text-slate-700 text-sm mb-1">Prochaine étape :</h3>
                    <p class="text-xs text-slate-500 leading-snug">
                        1. Ouvrez l'email que vous venez de recevoir.<br>
                        2. Cliquez sur le lien pour consulter le PDF.<br>
                        3. Signez le devis en ligne pour lancer le projet.
                    </p>
                </div>
            </div>

            <Link 
                href="/" 
                class="inline-flex items-center gap-2 text-slate-500 hover:text-brand-primary font-semibold transition-colors text-sm"
            >
                <PhHouse :size="18" />
                Retour à l'accueil
            </Link>

        </div>
    </div>
</template>