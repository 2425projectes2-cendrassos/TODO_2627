<script setup lang="ts">
import { ref } from 'vue';

const props = defineProps<{
    tasks: string[];
}>();
const newTask = ref('');
const tasks = ref([...props.tasks]);

function addTask() {
    tasks.value.push(newTask.value);
    newTask.value = '';
}
function completeTask(index: number) {
    tasks.value.splice(index, 1);
}
</script>

<template>
    <main>
        <h1>Gestor de tasques</h1>

        <label for="new-task">Nova tasca</label>
        <input id="new-task" v-model="newTask" type="text" />
        <button type="button" @click="addTask">Afegir</button>

        <ul>
            <li v-for="(task, index) in tasks" :key="index">
                {{ task }}
                <button type="button" @click="completeTask(index)">
                    Marcar com a feta
                </button>
            </li>
            
        </ul>
    </main>
</template>
