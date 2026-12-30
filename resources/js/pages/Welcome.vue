<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard} from '@/routes';
import {login,register , about,legal} from '@/routes';
</script>

<template>
    <Head title="Gestor de tasques"/>
        
    <main class="flex min-h-screen flex-col items-center justify-center gap-6 bg-background text-foreground">

        <h1 class="text-4xl font-bold">
            Gestor de tasques
        </h1>

        <p class="text-muted-foreground">
            Organitza i gestiona les teves tasques.
        </p>

        <div class="flex gap-4">
            <Link
                href="/tasks"
                class="rounded-lg bg-primary px-6 py-3 text-primary-foreground hover:opacity-90"
            >
                Veure les teves tasques
            </Link>

            <Link
                :href="register()"
                class="rounded-lg border border-border px-6 py-3 hover:bg-muted"
            >
                Donar-se d'alta
            </Link>
        </div>
    
    <footer class="absolute bottom-0 flex gap-4 p-4 text-sm text-muted-foreground">
    <Link :href="login()" class="hover:underline">
        Iniciar sessió
    </Link>

    <span>·</span>

    <Link :href="about()" class="hover:underline">
        Qui som
    </Link>

    <span>·</span>

    <Link :href="legal()" class="hover:underline">
        Avís legal
    </Link>
</footer>

    </main>
</template>
