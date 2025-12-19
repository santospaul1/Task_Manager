<template>
  <div class="overlay">
    <div class="task-form">
      <header class="form-header">
        <h2>{{ isEdit ? 'Edit Task' : 'Create Task' }}</h2>
        <button class="close-btn" @click="$emit('close')">✕</button>
      </header>

      <form @submit.prevent="handleSubmit">
        <!-- Title -->
        <div class="field">
          <label for="title">Title <span>*</span></label>
          <input
            id="title"
            v-model="form.title"
            type="text"
            placeholder="Task title"
            required
          />
        </div>

        <!-- Description -->
        <div class="field">
          <label for="description">Description</label>
          <textarea
            id="description"
            v-model="form.description"
            placeholder="Optional description"
            rows="4"
          ></textarea>
        </div>

        <!-- Due Date -->
        <div class="field">
          <label for="due_date">Due Date</label>
          <input
            id="due_date"
            v-model="form.due_date"
            type="date"
          />
        </div>

        <!-- Actions -->
        <div class="actions">
          <button type="button" class="btn cancel" @click="$emit('close')">
            Cancel
          </button>
          <button type="submit" class="btn primary">
            {{ isEdit ? 'Update Task' : 'Add Task' }}
          </button>
        </div>
      </form>

      <!-- Error -->
      <p v-if="error" class="error">{{ error }}</p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

// Props: pass a task when editing
const props = defineProps({
  task: {
    type: Object,
    default: null
  }
})

// Emits: notify parent when saved
const emit = defineEmits(['saved'])

const isEdit = ref(!!props.task)
const router = useRouter()
const error = ref('')

const form = ref({
  title: props.task?.title || '',
  description: props.task?.description || '',
  due_date: props.task?.due_date || ''
})

const handleSubmit = async () => {
  try {
    const token = localStorage.getItem('token')
    if (!token) {
      router.push('/login')
      return
    }

    let response
    if (isEdit.value) {
      // Update existing task
      response = await axios.put(
        `http://127.0.0.1:8000/api/tasks/${props.task.id}`,
        form.value,
        { headers: { Authorization: `Bearer ${token}` } }
      )
    } else {
      // Create new task
      response = await axios.post(
        'http://127.0.0.1:8000/api/tasks',
        form.value,
        { headers: { Authorization: `Bearer ${token}` } }
      )
    }

    emit('saved', response.data)

    // Reset form if creating
    if (!isEdit.value) {
      form.value = { title: '', description: '', due_date: '' }
    }
    error.value = ''
  } catch (err) {
    if (err.response?.status === 401) {
      router.push('/login')
    } else {
      error.value = err.response?.data?.message || 'Failed to save task'
      console.error('Error saving task:', err.response?.data || err.message)
    }
  }
}
</script>

<style scoped>
/* Overlay (modal-friendly) */
.overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 1rem;
  z-index: 50;
}

/* Form container */
.task-form {
  background: #ffffff;
  width: 100%;
  max-width: 520px;
  border-radius: 12px;
  padding: 1.2rem;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}

/* Header */
.form-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.close-btn {
  background: transparent;
  border: none;
  font-size: 1.2rem;
  cursor: pointer;
}

/* Fields */
.field {
  margin-bottom: 0.75rem;
}

label {
  display: block;
  font-weight: 600;
  margin-bottom: 0.25rem;
}

label span {
  color: #dc2626;
}

input,
textarea {
  width: 100%;
  padding: 0.6rem;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 0.95rem;
}

input:focus,
textarea:focus {
  outline: none;
  border-color: #2563eb;
}

/* Actions */
.actions {
  display: flex;
  justify-content: flex-end;
  gap: 0.5rem;
  margin-top: 1rem;
}

.btn {
  padding: 0.5rem 1rem;
  border-radius: 6px;
  border: none;
  cursor: pointer;
}

.btn.primary {
  background: #2563eb;
  color: white;
}

.btn.cancel {
  background: #e5e7eb;
}

/* Error */
.error {
  margin-top: 0.75rem;
  color: #dc2626;
  text-align: center;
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
