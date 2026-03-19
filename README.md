# 🏨 New Avenue Hotel – Laravel 12 Full Project

## Stack
- **Laravel 12** + **Blade** + **Bootstrap 5**
- **Stripe** for payments
- **SQLite / MySQL** database
- **Carbon** for date handling

---

## ⚡ Quick Setup (5 Steps)

### 1. Create Laravel project & copy files
```bash
composer create-project laravel/laravel new-avenue-hotel
cd new-avenue-hotel
```
Copy all files from this zip into the project folder (overwrite when asked).

### 2. Install Stripe
```bash
composer require stripe/stripe-php
```

### 3. Configure `.env`
```env
APP_NAME="New Avenue Hotel"
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
# Or for MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=new_avenue_hotel
# DB_USERNAME=root
# DB_PASSWORD=

STRIPE_KEY=pk_test_YOUR_STRIPE_PUBLISHABLE_KEY
STRIPE_SECRET=sk_test_YOUR_STRIPE_SECRET_KEY
```

### 4. Run migrations & seed
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 5. Start the server
```bash
php artisan serve
```

---

## 🔐 Login Credentials

### Admin Login
- **URL:** `http://localhost:8000/admin/login`
- **Email:** `admin@newavenue.com`
- **Password:** `admin123456`

### User Login
- Register at `http://localhost:8000/register`
- Or login at `http://localhost:8000/login`

---

## 📁 File Structure
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── HomeController.php         ← Homepage (dynamic)
│   │   ├── RoomController.php         ← Rooms listing + filter
│   │   ├── BookingController.php      ← Booking + Stripe
│   │   ├── Auth/
│   │   │   ├── AuthController.php     ← User login/register/logout
│   │   │   └── AdminAuthController.php← Admin login/logout
│   │   └── Admin/
│   │       └── AdminController.php    ← Dashboard, rooms, bookings, users
│   └── Middleware/
│       └── AdminMiddleware.php        ← Protects /admin routes
├── Models/
│   ├── User.php
│   ├── Room.php
│   ├── Booking.php
│   └── BookingDetail.php

resources/views/
├── layouts/
│   ├── app.blade.php                  ← Frontend layout
│   └── admin.blade.php                ← Admin layout
├── home/index.blade.php               ← Homepage (dynamic)
├── rooms/index.blade.php              ← Rooms listing page
├── booking/create.blade.php           ← Booking form + live price
├── mybookings/index.blade.php         ← My bookings page
├── auth/
│   ├── login.blade.php
│   ├── register.blade.php
│   └── admin-login.blade.php
└── admin/
    ├── dashboard.blade.php
    ├── rooms/
    │   ├── index.blade.php
    │   └── form.blade.php             ← Create + Edit rooms
    ├── bookings/
    │   ├── index.blade.php
    │   └── show.blade.php
    └── users.blade.php

database/
├── migrations/
│   ├── ..._create_users_table.php
│   ├── ..._create_rooms_table.php
│   └── ..._create_bookings_table.php
└── seeders/DatabaseSeeder.php         ← Admin + all 5 rooms seeded

routes/web.php                         ← All routes
public/
├── css/hotel.css
└── js/hotel.js
```

---

## ➕ Register Middleware in bootstrap/app.php (Laravel 12)

```php
// bootstrap/app.php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
```

---

## 💳 Stripe Setup
1. Create account at https://stripe.com
2. Go to Developers → API Keys
3. Copy your test keys to `.env`
4. For webhooks (optional): install Stripe CLI

---

## 📋 Features
- ✅ Dynamic homepage with rooms from DB
- ✅ Room listing with date availability filter
- ✅ Booking form with live price calculator
- ✅ Non-refundable rate (15% discount)
- ✅ Stripe payment integration
- ✅ User register / login / logout
- ✅ My bookings with cancel option
- ✅ Stripe refund on cancellation
- ✅ Admin login (separate from users)
- ✅ Admin dashboard with stats
- ✅ Admin rooms CRUD (create, edit, delete)
- ✅ Admin bookings with filters
- ✅ Admin confirm booking
- ✅ Admin users list
- ✅ Fully responsive (Bootstrap 5)
- ✅ Free WiFi + Free Parking shown everywhere
- ✅ Canadian audience design (large fonts, gold theme)
