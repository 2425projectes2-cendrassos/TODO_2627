<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { about, legal } from '@/routes';
</script>


<template>

    <Head title="Qui som" />

    <main class="flex min-h-screen flex-col items-center justify-center gap-6 bg-background p-6 text-foreground">

        <h1 class="text-4xl font-bold">
            Qui som?
        </h1>

        <p class="max-w-xl text-center leading-relaxed text-muted-foreground">
            Som alumnes de DAW. De Laravel encara en sabem més aviat poc,
            però ens hi posem amb entusiasme. Fem servir PHP i Laravel,
            Vue, Inertia i Tailwind, intentem no destrossar el repositori
            amb Git-flow i confiem que Docker ho aguanti tot. Estem
            encantats d'aprendre qualsevol tecnologia que ens proposin
            a classe. I si alguna cosa peta, evidentment, és culpa de Vite.
        </p>


        <Link href="/" class="rounded-lg bg-primary px-6 py-3 text-primary-foreground hover:opacity-90">
            Tornar a l'inici
        </Link>

        <footer class="absolute bottom-0 flex gap-4 p-4 text-sm text-muted-foreground">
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
