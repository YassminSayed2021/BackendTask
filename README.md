# BackendTask
laravel-api
# Task Management API (Laravel)

A simple REST API built with **Laravel** for managing tasks and categories.

---

##  Setup Instructions

1. **Clone the project**
   ```bash
   git clone https://github.com/your-username/task-api.git
   cd task-api
Install dependencies

bash
Copy code
composer install
Setup environment variables
Copy .env.example → .env and update database settings:

env
Copy code
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_api
DB_USERNAME=root
DB_PASSWORD=
Run migrations & seeders

bash
Copy code
php artisan migrate --seed
Start the server

bash
Copy code
php artisan serve
Server will run on: http://127.0.0.1:8000

