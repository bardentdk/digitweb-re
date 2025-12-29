<script setup>
import { Link, Head } from '@inertiajs/vue3';
import { 
    PhSquaresFour, PhUsers, PhFileText, PhTicket, PhChatCircleDots, PhSignOut 
} from '@phosphor-icons/vue';

const menu = [
    { label: 'Dashboard', route: 'admin.dashboard', icon: PhSquaresFour },
    { label: 'Projets & Clients', route: 'admin.dashboard', icon: PhUsers }, // Placeholder route
    { label: 'Devis', route: 'admin.dashboard', icon: PhFileText },
    { label: 'Support Tickets', route: 'admin.tickets.index', icon: PhTicket },
    { label: 'Blog', route: 'admin.dashboard', icon: PhChatCircleDots },
];
</script>

<template>
    <div class="min-h-screen bg-[#0b0f19] flex">
        <Head title="Digitweb Admin" />

        <aside class="w-64 border-r border-white/5 bg-[#0f172a] flex flex-col fixed h-full z-20">
            <div class="p-6 border-b border-white/5">
                <div class="text-xl font-bold text-white tracking-tight">
                    Digitweb<span class="text-brand-primary">.OS</span>
                </div>
                <div class="text-xs text-slate-500 mt-1 font-mono">v2.0.0 (Laravel 12)</div>
            </div>

            <nav class="flex-1 p-4 space-y-1">
                <Link 
                    v-for="item in menu" 
                    :key="item.label"
                    :href="route(item.route)"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors"
                    :class="route().current(item.route) ? 'bg-brand-primary/10 text-brand-primary' : 'text-slate-400 hover:text-white hover:bg-white/5'"
                >
                    <component :is="item.icon" weight="duotone" class="w-5 h-5" />
                    {{ item.label }}
                </Link>
            </nav>

            <div class="p-4 border-t border-white/5">
                <Link 
                    href="/logout" 
                    method="post" 
                    as="button" 
                    class="flex items-center gap-3 px-4 py-3 w-full text-left rounded-lg text-sm font-medium text-red-400 hover:bg-red-500/10 transition-colors"
                >
                    <PhSignOut class="w-5 h-5" /> Déconnexion
                </Link>
            </div>
        </aside>

        <main class="flex-1 ml-64 p-8 overflow-y-auto">
            <slot />
        </main>
    </div>
</template>