<template>
  <div class="container">
    <h1>📝 To-Do List</h1>
    <form @submit.prevent="addTodo">
      <input v-model="newTodo" placeholder="Enter a task" />
      <button type="submit">Add</button>
    </form>
    <ul>
      <li v-for="todo in todos" :key="todo.id">
        <input type="checkbox" v-model="todo.completed" @change="updateTodo(todo)" />
        <span :style="{ textDecoration: todo.completed ? 'line-through' : 'none' }">{{ todo.title }}</span>
        <button @click="deleteTodo(todo.id)">❌</button>
      </li>
    </ul>
  </div>
</template>

<script setup>
import axios from 'axios'
import { ref, onMounted } from 'vue'

const todos = ref([])
const newTodo = ref('')

const fetchTodos = async () => {
  const res = await axios.get('/api/todos')
  todos.value = res.data
}

const addTodo = async () => {
  if (!newTodo.value) return
  await axios.post('/api/todos', { title: newTodo.value })
  newTodo.value = ''
  fetchTodos()
}

const updateTodo = async (todo) => {
  await axios.put(`/api/todos/${todo.id}`, { completed: todo.completed })
}

const deleteTodo = async (id) => {
  await axios.delete(`/api/todos/${id}`)
  fetchTodos()
}

onMounted(fetchTodos)
</script>

<style>
body { font-family: sans-serif; background: #f5f5f5; }
.container { max-width: 500px; margin: 40px auto; padding: 20px; background: white; border-radius: 10px; }
input[type=text] { width: 70%; padding: 8px; }
button { margin-left: 10px; }
</style>
