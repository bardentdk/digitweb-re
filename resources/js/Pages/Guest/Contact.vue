<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Envelope, Phone, MapPin, PaperPlaneRight, CircleNotch } from '@phosphor-icons/vue';

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: ''
});

const submit = () => {
    // Tu pourras créer une route POST /contact plus tard pour gérer l'envoi mail
    console.log('Envoi du message...');
    // form.post('/contact'); 
};
</script>

<template>
    <MainLayout title="Contactez-nous">
        <div class="min-h-screen pt-24 pb-12 px-6 flex flex-col justify-center relative">
            
            <div class="absolute top-0 right-0 w-[50vw] h-[50vw] bg-brand-primary/5 rounded-full blur-[120px] pointer-events-none"></div>

            <div class="max-w-7xl mx-auto w-full grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
                
                <div class="space-y-10">
                    <div>
                        <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">Parlons de votre <span class="text-brand-primary">vision.</span></h1>
                        <p class="text-slate-400 text-lg leading-relaxed">
                            Vous avez un projet ambitieux ? Nous avons l'expertise technique. 
                            Discutons-en autour d'un café à Saint-Denis ou en visio.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center text-white shrink-0">
                                <MapPin class="w-6 h-6" />
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-lg">Nos Bureaux</h3>
                                <p class="text-slate-400">14 Rue de la Technopole<br>97490 Saint-Denis, La Réunion</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center text-white shrink-0">
                                <Envelope class="w-6 h-6" />
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-lg">Email</h3>
                                <a href="mailto:hello@digitweb.re" class="text-brand-primary hover:underline">hello@digitweb.re</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center text-white shrink-0">
                                <Phone class="w-6 h-6" />
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-lg">Téléphone</h3>
                                <p class="text-slate-400">+262 692 00 00 00</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-3xl shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-primary to-blue-600"></div>
                    
                    <h2 class="text-2xl font-bold text-white mb-6">Envoyer un message</h2>

                    <form @submit.prevent="submit" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">Nom</label>
                                <input v-model="form.name" type="text" class="w-full bg-black/20 border border-white/10 rounded-lg p-3 text-white focus:border-brand-primary outline-none transition-colors">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">Email</label>
                                <input v-model="form.email" type="email" class="w-full bg-black/20 border border-white/10 rounded-lg p-3 text-white focus:border-brand-primary outline-none transition-colors">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-500 uppercase">Sujet</label>
                            <select v-model="form.subject" class="w-full bg-black/20 border border-white/10 rounded-lg p-3 text-white focus:border-brand-primary outline-none transition-colors appearance-none">
                                <option value="" disabled>Je souhaite...</option>
                                <option value="devis">Obtenir un devis personnalisé</option>
                                <option value="partenariat">Proposer un partenariat</option>
                                <option value="emploi">Postuler (Recrutement)</option>
                                <option value="autre">Autre demande</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-500 uppercase">Message</label>
                            <textarea v-model="form.message" rows="4" class="w-full bg-black/20 border border-white/10 rounded-lg p-3 text-white focus:border-brand-primary outline-none transition-colors"></textarea>
                        </div>

                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="w-full py-4 bg-brand-primary hover:bg-brand-primary/90 text-white font-bold rounded-xl flex items-center justify-center gap-2 transition-all shadow-lg shadow-brand-primary/20"
                        >
                            <CircleNotch v-if="form.processing" class="animate-spin w-5 h-5" />
                            <span v-else class="flex items-center gap-2">Envoyer <PaperPlaneRight weight="fill" /></span>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </MainLayout>
</template>