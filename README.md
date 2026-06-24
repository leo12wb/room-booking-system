# Room Booking System

A full-stack room reservation web application built with **Laravel 12**, **Vue 3**, and **Inertia.js**. Designed as a portfolio MVP showcasing conflict-aware booking logic, a service layer architecture, calendar visualization, and automated email notifications.

---

## Features

- **Authentication** — Registration, login, and profile management via Laravel Breeze
- **Room Management** — Full CRUD for rooms with name, capacity, location, description, and status
- **Conflict-Aware Reservations** — Prevents overlapping bookings through precise datetime range validation
- **Interactive Calendar** — Monthly/weekly calendar view powered by FullCalendar 6
- **Admin Dashboard** — Summary cards showing today's reservations, available rooms, and monthly stats with upcoming reservations list
- **Email Notifications** — Automatic confirmation email sent on reservation creation (configurable via `.env`)
- **Soft Deletes** — Rooms and reservations are soft-deleted, preserving historical data
- **Reservation Status** — `pending`, `confirmed`, and `cancelled` states

---

## Tech Stack

| Layer      | Technology                                      |
|------------|-------------------------------------------------|
| Language   | PHP 8.2                                         |
| Framework  | Laravel 12                                      |
| Auth       | Laravel Breeze                                  |
| Frontend   | Vue 3 + Inertia.js                              |
| Styling    | Tailwind CSS v3                                 |
| Calendar   | FullCalendar 6 (`@fullcalendar/vue3`)           |
| Build Tool | Vite 6                                          |
| ORM        | Eloquent + Carbon                               |
| Database   | SQLite (development) / MariaDB (production)     |
| Mail       | Laravel Mailable (`MAIL_MAILER` configurable)   |
| Testing    | PHPUnit 11                                      |

---

## Requirements

- PHP >= 8.2
- Composer
- Node.js >= 18 & npm
- SQLite (default for dev) **or** MariaDB/MySQL

---

## Getting Started

### 1. Clone the repository

```bash
git clone <repository-url>
cd room-booking-system
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

The default configuration uses **SQLite** — no additional database setup is required for local development.

> To use **MariaDB** instead, uncomment and fill in the `DB_*` variables in `.env`:
> ```env
> DB_CONNECTION=mysql
> DB_HOST=127.0.0.1
> DB_PORT=3306
> DB_DATABASE=reserva_salas
> DB_USERNAME=root
> DB_PASSWORD=your_password
> ```

### 4. Run migrations and seed the database

```bash
php artisan migrate --seed
```

This creates the database schema and a default admin user:

| Field    | Value              |
|----------|--------------------|
| Email    | `admin@exemplo.com` |
| Password | `password`         |

### 5. Start the development server

Run all services (Laravel, Vite, Queue worker, and Pail log viewer) with a single command:

```bash
composer run dev
```

Or start them individually:

```bash
php artisan serve   # Backend at http://localhost:8000
npm run dev         # Frontend assets (Vite HMR)
```

---

## Email Notifications

By default, emails are logged to `storage/logs/laravel.log` (`MAIL_MAILER=log`).

To send real emails, configure your mail provider in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=your@email.com
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="Room Booking"
```

---

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── CalendarController.php
│   │   ├── RoomController.php
│   │   └── ReservationController.php
│   └── Requests/
├── Models/
│   ├── Room.php
│   └── Reservation.php
├── Services/
│   └── ReservationService.php   ← conflict detection + booking logic
└── Mail/
    └── ReservationCreatedMail.php

resources/js/Pages/
├── Dashboard.vue
├── Calendar.vue
├── Rooms/
└── Reservations/
```

---

## Core Business Rule — Conflict Detection

The system rejects a new booking if the requested time window overlaps with any confirmed reservation for the same room:

```php
Reservation::where('room_id', $roomId)
    ->where('status', 'confirmed')
    ->where(function ($query) use ($start, $end) {
        $query->whereBetween('start_datetime', [$start, $end])
              ->orWhereBetween('end_datetime', [$start, $end])
              ->orWhere(fn ($q) => $q
                  ->where('start_datetime', '<=', $start)
                  ->where('end_datetime', '>=', $end)
              );
    })
    ->exists();
```

---

## Running Tests

```bash
php artisan test
```

---

## License

This project is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).
