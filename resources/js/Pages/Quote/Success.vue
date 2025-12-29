<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { PhCheckCircle, PhHouse, PhEnvelopeSimple } from '@phosphor-icons/vue';
</script>

<template>
    <Head title="Signature confirmée" />

    <div class="min-h-screen bg-slate-900 flex items-center justify-center p-6">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl p-8 text-center relative overflow-hidden">
            
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-brand-primary to-blue-600"></div>

            <div class="mb-6 flex justify-center">
                <div class="rounded-full bg-green-100 p-4 animate-bounce-slow">
                    <PhCheckCircle :size="64" weight="fill" class="text-green-500" />
                </div>
            </div>

            <h1 class="text-2xl font-bold text-slate-800 mb-2">Félicitations !</h1>
            <p class="text-slate-600 mb-6 leading-relaxed">
                Votre devis a été signé électroniquement avec succès.
                <br>
                Nous sommes ravis de collaborer avec vous sur ce projet.
            </p>

            <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 mb-8 text-left flex items-start gap-3">
                <PhEnvelopeSimple :size="24" class="text-brand-primary mt-1 shrink-0" />
                <div>
                    <h3 class="font-bold text-slate-700 text-sm">Vérifiez vos emails</h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Une copie du devis signé (PDF) ainsi que la confirmation de votre accord viennent de vous être envoyés.
                    </p>
                </div>
            </div>

            <Link 
                href="/" 
                class="w-full inline-flex justify-center items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200"
            >
                <PhHouse :size="20" weight="bold" />
                Retour à l'accueil
            </Link>

        </div>
    </div>
</template>

<style scoped>
.animate-bounce-slow {
    animation: bounce 2s infinite;
}
@keyframes bounce {
    0%, 100% { transform: translateY(-5%); animation-timing-function: cubic-bezier(0.8, 0, 1, 1); }
    50% { transform: translateY(0); animation-timing-function: cubic-bezier(0, 0, 0.2, 1); }
}
</style>