# Restaurant-Management-System 
Code Guide

For reading the code and preparing for the viva. Setup, features, and database schema are in the [README](../README.md).

## 1. Which files make up each page

Routes are dispatched through `index.php?action=NAME` (with `#food` anchor redirects on food saves). JSON search is served directly by `AdminController::search()`.

### Everyone (Auth & Session)

| Route / Action | Controller method | Model class & methods | View | JavaScript / API & Side effects |
|---|---|---|---|---|
| `login` | `login()` in `AuthController` | `user`: `findByEmail()`, `check()` | `views/auth/login.php` | Sets `$_SESSION["user"]`, `$_SESSION["role"]`, optional `remember_user` cookie, writes `logged in` to `ActivityLog`, redirects by role |
| `register` | `register()` in `AuthController` | `user`: `findByEmail()`, `create()` | `views/auth/login.php` (on validation errors) | Validates name, email, password, and 11-digit phone; hashes password; sets `$_SESSION["message"]`; redirects to `index.php?action=login` |
| `logout` | `logout()` in `AuthController` | `ActivityLog`: `write()` | none (redirects to `index.php?action=login`) | Logs `logged out` if `$_SESSION["user"]` exists, clears and destroys session |

### Admin

| Route / Action | Controller method | Model class & methods | View | JavaScript / API & Side effects |
|---|---|---|---|---|
| `admin` (default) | `index()` in `AdminController` | `user`: `search()`, `order`: `filter()`, `sales`: `report()`, `totalOrders()`, `food`: `all()`, `ActivityLog`: `latest(5)` | `views/rms/admin.php` | Reads `$_GET` filters (`status`, `payment`, `order_date`, `from_date`, `to_date`), computes `$totalSales`, consumes `$_SESSION["message"]` |
| save food (`POST`) | `saveFood()` in `AdminController` | `food`: `save()`, `ActivityLog`: `write()` | `views/rms/admin.php` (on validation error) | Validates name, category (`Fast Food`, `Rice`, `Drinks`), price, and stock; logs `saved food ...`; redirects to `index.php#food` |
| user search (JSON) | `search()` in `AdminController` | `user`: `search()` | none (JSON response) | Outputs `Content-Type: application/json` using `search_by` (`name`, `email`, `phone`) and `search_text` |

### Role Redirect Targets (Not in uploaded controllers)

| Route target | Controller / View status in uploaded files | Notes |
|---|---|---|
| `index.php?action=chef` | Referenced in `AuthController::login()` | No `ChefController` or chef view file in this upload |
| `index.php?action=delivery` | Referenced in `AuthController::login()` | No `DeliveryController` or delivery view file in this upload |
| `index.php?action=customer` | Referenced in `AuthController::login()` | No `CustomerController` or customer view file in this upload |

## 2. Which concept explains what

* **MVC structure:** `models/` (`user`, `food`, `order`, `sales`, `ActivityLog`) encapsulate `mysqli` queries or log file handling; `controllers/` (`AuthController`, `AdminController`) validate requests, coordinate models, and `require` views under `views/`.
* **Prepared statements & allow-lists:** `food::save()`, `food::delete()`, `order::filter()`, `sales::report()`, `sales::totalOrders()`, `user::findByEmail()`, `user::create()`, and `user::delete()` use prepared statements; `user::search()` maps `searchBy` through `$colMap` (`name`, `email`, `phone`).
* **Password hashing & verification:** `user::create()` stores hashes via `password_hash(..., PASSWORD_DEFAULT)`, while `user::check()` checks `password_verify()` with a `hash_equals()` fallback for legacy matching values.
* **Protected PHP log storage:** `ActivityLog` writes `<?php exit; ?>` as the first line of `activity.log.php`, strips `\r`/`\n` (and `|` from user names), and uses `flock(..., LOCK_EX)` during appends.

## 3. What goes further than basic PHP

* **Session fixation protection:** `AuthController::login()` calls `session_regenerate_id(true)` after successful login.
* **Sales reporting & aggregation:** `sales::report()` and `sales::summary()` aggregate `orders` by `food` (`SUM(quantity)`, `SUM(total)`) with optional date filters and compute `total_sales`, `total_orders`, and `best_seller`.
* **Code discrepancies / viva caveats in current files:**
  * `AdminController::index()` and `saveFood()` do not explicitly verify `$_SESSION["role"] === "admin"`.
  * `saveFood()` accesses `$_SESSION["user"]` directly without a fallback if unset.
  * Class names in models are lowercase (`food`, `order`, `sales`, `user`), while controllers `require_once` capitalized filenames (`models/User.php`, `models/Order.php`, `models/Sales.php`, `models/Food.php`), which can fail on case-sensitive Linux servers.
  * `food::save()` supports both insert and update by `id`, whereas `AdminController::validate()` does not pass `id` into `$d`.

  
