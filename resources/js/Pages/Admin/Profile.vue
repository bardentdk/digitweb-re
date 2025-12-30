<script setup>
import { useForm, Head } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { PhUser, PhEnvelope, PhLockKey, PhFloppyDisk } from '@phosphor-icons/vue';

const props = defineProps({
    user: Object,
    status: String,
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('admin.profile.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Mon Profil" />

    <MainLayout>
        <div class="pt-24 pb-12 px-6 max-w-4xl mx-auto">
            
            <h1 class="text-3xl font-bold text-white mb-8">Mon Profil Admin</h1>

            <div class="glass-panel p-8 rounded-xl border border-white/5 bg-slate-900/50 backdrop-blur-md">
                
                <form @submit.prevent="submit" class="space-y-6">
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Nom complet</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                                <PhUser size="20" />
                            </div>
                            <input 
                                v-model="form.name"
                                type="text" 
                                class="w-full pl-10 bg-slate-800 border border-slate-700 rounded-lg text-white p-3 focus:ring-2 focus:ring-brand-primary focus:border-transparent outline-none transition-all"
                            />
                        </div>
                        <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Adresse Email (Admin)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                                <PhEnvelope size="20" />
                            </div>
                            <input 
                                v-model="form.email"
                                type="email" 
                                class="w-full pl-10 bg-slate-800 border border-slate-700 rounded-lg text-white p-3 focus:ring-2 focus:ring-brand-primary focus:border-transparent outline-none transition-all"
                            />
                        </div>
                        <p class="text-xs text-slate-500 mt-1">C'est sur cette adresse que vous recevrez les notifications de devis.</p>
                        <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</div>
                    </div>

                    <div class="border-t border-white/10 my-6"></div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-400 mb-2">Nouveau mot de passe</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                                    <PhLockKey size="20" />
                                </div>
                                <input 
                                    v-model="form.password"
                                    type="password" 
                                    placeholder="Laisser vide pour ne pas changer"
                                    class="w-full pl-10 bg-slate-800 border border-slate-700 rounded-lg text-white p-3 focus:ring-2 focus:ring-brand-primary focus:border-transparent outline-none transition-all"
                                />
                            </div>
                            <div v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-400 mb-2">Confirmer mot de passe</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                                    <PhLockKey size="20" />
                                </div>
                                <input 
                                    v-model="form.password_confirmation"
                                    type="password" 
                                    class="w-full pl-10 bg-slate-800 border border-slate-700 rounded-lg text-white p-3 focus:ring-2 focus:ring-brand-primary focus:border-transparent outline-none transition-all"
                                />
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="bg-brand-primary hover:bg-sky-500 text-white font-bold py-3 px-6 rounded-lg transition-all flex items-center gap-2 disabled:opacity-50"
                        >
                            <PhFloppyDisk size="20" weight="bold" />
                            <span v-if="form.processing">Sauvegarde...</span>
                            <span v-else>Enregistrer les modifications</span>
                        </button>
                    </div>

                    <div v-if="form.recentlySuccessful" class="text-green-400 text-center text-sm font-bold mt-2 animate-pulse">
                        Profil mis à jour !
                    </div>

                </form>
            </div>
        </div>
    </MainLayout>
</template>