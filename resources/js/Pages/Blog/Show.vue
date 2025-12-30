<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Link, Head } from '@inertiajs/vue3';
import { PhArrowLeft, PhUser, PhCalendarBlank, PhShareNetwork } from '@phosphor-icons/vue';

defineProps({
    post: Object
});
</script>

<template>
    <MainLayout :title="post.seo_title || post.title">
        <Head>
            <meta name="description" :content="post.seo_description || post.excerpt" />
        </Head>

        <article class="min-h-screen pb-20">
            <div class="pt-32 pb-16 bg-gradient-to-b from-brand-black to-slate-900 border-b border-white/5 relative overflow-hidden">
                 <div class="absolute top-0 left-0 w-full h-full bg-[url('/img/grid-pattern.svg')] opacity-10"></div>
                 
                 <div class="max-w-4xl mx-auto px-6 relative z-10 text-center">
                    <Link :href="route('blog.index')" class="inline-flex items-center gap-2 text-slate-400 hover:text-white mb-8 transition-colors text-sm">
                        <PhArrowLeft /> Retour au blog
                    </Link>

                    <div class="flex items-center justify-center gap-4 text-xs font-mono text-brand-primary mb-6">
                        <span v-for="tag in post.tags" :key="tag" class="px-2 py-1 bg-brand-primary/10 rounded border border-brand-primary/20">
                            #{{ tag }}
                        </span>
                    </div>

                    <h1 class="text-3xl md:text-5xl font-bold text-white mb-8 leading-tight">
                        {{ post.title }}
                    </h1>

                    <div class="flex items-center justify-center gap-8 text-sm text-slate-400">
                        <div class="flex items-center gap-2">
                            <PhUser weight="fill" /> <span>{{ post.author.name }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <PhCalendarBlank weight="fill" /> <span>{{ new Date(post.published_at).toLocaleDateString() }}</span>
                        </div>
                    </div>
                 </div>
            </div>

            <div class="max-w-3xl mx-auto px-6 py-16">
                <div class="prose prose-invert prose-lg max-w-none prose-headings:font-bold prose-headings:text-white prose-p:text-slate-300 prose-a:text-brand-primary prose-code:text-brand-primary prose-pre:bg-black/50 prose-pre:border prose-pre:border-white/10">
                    <div v-html="post.content"></div>
                </div>
            </div>

            <div class="max-w-3xl mx-auto px-6 pt-8 border-t border-white/10 flex justify-between items-center">
                <span class="text-slate-500 text-sm">Vous avez aimé cet article ?</span>
                <button class="flex items-center gap-2 text-white hover:text-brand-primary transition-colors">
                    <PhShareNetwork class="w-5 h-5" /> Partager
                </button>
            </div>
        </article>
    </MainLayout>
</template>