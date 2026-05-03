# Alpha Store 🛒💻

Alpha Store is a full-stack, production-ready e-commerce platform built specifically for computer accessories and electronics. It provides a seamless shopping experience for users, a dedicated portal for delivery personnel, and a robust backend administration system.

## 🚀 Tech Stack

### Frontend (`Alpha_project`)
- **Framework:** React 18 with Vite for lightning-fast builds
- **Routing:** React Router v6 for smooth Single Page Application (SPA) navigation
- **Styling:** Tailwind CSS & Custom CSS for a highly responsive, modern, and aesthetic UI
- **State Management:** React Hooks & Context/Redux
- **Icons & UI:** React Icons, Unsplash Image Fallbacks

### Backend (`AdminAlpha`)
- **Framework:** Laravel 10 (PHP)
- **Database:** MySQL
- **Authentication:** Laravel Sanctum for secure RESTful API token authentication
- **Mailing:** Symfony Mailer configured with Ethereal/SMTP for Order Confirmations and OTPs
- **Storage:** Local Storage Symlinking (`public/storage`) for product images

---

## ✨ Key Features

### 👤 User/Customer Features
*   **Authentication & Profiles:** Secure Login/Registration, Password Reset via OTP, and User Profile Management.
*   **Product Catalog:** Browse products by category, view detailed specifications, and check stock availability.
*   **Featured Products:** Dynamic highlighting of best-selling and top-rated items.
*   **Shopping Cart & Checkout:** Seamless cart management, subtotal calculation, and multiple payment methods (Cash on Delivery & Online Payment integration).
*   **Order Management:** Real-time order tracking, comprehensive Order History, and PDF Invoice generation.
*   **Wishlist:** Save favorite products for later purchase.
*   **Feedback & Reviews:** Post-purchase product reviews and customer contact forms.

### 🚚 Delivery Personnel Features
*   **Dedicated Login:** Separate authentication flow for delivery boys.
*   **Order Assignments:** View assigned deliveries and customer addresses.
*   **Delivery Status Tracking:** Update order status from 'Dispatched' to 'Delivered'.
*   **OTP Verification:** Forgot password flows secured by email OTP verification.

### ⚙️ Admin / Backend API
*   **Product & Category Management:** Full CRUD APIs for managing store inventory.
*   **Order Processing:** API endpoints for validating checkout, clearing carts, and confirming orders.
*   **Automated Emails:** Automated Order Confirmation receipts and OTP generation.

---

## 🛠️ Local Development Setup

### 1. Backend Setup (`AdminAlpha`)
```bash
cd AdminAlpha
composer install
cp .env.example .env
# Configure your MySQL database credentials in .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
*Note: Ensure your `.env` has `APP_URL=http://127.0.0.1:8000` to properly serve images to the frontend.*

### 2. Frontend Setup (`Alpha_project`)
```bash
cd Alpha_project
npm install
npm run dev
```

### 3. Email Configuration (Testing)
The project currently uses **Ethereal Email** for catching outgoing emails (OTP, Order Confirmations) without spamming real inboxes. 
To view dispatched emails during local development, check the Ethereal inbox configured in your `.env` file at `https://ethereal.email/login`.

---

## 🐛 Recent Fixes & Optimizations
- **Image Resolution:** Restored missing product images by repairing the Laravel `storage:link` and aligning the `APP_URL` across environments.
- **Frontend Build Stability:** Resolved all ESLint hooks (`exhaustive-deps`) and state mutation bugs, ensuring warning-free production builds.
- **SMTP Timeout Resolution:** Implemented graceful `try-catch` fallbacks for API mailers to prevent application crashes during Google SMTP timeouts.

---
*Built with ❤️ by Team Alpha.*
