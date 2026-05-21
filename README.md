# BriBooks Backend Assignment - Books Management API

Welcome to the backend system for the BriBooks Assignment. This project is built using **Laravel 12** and **MySQL**, featuring robust **JWT (JSON Web Token) Authentication** and a complete **Books CRUD Management API**.

This system implements advanced backend features like input validation, search filtering, pagination, secure Eloquent models to prevent SQL injection, database indexing for optimal performance, and soft deletes.

---

## 🎥 Project Demo Video
You can watch the complete walkthrough of this project and API execution here:
👉 **[Watch the Demo Video](https://app.screencastify.com/watch/6MGoVtC3pt19dT9z0Gzq?checkOrg=9948d4de-6923-42eb-8a83-06fd1f1f1e91)**

---

## 🛠️ Technology Stack
* **Framework:** Laravel 12 (PHP ^8.2)
* **Database:** MySQL
* **Authentication:** JWT (via `tymon/jwt-auth`)
* **Features:** Search, Pagination (5 per page), Soft Deletes, Robust Validation

---

## 📦 Project Directory Contents
Inside this repository, you will find the complete source code and all required deliverables for evaluation:
* **`bribooks_assignment.sql`** — Database SQL schema and sample data dump.
* **`BriBooks-Assignment.postman_collection.json`** — The exported Postman collection containing all test requests (Auth & Books CRUD).
* **`README.md`** — This documentation file.

---

## 🚀 Local Installation & Setup Steps

Follow these simple steps to set up and run this project on your local machine:

### Step 1: Clone the Repository
Clone the project to your local machine (e.g., inside your XAMPP `htdocs` directory):
```bash
git clone https://github.com/shahalam100/bribooks-assignment.git
cd bribooks-assignment
```

### Step 2: Install Composer Dependencies
Run composer install to download all backend dependencies:
```bash
composer install
```

### Step 3: Configure Environment File (`.env`)
1. Duplicate the `.env.example` file and name it `.env`.
2. Configure your database settings inside the `.env` file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bribooks_assignment
   DB_USERNAME=root
   DB_PASSWORD=YOUR_DATABASE_PASSWORD
   ```

### Step 4: Generate Application Key
Generate the Laravel standard application encryption key:
```bash
php artisan key:generate
```

### Step 5: Configure JWT Secret Key
Generate the secret token key used for signing JWT Authentication tokens:
```bash
php artisan jwt:secret
```

### Step 6: Setup Database & Run Migrations
You can set up the database in **two ways**:

#### Option A: Import the SQL Dump (Recommended)
1. Open your local **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Create a new database named `bribooks_assignment`.
3. Select the database, click the **Import** tab, choose the `bribooks_assignment.sql` file present in the root of this project, and click **Import**.

#### Option B: Run Fresh Migrations
Alternatively, you can let Laravel create the tables and indexes automatically:
1. Create a database named `bribooks_assignment` in MySQL.
2. Run the migrations command in your terminal:
   ```bash
   php artisan migrate
   ```

### Step 7: Serve the Application
Start the Laravel local development server:
```bash
php artisan serve
```
The API will now be running at **`http://127.0.0.1:8000`**.

---

## 📁 API Endpoints Documentation

All endpoints are prefixed with `/api`. Protected routes require the `Authorization: Bearer <your_jwt_token>` header.

### 🔑 Part 1: Authentication Endpoints (Public)

#### 1. User Registration
* **Endpoint:** `POST /api/auth/register`
* **Body (JSON):**
  ```json
  {
      "name": "Shah Alam",
      "email": "shah@example.com",
      "password": "password123"
  }
  ```

#### 2. User Login
* **Endpoint:** `POST /api/auth/login`
* **Body (JSON):**
  ```json
  {
      "email": "shah@example.com",
      "password": "password123"
  }
  ```
  * *Returns a JWT token which is used to access protected routes.*

#### 3. User Profile (Protected)
* **Endpoint:** `GET /api/auth/profile`
* **Headers:** 
  * `Authorization: Bearer <token>`
  * `Accept: application/json`

---

### 📚 Part 2: Books Management Endpoints (Protected)
*All these endpoints require a valid JWT token in the headers: `Authorization: Bearer <token>`*

#### 1. Add a Book
* **Endpoint:** `POST /api/books`
* **Body (form-data / multipart/form-data):**
  * `title` (required, string)
  * `author` (required, string)
  * `price` (required, numeric)
  * `published_date` (required, date format `YYYY-MM-DD`)
  * `cover_image` (optional, image file: png/jpg/jpeg, max 2MB)

#### 2. Get All Books (with Pagination & Search)
* **Endpoint:** `GET /api/books`
* **Optional Query Parameters:**
  * `search` (filter by title or author) — e.g., `/api/books?search=Shah`
  * `page` (navigate page results, 5 items per page) — e.g., `/api/books?page=2`

#### 3. Get Single Book by ID
* **Endpoint:** `GET /api/books/{id}`
  * e.g., `/api/books/1`

#### 4. Update Book Details
* **Endpoint:** `POST /api/books/{id}` *(using method spoofing)* or `PUT /api/books/{id}`
* **How to update with a new Cover Image (Postman form-data):**
  * **HTTP Method:** `POST`
  * **URL:** `http://127.0.0.1:8000/api/books/{id}`
  * **Body fields (form-data):**
    * Add custom parameter: `_method` with value `PUT`
    * `title`, `author`, `price`, `published_date`, `cover_image` (new file)

#### 5. Delete Book (Soft Delete)
* **Endpoint:** `DELETE /api/books/{id}`
  * *Marks the book record as deleted by populating the `deleted_at` timestamp. The book remains in the database but is automatically hidden from GET queries.*

---

## ⚡ How to Import & Test in Postman

1. Open your **Postman** desktop application.
2. Click on the **Import** button in the top-left corner.
3. Drag and drop the `BriBooks-Assignment.postman_collection.json` file from the root folder of this project.
4. Set up your environment token:
   * First, call the **Register** or **Login** request.
   * Copy the returned `token` string.
   * Open other requests, go to the **Authorization** tab, select **Bearer Token**, and paste your token there.
5. You can now execute and test all endpoints!
