<template>
  <div class="layout">
    <nav class="navbar">
      <h1>📚 Books App</h1>
      <ul>
        <li><router-link to="/">Libros</router-link></li>
        <li><router-link to="/reviews">Crear Reseña</router-link></li>
      </ul>
    </nav>

    <main>
      <router-view />
    </main>
  </div>
</template>

<script setup></script>

<style>
body {
  margin: 0;
  background: #f6f6f6;
  font-family: "Inter", Arial, sans-serif;
}

.layout {
  width: 100%;
}

.navbar {
  background: #4a4ef5;
  padding: 15px 30px;
  color: white;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.navbar ul {
  display: flex;
  list-style: none;
  gap: 20px;
}

.navbar a {
  color: white;
  text-decoration: none;
  font-weight: bold;
}

main {
  padding: 30px;
}
</style>
