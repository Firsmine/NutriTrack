import { ref } from "vue";
import api from "../services/api";

const scores = ref([]);
const rankings = ref([]);
const problematic = ref([]);
const summary = ref({
  total_provider: 0,
  total_ratings: 0,
  total_issues: 0,
  average_score: 0,
});
const loading = ref(false);
const error = ref(null);

async function fetchScores() {
  loading.value = true;
  error.value = null;
  try {
    const { data } = await api.get("/providers/scores");
    scores.value = data.data ?? [];
  } catch (err) {
    error.value =
      err.response?.data?.message || "Failed to load provider scores";
  } finally {
    loading.value = false;
  }
}

async function fetchDashboardAnalytics() {
  loading.value = true;
  error.value = null;
  try {
    const [rankingRes, problematicRes] = await Promise.all([
      api.get("/providers/ranking"),
      api.get("/providers/problematic"),
    ]);
    rankings.value = rankingRes.data.data ?? [];
    problematic.value = problematicRes.data.data ?? [];
  } catch (err) {
    error.value =
      err.response?.data?.message || "Failed to load analytics data";
  } finally {
    loading.value = false;
  }
}

async function fetchSummary() {
  loading.value = true;
  error.value = null;
  try {
    const { data } = await api.get("/summary");
    if (data.data) {
      summary.value = {
        total_provider: data.data.total_provider ?? 0,
        total_ratings: data.data.total_ratings ?? 0,
        total_issues: data.data.total_issues ?? 0,
        average_score: data.data.average_score ?? 0,
      };
    }
  } catch (err) {
    error.value = err.response?.data?.message || "Failed to load summary";
  } finally {
    loading.value = false;
  }
}

async function fetchAllDashboardData() {
  loading.value = true;
  error.value = null;
  try {
    const [summaryRes, rankingRes, problematicRes] = await Promise.all([
      api.get("/summary"),
      api.get("/providers/ranking"),
      api.get("/providers/problematic"),
    ]);
    if (summaryRes.data?.data) {
      summary.value = {
        total_provider: summaryRes.data.data.total_provider ?? 0,
        total_ratings: summaryRes.data.data.total_ratings ?? 0,
        total_issues: summaryRes.data.data.total_issues ?? 0,
        average_score: summaryRes.data.data.average_score ?? 0,
      };
    }
    rankings.value = rankingRes.data?.data ?? [];
    problematic.value = problematicRes.data?.data ?? [];
  } catch (err) {
    error.value =
      err.response?.data?.message || "Failed to load dashboard data";
  } finally {
    loading.value = false;
  }
}

export {
  scores,
  rankings,
  problematic,
  summary,
  loading,
  error,
  fetchScores,
  fetchDashboardAnalytics,
  fetchSummary,
  fetchAllDashboardData,
};
