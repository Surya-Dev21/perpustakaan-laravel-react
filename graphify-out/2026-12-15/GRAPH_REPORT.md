# Graph Report - perpustakaan-laravel-react  (2026-12-15)

## Corpus Check
- 117 files · ~44,945 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 21 file(s) not represented in the graph (top: (none) 17, .example 1, .xml 1)

## Summary
- 600 nodes · 980 edges · 71 communities (18 shown, 53 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 11 edges (avg confidence: 0.86)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `5e0dc99c`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Buku
- Composer Dependency Graph
- Database Migrations
- package.json
- DashboardController.php
- Illuminate\Http\Request
- Aplikasi Perpustakaan Laravel + Livewire (single app)
- Laravel Framework Concepts
- Config & User Factory
- Illuminate\Database\Seeder
- User
- Category Management Actions
- User Management Actions
- Service Provider Boot
- Sanctum Middleware Stack
- Console Artisan Commands
- Unit Test Harness
- Loan Extension & Return
- Book Detail Borrowing
- Artisan CLI Entry
- Return Processing
- Borrowed Books Page
- User Catalog Page
- User History Page
- Legacy React & API
- Provider List
- App Config
- Auth Config
- CORS Config
- web.php
- Queue Config
- admin.js
- PostCSS Config
- Robots Crawl Policy
- Admin Layout Shell
- robots.txt allow-all crawl policy (User-agent: *, Disallow empty)
- views/auth/register.blade.php
- pages/auth/register.blade.php
- AdminHistoryPageTest
- SettingController.php
- AdminLoansPageTest
- BukuController
- Controller
- app.js
- BookController
- KategoriController
- vite.config.js
- charts.js
- LoginController
- axios
- scripts

## God Nodes (most connected - your core abstractions)
1. `Peminjaman` - 45 edges
2. `Buku` - 44 edges
3. `Controller` - 43 edges
4. `User` - 35 edges
5. `Kategori` - 20 edges
6. `TestCase` - 16 edges
7. `AdminHistoryPageTest` - 15 edges
8. `BookController` - 11 edges
9. `AdminDashboardTest` - 11 edges
10. `AdminLoansPageTest` - 11 edges

## Surprising Connections (you probably didn't know these)
- `Fotografi rak perpustakaan penuh buku dengan pencahayaan hangat` --conceptually_related_to--> `Aplikasi Perpustakaan Laravel + Livewire (single app)`  [INFERRED]
  backend/public/images/library-login.jpg → README.md
- `BookController` --inherits--> `Controller`  [EXTRACTED]
  backend/app/Http/Controllers/Admin/BookController.php → backend/app/Http/Controllers/Controller.php
- `CategoryController` --inherits--> `Controller`  [EXTRACTED]
  backend/app/Http/Controllers/Admin/CategoryController.php → backend/app/Http/Controllers/Controller.php
- `DashboardController` --inherits--> `Controller`  [EXTRACTED]
  backend/app/Http/Controllers/Admin/DashboardController.php → backend/app/Http/Controllers/Controller.php
- `HistoryController` --inherits--> `Controller`  [EXTRACTED]
  backend/app/Http/Controllers/Admin/HistoryController.php → backend/app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (71 total, 53 thin omitted)

### Community 0 - "Buku"
Cohesion: 0.09
Nodes (5): BookController, {closure#3}(), {closure#3}(), Buku, AdminReturnsPageTest

### Community 1 - "Composer Dependency Graph"
Cohesion: 0.07
Nodes (15): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+7 more)

### Community 2 - "Database Migrations"
Cohesion: 0.04
Nodes (45): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+37 more)

### Community 3 - "package.json"
Cohesion: 0.19
Nodes (13): allowScripts, esbuild@0.25.12, devDependencies, autoprefixer@^10.4.20, concurrently@^9.0.1, postcss@^8.4.47, tailwindcss@^4.3.5, private (+5 more)

### Community 5 - "Illuminate\Http\Request"
Cohesion: 0.18
Nodes (3): AuthController, UserController, GET /user()

