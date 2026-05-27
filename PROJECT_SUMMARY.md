# OMNHS Canteen Management System — Project Summary

> Give this file to Claude at the start of a new session so it has full context on how the system works.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 11 (PHP 8.2.12) |
| Database | MariaDB 10.4.32 |
| Front-end | Tailwind CSS v3 (Play CDN) + Alpine.js v3.14.1 (CDN) |
| Server (local) | XAMPP (Apache) |
| Auth | Custom session-based, SHA-256 password hashing |
| Pagination | `Paginator::useTailwind()` set in `AppServiceProvider` |

No npm, no Vite, no compiled assets — everything is CDN-loaded.

---

## Project Root Structure

```
WebSystem-Final-Project/
├── laravel-canteen/          ← the actual Laravel app
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── AdminController.php       ← canteen menu/schedule mgmt
│   │   │   │   ├── EmployeeController.php    ← cashier/POS/orders
│   │   │   │   ├── PortalController.php      ← student/teacher ordering
│   │   │   │   └── SuperAdminController.php  ← system admin
│   │   │   └── Middleware/
│   │   │       └── RoleMiddleware.php        ← role-based access
│   │   ├── Providers/
│   │   │   └── AppServiceProvider.php        ← Paginator::useTailwind()
│   │   └── Support/
│   │       └── Canteen.php                   ← shared helper class
│   ├── database/migrations/
│   │   ├── 2026_05_15_000000_create_canteen_tables.php   ← main schema
│   │   ├── 2026_05_16_000001_add_canteen_support.php     ← canteens table, employees.canteen_id
│   │   ├── 2026_05_16_000002_add_per_canteen_stock.php   ← canteen_menu_items junction, orders.canteen_id
│   │   └── 2026_05_16_000003_create_settings_table.php   ← settings (order expiry)
│   ├── resources/views/
│   │   ├── layouts/app.blade.php      ← single layout file, 3 different shells
│   │   ├── auth/                      ← login, forgot, change-password
│   │   ├── portal/                    ← student/teacher views
│   │   ├── employee/                  ← staff views (cashier/POS)
│   │   ├── admin/                     ← menu & schedule management
│   │   └── superadmin/               ← system administration
│   ├── routes/web.php
│   └── public/img/menu/              ← uploaded menu item images
├── students_sample_import.csv
└── PROJECT_SUMMARY.md (this file)
```

---

## Roles & Interfaces

| Role | Login redirects to | Layout |
|---|---|---|
| `Student` | `/portal` | Sidebar (maroon) |
| `Teacher` | `/portal` | Sidebar (maroon) |
| `Staff` | `/employee` | Sidebar (maroon, icons, pending badge) |
| `SuperAdmin` | `/superadmin` | Top navbar (dark maroon) |

The layout file (`layouts/app.blade.php`) has three distinct shells controlled by `session('user')['role']`:
1. `Student` or `Teacher` → sidebar with portal nav links
2. `Staff` → sidebar with cashier/POS/orders/menu/schedule links + live pending order count badge
3. `SuperAdmin` → top sticky navbar
4. No session → guest (centered card, for login page)

Flash messages (`success`, `error`, `info`) are rendered in all three shells. `@stack('scripts')` at the bottom is used for per-page JS (e.g., auto-refresh polling).

---

## Database Schema

### `loginusers`
Handles authentication for all roles.
- `Id`, `Username` (school ID), `PasswordHash` (SHA-256), `Role` (Student/Teacher/Staff/SuperAdmin), `IsActive`, `MustChangePassword`, `CreatedAt`

### `students`
- `id`, `student_id` (unique, used as login username), `first_name`, `last_name`, `grade_level`, `section`, `is_active`

### `teachers`
- `id`, `teacher_id` (unique), `first_name`, `last_name`, `department`, `is_active`

### `employees`
- `id`, `employee_id` (unique), `first_name`, `last_name`, `position`, `canteen_id` (FK → canteens, nullable), `is_active`

