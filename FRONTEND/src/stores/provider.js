import { ref } from "vue";
import api from "../services/api";

const providers = ref([]);
const currentProvider = ref(null);
const loading = ref(false);
const submitting = ref(false);
const error = ref(null);
const validationErrors = ref({});

function clearErrors() {
  error.value = null;
  validationErrors.value = {};
}
async function fetchProviders() {
  loading.value = true;
  error.value = null;
  try {
    const { data } = await api.get("/providers");
    providers.value = data.data ?? [];
  } catch (err) {
    error.value = err.response?.data?.message || "Failed to load providers";
  } finally {
    loading.value = false;
  }
}

async function fetchProviderById(id) {
  loading.value = true;
  error.value = null;
  try {
    const { data } = await api.get(`/providers/${id}`);
    currentProvider.value = data.data ?? null;
    return currentProvider.value;
  } catch (err) {
    const found = providers.value.find((p) => String(p.id) === String(id));
    if (found) {
      currentProvider.value = found;
      return found;
    }
    error.value = err.response?.data?.message || "Provider not found";
    return null;
  } finally {
    loading.value = false;
  }
}

async function createProvider(payload) {
  submitting.value = true;
  clearErrors();
  try {
    const { data } = await api.post("/providers", payload);
    if (data.data) {
      providers.value.push(data.data);
    }
    return { success: true };
  } catch (err) {
    if (err.response?.status === 422) {
      validationErrors.value = err.response.data.errors || {};
    }
    error.value = err.response?.data?.message || "Validation error";
    return { success: false };
  } finally {
    submitting.value = false;
  }
}

async function updateProvider(id, payload) {
  submitting.value = true;
  clearErrors();
  try {
    const { data } = await api.put(`/providers/${id}`, payload);
    const index = providers.value.findIndex((p) => String(p.id) === String(id));
    if (index !== -1 && data.data) {
      providers.value[index] = data.data;
    }
    currentProvider.value = data.data ?? null;
    return { success: true };
  } catch (err) {
    if (err.response?.status === 422) {
      validationErrors.value = err.response.data.errors || {};
    }
    error.value = err.response?.data?.message || "Validation error";
    return { success: false };
  } finally {
    submitting.value = false;
  }
}

async function deleteProvider(id) {
  error.value = null;
  try {
    await api.delete(`/providers/${id}`);
    providers.value = providers.value.filter(
      (p) => String(p.id) !== String(id),
    );
    return { success: true };
  } catch (err) {
    error.value = err.response?.data?.message || "Failed to delete provider";
    return { success: false };
  }
}

export {
  providers,
  currentProvider,
  loading,
  submitting,
  error,
  validationErrors,
  clearErrors,
  fetchProviders,
  fetchProviderById,
  createProvider,
  updateProvider,
  deleteProvider,
};
