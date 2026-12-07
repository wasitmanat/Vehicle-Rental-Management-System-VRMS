# Vehicle Rental Management System (VRMS)
Web Database Lab Final Project — HTML, CSS, PHP, MySQL (XAMPP + phpMyAdmin)

## 1. Setup
1. Copy the `Vehicle-Rental-Management` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. phpMyAdmin (`http://localhost/phpmyadmin`) → **Import** → choose `database/vehicle_rental.sql` → **Go**.
4. Open `http://localhost/Vehicle-Rental-Management/`
5. Admin: `http://localhost/Vehicle-Rental-Management/admin/login.php` — **admin / admin123** (change in `includes/db.php`)

## 2. Project structure: 20 PHP files, about 49 lines each
```
Vehicle-Rental-Management/
├── index.php  vehicles.php  register.php  login.php  forgot-password.php  booking.php  my-bookings.php
├── admin/
│   ├── login.php  dashboard.php  manage-vehicles.php  vehicle-form.php  manage-customers.php
│   ├── manage-bookings.php  booking-actions.php  manage-payments.php  manage-returns.php  transaction-actions.php
├── includes/   db.php  layout.php  admin_layout.php
├── assets/css/style.css   assets/images/
└── database/vehicle_rental.sql
```
Logout is done by the two login files (`login.php?logout=1`). Files named `*-actions.php` only save form data and redirect back.

## 3. Work division (5 members, 4 PHP files each, 978 lines in total)
| Member | Part | Files | Lines |
|---|---|---|---|
| Tushar Mia | **Core System & Admin Dashboard** | `includes/db.php` 53, `includes/layout.php` 47, `includes/admin_layout.php` 48, `admin/dashboard.php` 50 | 198 |
| Wasit Manat | **Authentication & Account Security** | `register.php` 50, `login.php` 42, `forgot-password.php` 58, `admin/login.php` 44 | 194 |
| Md. Faidul Kabir | **Vehicle Management** | `index.php` 44, `vehicles.php` 43, `admin/manage-vehicles.php` 40, `admin/vehicle-form.php` 71 | 198 |
| Rojel Mia | **Booking Management** | `booking.php` 61, `my-bookings.php` 42, `admin/manage-bookings.php` 40, `admin/booking-actions.php` 46 | 189 |
| Rakib Hossain | **Payment, Return & Customer Records** | `admin/manage-customers.php` 35, `admin/manage-payments.php` 58, `admin/manage-returns.php` 49, `admin/transaction-actions.php` 57 | 199 |

Database tables: Wasit `customers` · Faidul `vehicles` · Rojel `bookings` · Rakib `payments` + `returns` · Tushar overall design (`CREATE DATABASE`, keys, ER diagram in phpMyAdmin Designer) and `style.css`.

## 4. What each member explains
- **Tushar:** `mysqli` connection, helper functions (`e`, `go`, `flash`, `money`, `badge`), `require` / functions for shared layout, dashboard `COUNT` / `SUM` queries.
- **Wasit:** `password_hash` / `password_verify`, `$_SESSION`, validation, duplicate-email check, forgot password (email + phone), logout.
- **Faidul:** prepared statements, INSERT / UPDATE / DELETE with one form, `$_GET` filter, picture fallback, foreign-key protection on delete.
- **Rojel:** date calculation and total cost, INSERT pending booking, JOIN history, Confirm / Cancel using `begin_transaction` / `commit` / `rollback`.
- **Rakib:** payment INSERT with unique transaction ID, Mark Paid, return transaction on 3 tables, transaction history, customer list with booking count.

## 5. Demo script (full rental transaction)
1. Register and login (Wasit) → 2. Browse and book a vehicle (Faidul, Rojel) → 3. Admin confirms the booking (Rojel)
→ 4. Admin records a payment (Rakib) → 5. Admin records the return (Rakib) → 6. Show all tables in phpMyAdmin (Tushar).
```sql
SELECT b.booking_id, c.name, v.name AS vehicle, b.total_amount, p.transaction_id, p.payment_status, r.vehicle_condition, b.status
FROM bookings b
JOIN customers c ON c.customer_id = b.customer_id
JOIN vehicles v ON v.vehicle_id = b.vehicle_id
LEFT JOIN payments p ON p.booking_id = b.booking_id
LEFT JOIN returns r ON r.booking_id = b.booking_id;
```

## 6. Free hosting (InfinityFree example)
1. Create a hosting account, then a MySQL database; note host, database name, user, password.
2. Import `vehicle_rental.sql` in its phpMyAdmin after deleting the first two lines (`CREATE DATABASE` and `USE`).
3. Edit `includes/db.php` with the host's database values.
4. Upload everything into `htdocs`. Keep picture file names lowercase and identical to what is saved in the database.
