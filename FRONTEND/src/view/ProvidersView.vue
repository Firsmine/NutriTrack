<script setup>
import { onMounted } from "vue";
import { RouterLink, useRouter } from "vue-router";
import NavBar from "../components/NavBar.vue";

document.title = "Provider View - NutriTrack";
import {
  providers,
  loading,
  error,
  fetchProviders,
  deleteProvider,
} from "../stores/provider";

const router = useRouter();
const currentUser = JSON.parse(localStorage.getItem("user") || "null");

onMounted(async () => {
  if (currentUser?.role !== "administrator") {
    router.replace("/");
    return;
  }
  await fetchProviders();
});

async function handleDelete(id, name) {
  if (!window.confirm(`Delete provider "${name}"?`)) return;
  await deleteProvider(id);
}
</script>

<template>
  <div class="app-layout">
    <NavBar />

    <main class="main-content">
      <div class="flex-between">
        <h1 style="margin: 0">Food Providers</h1>
        <RouterLink to="/providers/create" class="btn btn-primary">
          <svg
            width="16"
            height="16"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
          </svg>
          Add New Provider
        </RouterLink>
      </div>

      <p v-if="error" class="error-message">{{ error }}</p>

      <div class="card">
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>Provider Name</th>
                <th>Contact Email</th>
                <th>City / Region</th>
                <th>Status</th>
                <th style="text-align: right">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="loading">
                <td colspan="7">Loading providers...</td>
              </tr>
              <tr v-else v-for="provider in providers" :key="provider.id">
                <td style="font-weight: 500">{{ provider.name }}</td>
                <td>{{ provider.email }}</td>
                <td>{{ provider.address }}</td>
                <td>
                  <span
                    class="status-badge"
                    :class="{ warning: provider.status !== 'active' }"
                    >{{ provider.status }}</span
                  >
                </td>
                <td style="text-align: right">
                  <RouterLink
                    :to="`/providers/${provider.id}/edit`"
                    class="btn btn-icon"
                    title="Edit"
                  >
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
                      <path
                        d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"
                      ></path>
                      <path
                        d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"
                      ></path>
                    </svg>
                  </RouterLink>
                  <button
                    @click="handleDelete(provider.id, provider.name)"
                    type="button"
                    class="btn btn-danger"
                    title="Delete"
                  >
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
                      <polyline points="3 6 5 6 21 6"></polyline>
                      <path
                        d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"
                      ></path>
                    </svg>
                  </button>
                </td>
              </tr>
              <tr v-if="!loading && providers.length === 0">
                <td colspan="7">No providers found.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</template>
