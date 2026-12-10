<script setup>
document.title = "Login - NutriTrack";
import { ref } from "vue";
import { useAuthStore } from "../stores/auth";

const authStore = useAuthStore();
const email = ref("");
const password = ref("");
const errorMessage = ref("");
const loading = ref(false);

async function handleLogin() {
  errorMessage.value = "";
  loading.value = true;
  try {
    await authStore.login(email.value, password.value);
  } catch {
    errorMessage.value = "Login failed. Email or password is wrong";
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <div class="auth-wrapper">
    <div
      class="card"
      style="width: 100%; max-width: 400px; padding: 2.5rem 2rem"
    >
      <div style="text-align: center; margin-bottom: 2rem">
        <svg
          width="48"
          height="48"
          viewBox="0 0 24 24"
          fill="none"
          stroke="var(--primary-color)"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path
            d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"
          ></path>
        </svg>
        <h2 style="margin-top: 1rem; margin-bottom: 0.25rem">Welcome Back</h2>
        <p style="font-size: 0.875rem">Login to monitor the program</p>
      </div>

      <form @submit.prevent="handleLogin">
        <div class="form-group">
          <label for="email">Email Address</label>
          <input
            v-model="email"
            type="email"
            id="email"
            placeholder="admin@mealprogram.gov"
            required
          />
        </div>
        <div class="form-group" style="margin-bottom: 2rem">
          <label for="password">Password</label>
          <input
            v-model="password"
            type="password"
            id="password"
            placeholder="4kuC!nt4MBG"
            required
          />
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%">
          {{ loading ? "Loggin in" : "Login" }}
        </button>
        <div v-if="errorMessage" class="text-danger">
          {{ errorMessage }}
        </div>
      </form>
    </div>
  </div>
</template>