### `canteens`
- `id`, `name`, `is_active`, `is_open`
- An employee with `canteen_id` set is scoped to that canteen's orders/menu/stock

### `menu_items` (global item catalog)
- `id`, `name`, `price`, `category`, `stock` (global fallback stock), `image_url`
- Items here are not tied to any canteen directly

### `canteen_menu_items` (junction table — per-canteen stock)
- `id`, `canteen_id` (FK), `menu_item_id` (FK), `stock`
- UNIQUE(`canteen_id`, `menu_item_id`)
- This is the key multi-canteen table. One menu item can appear in 3 canteens with 3 different stock values.

### `menu_schedule`
- `id`, `day_of_week` (1=Mon … 7=Sun, ISO), `menu_item_id` (FK)
- Controls which items appear in the customer portal each day

### `orders`
- `id`, `student_id` (FK, nullable), `teacher_id` (FK, nullable), `canteen_id` (FK, nullable), `status`, `preferred_time`, `created_at`, `updated_at`, `pickup_time`
- Status flow: `draft → pending → preparing → ready → completed` (+ `cancelled`)
- `canteen_id` links the order to a specific canteen

### `order_items`
- `id`, `order_id` (FK cascade delete), `item_id` (FK → menu_items), `quantity`

### `transactions`
- `id`, `order_id` (FK), `amount`, `transaction_date`, `payment_status`, `processed_by` (FK → employees)
- Created when staff marks an order as paid
- Transaction code format: `TXN-000001` (6-digit padded)

### `activitylogs`
- `Id`, `OccurredAt`, `ActorUsername`, `ActorRole`, `Action`, `EntityType`, `EntityKey`, `Details`
- Written by `Canteen::log()` for significant events

### `settings`
- `key` (PK, varchar), `value` (varchar)
- Currently stores `order_expiry_seconds` (default `900` = 15 minutes)
- Options: 10, 30, 60, 300, 600, 900 seconds

---

## The `Canteen` Helper Class (`app/Support/Canteen.php`)

Central static helper used across all controllers.

```php
Canteen::user()               // returns session('user') array or null
Canteen::sha256($string)      // hashes passwords
Canteen::fullName($username, $role)  // resolves display name from students/teachers/employees
Canteen::personId($username, $role)  // returns the row id from the person table
Canteen::orderTotal($orderId) // SUM(quantity * price) for an order
Canteen::orderExpirySeconds() // reads settings table, cached per-request (default 900)
Canteen::orderExpiryLabel()   // human label: "30 seconds", "5 minutes", etc.
Canteen::expireUnpaidOrders() // cancels pending orders older than expiry seconds
Canteen::transactionCode($id) // returns "TXN-000001" formatted string
Canteen::log($action, $entityType, $entityKey, $details) // writes to activitylogs
```

`expireUnpaidOrders()` is called at the top of `portal.dashboard`, `portal.my-order`, `portal.orders`, `employee.dashboard`, and `employee.orders` — it auto-cancels expired orders on each page load.

---

## Controllers

### `AuthController`
- `showLogin / login / logout` — session-based auth, SHA-256 check against `loginusers`
- `forgot / reset` — self-service password reset (no email, just ID + new password)
- `changeForm / change` — forced password change on first login (`MustChangePassword = true`)
- On login: stores `['id', 'username', 'role', 'full_name', 'must_change_password']` in session

### `PortalController` (Student / Teacher)
- `dashboard()` — loads today's menu for the selected canteen via `?canteen_id=X`. Uses LEFT JOIN on `canteen_menu_items` for stock. Passes `$items`, `$canteens`, `$selected`, `$selectedId` to view.
- `addToOrder()` — validates item + canteen, checks canteen-specific stock (or global stock if no canteen), enforces single-canteen per draft order
- `myOrder()` — shows current draft order contents
- `updateOrderItem() / removeOrderItem()` — edit draft order
- `confirm()` — moves draft → pending, redirects to orders with payment warning modal
- `orders($status)` — lists orders by status, calculates `expires_at` dynamically using `Canteen::orderExpirySeconds()`
- `details($id)` — JSON endpoint returning order items + total (used by employee modal)

