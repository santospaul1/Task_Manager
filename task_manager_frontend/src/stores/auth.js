// src/stores/auth.js
import { defineStore } from "pinia";
import api from "../api/axios";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: null,
    token: localStorage.getItem("token"),
  }),

  actions: {
    async login(credentials) {
      const res = await api.post("/login", credentials);
      this.token = res.data.token;
      this.user = res.data.user;
      localStorage.setItem("token", this.token);
    },

    logout() {
      localStorage.removeItem("token");
      this.user = null;
      this.token = null;
    },
  },
});
