import { createApp } from "vue";
import "./assets/app.css";
// import "./assets/style.css";
import App from "./App.vue";
import router from "./router/view.js";

const app = createApp(App);
app.use(router);
app.mount("#app");