### `AdminController` (Staff — menu & schedule management)
- `staffCanteen()` — private helper, returns the logged-in employee's assigned canteen object or null
- `menu()` — if canteen assigned: shows canteen's items + unassigned global items section. If no canteen: shows all global items.
- `storeMenu()` — creates `menu_items` record + `canteen_menu_items` record for staff's canteen
- `assignToCanteen()` — adds existing global item to staff's canteen with specified stock (updateOrInsert)
- `editMenu()` — overrides `item->stock` with canteen-specific stock from `canteen_menu_items`
- `updateMenu()` — updates `menu_items` + `canteen_menu_items.stock`
- `deleteMenu()` — if canteen: removes from `canteen_menu_items` only (keeps global item). If no canteen: deletes globally.
- `schedule() / storeSchedule() / deleteSchedule()` — manage `menu_schedule` (day_of_week + menu_item_id)

### `EmployeeController` (Staff — orders & cashier)
- `employeeCanteen()` — same pattern as `staffCanteen()` in AdminController
- `dashboard()` — today's stats (pending/preparing/ready/completed counts, sales, top items), all filtered by canteen
- `orders($status)` — lists orders by status, filtered by canteen
- `pos()` — POS screen with canteen's items and customer list (students + teachers)
- `checkout()` — creates order as `pending` immediately (POS flow, no draft stage)
- `markPaid()` — DB transaction: checks expiry, verifies stock, deducts `canteen_menu_items.stock`, creates `transactions` record, moves order to `preparing`
- `markPreparing() / markReady() / markCompleted() / cancel()` — status transitions
- `dailySales()` — completed orders for a date, filtered by canteen
- `receipt($id)` — shows transaction receipt
- `decorateOrder()` — private helper that adds `customer_name`, `customer_type`, `total`, `expires_at`, `transaction_code` to an order object

### `SuperAdminController`
- `dashboard()` — system-wide stats + recent activity log
- `users()` — all login accounts with toggle/archive
- `people($type)` — lists students/teachers/employees with pagination
- `createPerson() / storePerson() / editPerson() / updatePerson() / archivePerson()` — CRUD using `$config` array to be generic across 3 person types
- `importStudents()` — CSV import: reads header row, maps columns (accepts `student_id`/`studentid`/`lrn`, `first_name`/`firstname`, etc.), upserts students, auto-creates login accounts
- `canteens() / createCanteen() / storeCanteen() / editCanteen() / updateCanteen() / toggleCanteen()` — canteen management
- `createLogin()` — generates login for an existing person who doesn't have one yet
- `resetPassword()` — resets to default password (`Lastname + ID + !`)
- `settings()` — shows settings form
- `saveSettings()` — validates allowed values `[10, 30, 60, 300, 600, 900]`, updates `settings` table

---

## Key Business Logic

### Multi-Canteen Stock
- Menu items are global (`menu_items` table)
- Per-canteen stock lives in `canteen_menu_items` (junction table)
- When portal loads items: JOIN on `canteen_menu_items` for the selected canteen's stock
- When payment confirmed: deduct from `canteen_menu_items.stock` (not `menu_items.stock`)
- If no canteen is set up: falls back to `menu_items.stock` (graceful degradation)

### Order Expiry
- Configured in `settings` table key `order_expiry_seconds` (default 900)
- `Canteen::expireUnpaidOrders()` compares `orders.updated_at <= now() - expiry_seconds`
- Called on multiple page loads (not a scheduled job)
- `Canteen::orderExpirySeconds()` uses a static `$cached` variable to avoid multiple DB reads per request
- All `addMinutes(15)` references were replaced with `addSeconds(Canteen::orderExpirySeconds())`

### Single-Canteen Per Order
- A draft order can only contain items from ONE canteen
- Enforced in `PortalController::addToOrder()`: if `$order->canteen_id` and new `$canteen_id` differ → error message
- Walk-in (null canteen_id) draft orders can be updated to a canteen when first canteen item is added

