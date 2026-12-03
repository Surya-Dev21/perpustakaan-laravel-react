# Graph Report - perpustakaan-laravel-react  (2026-12-03)

## Corpus Check
- Corpus is ~22,626 words - fits in a single context window. You may not need a graph.

## Summary
- 381 nodes · 470 edges · 48 communities (12 shown, 36 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 17 edges (avg confidence: 0.87)
- Token cost: 0 input · 0 output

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
- Application Bootstrap
- Feature Test Harness
- Service Provider Boot
- Unit Test Harness
- Loan Extension & Return
- Book Detail Borrowing
- Return Processing
- Borrowed Books Page
- User Catalog Page
- User History Page
- Legacy React & API
- Robots Crawl Policy

## God Nodes (most connected - your core abstractions)
1. `Controller` - 15 edges
2. `Laravel web application framework` - 11 edges
3. `BukuController` - 10 edges
4. `Buku` - 10 edges
5. `User` - 10 edges
6. `UserController` - 8 edges
7. `Kategori` - 8 edges
8. `require-dev` - 8 edges
9. `Aplikasi Perpustakaan Laravel + Livewire (single app)` - 8 edges
10. `FEATURE ISSUE: Redesign Dashboard Admin (Minimalist Flux UI, Live Clock, Top 5, Analytics, Profil Dropdown)` - 8 edges

## Surprising Connections (you probably didn't know these)
- `Fotografi rak perpustakaan penuh buku dengan pencahayaan hangat` --conceptually_related_to--> `Aplikasi Perpustakaan Laravel + Livewire (single app)`  [INFERRED]
  backend/public/images/library-login.jpg → README.md
- `Laravel web application framework` --conceptually_related_to--> `Aplikasi Perpustakaan Laravel + Livewire (single app)`  [INFERRED]
  backend/README.md → README.md
- `Session driver database dan tabel sessions` --conceptually_related_to--> `Multiple backends for session and cache storage`  [INFERRED]
  issue.md → backend/README.md
- `Flux UI component library` --conceptually_related_to--> `Tema Tailwind CSS`  [INFERRED]
  issue.md → README.md
- `Data models Buku, Kategori, Peminjaman, User` --shares_data_with--> `Model User, Buku, Kategori, Peminjaman`  [INFERRED]
  issue.md → README.md

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Files involved in the admin dashboard redesign** — issue_admin_layout, issue_admin_dashboard_page, issue_settings_page, issue_web_routes, issue_package_json, issue_app_js [EXTRACTED 1.00]
- **Dashboard analytics chart flow** — issue_analytics_charts, issue_visitor_trend_sessions, issue_browser_stats, issue_alpine_line_chart, issue_alpine_bar_chart, issue_chart_js [INFERRED 0.85]
- **Admin header profile controls** — issue_top_header, issue_profil_dropdown, issue_dark_mode, issue_avatar_initials, issue_logout_in_dropdown, issue_wire_navigate [INFERRED 0.85]

## Communities (48 total, 36 thin omitted)

### Community 0 - "Legacy API Controllers"
Cohesion: 0.06
Nodes (11): AuthController, BookController, BukuController, KategoriController, LoanController, PeminjamanController, UserController, Controller (+3 more)

### Community 1 - "Composer Dependency Graph"
Cohesion: 0.05
Nodes (39): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+31 more)

### Community 2 - "Database Migrations"
Cohesion: 0.09
Nodes (12): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+4 more)

### Community 3 - "Admin Dashboard Redesign"
Cohesion: 0.09
Nodes (34): Multiple backends for session and cache storage, Halaman dashboard admin (⚡dashboard.blade.php), Layout admin.blade.php (sidebar dan header), Alpine.data('barChart') dengan Chart.js, Alpine.data('lineChart') dengan Chart.js, Grafik analytics: monthlyLoans, visitorTrend 14 hari, browserStats, backend/resources/js/app.js (Alpine chart components), Avatar memakai inisial username (+26 more)

### Community 4 - "Chart.js Frontend Dependencies"
Cohesion: 0.08
Nodes (27): allowScripts, esbuild@0.25.12, dependencies, chart.js@^4.6.2, devDependencies, autoprefixer@^10.4.20, axios@^1.7.4, concurrently@^9.0.1 (+19 more)

### Community 5 - "Book Import Pipeline"
Cohesion: 0.10
Nodes (4): ImportBuku, Buku, Kategori, Peminjaman

### Community 6 - "Auth Models & Seeding"
Cohesion: 0.13
Nodes (5): User, AdminSeeder, BookSeeder, DatabaseSeeder, KategoriSeeder

### Community 7 - "Laravel Framework Concepts"
Cohesion: 0.12
Nodes (19): Fotografi rak perpustakaan penuh buku dengan pencahayaan hangat, Real-time event broadcasting, Contributing guide and Code of Conduct, Powerful dependency injection container, Expressive database ORM (Eloquent), Laravel web application framework, Laravel documentation, Bootcamp, Laracasts, MIT license (+11 more)

### Community 9 - "Book Management Actions"
Cohesion: 0.22
Nodes (8): cancelDelete, confirmDelete, cancelStock, closeDetail, deleteBook, openDetail, saveStock, startStock

### Community 10 - "Dev Tooling Packages"
Cohesion: 0.25
Nodes (8): require-dev, fakerphp/faker, laravel/pail, laravel/pint, laravel/sail, mockery/mockery, nunomaduro/collision, phpunit/phpunit

### Community 11 - "Category Management Actions"
Cohesion: 0.29
Nodes (6): cancelDelete, cancelEdit, confirmDelete, delete, edit, save

### Community 12 - "User Management Actions"
Cohesion: 0.29
Nodes (6): cancelDelete, cancelEdit, confirmDelete, delete, edit, update

## Knowledge Gaps
- **50 isolated node(s):** `saveStock`, `cancelStock`, `startStock`, `openDetail`, `confirmDelete` (+45 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 189 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **36 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Controller` connect `Legacy API Controllers` to `Book Import Pipeline`, `Auth Models & Seeding`?**
  _High betweenness centrality (0.017) - this node is a cross-community bridge._
- **What connects `saveStock`, `cancelStock`, `startStock` to the rest of the system?**
  _50 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Legacy API Controllers` be split into smaller, more focused modules?**
  _Cohesion score 0.0602322206095791 - nodes in this community are weakly interconnected._
- **Why does `Kategori` connect `Book Import Pipeline` to `Auth Models & Seeding`?**
  _High betweenness centrality (0.015) - this node is a cross-community bridge._
- **Should `Composer Dependency Graph` be split into smaller, more focused modules?**
  _Cohesion score 0.05 - nodes in this community are weakly interconnected._
- **Why does `Buku` connect `Book Import Pipeline` to `Auth Models & Seeding`?**
  _High betweenness centrality (0.015) - this node is a cross-community bridge._
- **Should `Database Migrations` be split into smaller, more focused modules?**
  _Cohesion score 0.09365079365079365 - nodes in this community are weakly interconnected._