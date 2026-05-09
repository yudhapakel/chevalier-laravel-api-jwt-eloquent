# Chevalier Laravel API JWT Eloquent

REST API backend untuk task Study Group Chevalier Lab: **Laravel API + JWT + Eloquent**.

Project ini dibuat dari nol menggunakan Laravel dan mencakup:

- JWT authentication menggunakan `tymon/jwt-auth`
- Endpoint register, login, profile, logout, refresh token
- CRUD resource `Product`
- Relasi Eloquent `Category hasMany Product` dan `Product belongsTo Category`
- Response JSON konsisten
- Validation error `422`, unauthorized `401`, dan not found `404` dalam format JSON
- Search, pagination, dan eager loading relasi lewat query `include=category`
- Seeder data demo
- Feature test untuk endpoint utama

---

## Tech Stack

- PHP 8.5+
- Laravel 13
- Composer
- SQLite default untuk development lokal
- `tymon/jwt-auth`

---

## Entity Relationship

```text
categories
- id
- name
- description
- timestamps

products
- id
- category_id -> categories.id
- name
- description
- price
- stock
- internal_note
- timestamps
```

Relasi:

- `Category` has many `Product`
- `Product` belongs to `Category`

---

## Setup Project

Clone repository:

```bash
git clone https://github.com/yudhapakel/chevalier-laravel-api-jwt-eloquent.git
cd chevalier-laravel-api-jwt-eloquent
```

Install dependencies:

```bash
composer install
```

Copy env:

```bash
cp .env.example .env
```

Generate app key:

```bash
php artisan key:generate
```

Generate JWT secret:

```bash
php artisan jwt:secret
```

Buat file database SQLite jika belum ada:

```bash
touch database/database.sqlite
```

Pastikan `.env` memakai SQLite:

```env
DB_CONNECTION=sqlite
```

Jalankan migration + seeder:

```bash
php artisan migrate:fresh --seed
```

Jalankan server:

```bash
php artisan serve
```

Base URL lokal:

```text
http://127.0.0.1:8000/api
```

---

## Demo Account dari Seeder

```text
Email    : admin@example.com
Password : password123
```

---

## Format Response JSON

Sukses:

```json
{
  "success": true,
  "message": "Product created successfully",
  "data": {}
}
```

Error validasi `422`:

```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

Unauthorized `401`:

```json
{
  "success": false,
  "message": "Unauthorized",
  "errors": null
}
```

Not found `404`:

```json
{
  "success": false,
  "message": "Resource not found",
  "errors": null
}
```

---

## API Endpoints

### Health Check

```http
GET /api/health
```

---

## Authentication

### Register

```http
POST /api/auth/register
Content-Type: application/json
```

Body:

```json
{
  "name": "Yudha Harwanto",
  "email": "yudha@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

### Login

```http
POST /api/auth/login
Content-Type: application/json
```

Body:

```json
{
  "email": "admin@example.com",
  "password": "password123"
}
```

Response berisi JWT token:

```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "access_token": "...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {}
  }
}
```

Gunakan token untuk endpoint protected:

```http
Authorization: Bearer <access_token>
```

### Me

```http
GET /api/auth/me
Authorization: Bearer <access_token>
```

### Logout

```http
POST /api/auth/logout
Authorization: Bearer <access_token>
```

### Refresh Token

```http
POST /api/auth/refresh
Authorization: Bearer <access_token>
```

---

## Categories API

Semua endpoint category butuh JWT token.

### List Categories

```http
GET /api/categories
Authorization: Bearer <access_token>
```

Dengan relasi products:

```http
GET /api/categories?include=products
```

### Create Category

```http
POST /api/categories
Authorization: Bearer <access_token>
Content-Type: application/json
```

Body:

```json
{
  "name": "Books",
  "description": "Books category"
}
```

### Detail Category

```http
GET /api/categories/{id}
```

Dengan relasi products:

```http
GET /api/categories/{id}?include=products
```

### Update Category

```http
PUT /api/categories/{id}
```

Body:

```json
{
  "name": "Updated Books",
  "description": "Updated description"
}
```

### Delete Category

```http
DELETE /api/categories/{id}
```

---

## Products API

Semua endpoint product butuh JWT token.

### List Products

```http
GET /api/products
Authorization: Bearer <access_token>
```

Support search dan pagination:

```http
GET /api/products?search=mouse&per_page=5
```

Support eager loading category untuk menghindari N+1 query:

```http
GET /api/products?include=category
```

Search + eager loading:

```http
GET /api/products?include=category&search=mouse
```

### Create Product

```http
POST /api/products
Authorization: Bearer <access_token>
Content-Type: application/json
```

Body:

```json
{
  "category_id": 1,
  "name": "Mechanical Keyboard",
  "description": "RGB mechanical keyboard",
  "price": 450000,
  "stock": 12,
  "internal_note": "Promo item"
}
```

### Detail Product

```http
GET /api/products/{id}
```

Dengan relasi category:

```http
GET /api/products/{id}?include=category
```

### Update Product

```http
PUT /api/products/{id}
Authorization: Bearer <access_token>
Content-Type: application/json
```

Body:

```json
{
  "category_id": 1,
  "name": "Updated Mechanical Keyboard",
  "description": "Updated description",
  "price": 500000,
  "stock": 10,
  "internal_note": "Updated internal note"
}
```

### Delete Product

```http
DELETE /api/products/{id}
Authorization: Bearer <access_token>
```

---

## Contoh Test dengan cURL

Login dan simpan token:

```bash
TOKEN=$(curl -s -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password123"}' \
  | python -c "import sys,json; print(json.load(sys.stdin)['data']['access_token'])")
```

Ambil products dengan relasi category:

```bash
curl -X GET "http://127.0.0.1:8000/api/products?include=category" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN"
```

Buat category:

```bash
curl -X POST http://127.0.0.1:8000/api/categories \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{"name":"Books","description":"Books category"}'
```

Buat product:

```bash
curl -X POST http://127.0.0.1:8000/api/products \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{"category_id":1,"name":"Mechanical Keyboard","description":"RGB mechanical keyboard","price":450000,"stock":12,"internal_note":"Promo item"}'
```

---

## Testing

Jalankan automated test:

```bash
php artisan test
```

Test yang tersedia mencakup:

- Register user dan menerima JWT token
- Protected endpoint menolak request tanpa token
- Authenticated user membuat dan melihat product dengan category
- Not found response dalam JSON

---

## Checklist Task

- [x] Project Laravel dibuat dari nol
- [x] API route aktif di `routes/api.php`
- [x] JWT auth menggunakan `tymon/jwt-auth`
- [x] User model implement `JWTSubject`
- [x] Guard `api` memakai driver `jwt`
- [x] AuthController dan route auth dibuat
- [x] Error API berbentuk JSON
- [x] Product model, migration, controller, dan CRUD dibuat
- [x] Category model dan relasi dibuat
- [x] Endpoint relasi menggunakan eager loading
- [x] Search dan pagination di product list
- [x] README berisi setup dan contoh request/response
- [x] Feature test tersedia

---

## Author

Yudha Harwanto — Chevalier Lab Backend Study Group