### Password System
- All passwords stored as SHA-256 hash (`hash('sha256', $password)`)
- Default password format: `Ucfirst(lastname) + ID + !` (e.g., `Delacruz2024-001!`)
- `MustChangePassword` flag forces password change on first login

### Real-Time Updates
- Not WebSockets — polling only
- `setInterval(() => window.location.reload(), 5000)` injected via `@push('scripts')` in views that need it (employee orders, portal orders)

### Pending Order Badge (Staff Sidebar)
- The sidebar for Staff role queries `DB::table('orders')->where('status','pending')->count()` inline in the layout
- Displayed as a gold pill badge next to "Pending" in the sidebar nav

---

## Routes Summary (`routes/web.php`)

```
Guest:
  GET  /login          AuthController@showLogin
  POST /login          AuthController@login
  POST /logout         AuthController@logout
  GET  /forgot-password
  POST /reset-password
  GET  /change-password   (middleware: role:Student,Teacher,Staff,SuperAdmin)
  POST /change-password

Student/Teacher/Staff (middleware: role:Student,Teacher,Staff):
  GET  /portal                      PortalController@dashboard
  POST /portal/add                  PortalController@addToOrder
  GET  /portal/my-order             PortalController@myOrder
  POST /portal/order-item/{id}/update
  POST /portal/order-item/{id}/remove
  POST /portal/order/{id}/confirm   PortalController@confirm
  GET  /portal/orders/{status}      (pending|preparing|ready|completed|cancelled)
  GET  /portal/order/{id}/details   (JSON)

Staff only (middleware: role:Staff):
  GET  /employee                    EmployeeController@dashboard
  GET  /employee/orders/{status}
  POST /employee/orders/{id}/paid
  POST /employee/orders/{id}/preparing
  POST /employee/orders/{id}/ready
  POST /employee/orders/{id}/completed
  POST /employee/orders/{id}/cancel
  GET  /employee/order/{id}/details (JSON)
  GET  /employee/transactions/{id}/receipt
  GET  /employee/pos
  POST /employee/pos                EmployeeController@checkout
  GET  /employee/daily-sales

  GET  /admin                       AdminController@dashboard
  GET  /admin/menu
  GET  /admin/menu/create
  POST /admin/menu                  AdminController@storeMenu
  POST /admin/menu/assign           AdminController@assignToCanteen
  GET  /admin/menu/{id}/edit
  POST /admin/menu/{id}             AdminController@updateMenu
  POST /admin/menu/{id}/delete
  GET  /admin/schedule
  POST /admin/schedule
  POST /admin/schedule/{id}/delete

SuperAdmin only (middleware: role:SuperAdmin):
  GET  /superadmin                  SuperAdminController@dashboard
  GET  /superadmin/settings
  POST /superadmin/settings
  GET  /superadmin/users
  POST /superadmin/users/{id}/toggle
  POST /superadmin/users/{id}/archive
  POST /superadmin/students/import
  GET  /superadmin/canteens
  GET  /superadmin/canteens/create
  POST /superadmin/canteens
  GET  /superadmin/canteens/{id}/edit
  POST /superadmin/canteens/{id}
  POST /superadmin/canteens/{id}/toggle
  GET  /superadmin/{type}           (students|teachers|employees)
  GET  /superadmin/{type}/create
  POST /superadmin/{type}
  GET  /superadmin/{type}/{id}/edit
  POST /superadmin/{type}/{id}
  POST /superadmin/{type}/{id}/archive
  POST /superadmin/{type}/{id}/login
  POST /superadmin/{type}/{id}/reset
```

> Note: `/superadmin/settings` routes are defined BEFORE the `/{type}` wildcard route to avoid conflict.

---

## Views Structure

