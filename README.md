# Architecture & Design Decisions

This project is a tiny Laravel code example that demonstrates how to write and structure code in laravel APP.

---

## 🏗 Application Structure

The codebase is organized using the following layers:

Controller → Form Request → Service → Job → API Resource

### Responsibilities

- **Controller**
  - Handles HTTP concerns only (request / response)
  - Delegates business logic to services

- **Form Request**
  - Encapsulates request validation and authorization
  - Keeps controllers clean and reusable

- **Service**
  - Contains business logic and use-case orchestration
  - Acts as the main entry point for application behavior

- **Job**
  - Handles asynchronous side effects (e.g. sending emails)
  - Keeps request lifecycle fast and non-blocking

- **API Resource**
  - Controls and standardizes API response structure
  - Prevents accidental exposure of internal model attributes

## 📁 Folder Structure

- app/
    - ├── Http/
        - ├── Controllers/
        - ├── Requests/
        - └── Resources/
    - ├── Services/
    - ├── Jobs/
    - ├── Models/

## For task questions's answers, 
see **[SYSTEMDESIGN.md](./SYSTEMDESIGN.md)**.


### Installation

 ```
git clone https://github.com/abeer93/9h_demo.git
cd 9h_demo
cp .env.example .env
composer install
php artisan key:generate
php artisan serve --port 8080
  ```



