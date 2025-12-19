<!-- src/components/TaskCard.vue -->
<script setup>
defineProps({ task: Object });
</script>

<template>
  <div
    :style="{ background: new Date(task.due_date) < new Date() ? '#ffd6d6' : '#e8f5e9' }"
  >
    <h3>{{ task.title }}</h3>
    <p>{{ task.description }}</p>
    <small>Due: {{ task.due_date }}</small>
  </div>
</template>
