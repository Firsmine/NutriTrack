<script setup>
import NavBar from "../components/NavBar.vue";
document.title = "Dashboard - NutriTrack";
</script>
<template>
  <div class="app-layout">
    <NavBar />
    <main class="main-content">
      <h1>Dashboard Overview</h1>

      <div class="grid-4">
        <div class="card metric-card">
          <span class="metric-title">Total Providers</span>
          <span class="metric-value">1,248</span>
        </div>
        <div class="card metric-card">
          <span class="metric-title">Total Ratings</span>
          <span class="metric-value">45,210</span>
        </div>
        <div class="card metric-card">
          <span class="metric-title">Total Issues Reported</span>
          <span class="metric-value">84</span>
        </div>
        <div class="card metric-card">
          <span class="metric-title">Average Score</span>
          <span class="metric-value"
            >4.8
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
                <tr>
                  <td>FreshFoods Catering</td>
                  <td><span class="status-badge">4.99</span></td>
                  <td>1,204</td>
                  <td>0</td>
                </tr>
                <tr>
                  <td>GreenBites Kitchen</td>
                  <td><span class="status-badge">4.95</span></td>
                  <td>940</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>EduMeal Partners</td>
                  <td><span class="status-badge">4.91</span></td>
                  <td>856</td>
                  <td>0</td>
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
                <tr>
                  <td>QuickServe Foods</td>
                  <td><span class="status-badge warning">3.10</span></td>
                  <td>412</td>
                  <td>14</td>
                </tr>
                <tr>
                  <td>Metro Lunch Co.</td>
                  <td><span class="status-badge warning">3.45</span></td>
                  <td>320</td>
                  <td>9</td>
                </tr>
                <tr>
                  <td>CaterPro Local</td>
                  <td><span class="status-badge warning">3.60</span></td>
                  <td>510</td>
                  <td>7</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>
