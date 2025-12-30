<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Link, Head } from '@inertiajs/vue3';
import { PhCalendarBlank, PhTag, PhArrowRight } from '@phosphor-icons/vue';

defineProps({
    posts: Object
});
</script>

<template>
    <MainLayout title="Blog Tech & Insights">
        <div class="py-20 max-w-7xl mx-auto px-6">
            
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">Insights & <span class="text-brand-primary">Engineering</span></h1>
                <p class="text-xl text-slate-400">
                    Découvrez nos retours d'expérience sur Laravel, Vue.js et l'écosystème digital à La Réunion.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <article 
                    v-for="post in posts.data" 
                    :key="post.id" 
                    class="group flex flex-col h-full bg-white/5 border border-white/10 rounded-2xl overflow-hidden hover:bg-white/10 transition-colors duration-300"
                >
                    <div class="h-48 w-full bg-gradient-to-br from-slate-800 to-black relative overflow-hidden">
                        <img 
                            v-if="post.featured_image_path" 
                            :src="post.featured_image_path" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        />
                        <div v-else class="absolute inset-0 flex items-center justify-center text-slate-700 font-mono text-4xl font-bold opacity-20">
                            DIGITWEB
                        </div>
                    </div>

                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-center gap-4 text-xs text-slate-500 mb-4 font-mono">
                            <span class="flex items-center gap-1"><PhCalendarBlank /> {{ new Date(post.published_at).toLocaleDateString() }}</span>
                            <span v-if="post.tags" class="flex items-center gap-1 text-brand-primary"><PhTag /> {{ post.tags[0] }}</span>
                        </div>

                        <h2 class="text-xl font-bold text-white mb-3 group-hover:text-brand-primary transition-colors line-clamp-2">
                            <Link :href="route('blog.show', post.slug)">
                                {{ post.title }}
                            </Link>
                        </h2>

                        <p class="text-slate-400 text-sm leading-relaxed mb-6 line-clamp-3">
                            {{ post.excerpt }}
                        </p>

                        <div class="mt-auto pt-6 border-t border-white/5">
                            <Link :href="route('blog.show', post.slug)" class="flex items-center gap-2 text-sm font-bold text-white group-hover:gap-3 transition-all">
                                Lire l'article <PhArrowRight class="text-brand-primary" />
                            </Link>
                        </div>
                    </div>
                </article>
            </div>

            <div v-if="posts.data.length === 0" class="text-center py-20">
                <p class="text-slate-500">Nos rédacteurs peaufinent les premiers articles...</p>
            </div>

        </div>
    </MainLayout>
</template>