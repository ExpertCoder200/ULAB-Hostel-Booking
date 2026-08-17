# ULAB Hostel Room Booking System (PHP + MySQL)

A foundation web app for ULAB hostel bookings: students log in with their
ULAB ID card number, browse rooms, add to cart, and submit booking requests.
Admins approve/reject requests and manage rooms and students.

## Tech
Plain PHP (PDO + MySQLi-style prepared statements), MySQL, Bootstrap 5.
No framework — runs directly on XAMPP.

## Folder structure
```
ulab_hostel/
├── config/
│   ├── db.php          # DB connection (edit credentials here)
│   └── auth.php        # session + auth helper functions
├── includes/
│   ├── header.php
│   └── footer.php
├── assets/css/style.css
├── index.php            # browse/search rooms
├── register.php         # student signup
├── login.php             # student login (uses ULAB ID card number)
├── logout.php
├── add_to_cart.php       # choose move-in date + duration, add to cart
├── cart.php              # view/remove cart items
├── checkout.php          # submits pending booking request(s)
├── my_bookings.php       # student's booking history + cancel
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── dashboard.php     # stats overview
│   ├── rooms.php         # add/edit/delete rooms
│   ├── bookings.php      # approve/reject requests
│   └── students.php      # block/unblock students
└── schema.sql            # run this first
```

## Setup (XAMPP)
1. Copy the `ulab_hostel` folder into `C:\xampp\htdocs\` (or `/opt/lampp/htdocs/`).
2. Start Apache + MySQL from the XAMPP control panel.
3. Open phpMyAdmin → Import → select `schema.sql` (this creates the
   `ulab_hostel` database, tables, a default admin, and 4 sample rooms).
4. Check `config/db.php` — default is `root` with no password, matching
   stock XAMPP. Change if your MySQL user/password differs.
5. Visit `http://localhost/ulab_hostel/` in your browser.

## Default logins
- **Admin panel** (`/admin/login.php`): username `admin`, password `admin123`
  — change this password in the database after first login.
- **Students**: register their own account via `/register.php` using their
  ULAB ID card number.

## Core flow
1. Student registers/logs in with their ID card number.
2. Browses rooms on the homepage (filter by hostel/room type).
3. Adds a room to cart with a chosen move-in date + duration (months).
4. Goes to Cart → Checkout → submits booking request(s) (status: `pending`).
5. Admin reviews pending requests in `admin/bookings.php`, approves or
   rejects with an optional note. Approving increments the room's
   `seats_taken` and auto-marks it `full` once capacity is reached.
6. Student sees the decision in `my_bookings.php` and can cancel while
   still pending.

## What's included (foundation, ready to extend)
- Secure password hashing (`password_hash`/`password_verify`)
- Prepared statements everywhere (SQL-injection safe)
- Transactions + row locking (`FOR UPDATE`) on checkout/approval so two
  students can't double-book the last seat
- Room availability auto-updates (available → full)
- Admin can block/unblock student accounts

## Suggested next steps
- Add payment/receipt tracking (currently booking = request only, no
  online payment gateway)
- Add image upload for room photos (currently just a filename column)
- Add "change password" and "forgot password" pages
- Add email/SMS notification when a booking is approved/rejected
- Add pagination once room/student/booking counts grow
