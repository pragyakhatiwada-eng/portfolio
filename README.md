# 📚 BookBridge

**A Second-Hand Book Exchange Platform**

BookBridge is a web-based platform developed as a BCA college project. It helps users discover second-hand books, place book requests, and exchange books with other readers.

## ✨ Features

- User registration, login, and authentication.
- Browse and search available books.
- Filter books by category.
- View book details and availability.
- Place book orders and track order status.
- Choose Cash on Delivery or eSewa sandbox payment.
- Submit and manage book exchange requests.
- User profile management.
- Admin dashboard.
- Admin book management (add, edit, and delete).
- Admin order and exchange request management.
- Email notifications for order updates.

## 🛠️ Technologies Used

- **Frontend:** HTML, CSS, JavaScript, Bootstrap
- **Backend:** PHP, Laravel 12
- **Database:** MySQL
- **Development Environment:** XAMPP
- **Code Editor:** Visual Studio Code

## ⚙️ Installation and Setup

1. Clone or download this repository.
2. Open the project folder in VS Code.
3. Install dependencies:

   ```bash
   composer install
   npm install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your database settings in `.env`.
7. Run database migrations:

   ```bash
   php artisan migrate
   ```

8. Build frontend assets:

   ```bash
   npm run build
   ```

9. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

10. Open `http://127.0.0.1:8000` in your browser.

## 💳 Payment Information

BookBridge includes an eSewa sandbox payment integration for testing purposes. Sandbox transactions do not involve real money. Cash on Delivery is also available.

## 🎓 Project Information

**Project Name:** BookBridge  
**Project Type:** BCA Academic Project  
**Framework:** Laravel 12

---

*BookBridge — Connecting readers through books.*