<script setup>
import { onMounted } from "vue";
import NavBar from "../components/NavBar.vue";
document.title = "Dashboard - NutriTrack";

import {
  summary,
  rankings,
  problematic,
  loading,
  error,
  fetchAllDashboardData,
} from "../stores/dashboard";

onMounted(async () => {
  await fetchAllDashboardData();
});
</script>
<template>
  <div class="app-layout">
    <NavBar />
    <main class="main-content">
      <h1>Dashboard Overview</h1>
      <p v-if="error" class="error-message">
        {{ error }}
      </p>
      <div class="grid-4">
        <div class="card metric-card">
          <span class="metric-title">Total Providers</span>
          <span class="metric-value">{{
            loading ? "..." : summary.total_provider
          }}</span>
        </div>
        <div class="card metric-card">
          <span class="metric-title">Total Ratings</span>
          <span class="metric-value">{{
            loading ? "..." : summary.total_ratings
          }}</span>
        </div>
        <div class="card metric-card">
          <span class="metric-title">Total Issues Reported</span>
          <span class="metric-value">{{
            loading ? "..." : summary.total_issues
          }}</span>
        </div>
        <div class="card metric-card">
          <span class="metric-title">Average Score</span>
          <span class="metric-value"
            >{{ loading ? "..." : summary.average_score }}
            <span
              style="
                font-size: 1rem;
                color: var(--text-secondary);
                font-weight: 500;
              "
              >/ 5.0</span
            ></span
          >
        </div>
      </div>

      <div class="grid-2">
        <div class="card">
          <h2>Top Providers Ranking</h2>
          <div class="table-container">
            <table>
              <thead>
                <tr>
                  <th>Provider Name</th>
                  <th>Score</th>
                  <th>Ratings</th>
                  <th>Issues</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="loading">
                  <td colspan="4">Loading ranking...</td>
                </tr>
                <tr v-else v-for="item in rankings" :key="item.provider_id">
                  <td>{{ item.provider_name }}</td>
                  <td>
                    <span class="status-badge">{{ item.score }}</span>
                  </td>
                  <td>{{ item.total_ratings }}</td>
                  <td>{{ item.total_issues }}</td>
                </tr>
                <tr v-if="!loading && rankings.length === 0">
                  <td colspan="4">No ranking data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="card">
          <h2>Problematic Providers</h2>
          <div class="table-container">
            <table>
              <thead>
                <tr>
                  <th>Provider Name</th>
                  <th>Score</th>
                  <th>Ratings</th>
                  <th>Issues</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="loading">
                  <td colspan="4">Loading problematic providers...</td>
                </tr>
                <tr v-else v-for="item in problematic" :key="item.provider_id">
                  <td>{{ item.provider_name }}</td>
                  <td>
                    <span class="status-badge warning">{{ item.score }}</span>
                  </td>
                  <td>{{ item.total_ratings }}</td>
                  <td>{{ item.total_issues }}</td>
                </tr>
                <tr v-if="!loading && problematic.length === 0">
                  <td colspan="4">No problematic provider data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>
