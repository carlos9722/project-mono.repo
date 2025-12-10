# 📚 Book Reviews API

API REST construida con Symfony 6 para gestionar libros y sus reseñas.

## 🚀 Tecnologías

- Symfony 6.4
- PHP 8.1+
- Doctrine ORM
- API Platform
- MySQL/PostgreSQL
- Symfony Validator

## 📋 Requisitos Previos

- PHP 8.1 o superior
- Composer
- MySQL 8.0+ o PostgreSQL 13+
- Symfony CLI (opcional)

## 🔧 Instalación

### 1. Clonar el repositorio

```bash
git clone <repository-url>
cd book-reviews-api
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar variables de entorno

```bash
cp .env .env.local
```

Edita `.env.local` y configura tu base de datos:

```env
DATABASE_URL="mysql://user:password@127.0.0.1:3306/book_reviews_db?serverVersion=8.0&charset=utf8mb4"
```

### 4. Crear la base de datos

```bash
php bin/console doctrine:database:create
```

### 5. Ejecutar migraciones

```bash
php bin/console doctrine:migrations:migrate
```

### 6. Cargar datos iniciales

**Opción A: Usando Fixtures (recomendado)**

```bash
php bin/console doctrine:fixtures:load
```

**Opción B: Usando SQL directo**

```bash
mysql -u user -p book_reviews_db < seed.sql
# O para PostgreSQL:
psql -U user -d book_reviews_db -f seed.sql
```

### 7. Iniciar el servidor

```bash
# Usando Symfony CLI
symfony server:start

# O usando PHP built-in server
php -S localhost:8000 -t public/
```

La API estará disponible en: `http://localhost:8000`

## 📡 Endpoints

### 1. Listar Libros

**GET** `/api/books`

Retorna todos los libros con su calificación promedio.

**Respuesta:**

```json
[
  {
    "title": "El Arte de Programar",
    "author": "Donald Knuth",
    "published_year": 1968,
    "average_rating": 4.5
  },
  {
    "title": "Clean Code",
    "author": "Robert C. Martin",
    "published_year": 2008,
    "average_rating": 4.7
  }
]
```

**Notas técnicas:**

- `average_rating` se calcula usando DQL con función `AVG()` directamente en la base de datos
- Si un libro no tiene reseñas, `average_rating` será `null`
- El cálculo es eficiente: una sola query con `LEFT JOIN` y `GROUP BY`

### 2. Crear Reseña

**POST** `/api/reviews`

Registra una nueva reseña para un libro.

**Request Body:**

```json
{
  "book_id": 1,
  "rating": 5,
  "comment": "Excelente libro"
}
```

**Validaciones:**

- `book_id`: debe existir en la base de datos (400 si no existe)
- `rating`: entero entre 1 y 5 (400 si está fuera de rango)
- `comment`: no puede estar vacío (400 si está vacío)

**Respuesta Exitosa (201):**

```json
{
  "id": 9,
  "book_id": 1,
  "rating": 5,
  "comment": "Excelente libro",
  "created_at": "2024-12-08 15:30:45"
}
```

**Respuesta Error (400):**

```json
{
  "error": "Validation failed",
  "details": {
    "rating": "La calificación debe estar entre 1 y 5"
  }
}
```

## 🧪 Ejemplos con cURL

### Obtener todos los libros

```bash
curl http://localhost:8000/api/books
```

### Crear una reseña válida

```bash
curl -X POST http://localhost:8000/api/reviews \
  -H "Content-Type: application/json" \
  -d '{
    "book_id": 1,
    "rating": 5,
    "comment": "Libro excepcional"
  }'
```

### Probar validación (rating inválido)

```bash
curl -X POST http://localhost:8000/api/reviews \
  -H "Content-Type: application/json" \
  -d '{
    "book_id": 1,
    "rating": 10,
    "comment": "Muy bueno"
  }'
```

### Probar validación (libro inexistente)

```bash
curl -X POST http://localhost:8000/api/reviews \
  -H "Content-Type: application/json" \
  -d '{
    "book_id": 999,
    "rating": 5,
    "comment": "Comentario"
  }'
```

## 📊 Datos Iniciales

El sistema incluye 3 libros con 8 reseñas:

### Libros

1. **El Arte de Programar** - Donald Knuth (1968)
2. **Clean Code** - Robert C. Martin (2008)
3. **Refactoring** - Martin Fowler (1999)

### Reseñas

- Libro 1: 2 reseñas (promedio: 4.5)
- Libro 2: 3 reseñas (promedio: 4.7)
- Libro 3: 3 reseñas (promedio: 4.0)

## 🏗️ Arquitectura

### Entidades

- **Book**: Representa un libro con título, autor y año de publicación
- **Review**: Representa una reseña con calificación (1-5), comentario y fecha

### Relaciones

- `Book` ↔ `Review`: OneToMany / ManyToOne
- Configuración: `Book.reviews` (inversedBy) ↔ `Review.book` (mappedBy)

### Cálculo de average_rating

El promedio se calcula de manera **eficiente** usando DQL:

```php
SELECT 
    b.title, 
    b.author, 
    b.publishedYear,
    AVG(r.rating) as average_rating
FROM App\Entity\Book b
LEFT JOIN b.reviews r
GROUP BY b.id
```

**Ventajas:**

- ✅ Una sola query a la base de datos
- ✅ No itera reseñas en PHP
- ✅ Escalable para miles de libros/reseñas
- ✅ El promedio se calcula en SQL (más rápido)

**Decisión de diseño:**

- Si un libro **no tiene reseñas**, `average_rating` será `null`
- Esto es más semánticamente correcto que retornar `0`
- El frontend puede interpretar `null` como "sin calificaciones aún"

## 🧹 Comandos Útiles

```bash
# Limpiar caché
php bin/console cache:clear

# Listar rutas
php bin/console debug:router

# Validar esquema de BD
php bin/console doctrine:schema:validate

# Ver queries SQL generadas
php bin/console doctrine:query:sql "SELECT * FROM book"

# Recrear BD desde cero
php bin/console doctrine:database:drop --force
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

## 📚 Documentación Adicional

- [Symfony Documentation](https://symfony.com/doc/current/index.html)
- [Doctrine ORM](https://www.doctrine-project.org/projects/doctrine-orm/en/latest/)
- [API Platform](https://api-platform.com/docs/)

## 🤝 Contribuir

1. Fork el proyecto
2. Crea una rama (`git checkout -b feature/nueva-funcionalidad`)
3. Commit tus cambios (`git commit -m 'Agrega nueva funcionalidad'`)
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Abre un Pull Request

## 📝 Licencia

Este proyecto es de código abierto y está disponible bajo la licencia MIT.