import { ref, computed } from "vue";
import api from "../services/api";
import router from "../router/view";

const savedUser = localStorage.getItem("user");
const user = ref(
  savedUser && savedUser !== "undefined" ? JSON.parse(savedUser) : null,
);
const token = ref(localStorage.getItem("token") || null);
const isLoggedIn = computed(() => !!token.value);
const error = ref(null);

async function login(email, password) {
  try {
    const response = await api.post("/login", {
      email,
      password,
    });
    const data = response.data.data;
    user.value = data.user || {
      name: data.name,
      email: data.email,
      role: data.role,
    };
    token.value = data.token;

    localStorage.setItem("user", JSON.stringify(user.value));
    localStorage.setItem("token", data.token);
  } catch (err) {
    console.error("Login failed", err);
    throw err;
  } finally {
    router.push("/dashboard");
  }
}

async function logout() {
  try {
    await api.post("/logout");
  } finally {
    ((token.value = null),
      (user.value = null),
      localStorage.removeItem("token"));
    localStorage.removeItem(user);
    router.push("/login");
  }
}

export function useAuthStore() {
  return { user, token, isLoggedIn, login, logout };
}
