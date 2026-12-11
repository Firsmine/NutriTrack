<script setup>
import { useRoute } from "vue-router";
import { ref, computed } from "vue";
const route = useRoute();

import { useAuthStore } from "../stores/auth";
const authStore = useAuthStore();
const loading = ref(false);
const errorMessage = ref("");

const isAdmin = computed(() => {
  const role =
    authStore.user?.role ??
    JSON.parse(localStorage.getItem("user") || "null")?.role;
  return role === "administrator";
});

async function handleLogout() {
  errorMessage.value = "";
  loading.value = true;
  try {
    await authStore.logout();
  } catch {
    errorMessage.value = "Logout failed.";
  } finally {
    loading.value = false;
  }
}
</script>
<template>
  <aside class="sidebar">
    <RouterLink to="/dashboard" class="sidebar-logo">
      <svg
        width="24"
        height="24"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path
          d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"
        ></path>
      </svg>
      NutriTrack
    </RouterLink>

    <nav class="nav-menu">
      <RouterLink to="/dashboard" class="nav-item">
        <svg
          width="18"
          height="18"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <rect x="3" y="3" width="7" height="7"></rect>
          <rect x="14" y="3" width="7" height="7"></rect>
          <rect x="14" y="14" width="7" height="7"></rect>
          <rect x="3" y="14" width="7" height="7"></rect>
        </svg>
        Dashboard
      </RouterLink>
      <RouterLink v-if="isAdmin" to="providers" class="nav-item">
        <svg
          width="18"
          height="18"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
          <circle cx="9" cy="7" r="4"></circle>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
          <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
        </svg>
        Providers
      </RouterLink>
    </nav>

    <div class="sidebar-footer">
      <button @click.prevent="handleLogout" class="nav-item logout">
        <svg
          width="18"
          height="18"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
          <polyline points="16 17 21 12 16 7"></polyline>
          <line x1="21" y1="12" x2="9" y2="12"></line>
        </svg>
        {{ loading ? "Logging out" : "Logout" }}
      </button>
    </div>
  </aside>
</template>
