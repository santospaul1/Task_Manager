<template>
  <div class="task-list">
    <!-- Header -->
    <header class="header">
  <h1>My Tasks</h1>

  <button class="btn add" @click="openCreateTask">
    ➕ Add Task
  </button>
</header>

    <!-- Search + Sorting -->
    <div class="controls">
      <input
        v-model="search"
        @input="fetchTasks"
        placeholder="Search tasks..."
        class="search-bar"
      />

      <div class="sorting">
        <select v-model="sortBy" @change="fetchTasks">
          <option value="due_date">Due Date</option>
          <option value="title">Title</option>
          <option value="created_at">Created</option>
        </select>

        <select v-model="direction" @change="fetchTasks">
          <option value="asc">Asc</option>
          <option value="desc">Desc</option>
        </select>
      </div>
    </div>

    <!-- Tasks -->
    <div class="cards">
      <div
        v-for="task in tasks"
        :key="task.id"
        class="card"
        :class="{ overdue: isOverdue(task.due_date) }"
      >
        <div class="card-header">
          <h3>{{ task.title }}</h3>
          <span v-if="isOverdue(task.due_date)" class="badge">Overdue</span>
        </div>

        <p class="description">
          {{ task.description || 'No description provided.' }}
        </p>

        <small class="due-date">
          Due: {{ formatDate(task.due_date) }}
        </small>

        <div class="actions">
          <button class="btn view" @click="viewDetails(task.id)">View</button>
          <button class="btn edit" @click="editTask(task)">Edit</button>
          <button class="btn delete" @click="deleteTask(task.id)">Delete</button>
        </div>
      </div>
    </div>

    <!-- Empty state -->
    <p v-if="!tasks.length && !error" class="empty">
      No tasks found. Click “Add Task” to create one.
    </p>

    <!-- Pagination -->
    <div class="pagination" v-if="pagination.last_page > 1">
      <button
        :disabled="pagination.current_page <= 1"
        @click="changePage(pagination.current_page - 1)"
      >
        ← Prev
      </button>

      <span>
        Page {{ pagination.current_page }} of {{ pagination.last_page }}
      </span>

      <button
        :disabled="pagination.current_page >= pagination.last_page"
        @click="changePage(pagination.current_page + 1)"
      >
        Next →
      </button>
    </div>

    <!-- Error -->
    <p v-if="error" class="error">{{ error }}</p>

    <!-- Create / Edit Modal -->
    <TaskForm
      v-if="showTaskForm"
      :task="editingTask"
      @saved="handleSaved"
      @close="closeTaskForm"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'
import TaskForm from './TaskForm.vue'

const router = useRouter()

const tasks = ref([])
const pagination = ref({ current_page: 1, last_page: 1 })
const search = ref('')
const sortBy = ref('due_date')
const direction = ref('asc')
const perPage = ref(6)
const error = ref('')

const editingTask = ref(null)
const showTaskForm = ref(false)

/* Fetch tasks */
const fetchTasks = async (page = 1) => {
  try {
    const token = localStorage.getItem('token')
    if (!token) return router.push('/login')

    const { data } = await axios.get(
      'http://127.0.0.1:8000/api/tasks',
      {
        headers: { Authorization: `Bearer ${token}` },
        params: {
          search: search.value,
          sort_by: sortBy.value,
          direction: direction.value,
          per_page: perPage.value,
          page
        }
      }
    )

    tasks.value = data.data
    pagination.value = {
      current_page: data.meta?.current_page ?? data.current_page,
      last_page: data.meta?.last_page ?? data.last_page
    }

    error.value = ''
  } catch (err) {
    if (err.response?.status === 401) {
      router.push('/login')
    } else {
      error.value = 'Failed to load tasks'
    }
  }
}

/* Helpers */
const isOverdue = (d) => d && new Date(d) < new Date()
const formatDate = (d) => d ? new Date(d).toLocaleDateString() : 'No due date'

/* Pagination */
const changePage = (page) => fetchTasks(page)

/* Navigation */
const viewDetails = (id) => router.push(`/tasks/${id}`)

/* Create / Edit */
const openCreateTask = () => {
  editingTask.value = null
  showTaskForm.value = true
}

const editTask = (task) => {
  editingTask.value = task
  showTaskForm.value = true
}

const closeTaskForm = () => {
  editingTask.value = null
  showTaskForm.value = false
}

const handleSaved = () => {
  closeTaskForm()
  fetchTasks()
}

/* Delete */
const deleteTask = async (id) => {
  if (!confirm('Delete this task?')) return

  try {
    const token = localStorage.getItem('token')
    await axios.delete(
      `http://127.0.0.1:8000/api/tasks/${id}`,
      { headers: { Authorization: `Bearer ${token}` } }
    )
    fetchTasks()
  } catch {
    error.value = 'Failed to delete task'
  }
}

onMounted(fetchTasks)
</script>

<style scoped>
.task-list {
  max-width: 1100px;
  margin: auto;
  padding: 1rem;
}

/* Header */
.header {
  
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.btn.add {
  background: #16a34a;
  color: white;
  padding: 0.55rem 0.9rem;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  width: auto;
}

/* Controls */
.controls {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
  margin-bottom: 1rem;
}

.search-bar {
  flex: 1;
  min-width: 220px;
  padding: 0.6rem;
  border-radius: 6px;
  border: 1px solid #ccc;
}

.sorting {
  display: flex;
  gap: 0.5rem;
}

.sorting select {
  padding: 0.6rem;
  border-radius: 6px;
  border: 1px solid #ccc;
}

/* Cards */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 1rem;
}

.card {
  background: #fff;
  border-radius: 10px;
  padding: 1rem;
  box-shadow: 0 4px 10px rgba(0,0,0,0.06);
  display: flex;
  flex-direction: column;
}

.card.overdue {
  border-left: 5px solid #dc2626;
  background: #fff5f5;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.badge {
  background: #dc2626;
  color: white;
  font-size: 0.75rem;
  padding: 0.2rem 0.5rem;
  border-radius: 999px;
}

.description {
  margin: 0.5rem 0;
  color: #555;
  flex-grow: 1;
}

.due-date {
  font-size: 0.85rem;
  color: #666;
}

/* Buttons */
.actions {
  display: flex;
  gap: 0.5rem;
}

.btn {
  flex: 1;
  padding: 0.5rem;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  font-size: 0.85rem;
}

.btn.view { background: #2563eb; color: white }
.btn.edit { background: #f59e0b; color: white }
.btn.delete { background: #dc2626; color: white }

/* Pagination */
.pagination {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 1.5rem;
  gap: 0.5rem;
}

/* States */
.error {
  color: #dc2626;
  margin-top: 1rem;
}

.empty {
  text-align: center;
  color: #6b7280;
  margin-top: 2rem;
}

/* Mobile */
@media (max-width: 600px) {
  .actions,
  .pagination {
    flex-direction: column;
  }

}
</style>
