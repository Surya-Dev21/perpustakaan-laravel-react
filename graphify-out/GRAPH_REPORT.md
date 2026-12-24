# Graph Report - perpustakaan-laravel-react  (2026-12-24)

## Corpus Check
- 128 files · ~58,907 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 21 file(s) not represented in the graph (top: (none) 17, .example 1, .xml 1)

## Summary
- 673 nodes · 1138 edges · 75 communities (20 shown, 55 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 13 edges (avg confidence: 0.86)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `d8bb5d08`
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
- Kategori
- UserPagesTest
- UserProfileTest
- Category Management Actions
- User Management Actions
- Application Bootstrap
- Feature Test Harness
- Service Provider Boot
- Logging Configuration
- Admin/LoanController.php
- Console Artisan Commands
- Closure
- Loan Extension & Return
- app.js
- Artisan CLI Entry
- Return Processing
- Borrowed Books Page
- charts.js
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
- Admin/UserController.php
- scripts
- profile.blade.php

## God Nodes (most connected - your core abstractions)
1. `Peminjaman` - 49 edges
2. `Controller` - 47 edges
3. `Buku` - 47 edges
4. `User` - 40 edges
5. `UserPagesTest` - 23 edges
6. `Kategori` - 22 edges
7. `TestCase` - 20 edges
8. `UserProfileTest` - 16 edges
9. `AdminHistoryPageTest` - 15 edges
10. `BookController` - 11 edges

## Surprising Connections (you probably didn't know these)
- `Fotografi rak perpustakaan penuh buku dengan pencahayaan hangat` --conceptually_related_to--> `Aplikasi Perpustakaan Laravel + Livewire (single app)`  [INFERRED]
  backend/public/images/library-login.jpg → README.md
- `{closure#1}()` --references--> `Peminjaman`  [EXTRACTED]
  backend/app/Http/Controllers/Admin/LoanController.php → backend/app/Models/Peminjaman.php
- `{closure#1}()` --references--> `Peminjaman`  [EXTRACTED]
  backend/app/Http/Controllers/Admin/ReturnController.php → backend/app/Models/Peminjaman.php
- `BookController` --inherits--> `Controller`  [EXTRACTED]
  backend/app/Http/Controllers/Admin/BookController.php → backend/app/Http/Controllers/Controller.php
- `CategoryController` --inherits--> `Controller`  [EXTRACTED]
  backend/app/Http/Controllers/Admin/CategoryController.php → backend/app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (75 total, 55 thin omitted)

### Community 0 - "App\Models\User"
Cohesion: 0.07
Nodes (7): User, AdminDashboardChartTest, AdminDashboardTest, AdminLoansPageTest, AuthRoleSwitchTest, ExampleTest, TestCase

### Community 1 - "Composer Dependency Graph"
Cohesion: 0.06
Nodes (17): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+9 more)

### Community 2 - "Database Migrations"
Cohesion: 0.06
Nodes (9): UserFactory, AdminSeeder, BookSeeder, DatabaseSeeder, DummyBookSeeder, DummyPeminjamanSeeder, DummyUserSeeder, KategoriSeeder (+1 more)

### Community 3 - "composer.json"
Cohesion: 0.04
Nodes (45): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+37 more)

### Community 4 - "package.json"
Cohesion: 0.14
Nodes (19): allowScripts, esbuild@0.25.12, devDependencies, autoprefixer@^10.4.20, concurrently@^9.0.1, laravel-vite-plugin@^1.2.0, postcss@^8.4.47, tailwindcss@^4.3.5 (+11 more)

