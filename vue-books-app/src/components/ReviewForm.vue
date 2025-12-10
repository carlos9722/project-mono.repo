<template>
  <form class="card" @submit.prevent="submitReview">
    <label>
      ID del libro:
      <input type="number" v-model="review.book_id" required />
    </label>

    <label>
      Calificación:
      <select v-model="review.rating" required>
        <option v-for="n in 5" :key="n" :value="n">
          {{ n }}
        </option>
      </select>
    </label>

    <label>
      Comentario:
      <textarea v-model="review.comment" required></textarea>
    </label>

    <button class="btn">Enviar Reseña</button>

    <p v-if="message" class="message">{{ message }}</p>
  </form>
</template>

<script setup>
import { reactive, ref } from "vue";
import axios from "axios";

const review = reactive({
  book_id: "",
  rating: "",
  comment: ""
});

const message = ref("");

const submitReview = async () => {
  try {
    const response = await axios.post("/api/reviews", review);
    message.value = "✔️ Reseña enviada correctamente";
  } catch (err) {
    console.error(err);
    message.value = "❗ Error al enviar la reseña";
  }
};
</script>

<style scoped>
.card {
  background: white;
  padding: 20px;
  border-radius: 8px;
  max-width: 400px;
}

label {
  display: block;
  margin-bottom: 15px;
}

input,
select,
textarea {
  width: 100%;
  padding: 8px;
  margin-top: 6px;
  border-radius: 6px;
  border: 1px solid #ccc;
}

.btn {
  background: #4a4ef5;
  color: white;
  border: none;
  padding: 10px 15px;
  border-radius: 6px;
  cursor: pointer;
}

.message {
  margin-top: 15px;
  font-weight: bold;
}
</style>