```
layouts/app.blade.php       — single layout, 3 shells (portal sidebar / staff sidebar / superadmin navbar)
auth/
  login.blade.php
  forgot.blade.php
  change-password.blade.php
portal/
  dashboard.blade.php       — canteen pill selector + item grid grouped by category
  my-order.blade.php        — draft order review + confirm form
  orders.blade.php          — order status table + payment warning modal (Alpine)
employee/
  dashboard.blade.php       — stats cards + recent orders + top items
  orders.blade.php          — order list with action buttons
  pos.blade.php             — POS interface
  daily-sales.blade.php     — daily revenue report
  receipt.blade.php         — printable transaction receipt
admin/
  dashboard.blade.php       — stats cards + top items chart
  menu.blade.php            — canteen's items table + "Add Existing Items" section
  menu-form.blade.php       — create/edit item form
  schedule.blade.php        — weekly schedule management
superadmin/
  dashboard.blade.php       — system stats + activity log table
  users.blade.php           — user accounts table
  people.blade.php          — students/teachers/employees list with actions
  person-form.blade.php     — create/edit person form
  canteens.blade.php        — canteen list
  canteen-form.blade.php    — create/edit canteen form
  settings.blade.php        — order expiry dropdown
```

---

## Custom Colors (Tailwind config in `<head>`)

```js
colors: {
  maroon: { DEFAULT: '#7a1118', dark: '#520a0f', soft: '#f8ecee' },
  gold: '#f3c552',
}
```

Used as: `bg-maroon`, `text-maroon`, `bg-maroon-dark`, `bg-maroon-soft`, `text-gold`, `bg-gold`

---

## Common Patterns in the Code

**Flash messages** — `back()->with('success', '...')` / `->with('error', '...')` / `->with('info', '...')`

**Active link detection in sidebar:**
```php
$active = request()->url() === $href;        // Staff sidebar (exact URL match)
$active = request()->fullUrlIs($href);        // Portal sidebar (includes query string)
```

**Canteen-scoped queries pattern:**
```php
$canteen = $this->employeeCanteen(); // or staffCanteen()
DB::table('orders')
    ->when($canteen, fn($q) => $q->where('canteen_id', $canteen->id))
    ->...
```

**DB::transaction for stock deduction** (in `markPaid`):
- Lock rows with `lockForUpdate()`
- Verify stock is sufficient
- Deduct with `decrement('stock', $qty)`
- Create transaction record
- Update order status

**Image uploads** stored to `public/img/menu/` with `uniqid()` filename, URL saved as `/img/menu/filename.ext`

---

## CSV Import Format (Students)

```csv
student_id,first_name,last_name,grade_level,section
2024-001,Juan,Dela Cruz,11,Rizal
```

Accepted column aliases: `student_id` / `studentid` / `lrn`, `first_name` / `firstname`, `last_name` / `lastname`, `grade_level` / `gradelevel` / `grade`

Default password generated: `Ucfirst(strip_spaces(last_name)) + student_id + !`
Example: `Delacruz2024-001!`

---

## Known Design Decisions & Gotchas

1. **No Eloquent models** — all DB queries use `DB::table()` query builder directly. No ORM relationships.
2. **No job scheduler** — `expireUnpaidOrders()` runs on page load, not via cron/scheduler.
3. **SHA-256 passwords** — not bcrypt. This is intentional for the project (custom auth system).
4. **`SESSION_DRIVER=database`** — allows multiple browser sessions simultaneously (important for demo/testing).
5. **Middleware is `RoleMiddleware`** — registered as `role` alias. Usage: `middleware('role:Staff,Student')`.
6. **`day_of_week` is ISO** — 1=Monday, 7=Sunday (PHP `Carbon::dayOfWeekIso`).
7. **`canteen_id` on orders is nullable** — walk-in POS orders from staff with no canteen assigned have `null` canteen_id.
8. **`staffCanteen()` vs `employeeCanteen()`** — identical logic, duplicated in `AdminController` and `EmployeeController`. Both look up `employees.employee_id = session username` → `employees.canteen_id` → `canteens`.
9. **`$flashPartial` closure in layout** — defined as a PHP closure at the top of `app.blade.php` to avoid repeating the ternary in 3 layout blocks.
10. **Pending badge is a raw DB query in the view** — acceptable since it's in the layout for Staff sidebar only.