### Community 6 - "Aplikasi Perpustakaan Laravel + Livewire (single app)"
Cohesion: 0.20
Nodes (12): Fotografi rak perpustakaan penuh buku dengan pencahayaan hangat, Fitur admin: dashboard, CRUD buku/kategori/pengguna, sirkulasi, riwayat, Middleware admin untuk halaman /admin/*, Autentikasi session Laravel (role admin & pengguna), Kompatibilitas data lama (users, kategori, buku, peminjaman), Aplikasi Perpustakaan Laravel + Livewire (single app), Livewire 4 single-file components, Model User, Buku, Kategori, Peminjaman (+4 more)

### Community 7 - "Laravel Framework Concepts"
Cohesion: 0.05
Nodes (14): {closure#1}(), HistoryController, {closure#1}(), LoanController, {closure#1}(), {closure#1}(), {closure#1}(), LogUserLogin (+6 more)

### Community 8 - "Config & User Factory"
Cohesion: 0.09
Nodes (6): CategoryController, Kategori, AdminDashboardTest, ExampleTest, UserPagesTest, TestCase

### Community 9 - "Illuminate\Database\Seeder"
Cohesion: 0.06
Nodes (10): ImportBuku, UserFactory, AdminSeeder, BookSeeder, DatabaseSeeder, DummyBookSeeder, DummyPeminjamanSeeder, DummyUserSeeder (+2 more)

### Community 10 - "User"
Cohesion: 0.08
Nodes (3): UserController, User, AdminDashboardChartTest

### Community 15 - "Service Provider Boot"
Cohesion: 0.50
Nodes (3): admin.partials.navbar, admin.partials.sidebar, partials.flash

### Community 32 - "web.php"
Cohesion: 0.12
Nodes (6): ReturnController, BorrowedController, CatalogController, HistoryController, POST /admin/admin./notifications/read(), POST /logout()

### Community 35 - "admin.js"
Cohesion: 0.15
Nodes (10): activityList, clock, overlay, sidebar, sidebarClose, toggle, webOverlay, webSidebar (+2 more)

### Community 60 - "Controller"
Cohesion: 0.36
Nodes (4): LoanController, PeminjamanController, Controller, BookDetailController

### Community 61 - "app.js"
Cohesion: 0.29
Nodes (7): dependencies, alpinejs@^3.17.6, chart.js@^4.6.2, sweetalert2@^11.26.26, alpinejs, chart.js, sweetalert2

### Community 65 - "vite.config.js"
Cohesion: 0.29
Nodes (6): laravel-vite-plugin@^1.2.0, @tailwindcss/vite@^4.3.5, vite@^6.0.11, laravel-vite-plugin, @tailwindcss/vite, vite

### Community 66 - "charts.js"
Cohesion: 0.29
Nodes (3): charts, loanEl, visitorEl

### Community 69 - "scripts"
Cohesion: 0.67
Nodes (3): scripts, build, dev

## Knowledge Gaps
- **42 isolated node(s):** `layouts.admin`, `partials.flash`, `layouts.admin`, `partials.flash`, `layouts.admin` (+37 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 250 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **53 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Peminjaman` connect `Laravel Framework Concepts` to `Buku`, `web.php`, `DashboardController.php`, `Illuminate\Http\Request`, `Config & User Factory`, `Illuminate\Database\Seeder`, `User`, `AdminHistoryPageTest`, `AdminLoansPageTest`, `Controller`, `BukuController.php`?**
  _High betweenness centrality (0.077) - this node is a cross-community bridge._
- **What connects `layouts.admin`, `partials.flash`, `layouts.admin` to the rest of the system?**
  _42 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Buku` be split into smaller, more focused modules?**
  _Cohesion score 0.09365079365079365 - nodes in this community are weakly interconnected._
- **Why does `Buku` connect `Buku` to `KategoriController`, `DashboardController.php`, `Laravel Framework Concepts`, `Config & User Factory`, `Illuminate\Database\Seeder`, `User`, `AdminHistoryPageTest`, `AdminLoansPageTest`, `Controller`, `BukuController.php`?**
  _High betweenness centrality (0.071) - this node is a cross-community bridge._
- **Should `Composer Dependency Graph` be split into smaller, more focused modules?**
  _Cohesion score 0.07092198581560284 - nodes in this community are weakly interconnected._
- **Why does `User` connect `User` to `Buku`, `DashboardController.php`, `Illuminate\Http\Request`, `Laravel Framework Concepts`, `Config & User Factory`, `Illuminate\Database\Seeder`, `AdminHistoryPageTest`, `SettingController.php`, `AdminLoansPageTest`?**
  _High betweenness centrality (0.061) - this node is a cross-community bridge._
- **Should `Database Migrations` be split into smaller, more focused modules?**
  _Cohesion score 0.043478260869565216 - nodes in this community are weakly interconnected._