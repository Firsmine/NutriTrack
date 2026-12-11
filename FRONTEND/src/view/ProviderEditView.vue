<script setup>
import { onMounted, reactive } from "vue";
import { useRoute, useRouter } from "vue-router";
import NavBar from "../components/NavBar.vue";
document.title = "Provider Edit - NutriTrack";

import {
  providers,
  loading,
  submitting,
  validationErrors,
  clearErrors,
  fetchProviders,
  fetchProviderById,
  updateProvider,
} from "../stores/provider";

const route = useRoute();
const router = useRouter();
const currentUser = JSON.parse(localStorage.getItem("user") || "null");

const form = reactive({
  name: "",
  contact_person: "",
  phone: "",
  email: "",
  address: "",
  status: "active",
});
onMounted(async () => {
  if (currentUser?.role !== "administrator") {
    router.replace("/");
    return;
  }
  clearErrors();
  if (providers.value.length === 0) {
    await fetchProviders();
  }
  const provider = await fetchProviderById(route.params.id);
  if (provider) {
    form.name = provider.name ?? "";
    form.contact_person = provider.contact_person ?? "";
    form.phone = provider.phone ?? "";
    form.email = provider.email ?? "";
    form.address = provider.address ?? "";
    form.status = provider.status ?? "active";
  }
});
async function handleSubmit() {
  const result = await updateProvider(route.params.id, { ...form });
  if (result.success) {
    router.push("/providers");
  }
}
</script>

<template>
  <div class="app-layout">
    <NavBar />

    <main class="main-content">
      <h1>Edit Provider</h1>

      <div class="card" style="max-width: 600px">
        <p v-if="loading">Loading provider data...</p>
        <form v-else @submit.prevent="handleSubmit">
          <div class="form-group">
            <label for="provider-name">Provider Name</label>
            <input
              v-model="form.name"
              type="text"
              id="provider-name"
              value="FreshFoods Catering"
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

          <div class="form-group">
            <label for="status">Account Status</label>
            <select
              id="status"
              v-model="form.status"
              style="
                width: 100%;
                padding: 0.625rem;
                border: 1px solid var(--border-color);
                border-radius: var(--radius-sm);
                font-family: inherit;
                font-size: 0.9375rem;
              "
            >
              <option value="active" selected>Active</option>
              <option value="inactive">Inactive</option>
            </select>
            <small v-if="validationErrors.status" class="error-text">
              {{ validationErrors.status[0] }}
            </small>
          </div>

          <div class="form-actions">
            <button
              type="submit"
              :disabled="submitting"
              class="btn btn-primary"
            >
              {{ submitting ? "Updating..." : "Update Provider" }}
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
