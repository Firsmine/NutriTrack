<script setup>
import NavBar from "../components/NavBar.vue";
import { onMounted, reactive } from "vue";
import { useRouter } from "vue-router";
document.title = "Provider Add - NutriTrack";

import {
  createProvider,
  submitting,
  validationErrors,
  clearErrors,
} from "../stores/provider";
const router = useRouter();
const currentUser = JSON.parse(localStorage.getItem("user") || "null");
const form = reactive({
  name: "",
  contact_person: "",
  phone: "",
  email: "",
  address: "",
});
onMounted(() => {
  if (currentUser?.role !== "administrator") {
    router.replace("/");
    return;
  }
  clearErrors();
});
async function handleSubmit() {
  const result = await createProvider({ ...form });
  if (result.success) {
    router.push("/providers");
  }
}
</script>

<template>
  <div class="app-layout">
    <NavBar />

    <main class="main-content">
      <h1>Add New Provider</h1>

      <div class="card" style="max-width: 600px">
        <form @submit.prevent="handleSubmit">
          <div class="form-group">
            <label for="provider-name">Provider Name</label>
            <input
              v-model="form.name"
              type="text"
              id="provider-name"
              placeholder="Enter company or provider name"
              required
            />
            <small v-if="validationErrors.name" class="error-text">
              {{ validationErrors.name[0] }}
            </small>
          </div>

          <div class="form-group">
            <label for="contact-person">Contact Person</label>
            <input
              v-model="form.contact_person"
              type="text"
              id="contact-person"
              placeholder="Budi Sudarsono"
              required
            />
            <small v-if="validationErrors.contact_person" class="error-text">
              {{ validationErrors.contact_person[0] }}
            </small>
          </div>

          <div class="form-group">
            <label for="contact-phone">Phone Number</label>
            <input
              v-model="form.phone"
              type="tel"
              id="contact-phone"
              placeholder="+628987654321"
              required
            />
            <small v-if="validationErrors.phone" class="error-text">
              {{ validationErrors.phone[0] }}
            </small>
          </div>

          <div class="form-group">
            <label for="contact-email">Email</label>
            <input
              v-model="form.email"
              type="email"
              id="contact-email"
              placeholder="budi@sudarsono.com"
              required
            />
            <small v-if="validationErrors.email" class="error-text">
              {{ validationErrors.email[0] }}
            </small>
          </div>

          <div class="form-group">
            <label for="address">Full Address</label>
            <textarea
              v-model="form.address"
              id="address"
              placeholder="Enter complete operational address"
              required
            ></textarea>
            <small v-if="validationErrors.address" class="error-text">
              {{ validationErrors.address[0] }}
            </small>
          </div>

          <div class="form-actions">
            <button
              type="submit"
              :disabled="submitting"
              class="btn btn-primary"
            >
              {{ submitting ? "Saving..." : "Save Provider" }}
            </button>
            <RouterLink to="/providers" class="btn btn-secondary"
              >Cancel</RouterLink
            >
          </div>
        </form>
      </div>
    </main>
  </div>
</template>
