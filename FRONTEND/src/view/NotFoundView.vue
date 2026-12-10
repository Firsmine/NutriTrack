<script setup>
document.title = "Not Found - NutriTrack";
</script>

<template>
  <div class="divNotFound">
    <h1>Page Not Found</h1>
    <RouterLink to="/dashboard" class="btn btn-primary"
      >Back To Home</RouterLink
    >
  </div>
</template>

<style>
.divNotFound {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}
</style>
