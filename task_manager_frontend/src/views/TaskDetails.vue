<template>
  <div class="task-details">
    <div v-if="task" class="card">
      <header class="header">
        <h2 :class="{ overdue: isOverdue(task.due_date) }">
          {{ task.title }}
        </h2>
        <span v-if="isOverdue(task.due_date)" class="badge">Overdue</span>
      </header>

      <p class="description">
        {{ task.description || 'No description provided.' }}
      </p>

      <div class="meta">
        <p><strong>Due:</strong> {{ formatDate(task.due_date) }}</p>
        <p><strong>Created:</strong> {{ formatDate(task.created_at) }}</p>
        <p><strong>Updated:</strong> {{ formatDate(task.updated_at) }}</p>
      </div>

      <div class="actions">
        <button class="btn secondary" @click="goBack">← Back</button>
        <button class="btn primary" @click="editTask(task)">Edit</button>
        <button class="btn danger" @click="confirmDelete">Delete</button>
      </div>
    </div>

    <p v-else class="error">Task not found or unauthorized.</p>

    <!-- Edit modal -->
    <TaskForm
      v-if="editingTask"
      :task="editingTask"
      @saved="handleSaved"
      @close="editingTask = null"
    />

    <!-- Delete confirmation -->
    <div v-if="showConfirm" class="confirm-overlay">
      <div class="confirm-box">
        <p>Are you sure you want to delete this task?</p>
        <div class="confirm-actions">
          <button class="btn secondary" @click="showConfirm = false">Cancel</button>
          <button class="btn danger" @click="deleteTask(task.id)">Delete</button>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'
import TaskForm from './TaskForm.vue'

const route = useRoute()
const router = useRouter()

const task = ref(null)
const editingTask = ref(null)
const showConfirm = ref(false)

onMounted(async () => {
  try {
    const token = localStorage.getItem('token')
    const { data } = await axios.get(
      `http://127.0.0.1:8000/api/tasks/${route.params.id}`,
      { headers: { Authorization: `Bearer ${token}` } }
    )

    task.value = data.data ?? data
  } catch (e) {
    if (e.response?.status === 401) router.push('/login')
    if (e.response?.status === 403 || e.response?.status === 404)
      task.value = null
  }
})

const formatDate = (d) => d ? new Date(d).toLocaleDateString() : 'No date'
const isOverdue = (d) => d ? new Date(d) < new Date() : false

const goBack = () => router.push('/tasks')

const editTask = (t) => {
  editingTask.value = t
}

const handleSaved = () => {
  editingTask.value = null
  router.push('/tasks')
}

const confirmDelete = () => {
  showConfirm.value = true
}

const deleteTask = async (id) => {
  try {
    const token = localStorage.getItem('token')
    await axios.delete(`http://127.0.0.1:8000/api/tasks/${id}`, {
      headers: { Authorization: `Bearer ${token}` }
    })
    router.push('/tasks')
  } catch (err) {
    console.error('Error deleting task:', err.response?.data || err.message)
  }
}
</script>

<style scoped>
.task-details {
  max-width: 650px;
  margin: 2rem auto;
  padding: 1rem;
}

.card {
  background: #fff;
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

h2 {
  margin: 0;
}

h2.overdue {
  color: #dc2626;
}

.badge {
  background: #fee2e2;
  color: #b91c1c;
  padding: 0.2rem 0.5rem;
  border-radius: 999px;
  font-size: 0.75rem;
}

.description {
  margin: 1rem 0;
  color: #374151;
}

.meta p {
  font-size: 0.9rem;
  color: #4b5563;
  margin: 0.2rem 0;
}

.actions {
  margin-top: 1.5rem;
  display: flex;
  gap: 0.5rem;
}

.btn {
  flex: 1;
  padding: 0.6rem;
  border-radius: 8px;
  border: none;
  cursor: pointer;
}

.btn.primary {
  background: #2563eb;
  color: white;
}

.btn.secondary {
  background: #e5e7eb;
}

.btn.danger {
  background: #dc2626;
  color: white;
}

.error {
  color: #dc2626;
  text-align: center;
}

/* Confirm modal */
.confirm-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.4);
  display: flex;
  align-items: center;
  justify-content: center;
}

.confirm-box {
  background: #fff;
  padding: 1.5rem;
  border-radius: 12px;
  max-width: 320px;
  width: 100%;
}

.confirm-actions {
  margin-top: 1rem;
  display: flex;
  gap: 0.5rem;
}

/* Mobile */
@media (max-width: 480px) {
  .actions {
    flex-direction: column;
  }

  .btn {
    width: 100%;
  }
}

</style>
