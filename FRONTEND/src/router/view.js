import { createRouter, createWebHistory } from "vue-router";
import { isAuthenticated } from "../services/api";
import LoginView from "../view/LoginView.vue";
import DashboardView from "../view/DashboardView.vue";
import ProvidersView from "../view/ProvidersView.vue";
import ProviderAddView from "../view/ProviderAddView.vue";
import ProviderEditView from "../view/ProviderEditView.vue";
import NotFoundView from "../view/NotFoundView.vue";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: "/", redirect: "/login" },
    { path: "/:pathMatch(.*)*", component: NotFoundView },
    {
      path: "/login",
      name: "login",
      component: LoginView,
      meta: { guessOnly: true, title: "Login - Nutritious Meal Program" },
    },
    {
      path: "/dashboard",
      name: "dashboard",
      component: DashboardView,
      meta: {
        requiredAuth: true,
        title: "Dashboard - Nutritious Meal Program",
      },
    },
    {
      path: "/providers",
      name: "provider",
      component: ProvidersView,
      meta: {
        requiredAuth: true,
        requiresAdmin: true,
        title: "Provider View - Nutritious Meal Program",
      },
    },
    {
      path: "/providers/create",
      name: "providerCreate",
      component: ProviderAddView,
      meta: {
        requiredAuth: true,
        requiresAdmin: true,
        title: "Provider Create - Nutritious Meal Program",
      },
    },
    {
      path: `/providers/:id/edit`,
      name: "providerEdit",
      component: ProviderEditView,
      meta: {
        requiredAuth: true,
        requiresAdmin: true,
        title: "Provider Edit - Nutritious Meal Program",
      },
    },
  ],
});
router.beforeEach((to) => {
  const authenticated = isAuthenticated();
  const user = JSON.parse(localStorage.getItem("user") || "null");
  if (to.meta.guessOnly && authenticated) {
    return { name: "dashboard" };
  }
  if (to.meta.requiredAuth && !authenticated) {
    return {
      name: "login",
      query: { redirect: to.fullPath },
    };
  }
  if (to.meta.requiresAdmin && user?.role !== "administrator") {
    console.log("ADMIN CHECK FAILED!");
    return { name: "dashboard" };
  }
  console.log("Router guard passed!");
});
export default router;
