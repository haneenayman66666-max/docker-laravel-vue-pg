<script setup>
import { ref, onMounted } from 'vue';

const tasks = ref([]);
const title = ref('');
const info = ref(null);
const error = ref('');

const token = document.querySelector('meta[name="csrf-token"]').content;

async function api(url, method = 'GET', body) {
  const res = await fetch(url, {
    method,
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': token,
    },
    body: body ? JSON.stringify(body) : undefined,
  });
  if (!res.ok) throw new Error('Request failed: ' + res.status);
  return res.status === 204 ? null : res.json();
}

async function load() {
  try {
    error.value = '';
    tasks.value = await api('/api/tasks');
    info.value = await api('/api/info');
  } catch (e) {
    error.value = e.message;
  }
}

async function add() {
  if (!title.value.trim()) return;
  await api('/api/tasks', 'POST', { title: title.value });
  title.value = '';
  load();
}

async function toggle(task) {
  await api('/api/tasks/' + task.id, 'PATCH');
  load();
}

async function remove(task) {
  await api('/api/tasks/' + task.id, 'DELETE');
  load();
}

onMounted(load);
</script>

<template>
  <main style="font-family: sans-serif; max-width: 500px; margin: 40px auto; padding: 0 16px">
    <h1>My Tasks 🐳</h1>

    <p v-if="info" style="font-size: 13px; color: #555">
      PHP {{ info.php }} · Laravel {{ info.laravel }}<br />
      {{ info.database }}
    </p>
    <p v-if="error" style="color: #c00">{{ error }}</p>

    <form @submit.prevent="add" style="display: flex; gap: 8px">
      <input v-model="title" placeholder="New task..." style="flex: 1; padding: 8px" />
      <button>Add</button>
    </form>

    <ul style="padding-left: 0; list-style: none">
      <li v-for="t in tasks" :key="t.id" style="padding: 6px 0">
        <input type="checkbox" :checked="t.done" @change="toggle(t)" />
        <span :style="{ textDecoration: t.done ? 'line-through' : 'none' }">{{ t.title }}</span>
        <a href="#" @click.prevent="remove(t)" style="color: #c00; margin-left: 8px">delete</a>
      </li>
    </ul>
  </main>
</template>
