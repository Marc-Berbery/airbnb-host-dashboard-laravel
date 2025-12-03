# 🏡 Laravel Airbnb Host Dashboard

A full-featured Laravel 10 web application designed for Airbnb Hosts to manage properties, bookings, FAQs, messaging, and guest interactions—all from a single dashboard.

This project was built as part of your university coursework and focuses on real-world concepts: authentication, CRUD operations, user/host workflows, messaging, and third-party integrations such as Google Maps API.

---

## 🚀 Features

### 🔐 Authentication & Roles
- Host login & registration
- Email verification
- Middleware-protected routes for hosts
- Forgot password / Reset flow

### 🏠 Property Management
- Add, edit, delete properties
- Upload images
- Manage availability
- Map location selection using Google Maps API
- Property list with pagination

### 📅 Booking Management
- View all bookings
- Accept / decline booking requests
- Update booking status
- Host-level filtering and sorting

### 💬 Host–Guest Messaging System
- Real-time style messaging between host and guest
- Conversations grouped by user
- UI similar to a messaging app
- No page reload (AJAX-based)

### ❓ FAQ Manager
- Hosts can create FAQs
- Each property can have its own FAQ list
- Guests can view FAQs on the client side

### 📍 Location Picker (Google Maps Integration)
- Drag & drop marker
- Auto-fill coordinates
- Saved directly to property model

### 🧭 Navigation Dashboard
- Clean host dashboard layout
- Sidebar navigation
- Overview cards: bookings, properties, messages, revenue (optional)

---

## 🛠️ Technologies Used
- Laravel 10
- Blade templates
- MySQL
- Bootstrap
- Google Maps API (location picker)
- AJAX / jQuery
- Laravel Mix
- PHP 8+

---

## 🖥️ How to Run the Project Locally

### 1. Clone the Repository

### 2. Install PHP Dependencies
    composer install

### 3. Install JS Dependencies
    npm install

### 4. Environment Setup

Create your .env file:
    cp .env.example .env

Generate app key:
    php artisan key:generate

### 5. Set Up Your Database

In .env, update:
    DB_DATABASE=airbnb_host
    DB_USERNAME=root
    DB_PASSWORD=

Then run migrations:
    php artisan migrate

### 6. Add Google Maps Key

### 7. Run the Server
    php artisan serve
