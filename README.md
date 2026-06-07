# 📚 Book REST API – Laravel verzió

Az eredeti PHP projekt Laravel 11-re portolva.  
Ugyanazokat a végpontokat támogatja, ugyanolyan JSON válaszokkal.

---

## Előfeltételek

- PHP 8.2+
- Composer
- MySQL (vagy MariaDB)
- Laravel CLI (opcionális)

---

## 1. Telepítés lépései

### 1.1 – Csomagok telepítése

```bash
cd bookapi
composer install
```

### 1.2 – .env fájl létrehozása

```bash
cp .env.example .env
php artisan key:generate
```

### 1.3 – Adatbázis beállítása

Nyisd meg a `.env` fájlt és írd be a saját adataidat:

```env
DB_DATABASE=dg_restapi
DB_USERNAME=root
DB_PASSWORD=           # ha van jelszó, írd be
```

Hozd létre az adatbázist MySQL-ben (ha még nem létezik):

```sql
CREATE DATABASE dg_restapi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 1.4 – Migrációk futtatása (táblák létrehozása)

```bash
php artisan migrate
```

### 1.5 – (Opcionális) Minta adatok betöltése

```bash
php artisan db:seed
```

Ez létrehoz 2 szerzőt, 2 kiadót, 2 kategóriát és 2 könyvet.

---

## 2. Szerver indítása

```bash
php artisan serve
```

Az API elérhető: **http://localhost:8000**

> A frontend `api-client.js`-ben az alap URL `http://localhost:6363`.  
> Ha `php artisan serve`-t használsz (8000-es port), módosítsd a frontendben:
> ```js
> const client = new ApiClient('http://localhost:8000');
> ```

---

## 3. Végpontok

### Books (Könyvek)

| Metódus | URL              | Leírás                   |
|---------|------------------|--------------------------|
| GET     | /books           | Összes könyv             |
| GET     | /books/{id}      | Egy könyv                |
| POST    | /books           | Új könyv létrehozása     |
| PUT     | /books/{id}      | Könyv módosítása         |
| DELETE  | /books/{id}      | Könyv törlése            |

### Authors (Szerzők)

| Metódus | URL                   | Leírás                         |
|---------|-----------------------|--------------------------------|
| GET     | /authors              | Összes szerző                  |
| GET     | /authors/{id}         | Egy szerző                     |
| GET     | /authors/{id}/books   | Egy szerző könyvei             |
| POST    | /authors              | Új szerző                      |
| PUT     | /authors/{id}         | Szerző módosítása              |
| DELETE  | /authors/{id}         | Szerző + könyvei törlése       |

### Categories (Kategóriák)

| Metódus | URL                      | Leírás                          |
|---------|--------------------------|---------------------------------|
| GET     | /categories              | Összes kategória                |
| GET     | /categories/{id}         | Egy kategória                   |
| GET     | /categories/{id}/books   | Egy kategória könyvei           |
| POST    | /categories              | Új kategória                    |
| PUT     | /categories/{id}         | Kategória módosítása            |
| DELETE  | /categories/{id}         | Kategória + könyvei törlése     |

### Publishers (Kiadók)

| Metódus | URL                      | Leírás                          |
|---------|--------------------------|---------------------------------|
| GET     | /publishers              | Összes kiadó                    |
| GET     | /publishers/{id}         | Egy kiadó                       |
| GET     | /publishers/{id}/books   | Egy kiadó könyvei               |
| POST    | /publishers              | Új kiadó                        |
| PUT     | /publishers/{id}         | Kiadó módosítása                |
| DELETE  | /publishers/{id}         | Kiadó + könyvei törlése         |

---

## 4. Példa kérések (curl)

```bash
# Összes könyv
curl http://localhost:8000/books

# Új szerző
curl -X POST http://localhost:8000/authors \
  -H "Content-Type: application/json" \
  -d '{"name": "Fekete István"}'

# Új könyv
curl -X POST http://localhost:8000/books \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Tüskevár",
    "isbn": "978-963-11-0001-1",
    "price": 1990,
    "description": "Klasszikus magyar ifjúsági regény.",
    "ratings": 4.7,
    "author_id": 1,
    "publisher_id": 1,
    "category_id": 1
  }'

# Szerző módosítása
curl -X PUT http://localhost:8000/authors/1 \
  -H "Content-Type: application/json" \
  -d '{"name": "Rowling, J.K."}'

# Könyv törlése
curl -X DELETE http://localhost:8000/books/1
```

---

## 5. Projektstruktúra

```
bookapi/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── BookController.php
│   │   │   ├── AuthorController.php
│   │   │   ├── CategoryController.php
│   │   │   └── PublisherController.php
│   │   └── Middleware/
│   │       └── CorsMiddleware.php
│   ├── Interfaces/
│   │   └── RepositoryInterface.php
│   └── Repositories/
│       ├── BaseRepository.php
│       ├── BookRepository.php
│       ├── AuthorRepository.php
│       ├── CategoryRepository.php
│       └── PublisherRepository.php
├── bootstrap/
│   ├── app.php
│   └── providers.php
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   ├── migrations/
│   │   └── 2024_01_01_000000_create_bookapi_tables.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── routes/
│   └── api.php
├── public/
│   └── index.php
├── .env.example
├── artisan
└── composer.json
```

---

## 6. Különbségek az eredeti PHP projekthez képest

| Eredeti PHP | Laravel verzió |
|-------------|----------------|
| Kézi routing (Request::handle) | Laravel Router (routes/api.php) |
| mysqli direkt | Laravel DB facade (PDO) |
| Kézi JSON válasz (Response::ok) | response()->json() |
| Kézi validáció nincs | Laravel $request->validate() |
| CORS: kézi header() | CorsMiddleware |
| Autoload: Composer PSR-4 | Ugyanaz, Laravel keretben |
