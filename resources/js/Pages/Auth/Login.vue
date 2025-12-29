<script setup>
import { useForm, Head } from '@inertiajs/vue3';
import { PhLockKey, PhEnvelopeSimple, PhCircleNotch } from '@phosphor-icons/vue';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Connexion Espace Client" />

    <div class="min-h-screen flex items-center justify-center bg-brand-black relative overflow-hidden">
        
        <div class="absolute top-[-20%] left-[-10%] w-[50vw] h-[50vw] bg-brand-primary/10 rounded-full blur-[100px] animate-float"></div>
        <div class="absolute bottom-[-20%] right-[-10%] w-[40vw] h-[40vw] bg-purple-500/10 rounded-full blur-[100px] animate-float" style="animation-delay: -2s"></div>

        <div class="w-full max-w-md p-8 relative z-10">
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-brand-primary to-blue-600 text-white font-mono text-2xl font-bold mb-4 shadow-[0_0_30px_rgba(14,165,233,0.3)]">
                    D
                </div>
                <h1 class="text-2xl font-bold text-white">Espace Client</h1>
                <p class="text-slate-400 text-sm mt-2">Gérez vos projets Digitweb en toute sécurité</p>
            </div>

            <form @submit.prevent="submit" class="glass-panel p-8 rounded-2xl space-y-6">
                
                <div class="space-y-2">
                    <label class="text-xs font-semibold text-slate-300 uppercase tracking-wider">Email</label>
                    <div class="relative">
                        <PhEnvelopeSimple class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 w-5 h-5" />
                        <input 
                            v-model="form.email"
                            type="email" 
                            required
                            class="w-full bg-white/5 border border-white/10 rounded-lg py-3 pl-10 pr-4 text-white placeholder-slate-600 focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all outline-none"
                            placeholder="votre@email.com"
                        >
                    </div>
                    <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</div>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-semibold text-slate-300 uppercase tracking-wider">Mot de passe</label>
                    <div class="relative">
                        <PhLockKey class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 w-5 h-5" />
                        <input 
                            v-model="form.password"
                            type="password" 
                            required
                            class="w-full bg-white/5 border border-white/10 rounded-lg py-3 pl-10 pr-4 text-white placeholder-slate-600 focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all outline-none"
                            placeholder="••••••••"
                        >
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-400 hover:text-white transition-colors">
                        <input v-model="form.remember" type="checkbox" class="rounded bg-white/10 border-white/20 text-brand-primary focus:ring-offset-brand-black">
                        <span>Se souvenir de moi</span>
                    </label>
                    <a href="#" class="text-brand-primary hover:underline">Mot de passe oublié ?</a>
                </div>

                <button 
                    type="submit" 
                    :disabled="form.processing"
                    class="w-full bg-brand-primary hover:bg-brand-primary/90 text-white font-bold py-3 rounded-xl transition-all flex justify-center items-center gap-2 shadow-lg shadow-brand-primary/20"
                >
                    <PhCircleNotch v-if="form.processing" class="animate-spin w-5 h-5" />
                    <span v-else>Connexion sécurisée</span>
                </button>
            </form>
            
            <p class="text-center text-xs text-slate-500 mt-8">
                &copy; {{ new Date().getFullYear() }} Digitweb Architecture.
            </p>
        </div>
    </div>
</template>