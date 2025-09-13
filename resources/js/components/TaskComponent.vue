<template>
    <div>
        <h1 class="text-2xl font-bold mb-4 text-center">To-Do App</h1>

        <ul class="space-y-4">
            <li v-for="task in tasks" :key="task.id" class="flex justify-between items-center bg-gray-50 p-4 rounded shadow-sm">
                <div class="flex items-center">
                    <input
                        type="checkbox"
                        v-model="task.completed"
                        @change="updateTask(task)"
                        class="mr-2"
                    >
                    <span :class="{'line-through text-gray-500': task.completed}" class="text-lg">{{ task.name }}</span>
                </div>
                <button @click="deleteTask(task)" class="text-red-600 hover:text-red-800 font-semibold">
                    Delete
                </button>
            </li>
        </ul>

        <div class="mt-6 flex gap-x-6 justify-center items-center">
            <input
                v-model="newTask"
                @keyup.enter="addTask"
                placeholder="Add a new task"
                class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:border-blue-300"
            />
            <button
                @click="addTask"
                class="w-32 rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"
            >
                Add Task
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

axios.defaults.headers.common['X-CSRF-TOKEN'] =
    document.querySelector('meta[name="csrf-token"]').getAttribute('content');

const tasks = ref([]);
const newTask = ref('');

// Fetch all tasks
const fetchTasks = () => {
    axios.get('/tasks/all').then((response) => {
        tasks.value = response.data.tasks;
    });
};

// Add a new task
const addTask = () => {
    if (newTask.value.trim()) {
        axios.post('/tasks', { name: newTask.value }).then(() => {
            newTask.value = '';
            // fetchTasks();
        });
    }
};

// Update task completion
const updateTask = (task) => {
    axios.put(`/tasks/${task.id}`, {
        name: task.name,
        completed: task.completed
    });
    // .then(() => fetchTasks());
};

// Delete a task
const deleteTask = (task) => {
    axios.delete(`/tasks/${task.id}`);
    // .then(() => fetchTasks());
};

// Real-time listeners
const setupListeners = () => {
    console.log('Echo:', window.Echo);
    if (!window.Echo) return;
    window.Echo.channel('tasks')
        .listen('TaskAdded', (event) => {
            console.log('Listening to tasks channel for add');
            tasks.value.push(event.task);
        })
        .listen('TaskUpdated', (event) => {
            console.log('Listening to tasks channel for update');
            const t = tasks.value.find((x) => x.id === event.task.id);
            if (t) Object.assign(t, event.task);
        })
        .listen('TaskDeleted', (event) => {
            console.log('Listening to tasks channel for delete');
            tasks.value = tasks.value.filter((t) => t.id !== event.id);
        });
};

onMounted(() => {
    console.log('Mounted');
    fetchTasks();
    setupListeners();
});
</script>
