<script setup>
import { Link } from '@inertiajs/vue3';
import { PhEnvelope, PhMapPin, PhPhone, PhGithubLogo, PhLinkedinLogo, PhInstagramLogo } from '@phosphor-icons/vue';

const currentYear = new Date().getFullYear();
</script>

<template>
    <footer class="bg-brand-black border-t border-white/5 pt-16 pb-8 relative overflow-hidden">
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[800px] h-[300px] bg-brand-primary/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                
                <div class="space-y-4">
                    <div class="flex items-center gap-2 text-2xl font-bold">
                        <div class="w-6 h-6 bg-brand-primary rounded-sm"></div>
                        <span>Digitweb<span class="text-slate-500">.re</span></span>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Architecture digitale haute performance pour les entreprises ambitieuses de La Réunion et de l'Océan Indien.
                    </p>
                    <div class="flex gap-4 pt-2">
                        <a href="#" class="text-slate-400 hover:text-white transition-colors"><PhLinkedinLogo class="w-6 h-6" /></a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors"><PhGithubLogo class="w-6 h-6" /></a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors"><PhInstagramLogo class="w-6 h-6" /></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-6">Agence</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li><Link href="/" class="hover:text-brand-primary transition-colors">À propos</Link></li>
                        <li><Link href="/" class="hover:text-brand-primary transition-colors">Nos Services</Link></li>
                        <li><Link href="/" class="hover:text-brand-primary transition-colors">Carrières</Link></li>
                        <li><Link href="/" class="hover:text-brand-primary transition-colors">Blog Tech</Link></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-6">Contact</h4>
                    <ul class="space-y-4 text-sm text-slate-400">
                        <li class="flex items-start gap-3">
                            <PhMapPin class="w-5 h-5 text-brand-primary shrink-0" />
                            <span>Saint-Denis, La Réunion<br>Technopole</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <PhEnvelope class="w-5 h-5 text-brand-primary shrink-0" />
                            <a href="mailto:hello@digitweb.re" class="hover:text-white">hello@digitweb.re</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <PhPhone class="w-5 h-5 text-brand-primary shrink-0" />
                            <a href="tel:+26212345678" class="hover:text-white">+262 692 00 00 00</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-6">Restez connecté</h4>
                    <p class="text-xs text-slate-500 mb-4">Recevez nos insights sur le web 3.0 et l'UX Design.</p>
                    <form @submit.prevent class="flex flex-col gap-2">
                        <input 
                            type="email" 
                            placeholder="votre@email.com" 
                            class="bg-white/5 border border-white/10 rounded-lg px-4 py-2 text-sm text-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all placeholder:text-slate-600"
                        >
                        <button type="submit" class="bg-white text-brand-black font-semibold text-sm py-2 rounded-lg hover:bg-slate-200 transition-colors">
                            S'inscrire
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-600 font-mono">
                <p>&copy; {{ currentYear }} Digitweb SARL. Tous droits réservés.</p>
                <div class="flex gap-6">
                    <Link href="#" class="hover:text-slate-400">Mentions Légales</Link>
                    <Link href="#" class="hover:text-slate-400">CGV</Link>
                    <Link href="#" class="hover:text-slate-400">Confidentialité</Link>
                </div>
            </div>
        </div>
    </footer>
</template>