### Community 5 - "Peminjaman"
Cohesion: 0.07
Nodes (10): {closure#1}(), HistoryController, BorrowedController, {closure#1}(), {closure#1}(), {closure#1}(), Peminjaman, NewLoanNotification (+2 more)

### Community 6 - "web.php"
Cohesion: 0.14
Nodes (6): CatalogController, DashboardController, HistoryController, POST /admin/admin./notifications/read(), POST /logout(), POST /notifications/read()

### Community 7 - "Laravel Framework Concepts"
Cohesion: 0.08
Nodes (8): BookController, {closure#3}(), BookDetailController, {closure#2}(), {closure#3}(), {closure#4}(), Buku, AdminReturnsPageTest

### Community 8 - "Kategori"
Cohesion: 0.06
Nodes (6): ImportBuku, CategoryController, LogUserLogin, ActivityLog, Kategori, Visit

### Community 11 - "Category Management Actions"
Cohesion: 0.13
Nodes (4): AuthController, UserController, ProfileController, GET /user()

### Community 12 - "User Management Actions"
Cohesion: 0.13
Nodes (12): activityList, clock, desktopQuery, overlay, sidebar, sidebarClose, toggle, webMainWrapper (+4 more)

### Community 14 - "Feature Test Harness"
Cohesion: 0.19
Nodes (4): BookController, LoanController, PeminjamanController, Controller

### Community 16 - "Logging Configuration"
Cohesion: 0.20
Nodes (12): Fotografi rak perpustakaan penuh buku dengan pencahayaan hangat, Fitur admin: dashboard, CRUD buku/kategori/pengguna, sirkulasi, riwayat, Middleware admin untuk halaman /admin/*, Autentikasi session Laravel (role admin & pengguna), Kompatibilitas data lama (users, kategori, buku, peminjaman), Aplikasi Perpustakaan Laravel + Livewire (single app), Livewire 4 single-file components, Model User, Buku, Kategori, Peminjaman (+4 more)

### Community 17 - "Admin/LoanController.php"
Cohesion: 0.17
Nodes (4): {closure#1}(), LoanController, {closure#1}(), ReturnController

### Community 19 - "Closure"
Cohesion: 0.33
Nodes (3): AdminMIddleware, RedirectAdminToDashboard, TrackVisit

### Community 21 - "app.js"
Cohesion: 0.25
Nodes (7): dependencies, alpinejs@^3.17.6, sweetalert2@^11.26.26, axios@^1.7.4, alpinejs, axios, sweetalert2

### Community 25 - "charts.js"
Cohesion: 0.22
Nodes (5): chart.js@^4.6.2, charts, loanEl, visitorEl, chart.js

### Community 28 - "Provider List"
Cohesion: 0.50
Nodes (3): admin.partials.navbar, admin.partials.sidebar, partials.flash

### Community 29 - "App Config"
Cohesion: 0.50
Nodes (3): partials.flash, partials.user-navbar, partials.user-sidebar

### Community 73 - "scripts"
Cohesion: 0.67
Nodes (3): scripts, build, dev

## Knowledge Gaps
- **43 isolated node(s):** `layouts.admin`, `partials.flash`, `layouts.admin`, `partials.flash`, `layouts.admin` (+38 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 269 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **55 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `App\Models\User` to `Database Migrations`, `Peminjaman`, `Laravel Framework Concepts`, `Admin/UserController.php`, `Kategori`, `UserPagesTest`, `Category Management Actions`, `UserProfileTest`, `Application Bootstrap`, `Service Provider Boot`, `Console Artisan Commands`?**
  _High betweenness centrality (0.083) - this node is a cross-community bridge._
- **What connects `layouts.admin`, `partials.flash`, `layouts.admin` to the rest of the system?**
  _43 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `App\Models\User` be split into smaller, more focused modules?**
  _Cohesion score 0.07268170426065163 - nodes in this community are weakly interconnected._
- **Why does `Peminjaman` connect `Peminjaman` to `App\Models\User`, `Database Migrations`, `web.php`, `Laravel Framework Concepts`, `Admin/UserController.php`, `Kategori`, `Category Management Actions`, `Application Bootstrap`, `Service Provider Boot`, `Admin/LoanController.php`, `Loan Extension & Return`?**
  _High betweenness centrality (0.079) - this node is a cross-community bridge._
- **Should `Composer Dependency Graph` be split into smaller, more focused modules?**
  _Cohesion score 0.06458635703918723 - nodes in this community are weakly interconnected._
- **Why does `Buku` connect `Laravel Framework Concepts` to `App\Models\User`, `Database Migrations`, `Peminjaman`, `Kategori`, `UserPagesTest`, `Application Bootstrap`, `Service Provider Boot`, `Loan Extension & Return`, `Artisan CLI Entry`?**
  _High betweenness centrality (0.072) - this node is a cross-community bridge._
- **Should `Database Migrations` be split into smaller, more focused modules?**
  _Cohesion score 0.06387921022067364 - nodes in this community are weakly interconnected._