import { createRouter, createWebHashHistory } from "vue-router";
import Login from "../views/Login.vue";
import TaskList from "../views/TaskList.vue";
import TaskForm from "../views/TaskForm.vue";
import TaskDetails from "../views/TaskDetails.vue";

const routes = [
  { path: "/", redirect: "/login" },
  { path: "/login", component: Login },
  { path: "/tasks", component: TaskList },
   { path: "/form", component: TaskForm },
  { path: '/tasks/:id', component: TaskDetails, meta: { requiresAuth: true } },
];

const router = createRouter({
  history: createWebHashHistory(), // 👈 THIS FIXES BLANK PAGE
  routes,
});

export default router;
