import { createRouter, createWebHistory } from "vue-router";
import BooksPage from "./pages/BooksPage.vue";
import ReviewsPage from "./pages/ReviewsPage.vue";

const routes = [
  { path: "/", name: "books", component: BooksPage },
  { path: "/reviews", name: "reviews", component: ReviewsPage }
];

export default createRouter({
  history: createWebHistory(),
  routes
});
