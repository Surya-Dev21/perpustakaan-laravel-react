# Graph Report - perpustakaan-laravel-react  (2026-12-15)

## Corpus Check
- cluster-only mode — file stats not available

## Summary
- 638 nodes · 1039 edges · 72 communities (15 shown, 57 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 13 edges (avg confidence: 0.86)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `57929ab1`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- App\Models\User
- Composer Dependency Graph
- Database Migrations
- composer.json
- package.json
- Peminjaman
- web.php
- Laravel Framework Concepts
- Config & User Factory
- UserPagesTest
- Illuminate\Support\Str
- Category Management Actions
- User Management Actions
- Application Bootstrap
- Feature Test Harness
- Service Provider Boot
- Logging Configuration
- Sanctum Middleware Stack
- Console Artisan Commands
- Unit Test Harness
- Loan Extension & Return
- Artisan CLI Entry
- Return Processing
- Borrowed Books Page
- User Catalog Page
- Provider List
- App Config
- CORS Config
- form.blade.php
- Mail Config
- Queue Config
- categories/index.blade.php
- PostCSS Config
- Robots Crawl Policy
- Admin Layout Shell
- Book Form Page
- Admin Dashboard Page
- Admin History Page
- Admin Settings Page
- Login Page
- Register Page
- User Navbar Partial
- Welcome Page
- robots.txt allow-all crawl policy (User-agent: *, Disallow empty)
- navbar.blade.php
- sidebar.blade.php
- user/dashboard.blade.php
- history.blade.php
- flash.blade.php
- robots.txt allow-all crawl policy (User-agent: *, Disallow empty)

## God Nodes (most connected - your core abstractions)
1. `Peminjaman` - 48 edges
2. `Buku` - 47 edges
3. `Controller` - 21 edges
4. `UserPagesTest` - 20 edges
5. `AdminHistoryPageTest` - 15 edges
6. `User` - 15 edges
7. `AdminDashboardTest` - 11 edges
8. `AdminLoansPageTest` - 11 edges
9. `Kategori` - 11 edges
10. `BookController` - 11 edges

## Surprising Connections (you probably didn't know these)
- `Fotografi rak perpustakaan penuh buku dengan pencahayaan hangat` --conceptually_related_to--> `Aplikasi Perpustakaan Laravel + Livewire (single app)`  [INFERRED]
  backend/public/images/library-login.jpg → README.md
- `{closure#1}()` --references--> `Peminjaman`  [EXTRACTED]
  backend/app/Http/Controllers/User/HistoryController.php → backend/app/Models/Peminjaman.php
- `AuthController` --inherits--> `Controller`  [EXTRACTED]
  backend/app/Http/Controllers/Api/AuthController.php → backend/app/Http/Controllers/Controller.php
- `UserController` --inherits--> `Controller`  [EXTRACTED]
  backend/app/Http/Controllers/Api/UserController.php → backend/app/Http/Controllers/Controller.php
- `LoanController` --inherits--> `Controller`  [EXTRACTED]
  backend/app/Http/Controllers/Api/LoanController.php → backend/app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (72 total, 57 thin omitted)

### Community 0 - "App\Models\User"
Cohesion: 0.08
Nodes (4): AdminDashboardChartTest, AdminDashboardTest, AdminLoansPageTest, AdminReturnsPageTest

### Community 1 - "Composer Dependency Graph"
Cohesion: 0.07
Nodes (15): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+7 more)

### Community 2 - "Database Migrations"
Cohesion: 0.06
Nodes (10): UserController, User, AdminSeeder, BookSeeder, DatabaseSeeder, DummyBookSeeder, DummyPeminjamanSeeder, DummyUserSeeder (+2 more)

### Community 3 - "composer.json"
Cohesion: 0.04
Nodes (45): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+37 more)

### Community 4 - "package.json"
Cohesion: 0.07
Nodes (34): allowScripts, esbuild@0.25.12, dependencies, alpinejs@^3.17.6, chart.js@^4.6.2, sweetalert2@^11.26.26, devDependencies, autoprefixer@^10.4.20 (+26 more)

