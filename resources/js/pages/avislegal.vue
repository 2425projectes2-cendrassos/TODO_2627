<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { about, legal } from '@/routes';
</script>

<template>

    <Head title="Avís legal" />

    <main class="flex min-h-screen flex-col items-center justify-center gap-6 bg-background p-6 text-foreground">

        <h1 class="text-4xl font-bold">
            Avís legal
        </h1>

        <p class="max-w-xl text-center leading-relaxed text-muted-foreground">
            lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>


        <Link href="/" class="rounded-lg bg-primary px-6 py-3 text-primary-foreground hover:opacity-90">
            Tornar a l'inici
        </Link>

        <footer class="absolute bottom-0 flex gap-4 p-4 text-sm text-muted-foreground">
            <Link href="/about" class="hover:underline">
                Qui som
            </Link>

            <span>·</span>

            <Link :href="legal()" class="hover:underline">
                Avís legal
            </Link>
        </footer>

    </main>
</template>
