<template>
  <div class="card">
    <button @click="fetchBooks" class="btn">🔄 Refrescar</button>

    <div v-if="loading" class="loading">Cargando libros...</div>

    <ul v-else class="list">
      <li v-for="book in books" :key="book.title" class="item">
        <strong>{{ book.title }}</strong>
        <span class="rating">⭐ {{ book.average_rating }}</span>
        <div class="author">
          {{ book.author }} — {{ book.published_year }}
        </div>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

const books = ref([]);
const loading = ref(false);

const fetchBooks = async () => {
  loading.value = true;
  try {
    const { data } = await axios.get("/api/books");
    books.value = data;
  } catch (err) {
    console.error("Error al obtener libros:", err);
  } finally {
    loading.value = false;
  }
};

onMounted(fetchBooks);
</script>

<style scoped>
.card {
  background: white;
  border-radius: 8px;
  padding: 20px;
}

.btn {
  background: #4a4ef5;
  color: white;
  border: none;
  padding: 8px 15px;
  border-radius: 6px;
  cursor: pointer;
  margin-bottom: 15px;
}

.list {
  list-style: none;
  padding: 0;
}

.item {
  background: #ececff;
  border-radius: 6px;
  padding: 15px;
  margin-bottom: 10px;
}

.rating {
  margin-left: 10px;
  color: #ffb300;
}

.author {
  font-size: 0.9em;
  color: #444;
}
</style>
