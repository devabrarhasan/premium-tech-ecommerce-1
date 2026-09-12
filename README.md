# Premium Tech E-Commerce Platform

A custom-built, conversion-focused B2C technology e-commerce platform engineered with Raw OOP PHP, MySQL, and modern Vanilla CSS/JS. Built strictly in accordance with **PRD v1.0** and the **Agentic AI Development Worklog**.

---

## 🚀 Architectural Principles

- **Framework:** Raw OOP PHP (No Laravel, WordPress, or full PHP frameworks).
- **Design Pattern:** MVC (Model-View-Controller) + Service Layer + Repository Pattern.
- **Panels:** ONLY 2 (Customer Panel and Admin Panel).
- **Payment Gateway:** Official ZiniPay integration (hosted invoice creation, backend verification, and webhook signature validation).
- **Scope Limit:** 50 active products (commercial tier limit).
- **Design Aesthetic:** Apple-level simplicity, near-black surface (`#0B0D10`), tech blue accent, 8px spacing, and subtle micro-interactions.

---

## 📁 Directory Structure

```text
premium-tech-ecommerce-1/
├── app/
│   ├── Controllers/     # HTTP controllers handling requests
│   ├── Models/          # Domain entity representations
│   ├── Services/        # Business logic operations
│   ├── Repositories/    # Database query abstractions
│   ├── Middleware/      # Request filters (Auth, CSRF, Admin)
│   ├── Validators/      # Input validation logic
│   └── Helpers/         # Utility classes (Env, Config, etc.)
├── config/              # Application & service configurations
├── database/
│   ├── migrations/      # Version-controlled DB schema migrations
│   └── seeders/         # Initial dataset seeders
├── public/              # Web root / Front Controller
│   ├── assets/          # CSS, JS, and image assets
│   ├── uploads/         # Dynamically uploaded product media
│   ├── .htaccess        # Web server rewrite rules
│   └── index.php        # Canonical application entry point
├── resources/
│   └── views/
│       ├── admin/       # Admin panel views
│       ├── customer/    # Customer storefront views
│       └── layouts/     # Master layout templates
├── routes/              # Route definitions (web, api, admin)
├── storage/
│   ├── cache/           # Application caches
│   └── logs/            # Runtime error & security logs
├── .env.example         # Environment template
├── .gitignore           # Git ignore configurations
└── README.md            # Project documentation
```

---

## ⚙️ Requirements & Setup

1. **PHP:** >= 8.2 with `pdo_mysql`, `mbstring`, `curl`, `openssl` extensions enabled.
2. **Database:** MySQL >= 8.0 or MariaDB >= 10.4.
3. **Web Server:** Apache (mod_rewrite enabled) or PHP Built-in Server.

### Installation

1. Clone or place the project in your web server directory (e.g., `C:/xampp/htdocs/premium-tech-ecommerce-1`).
2. Copy `.env.example` to `.env` and set your credentials:
   ```bash
   cp .env.example .env
   ```
3. Start Apache & MySQL in XAMPP or run via PHP built-in server:
   ```bash
   php -S localhost:8000 -t public
   ```
4. Access via browser:
   `http://localhost/premium-tech-ecommerce-1/` or `http://localhost:8000`

---

## 📊 Development Progress

- [x] **Phase 01 — Step 01:** Initialize Project Structure (`chore: initialize project structure`)
- [x] **Phase 01 — Step 02:** Build Core MVC Architecture (`feat: implement core mvc architecture`)
- [x] **Phase 01 — Step 03:** Database Connection & Migration System (`feat: add database infrastructure`)
- [x] **Phase 02 — Step 04:** Create Core Database Tables (`feat: create core catalog database schema`)
- [x] **Phase 02 — Step 05:** Create Commerce Database Tables (`feat: create commerce database schema`)
- [x] **Phase 02 — Step 06:** Create Marketing & Management Tables (`feat: create marketing and management schema`)
- [x] **Phase 03 — Step 07:** Security Foundation (`feat: implement security foundation`)
- [x] **Phase 03 — Step 08:** Customer Authentication (`feat: implement customer authentication`)
- [x] **Phase 03 — Step 09:** Admin Authentication (`feat: implement admin authentication`)
- [x] **Phase 04 — Step 10:** Admin Categories & Brands (`feat: add category and brand management`)
- [x] **Phase 04 — Step 11:** Admin Specifications (`feat: add dynamic product specifications`)
- [x] **Phase 04 — Step 12:** Admin Product Management (`feat: add product management with specifications and variants`)
- [x] **Phase 04 — Step 13:** Admin Inventory Management (`feat: implement inventory management`)
- [x] **Phase 05 — Step 14:** Global Frontend System (`feat: build global storefront ui system`)
- [x] **Phase 05 — Step 15:** Homepage (`feat: build premium homepage`)
- [x] **Phase 05 — Step 16:** Shop & Category Pages (`feat: build shop and category system`)
- [x] **Phase 05 — Step 17:** Search System (`feat: implement product search`)
- [x] **Phase 05 — Step 18:** Product Details Page (`feat: build product details page`)
- [ ] **Phase 06 — Step 19:** Wishlist System (`feat: implement customer wishlist`)
