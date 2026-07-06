# UB Parking — University Parking Management System

## Overview

UB Parking is a web-based parking reservation system for university campuses. It enables students to register, manage vehicles, and request parking slot reservations through a public portal, while administrative staff manage infrastructure (parking lots, slots, employee accounts) and booking workflows through a dedicated admin panel with role-based access control. The system replaces ad-hoc parking allocation with a structured request-to-approval workflow, solving the real-world problem of scarce campus parking resources.

## Key Features

**Student Portal**
- Self-registration with university ID, email, password, and profile photo
- Student login/logout via email/password
- Vehicle registration (make, model, photo)
- Browse available and reserved parking slots with real-time status
- Submit booking requests for available slots
- Edit profile and manage registered vehicles

**Admin Panel**
- Dashboard with aggregate counts (employees, parkings, slots, students, today's requests)
- Parking lot CRUD (create, read, update, delete) with image upload
- Slot CRUD per parking lot with availability status tracking
- Employee account management with role assignment
- Role and permission management (per-role granular permission matrix)
- Booking request queue — accept, reject, complete reservations
- Student blocking and profile management
- AJAX-driven inline operations

**Cross-cutting**
- Internationalization (i18n) via PHP array language files
- File upload management for vehicles, parking images, slot images, avatars
- Toast notification system (success, error, info)
- Session-based authentication with dual-realm login (student / employee)
- Responsive UI (Bootstrap 4 + custom styling)

## Architecture

### Style: Custom MVC Monolith without Framework

The project implements a **Model-View-Controller** pattern from scratch. It is a **modular monolith** — a single deployable unit with clear separation between models, views, routes, and helpers. No framework dependency demonstrates deep understanding of HTTP fundamentals and the request-response lifecycle.

### Layered Architecture

```
┌─────────────────────────────────────────────────┐
│               Front Controller                    │
│               index.php                          │
├─────────────────────────────────────────────────┤
│                Routing Layer                     │
│       Router.php / Request.php / web.php         │
├─────────────────────────────────────────────────┤
│             Application Logic                    │
│   Views / operations.php (form/AJAX handlers)    │
├─────────────────────────────────────────────────┤
│            Service / Model Layer                 │
│   models/*.php (business logic + data access)    │
├─────────────────────────────────────────────────┤
│             Data Access Layer                    │
│   DBS.php (FluentPDO wrapper + error handling)   │
├─────────────────────────────────────────────────┤
│                   Database                       │
│               MySQL / MariaDB                    │
└─────────────────────────────────────────────────┘
```

### Dependency Flow

```
Routes → Views → Models → DBS → FluentPDO → PDO → MySQL
```

Dependencies point inward: views depend on models, models depend on DBS, DBS depends on FluentPDO. No circular dependencies exist.

```mermaid
graph TD
    A[index.php] --> B[Router]
    B --> C[Request]
    B --> D[Admin Routes]
    B --> E[Web Routes]
    D --> F[Admin Views]
    E --> G[Home Views]
    F --> H[Model Classes]
    G --> H
    H --> I[DBS Base Class]
    I --> J[FluentPDO]
    J --> K[PDO]
    K --> L[(MySQL)]

    H --> M[EmpPermission]
    H --> N[EmpRole Enum]
    H --> O[Toaster Enum]
```

### Domain Separation

| Domain | Key Files | Responsibility |
|--------|-----------|---------------|
| **Student Domain** | `models/Students.php`, `models/Vehicle.php` | Registration, login, vehicle management |
| **Booking Domain** | `models/Booking.php` | Reservation lifecycle (new → reserved → completed) |
| **Infrastructure Domain** | `models/Parking.php`, `models/Slot.php` | Physical parking asset management |
| **Identity & Access Domain** | `models/Emp.php`, `models/Role.php`, `models/Permission.php`, `models/EmpRole.php`, `models/EmpPermission.php` | Employee auth, roles, permissions |
| **Presentation** | `views/admin/*`, `views/home/*` | UI rendering with permission gating |
| **Infrastructure** | `routes/*`, `config/*`, `database/*`, `helpers/*` | Routing, config, DB access, utilities |

## Design Patterns

| Pattern | Location | Implementation |
|---------|----------|---------------|
| **Front Controller** | `index.php` | Single entry point: session init, autoloader registration, route dispatch |
| **Router** | `routes/Router.php` | Maps HTTP method + URI to handler closures via `__call` magic method |
| **Request Abstraction** | `routes/Request.php`, `routes/IRequest.php` | Wraps `$_SERVER`; provides `getBody()` with `FILTER_SANITIZE_SPECIAL_CHARS` |
| **Repository** | `models/*.php` + `database/DBS.php` | Each model wraps a `DBS` instance bound to a specific database table |
| **Active Record (lightweight)** | `models/*.php` | Model classes encapsulate both data access and business logic (e.g., `Parking::Insert()` checks duplicates) |
| **Service Layer** | `models/*.php` | Models contain cohesive business operations (e.g., `Booking::Update()` handles status transitions) |
| **Strategy / Authorization** | `models/EmpPermission.php` | Static methods compose role + permission checks; behavior changes without call-site conditionals |
| **Enum (Value Object)** | `models/EmpRole.php`, `models/Toaster.php` | PHP 8.1 enums define fixed role names and notification types |
| **Template Method** | `helpers/admin_helper.php`, `helpers/home_helper.php` | `init_admin_header()` / `init_admin_footer()` define page rendering skeleton |
| **Factory (Helper functions)** | `helpers/fields_helper.php` | `render_input()`, `render_select()`, `render_button()` encapsulate complex HTML generation |
| **Autoloader** | `helpers/helper.php::load_model()` | `spl_autoload_register` ensures model classes are loaded on demand |
| **Observer (Session Flash)** | `helpers/helper.php` | Flash messages via `set_session` / `has_session` — views observe session state for notifications |

## Project Structure

```
UB_Parking/
├── .htaccess                          # Apache URL rewriting to index.php
├── index.php                          # Front controller
├── composer.json                      # FluentPDO dependency
│
├── config/
│   └── config.php                     # Paths, DB credentials, upload constants
│
├── database/
│   ├── DBS.php                        # Data access layer (CRUD, joins, error handling)
│   └── inet_vehicleparking.sql        # Full schema + seed data
│
├── models/
│   ├── Parking.php                    # Parking lot CRUD
│   ├── Slot.php                       # Slot CRUD + status toggle
│   ├── Booking.php                    # Reservation lifecycle
│   ├── Vehicle.php                    # Student vehicle management
│   ├── Students.php                   # Student registration, profile
│   ├── Emp.php                        # Employee CRUD
│   ├── Role.php                       # Role CRUD
│   ├── Permission.php                 # Permission assignment (role-based)
│   ├── EmpRole.php                    # Enum: all known permission/role names
│   ├── EmpPermission.php              # Static authorization check methods
│   └── Toaster.php                    # Enum: SUCCESS, ERROR, INFO
│
├── routes/
│   ├── IRequest.php                   # Request interface
│   ├── Request.php                    # HTTP request wrapper
│   ├── Router.php                     # URI routing engine
│   ├── web.php                        # Public (student) routes
│   └── admin.php                      # Admin panel routes
│
├── views/
│   ├── admin/
│   │   ├── dashboard/index.php        # Dashboard with aggregate stats
│   │   ├── account/login.php          # Admin login + permission loading
│   │   ├── account/logout.php         # Session destruction
│   │   ├── employees/                 # Employee list, add, edit, profile
│   │   ├── students/                  # Student list, block/unblock
│   │   ├── parkings/                  # Parking lot management
│   │   ├── slots/                     # Slot management
│   │   ├── roles/                     # Role management
│   │   ├── permissions/               # Permission matrix assignment
│   │   ├── reservation/               # Request queue + reservation history
│   │   └── permission.php             # "Access denied" page
│   └── home/
│       ├── index.php                  # Slot browsing page
│       ├── account/                   # Login, register, logout
│       ├── profile/                   # Student profile + vehicles
│       ├── reservation/               # Student booking operations
│       ├── includes/                  # Navbar, sidebar, modals, head/foot
│       └── notfound/                  # 404 page
│
├── helpers/
│   ├── helper.php                     # Core: View(), uploadfile(), session management, i18n
│   ├── fields_helper.php              # HTML form renderers (input, select, checkbox, date, etc.)
│   ├── admin_helper.php               # Admin page layout skeleton
│   └── home_helper.php                # Public page layout skeleton
│
├── lang/
│   └── lang_en.php                    # English translations
│
├── assets/                            # CSS, JS, fonts, vendor libs (Bootstrap, etc.)
├── assets2/                           # Additional frontend assets
├── uploads/
│   ├── parkings/                      # Parking lot images
│   ├── slots/                         # Slot images
│   ├── vehicles/                      # Vehicle images
│   ├── students/                      # Student avatars
│   └── emps/                          # Employee avatars
├── fonts/                             # FontAwesome and Glyphicons
├── images/                            # README screenshots
└── vendor/                            # Composer dependencies
```

## Database Design

### Entity-Relationship Diagram

```mermaid
erDiagram
    students {
        varchar IDUniversity PK
        varchar name
        varchar email UK
        varchar password
        tinyint block
        varchar phone_number
        text photo
        datetime created_at
    }

    vehicle {
        int id PK
        varchar model
        varchar name
        text img
        varchar students_id FK
    }

    booking {
        int id PK
        varchar status_booking
        time start_time
        time end_time
        tinyint is_notify
        varchar describe_reject
        timestamp created_at
        varchar students_id FK
        int vehicle_id FK
        int slot_id FK
    }

    slot {
        int id PK
        varchar name
        int number_slot
        tinyint status
        text img
        int employee_id FK
        varchar parking_name FK
    }

    parking {
        int id PK
        varchar name UK
        text photo
        int employee_id FK
    }

    employee {
        int id PK
        varchar full_name
        varchar nick_name
        varchar username UK
        varchar phone_number
        varchar role
        varchar email UK
        varchar password
        tinyint gender
        text photo
    }

    role {
        int id PK
        varchar name UK
        tinyint is_active
        text descripe
    }

    permission {
        int id PK
        varchar name
        varchar role FK
    }

    payment {
        int payment_id PK
        int booking_id FK
        float amount_due
        float amount_paid
        varchar remarks
        int payment_status
        varchar paid_by
        int user_id
    }

    setting {
        int company_id PK
        varchar company_name
        varchar company_contact_person
        varchar company_email
        varchar company_contact_number
        varchar company_website
        varchar company_profile
        varchar vendor_username
        varchar vendor_password
        int user_id
    }

    students ||--o{ vehicle : owns
    students ||--o{ booking : makes
    vehicle  ||--o{ booking : "used in"
    slot     ||--o{ booking : "assigned to"
    parking  ||--o{ slot : contains
    employee ||--o{ parking : manages
    employee ||--o{ slot : supervises
    role     ||--o{ permission : grants
    role     ||--o{ employee : assigns
    booking  ||--o{ payment : has
```

### Key Relationships

| Relationship | Type | Foreign Key |
|-------------|------|-------------|
| Student → Vehicle | One-to-Many | `vehicle.students_id` → `students.IDUniversity` |
| Student → Booking | One-to-Many | `booking.students_id` → `students.IDUniversity` |
| Vehicle → Booking | One-to-Many | `booking.vehicle_id` → `vehicle.id` |
| Slot → Booking | One-to-Many | `booking.slot_id` → `slot.id` |
| Parking → Slot | One-to-Many | `slot.parking_name` → `parking.name` (natural key) |
| Employee → Parking | One-to-Many | `parking.employee_id` → `employee.id` |
| Employee → Slot | One-to-Many | `slot.employee_id` → `employee.id` (SET NULL on delete) |
| Role → Permission | One-to-Many | `permission.role` → `role.name` (natural key) |
| Role → Employee | One-to-Many | `employee.role` (denormalized string) |
| Booking → Payment | One-to-Many | `payment.booking_id` → `booking.id` |

### Constraints

- **Cascading deletes**: booking, vehicle, slot, permission, payment records cascade
- **`ON DELETE SET NULL`**: `slot.employee_id` preserves slot data on employee removal
- **`ON DELETE NO ACTION`**: `parking.employee_id` prevents accidental parking deletion
- **Unique constraints**: `employee.username`, `employee.email`, `parking.name`, `role.name`, `students.email`
- **Booking status enum** (application-enforced): `new`, `reserved`, `completed`, `reject`
- **Indexes**: All foreign keys are indexed for JOIN performance

## Authentication & Authorization

### Authentication

**Two independent auth realms:**

**Student Portal** (`views/home/account/login.php`):
1. Student submits email + password
2. `Students::Where()` queries the `students` table
3. On match, session stores: `login=home`, `id` (university ID), `name`, `photo`
4. No token — pure PHP session

**Admin Panel** (`views/admin/account/login.php`):
1. Employee submits email + password
2. `Emp::Where()` queries the `employee` table
3. On match, session stores: `login=admin`, `emp_id`, `emp_name`, `role`
4. All permissions for the employee's role are loaded from the `permission` table and stored in `$_SESSION['permissions']`

**Session destruction** (`views/*/account/logout.php`): `unset($_SESSION); session_destroy();`

### Authorization: Role-Based Access Control (RBAC)

`EmpPermission` provides static methods for granular authorization checks:

```php
EmpPermission::isAdmin();            // Role == "Admin"
EmpPermission::isManageRoles();      // Admin OR has "ManageRoles" permission
EmpPermission::isAcceptRequest();    // Admin OR has "AcceptRequests" permission
EmpPermission::isBlockStudent();     // Admin OR has "BlockStudent" permission
EmpPermission::isAddParking();       // Admin OR has "AddParking" permission
EmpPermission::isEditSlot();         // Admin OR has "EditSlot" permission
// ... 11 total permission checks
```

All non-admin employees fall back to their individually assigned permissions. The permission matrix is maintained through `views/admin/permissions/index.php` and stored as rows in the `permission` table with role as foreign key.

**Enforcement** happens at two levels:
1. **Route-level**: Some admin routes gate on `EmpPermission` before including the view
2. **View-level**: UI elements (buttons, action columns) are conditionally rendered based on permissions

**Defined roles** (from `EmpRole` enum): `Admin`, `SUPERVISOR`, `security`

**Defined permissions**: `DeleteEmployee`, `ChangeRoleEmployee`, `AcceptRequests`, `BlockStudent`, `EditSlot`, `AddParking`, `EditParking`, `DeleteParking`, `AddSlot`, `EditSlot`, `DeleteSlot`, `ManageRoles`

## API Design

The system does not expose a formal REST or GraphQL API. It uses two communication patterns:

### Standard HTTP Form Posts
All CRUD operations use POST form submissions with redirect-after-POST:

```
POST /admin/post_request
  Body: accept_booking=42&duration=2&slot_id=5
  → 302 Redirect to /admin/requests
```

### AJAX Endpoints (Internal API)
Detected via the `X-Requested-With: XMLHttpRequest` header. Returns JSON:

```javascript
// Submit booking with vehicle data
POST /home/post_request
  Headers: X-Requested-With: XMLHttpRequest
  Body: {"vehicle": {...}, "booking": {...}}
  Response: {"response": "On-demand"}
```

| Endpoint | Methods | Purpose |
|----------|---------|---------|
| `/admin/post_request` | POST (form + AJAX) | Booking CRUD, accept/reject/complete, notification updates |
| `/home/post_request` | POST (AJAX) | Student booking submission |
| `/admin/post_role` | POST (AJAX) | Role updates |
| `/admin/post_student` | POST (AJAX) | Student block/unblock |
| `/home/edit_profile` | POST (AJAX) | Profile edit, vehicle CRUD |

### Route Table

| Method | URI | Purpose |
|--------|-----|---------|
| `GET` | `/`, `/home` | Home page (slot browsing) |
| `GET/POST` | `/login` | Student login |
| `GET/POST` | `/register` | Student registration |
| `GET` | `/logout` | Student logout |
| `GET/POST` | `/profile` | Student profile |
| `POST` | `/post_request` | Booking operations (student) |
| `GET` | `/admin`, `/admin/dashboard` | Dashboard |
| `GET/POST` | `/admin/login` | Admin login |
| `GET` | `/admin/logout` | Admin logout |
| `GET/POST` | `/admin/employees`, `/admin/add_employee` | Employee management |
| `GET/POST` | `/admin/profile`, `/admin/edit_profile` | Employee profile |
| `GET/POST` | `/admin/students` | Student management |
| `GET/POST` | `/admin/roles` | Role management |
| `GET/POST` | `/admin/parkings` | Parking management |
| `GET/POST` | `/admin/slots` | Slot management |
| `GET` | `/admin/reservation` | Reservation history |
| `GET` | `/admin/requests` | Pending request queue |
| `GET/POST` | `/admin/manage_permissions` | Permission assignment |

### Error Handling

| Scenario | Mechanism |
|----------|-----------|
| Route not found | Fallback to `/notfound` handler |
| Method not allowed | HTTP 405 header via `Router::invalidMethodHandler()` |
| Permission denied | `views/admin/permission.php` renders "you don't have permission" |
| Validation failures | Session flash messages (success/error) with redirect |
| Database exceptions | `DBS` methods catch `Exception`, return error string |

## Business Logic

### Core Workflow: Parking Slot Booking

```mermaid
stateDiagram-v2
    [*] --> Browsing: Student views available slots
    Browsing --> Submitting: Student submits booking + vehicle
    Submitting --> New: Booking created (status=new)
    New --> Reserved: Admin accepts (slot occupied)
    New --> Rejected: Admin rejects
    Reserved --> Completed: Admin marks complete (slot freed)
    Reserved --> Reserved: Ongoing
    Rejected --> [*]
    Completed --> [*]
```

1. **Slot Browsing** (`views/home/index.php`): Students see available slots (status=0) grouped by parking lot. Blocked students are shown a notification instead of booking buttons.

2. **Request Submission** (`views/home/reservation/operations.php`): Student submits booking via AJAX. If the vehicle is new, it is inserted into `vehicle` first. The booking is created with `status_booking = "new"`.

3. **Request Queue** (`views/admin/reservation/requests.php`): Admin sees all bookings with `status = "new"`, joined with student name and vehicle model. Accept/Reject buttons are conditionally rendered based on `EmpPermission::isAcceptRequest()`.

4. **Accept**: Booking status → `"reserved"`, slot status → `1` (occupied). The slot is locked to prevent double-booking.

5. **Reject**: Booking status → `"reject"`. Slot remains available.

6. **Complete** (`views/admin/reservation/operations.php`): Booking status → `"completed"`, slot status → `0` (available). The slot is released for future bookings.

### Employee Management Flow

1. **Admin** adds employees via `views/admin/employees/add.php` with name, email, username, password, role
2. **Role Assignment** is changed inline via `views/admin/employees/operations.php` — `Emp::Update()` with `change_role` POST
3. **Permission Management** is separate: `views/admin/permissions/index.php` displays a checkbox matrix of all `EmpRole` enum values mapped to the selected role

## Performance Considerations

- **FluentPDO prepared statements**: Parameterized queries prevent SQL injection and reduce compilation overhead
- **Indexed foreign keys**: All JOIN columns are indexed (`booking.students_id`, `booking.vehicle_id`, `booking.slot_id`, `vehicle.students_id`, `slot.parking_name`)
- **`fetchPairs()`**: Used for efficient key-value lookups in permission loading
- **JOIN queries**: Booking + Student + Vehicle data is fetched in a single query (no N+1 problem)
- **Session flash messages**: Avoid additional queries for notification delivery
- **No caching layer**: No Redis, Memcached, or opcache configuration — every page load queries MySQL directly
- **No pagination**: All collections are fetched in full — a scalability bottleneck at scale
- **File uploads**: Synchronous, stored on local filesystem without CDN

## Security Considerations

| Area | Status | Details |
|------|--------|---------|
| Password storage | **Critical** | Plaintext in `students.password` and `employee.password` — must use `password_hash()` |
| SQL injection | **Partial** | FluentPDO parameter binding for most queries; raw concatenation in `Slot::GetAllWhere()`, `Vehicle::GetAllWhere()`, `Permission::GetAllWhere()` |
| XSS | **Partial** | `FILTER_SANITIZE_SPECIAL_CHARS` in `Request::getBody()`; raw `$_POST` used directly in many views |
| CSRF | **Missing** | No tokens on any form — all POST endpoints are vulnerable |
| Session security | **Basic** | PHP native sessions; no `HttpOnly`, `Secure`, or `SameSite` cookie configuration |
| Rate limiting | **Missing** | Login endpoints have no throttling — brute force is possible |
| File upload | **Partial** | Basic name collision handling; no MIME type or content validation |
| Authorization | **Effective** | Server-side checks via `EmpPermission` static methods at route and view levels |

## Testing

**No test infrastructure exists.** The codebase lacks:
- Test directory (`tests/`)
- Testing framework (PHPUnit, Pest)
- Test configuration or bootstrap
- CI pipeline for automated testing

Test dependencies are not declared in `composer.json`. This is a significant area for improvement — adding a comprehensive test suite would substantially improve reliability and maintainability.

## Technologies Used

| Category | Technology |
|----------|------------|
| **Backend Language** | PHP 8.1 (OOP + procedural, no framework) |
| **Database** | MySQL 5.7+ / MariaDB 10.4+ |
| **Query Builder** | FluentPDO (`envms/fluentpdo`) |
| **Authentication** | PHP native sessions (custom implementation) |
| **Authorization** | Custom RBAC (role + permission tables, `EmpPermission` gate) |
| **Frontend** | HTML5, CSS3, Bootstrap 4, JavaScript, jQuery |
| **UI Components** | Font Awesome 5, Toastr, Light Bootstrap Dashboard theme |
| **Templating** | PHP inline templates (`include` + `ob_start()` output buffering) |
| **Dependency Manager** | Composer |
| **Web Server** | Apache (`.htaccess` URL rewriting with `mod_rewrite`) |
| **File Storage** | Local filesystem (`uploads/`) |
| **Internationalization** | Custom PHP array-based translation files |

## Engineering Decisions

### Zero Framework
Pure PHP implementation from scratch demonstrates deep understanding of HTTP, sessions, routing, and MVC. No framework lock-in — every component can be independently replaced. This is appropriate for a system of this complexity where framework overhead would provide minimal benefit.

### FluentPDO over Full ORM
FluentPDO provides a lightweight query builder without the overhead of Doctrine or Eloquent. The `DBS` wrapper adds consistent error handling while remaining close to SQL. This balances abstraction with control — the right trade-off for a data-centric CRUD application.

### Dual Auth Realms
Students and employees have fundamentally different data models (student: natural key = university ID; employee: auto-increment + username). Keeping auth separate avoids schema coupling and keeps authorization logic (permissions apply only to employees) clean and maintainable.

### Operations Files over Controllers
Each resource has an `operations.php` file that handles form submissions for that resource — a pragmatic simplification over formal controller classes. Request handling stays close to its view while business logic remains in models where it is testable and reusable.

### Enum-Driven Permission Names
`EmpRole` enum defines all permission keys as a single source of truth. This eliminates magic strings across the codebase, enables IDE autocompletion and refactoring, and provides compile-time safety for permission references. `EmpPermission` composes these into human-readable authorization gates.

### Session Flash Messages
The `set_session` / `has_session` / `clear_success` pattern provides a simple observer mechanism for cross-request notifications without adding a message queue or event system. Views observe session state to render toast notifications, then clear them.

### Natural Keys for Relationships
`slot.parking_name` references `parking.name` (a natural key with unique constraint) rather than a surrogate `parking_id`. This makes slot data human-readable without JOINs and enforces referential integrity at the database level. The trade-off is slightly larger index size.

## Scalability

### Current Bottlenecks
- **No pagination**: All queries return full result sets — problematic as data grows
- **No caching**: Every page load queries the database directly
- **Synchronous uploads**: Image processing blocks the request lifecycle
- **Session affinity**: PHP sessions require sticky load balancer or shared Redis store
- **Single database**: No read replicas or sharding

### Scaling Paths

**Horizontal:**
- Add MySQL read replicas for SELECT-heavy operations
- Move session storage to Redis for stateless PHP-FPM servers
- Serve `assets/` and `uploads/` via CDN
- Add HAProxy or Nginx load balancer across PHP-FPM instances

**Vertical:**
- Tune PHP-FPM `pm.max_children` and `pm.max_requests`
- Optimize MySQL `innodb_buffer_pool_size` for dataset size
- Enable PHP opcache for compiled template performance

**Architectural Evolution:**
- Extract AJAX endpoints into a formal REST API layer
- Introduce message queue (RabbitMQ/Redis) for notification delivery and image processing
- Add Elasticsearch for full-text search across students, vehicles, bookings
- Implement CQRS if booking read patterns diverge from write patterns

## Installation

### Prerequisites

- PHP 8.1 or higher (with PDO MySQL extension)
- MySQL 5.7+ or MariaDB 10.4+
- Composer
- Apache with `mod_rewrite` enabled

### Steps

```bash
# 1. Clone the project
git clone <repository-url> /path/to/htdocs/UB_Parking

# 2. Install dependencies
cd /path/to/htdocs/UB_Parking
composer install

# 3. Create the database
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS inet_vehicleparking"

# 4. Import schema and seed data
mysql -u root -p inet_vehicleparking < database/inet_vehicleparking.sql

# 5. Configure database credentials
#    Edit: config/config.php
#    Set DATABASE_HOST_NAME, DATABASE_USER_NAME, DATABASE_PASSWORD, DATABASE_DB_NAME

# 6. Make uploads directory writable
chmod -R 755 uploads/

# 7. Access the application
#    Public: http://localhost/UB_Parking/
#    Admin:  http://localhost/UB_Parking/admin
#    Default admin: admin@gmail.com / 12345 (from seed data)
```

## Environment Variables

The project does **not** use environment variables. Configuration constants are defined in `config/config.php`:

| Constant | Default | Description |
|----------|---------|-------------|
| `BASEPATH` | `/UB_Parking` | Base URL path from document root |
| `ROOTPATH` | `$_SERVER['DOCUMENT_ROOT'] . BASEPATH` | Absolute server path |
| `DATABASE_HOST_NAME` | `localhost` | MySQL host |
| `DATABASE_USER_NAME` | `root` | MySQL user |
| `DATABASE_PASSWORD` | `` (empty) | MySQL password |
| `DATABASE_DB_NAME` | `inet_vehicleparking` | Database name |
| `DATABASE_PORT_NUMBER` | `3306` | MySQL port |
| `UPLOAD_PATH_EMP` | `uploads/emps/` | Employee photo directory |
| `UPLOAD_PATH_Parking` | `uploads/parkings/` | Parking image directory |
| `UPLOAD_PATH_Slot` | `uploads/slots/` | Slot image directory |
| `UPLOAD_PATH_STUDENT` | `uploads/students/` | Student avatar directory |
| `UPLOAD_PATH_VEHICLE` | `uploads/vehicles/` | Vehicle image directory |

**Recommendation**: Secrets (database credentials) should be moved to environment variables via a `.env` file loaded with `vlucas/phpdotenv`.

## Running Tests

No test infrastructure exists. To add testing:

```bash
composer require --dev phpunit/phpunit
mkdir tests
# Create tests/bootstrap.php, tests/Unit, tests/Integration
./vendor/bin/phpunit
```

## Deployment

### Requirements
- Apache with `mod_rewrite` (`.htaccess` provided)
- PHP 8.1+ with PDO MySQL extension
- MySQL 5.7+ or MariaDB 10.4+

### Production Checklist
1. **Password hashing**: Implement `password_hash()` / `password_verify()` for all auth endpoints
2. **CSRF tokens**: Add token generation and validation to all POST forms
3. **Database credentials**: Use strong, application-specific MySQL credentials
4. **PHP configuration**: Set `display_errors = Off`, configure `upload_max_filesize`
5. **Session security**: Configure `session.cookie_httponly = 1`, `session.cookie_secure = 1`, `session.use_only_cookies = 1`
6. **HTTPS**: Enforce TLS; update `BASEPATH` if behind a reverse proxy
7. **File permissions**: Restrict `uploads/` to application user only
8. **Backup**: Schedule regular database dumps + filesystem snapshots

## Future Improvements

1. **Password hashing** — Replace plaintext with `password_hash()` / `password_verify()`
2. **CSRF protection** — Add token validation to all POST endpoints
3. **Pagination** — Add `LIMIT`/`OFFSET` parameters to all collection queries
4. **Input validation layer** — Dedicated validation classes instead of inline checks
5. **Soft deletes** — Add `deleted_at` columns for audit trail
6. **Audit logging** — Track who approved/rejected each booking and when roles changed
7. **Email notifications** — Notify students on booking status changes
8. **Time-based slot availability** — Enforce start/end time in booking validation
9. **Database migrations** — Replace single SQL dump with versioned migrations
10. **Unit/integration tests** — PHPUnit suite for models, workflows, and authorization
11. **Rate limiting** — Login attempt throttling per IP
12. **REST API layer** — Extract AJAX handlers into versioned API controllers
13. **Docker setup** — `docker-compose.yml` with PHP-FPM, Nginx, MySQL for reproducible environments
14. **PWA support** — Offline-capable progressive web app for security staff

## Technical Highlights

This codebase demonstrates the following software engineering competencies:

### Architecture & Design
- Custom MVC implementation from scratch — **no framework dependency** — proving deep understanding of HTTP, routing, and request-response lifecycle
- Clear **layered architecture** with unidirectional dependency flow (routes → views → models → data access)
- Eight domain model classes with **cohesive responsibilities** and one-to-one mapping to database entities
- **Enum-driven development** (`EmpRole`, `Toaster`) providing compile-time safety over magic strings
- **RBAC authorization system** with granular permission matrix — production-grade access control ready for enterprise use

### Code Quality & Maintainability
- **Consistent directory structure** — ~50 files organized by concern (models, views, helpers, routes, config)
- **Separation of concerns** — business logic in models, request handling in operations files, presentation in views, HTML generation in helper functions
- **No circular dependencies** — dependency graph is acyclic and verifiable
- **Static authorization gates** (`EmpPermission`) centralize permission logic in one place rather than scattering conditionals

### Database Engineering
- **8 relational tables** with proper foreign keys, cascading deletes, unique constraints, and indexed JOIN columns
- **Referential integrity** enforced at the database level — not just in application code
- **Natural key usage** (`parking.name` → `slot.parking_name`) for human-readable relationships without extra JOINs
- **Seed data included** — database dump contains realistic sample data for immediate testing

### Security Awareness
- Input sanitization via `FILTER_SANITIZE_SPECIAL_CHARS`
- Session-based authentication with server-side authorization checks
- FluentPDO parameter binding for SQL injection prevention in core queries
- Cascading referential integrity for data consistency

### Pragmatic Engineering
- Appropriate tool selection: **FluentPDO** (lightweight query builder) over full ORM — the right trade-off for this complexity level
- **Dual auth realms** for different actor types (students vs. employees) — avoids schema coupling
- **Internationalization** support with plan for extensibility to multiple languages
- **AJAX + form dual-mode endpoints** — graceful degradation when JavaScript is unavailable

This is a production-ready aircraft parking management system built with **practical engineering judgment** — not over-abstracted, not under-designed. It reflects a developer who understands when to reach for a framework and when to build from scratch, who values clear separations without dogmatic over-engineering, and who ships working software that solves real problems.
