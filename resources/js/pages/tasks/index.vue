<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogTitle,
} from '@/components/ui/dialog';
import { ref } from 'vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Tasques',
                href: '/tasks',
            },
        ],
    },
});
const editOpen = ref(false);
const idTask = ref(0);
const editForm = useForm({
    task: '',
    priority: 3,
});

function openEdit(id: number, task: string, priority: number) {
    idTask.value = id;
    editForm.task = task;
    editForm.priority = priority;
    editOpen.value = true;
}
const form = useForm({
    task: '',
    priority: 3,
});
const formDone = useForm();
const props = defineProps<{
    tasks: {
        id: number;
        task: string;
        done: boolean;
        user_id: number;
        priority: number;
    }[];
}>();

function submit() {
    form.post('/tasks', {
        onSuccess: () => form.reset(),
        preserveScroll: true,
    });
}

function completeTask(index: number) {
    formDone.delete('/tasks/' + index,{
        preserveScroll: true,
    });
}

function updateTask() {
    editForm.put(`/tasks/${idTask.value}`, {
        onSuccess: () => {
            editOpen.value = false;
        },
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Tasques" />

<h2 class="text-xl font-semibold">Nova tasca</h2>

<div class="rounded-xl border border-sidebar-border p-3">

    <form @submit.prevent="submit" class="flex flex-col gap-2">

        <label for="task" class="font-medium">
            Descripció de la tasca
        </label>

        <label for="priority" class="font-medium">Prioritat</label>
        <select id="priority" v-model.number="form.priority">
            <option v-for="priority in [1, 2, 3, 4, 5]" :key="priority" :value="priority">
                {{ priority }}{{ priority === 1 ? ' (baixa)' : priority === 5 ? ' (alta)' : '' }}
            </option>
        </select>
        <p v-if="form.errors.priority" class="text-sm text-red-500">
            {{ form.errors.priority }}
        </p>

        <div class="flex flex-col gap-3 sm:flex-row">

            <input
                id="task"
                v-model="form.task"
                type="text"
                placeholder="Escriu una nova tasca..."
                class="flex-1 rounded-lg border border-sidebar-border bg-background px-3 py-2"
            />

            <button
                type="submit"
                :disabled="form.processing"
                class="rounded-lg bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50"
            >
                Afegir tasca
            </button>
            <p v-if="form.errors.task" class="text-sm text-red-500">
                {{ form.errors.task }}
            </p>
        </div>

    </form>

</div>
<div
    class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
>
    <h1 class="text-xl font-semibold">Llistat de tasques</h1>

    <div class="overflow-hidden rounded-xl border border-sidebar-border">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b bg-muted">
                    <th class="p-3">ID</th>
                    <th class="p-3">Tasca</th>
                    <th class="p-3">Prioritat</th>
                    <th class="p-3">Estat</th>
                </tr>
            </thead>
            <tbody>
                <tr
                    v-for="task in props.tasks"
                    :key="task.id"
                    class="border-b"
                >
                    <td class="p-3" @click="openEdit(task.id, task.task, task.priority)">
                        {{ task.id }}
                    </td>
                    <td class="p-3" @click="openEdit(task.id, task.task, task.priority)">
                        {{ task.task }}
                    </td>
                    <td class="p-3">{{ task.priority }} / 5</td>
                    <td class="p-3">
                    <button
                        v-if="!task.done"
                        type="button"
                        @click="completeTask(task.id)"
                        class="rounded-lg border border-green-600/30 bg-green-500/10 px-3 py-1.5 text-sm font-medium text-green-700 transition-colors hover:bg-green-500/20 dark:text-green-400"
                    >
                        ✓ Feta
                    </button>
                </td>
                </tr>
            </tbody>
        </table>
        <Dialog v-model:open="editOpen">
    

    <DialogContent>
    <DialogTitle>Edita la tasca</DialogTitle>
    <DialogDescription>
        Pots actualitzar la descripció de la tasca, màxim 255 caràcters.
    </DialogDescription>

    <form @submit.prevent="updateTask">
        <input id="edit-task" v-model="editForm.task" type="text" />
        <label for="edit-priority">Prioritat</label>
        <select id="edit-priority" v-model.number="editForm.priority">
            <option v-for="priority in [1, 2, 3, 4, 5]" :key="priority" :value="priority">
                {{ priority }}{{ priority === 1 ? ' (baixa)' : priority === 5 ? ' (alta)' : '' }}
            </option>
        </select>
        <p v-if="editForm.errors.priority" class="text-sm text-red-500">
            {{ editForm.errors.priority }}
        </p>

        <DialogClose as-child>
            <button type="button">Cancel·la</button>
        </DialogClose>

        <button type="submit" :disabled="editForm.processing">
            Desa
        </button>

        <p v-if="editForm.errors.task">
            {{ editForm.errors.task }}
        </p>
    </form>
    </DialogContent>
</Dialog>
    </div>
</div>
</template>