### Community 5 - "Peminjaman"
Cohesion: 0.08
Nodes (9): {closure#1}(), HistoryController, {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), Peminjaman, NewLoanNotification (+1 more)

### Community 6 - "web.php"
Cohesion: 0.08
Nodes (10): LoanController, ReturnController, BorrowedController, CatalogController, DashboardController, {closure#1}(), HistoryController, POST /admin/admin./notifications/read() (+2 more)

### Community 7 - "Laravel Framework Concepts"
Cohesion: 0.11
Nodes (7): BookController, {closure#3}(), BookDetailController, {closure#2}(), {closure#3}(), {closure#4}(), Buku

### Community 8 - "Config & User Factory"
Cohesion: 0.13
Nodes (5): AdminMIddleware, TrackVisit, LogUserLogin, ActivityLog, Visit

### Community 11 - "Category Management Actions"
Cohesion: 0.18
Nodes (3): AuthController, UserController, GET /user()

### Community 12 - "User Management Actions"
Cohesion: 0.13
Nodes (12): activityList, clock, desktopQuery, overlay, sidebar, sidebarClose, toggle, webMainWrapper (+4 more)

### Community 14 - "Feature Test Harness"
Cohesion: 0.19
Nodes (4): BookController, LoanController, PeminjamanController, Controller

### Community 16 - "Logging Configuration"
Cohesion: 0.20
Nodes (12): Fotografi rak perpustakaan penuh buku dengan pencahayaan hangat, Fitur admin: dashboard, CRUD buku/kategori/pengguna, sirkulasi, riwayat, Middleware admin untuk halaman /admin/*, Autentikasi session Laravel (role admin & pengguna), Kompatibilitas data lama (users, kategori, buku, peminjaman), Aplikasi Perpustakaan Laravel + Livewire (single app), Livewire 4 single-file components, Model User, Buku, Kategori, Peminjaman (+4 more)

### Community 28 - "Provider List"
Cohesion: 0.50
Nodes (3): admin.partials.navbar, admin.partials.sidebar, partials.flash

### Community 29 - "App Config"
Cohesion: 0.50
Nodes (3): partials.flash, partials.user-navbar, partials.user-sidebar

## Knowledge Gaps
- **42 isolated node(s):** `admin.partials.navbar`, `admin.partials.sidebar`, `partials.flash`, `partials.flash`, `partials.user-navbar` (+37 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 268 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **57 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Peminjaman` connect `Peminjaman` to `App\Models\User`, `Database Migrations`, `web.php`, `Laravel Framework Concepts`, `Config & User Factory`, `Category Management Actions`, `Application Bootstrap`, `Service Provider Boot`, `Unit Test Harness`, `Book Detail Borrowing`?**
  _High betweenness centrality (0.103) - this node is a cross-community bridge._
- **What connects `admin.partials.navbar`, `admin.partials.sidebar`, `partials.flash` to the rest of the system?**
  _42 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `App\Models\User` be split into smaller, more focused modules?**
  _Cohesion score 0.07792207792207792 - nodes in this community are weakly interconnected._
- **Why does `Buku` connect `Laravel Framework Concepts` to `App\Models\User`, `Database Migrations`, `Peminjaman`, `web.php`, `Config & User Factory`, `UserPagesTest`, `Illuminate\Support\Str`, `Application Bootstrap`, `Service Provider Boot`, `Sanctum Middleware Stack`, `Book Detail Borrowing`, `Artisan CLI Entry`?**
  _High betweenness centrality (0.094) - this node is a cross-community bridge._
- **Should `Composer Dependency Graph` be split into smaller, more focused modules?**
  _Cohesion score 0.07092198581560284 - nodes in this community are weakly interconnected._
- **Why does `Controller` connect `Feature Test Harness` to `Database Migrations`, `Category Management Actions`, `Sanctum Middleware Stack`, `Console Artisan Commands`, `Loan Extension & Return`, `Book Detail Borrowing`, `Artisan CLI Entry`?**
  _High betweenness centrality (0.018) - this node is a cross-community bridge._
- **Should `Database Migrations` be split into smaller, more focused modules?**
  _Cohesion score 0.06280193236714976 - nodes in this community are weakly interconnected._