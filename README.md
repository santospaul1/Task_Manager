# Task Management Application

A full‑stack task management application built with **Laravel (PHP 8+)** for the backend and **Vue.js 3 (Composition API)** for the frontend.  
It demonstrates RESTful API design, authentication with Laravel Sanctum, and a responsive UI for managing tasks.

---

## 🚀 Features

### Backend (Laravel)
- **CRUD APIs** for tasks (create, read, update, delete).
- **Validation & Error Handling** for clean input.
- **Pagination, Sorting, Filtering** on task list.
- **Authentication & Authorization** with Laravel Sanctum:
  - Only authenticated users can manage tasks.
  - Each user can only access their own tasks.
- **Database schema**:
  - `id`, `title`, `description`, `due_date`, `user_id`.
- **Performance optimizations**:
  - Query scopes for filtering.
  - Indexes on `title` and `due_date`.
  - Optional caching for task lists.

### Frontend (Vue.js)
- **Task List Page**:
  - Displays tasks in responsive card layout.
  - Search, sort, and paginate tasks.
  - Overdue tasks highlighted.
- **Task Details Page**:
  - View full details in a styled card.
  - Edit or delete directly from details view.
- **Task Form**:
  - Create and update tasks with validation.
- **Authentication**:
  - Login with Sanctum token.
  - Route protection using Vue Router.
- **Responsive Design** for desktop, tablet, and mobile.

---

## 🛠️ Technology Stack

- **Backend**: Laravel (latest stable), PHP 8+
- **Frontend**: Vue.js 3 (Composition API), Vite
- **Database**: MySQL or PostgreSQL
- **Auth**: Laravel Sanctum
- **API Docs**: Laravel API Resources (or Swagger optional)

---

## ⚙️ Installation

### Backend (Laravel)
```bash
# Clone repo
git clone https://github.com/santospaul1/task_manager.git
cd task-manager/backend

# Install dependencies
composer install

# Copy env and configure DB
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Install Sanctum
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate

# Start server
php artisan serve
Frontend (Vue.js)
bash
cd ../frontend

# Install dependencies
npm install

# Start dev server
npm run dev
🔑 Authentication Flow
Login:
POST /api/login with email & password → returns Sanctum token.

Store token:
Frontend saves token in localStorage.

Authenticated requests:
Include Authorization: Bearer <token> in headers.

Logout:
POST /api/logout → invalidates token.

📖 API Endpoints
POST /api/login → authenticate user

POST /api/logout → logout user

GET /api/tasks → list tasks (with pagination, sorting, filtering)

GET /api/tasks/{id} → show single task

POST /api/tasks → create task

PUT /api/tasks/{id} → update task

DELETE /api/tasks/{id} → delete task

🎨 Frontend Pages
/login → Login form

/tasks → Task list (cards, search, sort, pagination)

/tasks/:id → Task details (card view, edit/delete)

Task form modal for create/update

✅ Evaluation Criteria
Clean code structure and maintainability.

Efficient API design and implementation.

Responsive, user‑friendly frontend.

Proper authentication & authorization.

Performance optimizations (indexes, caching).

📌 Notes
Ensure CORS is configured in config/cors.php to allow requests from your Vue dev server (http://localhost:5173).

Use php artisan optimize:clear if you encounter caching issues.

Adjust .env for database credentials and Sanctum domain settings.

📄 License
This project is for educational and evaluation purposes.
Feel free to adapt and extend it for your own use.
