# MoltBook Clone - Laravel Native Restaurant POS

## 🎯 Overview

Complete Restaurant POS System inspired by **MoltBook** (https://www.moltbook.com/)
- 🐘 Laravel 11 (Native PHP Framework)
- 🎨 Filament (Out-of-Box Admin Panel)
- 📜 Livewire 3 (Real-Time Updates without heavy JS)
- 💾 MySQL 8.0
- 🌐 Bilingual (Arabic/English)

---

## 🏗️ Architecture

```
MuhamedRestaurant-POS-Laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   └── Responses/
│   ├── Models/
│   ├── Services/
│   ├── View/Components/
│   ├── Filament/
│   │   ├── Resources/
│   │   └── Pages/
│   └── Providers/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── schema.sql
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
├── routes/
│   ├── api.php
│   └── web.php
├── tests/
├── composer.json
├── .env
└── README.md
```

---

## 🚀 Features

### ✅ **Core Features**
1. **POS Terminal** - Real-Time, Fast, Touch-Friendly
2. **Table Management** - Visual Layout, Status, Transfer
3. **Kitchen Display (KDS)** - Live Updates, Routing
4. **Orders** - Complete CRUD, Status Tracking
5. **Payments** - Multiple Methods, Split Bill
6. **Menu Management** - Categories, Items, Modifiers, Combos
7. **Customers** - Database, Loyalty Points, History
8. **Reservations** - Booking, Calendar, Waitlist
9. **Discounts** - Promo Codes, Percentage, Fixed
10. **Inventory** - Stock Tracking, Alerts, Movements

### ✅ **Advanced Features (MoltBook-Style)**
11. **Dashboard** - Real-Time Sales, Charts, Analytics
12. **WhatsApp Integration** - Receipts, Reports, Updates
13. **Email Integration** - Receipts, Marketing
14. **Gift Cards** - Balance, Loyalty Points
15. **Loyalty Program** - Tiers, Rewards, Referrals
16. **Multi-Location** - Central Management, Sync
17. **Reports** - Daily, Weekly, Monthly, Analytics
18. **Staff Performance** - Orders/Sales/Tips Tracking
19. **Shift Management** - Scheduler, Time-off
20. **Audit Logs** - Complete Action Tracking

---

## 🎨 UI/UX (MoltBook-Inspired)

- **Dark/Modern Theme** - Sleek, Professional
- **Responsive** - Mobile-First Design
- **Touch-Friendly** - Optimized for Tablets
- **Fast Updates** - Livewire Real-Time
- **Bilingual** - Arabic (RTL) + English (LTR)

---

## 📦 Dependencies

```json
{
  "require": {
    "php": "^8.2",
    "laravel/framework": "^11.0",
    "laravel/sanctum": "^4.0",
    "livewire/livewire": "^3.0",
    "filament/filament": "^3.5",
    "spatie/laravel-permission": "^6.0",
    "intervention/image": "^3.0",
    "maatwebsite/laravel-notification": "^6.0",
    "guzzlehttp/guzzle": "^7.8",
    "twilio/sdk": "^7.0",
    "barryvdh/laravel-dompdf": "^2.0"
    "laravel/telescope": "^5.0"
    "predis/predis": "^2.2",
    "doctrine/dbal": "^4.0",
    "laravel/pulse": "^1.0"
  }
}
```

---

## 🚀 Quick Start

### 1. Install Laravel
```bash
composer create-project laravel/laravel MuhamedRestaurant-POS-Laravel
cd MuhamedRestaurant-POS-Laravel
```

### 2. Install Packages
```bash
composer require laravel/breeze --stack blade --dark
composer require livewire/livewire
composer require filament/filament:"^3.5"
composer require spatie/laravel-permission
```

### 3. Setup Database
```bash
php artisan migrate
php artisan db:seed
```

### 4. Install Filament
```bash
php artisan filament:install
php artisan make:filament-user
```

### 5. Run Server
```bash
php artisan serve
```

---

## 🔗 Access Points

- **POS:** `http://127.0.0.1:8000/pos`
- **Admin:** `http://127.0.0.1:8000/admin`
- **Kitchen:** `http://127.0.0.1:8000/kitchen`
- **API:** `http://127.0.0.1:8000/api`

---

## 📱 Mobile Apps

- **Kiosk App** - Self-Ordering (PWA)
- **Waiter App** - Orders & Tables
- **Kitchen App** - KDS Mobile View
- **Manager App** - Analytics & Reports

---

**MoltBook-Style Laravel Native POS System!** 🎯
