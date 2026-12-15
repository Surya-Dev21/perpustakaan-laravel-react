# Graph Report - perpustakaan-laravel-react  (2026-12-09)

## Corpus Check
- cluster-only mode — file stats not available

## Summary
- 559 nodes · 827 edges · 56 communities (11 shown, 45 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 16 edges (avg confidence: 0.87)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `252998bd`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Legacy API Controllers
- Composer Dependency Graph
- Database Migrations
- Admin Dashboard Redesign
- Chart.js Frontend Dependencies
- Book Import Pipeline
- Auth Models & Seeding
- Laravel Framework Concepts
- Config & User Factory
- Book Management Actions
- Dev Tooling Packages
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
- Filesystems Config
- Queue Config
- Services Config
- PostCSS Config
- Robots Crawl Policy
- Admin Layout Shell
- robots.txt allow-all crawl policy (User-agent: *, Disallow empty)

## God Nodes (most connected - your core abstractions)
1. `Controller` - 15 edges
2. `BookController` - 11 edges
3. `AdminDashboardTest` - 11 edges
4. `Buku` - 10 edges
5. `BukuController` - 10 edges
6. `UserPagesTest` - 10 edges
7. `User` - 9 edges
8. `CategoryController` - 8 edges
9. `Kategori` - 8 edges
10. `UserController` - 8 edges

## Surprising Connections (you probably didn't know these)
- `Fotografi rak perpustakaan penuh buku dengan pencahayaan hangat` --conceptually_related_to--> `Aplikasi Perpustakaan Laravel + Livewire (single app)`  [INFERRED]
  backend/public/images/library-login.jpg → README.md
- `Flux UI component library` --conceptually_related_to--> `Tema Tailwind CSS`  [INFERRED]
  issue.md → README.md
- `LoanController` --inherits--> `Controller`  [EXTRACTED]
  backend/app/Http/Controllers/Api/LoanController.php → backend/app/Http/Controllers/Controller.php
- `PeminjamanController` --inherits--> `Controller`  [EXTRACTED]
  backend/app/Http/Controllers/Api/PeminjamanController.php → backend/app/Http/Controllers/Controller.php
- `Data models Buku, Kategori, Peminjaman, User` --shares_data_with--> `Model User, Buku, Kategori, Peminjaman`  [INFERRED]
  issue.md → README.md

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Files involved in the admin dashboard redesign** — issue_admin_layout, issue_admin_dashboard_page, issue_settings_page, issue_web_routes, issue_package_json, issue_app_js [EXTRACTED 1.00]
- **Admin header profile controls** — issue_top_header, issue_profil_dropdown, issue_dark_mode, issue_avatar_initials, issue_logout_in_dropdown, issue_wire_navigate [INFERRED 0.85]
- **Dashboard analytics chart flow** — issue_analytics_charts, issue_visitor_trend_sessions, issue_browser_stats, issue_alpine_line_chart, issue_alpine_bar_chart, issue_chart_js [INFERRED 0.85]

## Communities (56 total, 45 thin omitted)

### Community 0 - "Legacy API Controllers"
Cohesion: 0.05
Nodes (15): BookController, {closure#3}(), CategoryController, DashboardController, HistoryController, SettingController, LoginController, RegisterController (+7 more)

### Community 1 - "Composer Dependency Graph"
Cohesion: 0.07
Nodes (15): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+7 more)

### Community 2 - "Database Migrations"
Cohesion: 0.04
Nodes (45): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+37 more)

### Community 3 - "Admin Dashboard Redesign"
Cohesion: 0.06
Nodes (37): allowScripts, esbuild@0.25.12, dependencies, alpinejs@^3.17.6, chart.js@^4.6.2, devDependencies, autoprefixer@^10.4.20, axios@^1.7.4 (+29 more)

### Community 4 - "Chart.js Frontend Dependencies"
Cohesion: 0.06
Nodes (7): ImportBuku, LogUserLogin, ActivityLog, Buku, Kategori, Peminjaman, Visit

### Community 5 - "Book Import Pipeline"
Cohesion: 0.06
Nodes (9): AuthController, BookController, BukuController, KategoriController, LoanController, PeminjamanController, UserController, Controller (+1 more)

### Community 6 - "Auth Models & Seeding"
Cohesion: 0.07
Nodes (42): Fotografi rak perpustakaan penuh buku dengan pencahayaan hangat, Halaman dashboard admin (⚡dashboard.blade.php), Layout admin.blade.php (sidebar dan header), Alpine.data('barChart') dengan Chart.js, Alpine.data('lineChart') dengan Chart.js, Grafik analytics: monthlyLoans, visitorTrend 14 hari, browserStats, backend/resources/js/app.js (Alpine chart components), Avatar memakai inisial username (+34 more)

### Community 7 - "Laravel Framework Concepts"
Cohesion: 0.08
Nodes (9): {closure#1}(), LoanController, {closure#1}(), ReturnController, {closure#1}(), {closure#1}(), NewLoanNotification, PeminjamanObserver (+1 more)

### Community 8 - "Config & User Factory"
Cohesion: 0.11
Nodes (4): UserController, AdminDashboardTest, ExampleTest, UserPagesTest

### Community 9 - "Book Management Actions"
Cohesion: 0.11
Nodes (6): User, AdminSeeder, BookSeeder, DatabaseSeeder, KategoriSeeder, PeminjamanSeeder

### Community 15 - "Service Provider Boot"
Cohesion: 0.50
Nodes (3): admin.partials.navbar, admin.partials.sidebar, partials.flash

## Knowledge Gaps
- **48 isolated node(s):** `admin.partials.navbar`, `admin.partials.sidebar`, `partials.flash`, `layouts.admin`, `partials.flash` (+43 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 235 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **45 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `ActivityLog` connect `Chart.js Frontend Dependencies` to `Config & User Factory`, `Laravel Framework Concepts`?**
  _High betweenness centrality (0.016) - this node is a cross-community bridge._
- **What connects `admin.partials.navbar`, `admin.partials.sidebar`, `partials.flash` to the rest of the system?**
  _48 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Legacy API Controllers` be split into smaller, more focused modules?**
  _Cohesion score 0.05432595573440644 - nodes in this community are weakly interconnected._
- **Why does `Buku` connect `Chart.js Frontend Dependencies` to `Book Management Actions`, `Book Import Pipeline`?**
  _High betweenness centrality (0.016) - this node is a cross-community bridge._
- **Should `Composer Dependency Graph` be split into smaller, more focused modules?**
  _Cohesion score 0.07092198581560284 - nodes in this community are weakly interconnected._
- **Why does `Kategori` connect `Chart.js Frontend Dependencies` to `Book Management Actions`, `Book Import Pipeline`?**
  _High betweenness centrality (0.014) - this node is a cross-community bridge._
- **Should `Database Migrations` be split into smaller, more focused modules?**
  _Cohesion score 0.043478260869565216 - nodes in this community are weakly interconnected._