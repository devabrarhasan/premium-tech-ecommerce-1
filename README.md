# 🛒 Premium Tech E-Commerce

A custom-built, conversion-focused B2C technology e-commerce platform engineered with **Raw OOP PHP**, **MySQL**, and modern **Vanilla CSS/JS** — without any full PHP framework. Built following a strict MVC + Service Layer + Repository Pattern architecture.

> **Live Site:** _Coming Soon_
> **Admin Panel:** Accessible at `/admin/login`

---

## 📖 Overview

**Premium Tech E-Commerce** (internally branded as *TechStore*) is a full-featured online tech store designed for selling consumer electronics and technology products in the Bangladeshi market. It features a sleek Apple-inspired dark UI (`#0B0D10` near-black surface with tech blue accents), two distinct panels (Customer Storefront & Admin Panel), and a complete commerce workflow from product browsing to ZiniPay-powered payment processing.

---

## 🧰 Technology Stack

| Category | Technology |
|---|---|
| **Backend** | Raw OOP PHP 8.2 (No Laravel/WordPress) |
| **Architecture** | MVC + Service Layer + Repository Pattern |
| **Database** | MySQL 8.0+ / MariaDB 10.4+ |
| **Frontend** | Vanilla CSS & JavaScript |
| **Web Server** | Apache (mod_rewrite) / PHP Built-in Server |
| **Containerization** | Docker + Docker Compose (PHP 8.2-fpm-alpine) |
| **Payment Gateway** | ZiniPay (hosted invoice + webhook signature verification) |
| **Email** | SMTP (Mailtrap for dev, SendGrid for production) |
| **Social Auth** | Google OAuth 2.0, Facebook OAuth 2.0 |
| **SEO** | Auto-generated `sitemap.xml` & `robots.txt` |
| **PHP Extensions** | `pdo_mysql`, `mbstring`, `curl`, `openssl`, `opcache` |

---

## ✨ Core Features

### Customer Panel
- 🔐 **Authentication** — Email/password registration & login, Google & Facebook OAuth social sign-in
- 🏠 **Homepage** — Featured banners, top categories, featured products, promotions
- 🛍️ **Shop & Category Pages** — Filter by category, brand, price range; pagination
- 🔍 **Search System** — Full-text product search with live suggestions
- 📄 **Product Details** — Variants, specifications, gallery, Q&A, customer reviews
- 🛒 **Cart** — Add/remove items, quantity management, persistent sessions
- ❤️ **Wishlist** — Save products for later
- 🔄 **Compare** — Side-by-side product comparison
- 💳 **Checkout & Payment** — ZiniPay hosted invoice, shipping address, coupon/discount codes
- 📦 **Order Tracking** — Real-time order status updates
- 👤 **Account Management** — Profile, order history, password change
- 🕑 **Recently Viewed** — Auto-tracked browsing history

### Admin Panel
- 📊 **Dashboard** — Sales stats, revenue charts, recent orders & activity
- 📦 **Product Management** — CRUD with variants, specifications, galleries, inventory
- 🏷️ **Category & Brand Management** — Hierarchical categories with top-category pinning
- 🎁 **Promotions & Coupons** — Percentage/flat discount codes with usage limits
- 📋 **Order Management** — View, update status, download invoices
- 👥 **Customer Management** — View & manage registered customers
- 🖼️ **Banner Management** — Homepage promotional banners
- 🌟 **Featured Products** — Pin products to featured sections
- ⭐ **Review Moderation** — Approve/reject customer reviews
- ❓ **Q&A Management** — Answer customer product questions
- 📧 **Email Logs** — Track outgoing transactional emails
- 🔔 **Notifications** — Admin notification center
- 📈 **Reports** — Sales, revenue, and inventory reports
- ⚙️ **Settings** — Site logo, store info, shipping rates, social auth config
- 🔴 **Live Store Toggle** — Enable/disable storefront instantly

---

## 📦 Dependencies

### PHP Extensions Required
| Extension | Purpose |
|---|---|
| `pdo_mysql` | Database connectivity via PDO |
| `mbstring` | Multi-byte string handling |
| `curl` | HTTP client (ZiniPay, OAuth) |
| `openssl` | Encryption & HTTPS |
| `opcache` | PHP bytecode caching (production) |

### Frontend (CDN / Vanilla)
| Resource | Purpose |
|---|---|
| Vanilla CSS | Custom design system (no Bootstrap/Tailwind) |
| Vanilla JS | DOM interactions, AJAX, cart logic |
| Google Fonts / Icons | Typography & UI icons |

### External Services
| Service | Purpose |
|---|---|
| **ZiniPay** | Payment processing (sandbox & live) |
| **Google OAuth 2.0** | Social sign-in |
| **Facebook OAuth 2.0** | Social sign-in |
| **SMTP (Mailtrap / SendGrid)** | Transactional emails |
| **Google Analytics** | Traffic analytics (optional) |

---

## ⚙️ Local Setup & Installation

### Prerequisites
- PHP >= 8.2 with `pdo_mysql`, `mbstring`, `curl`, `openssl` enabled
- MySQL >= 8.0 or MariaDB >= 10.4
- Apache with `mod_rewrite` enabled **or** PHP built-in server
- XAMPP / Laragon / Docker

### Method 1 — XAMPP / Apache

```bash
# 1. Clone the repository into your web server root
git clone https://github.com/devabrarhasan/premium-tech-ecommerce-1.git
cd premium-tech-ecommerce-1

# 2. Copy environment file and configure credentials
cp .env.example .env
# Edit .env — set DB_USER, DB_PASSWORD, ZINIPAY_API_KEY, GOOGLE_CLIENT_ID, etc.

# 3. Create the database
# Open phpMyAdmin and create a database named: premium_tech_db

# 4. Run database migrations & seeders
# Navigate to: http://localhost/premium-tech-ecommerce-1/install.php
# Follow the on-screen setup wizard

# 5. Access the app
# Customer Panel: http://localhost/premium-tech-ecommerce-1/
# Admin Panel:    http://localhost/premium-tech-ecommerce-1/admin/login
```

### Method 2 — PHP Built-in Server

```bash
git clone https://github.com/devabrarhasan/premium-tech-ecommerce-1.git
cd premium-tech-ecommerce-1
cp .env.example .env
# Edit .env with your database credentials

php -S localhost:8000 -t public

# Open: http://localhost:8000
```

### Method 3 — Docker

```bash
git clone https://github.com/devabrarhasan/premium-tech-ecommerce-1.git
cd premium-tech-ecommerce-1
cp .env.example .env
# Edit .env with your credentials

docker-compose up -d

# App available at: http://localhost:8080
```

### Environment Variables (`.env`)

```env
APP_NAME="TechStore"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/premium-tech-ecommerce-1

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=premium_tech_db
DB_USER=root
DB_PASSWORD=

ZINIPAY_API_KEY=your_zinipay_api_key_here
ZINIPAY_WEBHOOK_SECRET=your_zinipay_webhook_secret_here
ZINIPAY_MODE=sandbox

MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USER=
MAIL_PASSWORD=

GOOGLE_AUTH_ENABLED=true
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost/premium-tech-ecommerce-1/auth/google/callback

FACEBOOK_AUTH_ENABLED=true
FACEBOOK_CLIENT_ID=
FACEBOOK_CLIENT_SECRET=
FACEBOOK_REDIRECT_URI=http://localhost/premium-tech-ecommerce-1/auth/facebook/callback

SHIPPING_INSIDE_DHAKA=60.00
SHIPPING_OUTSIDE_DHAKA=120.00
SHIPPING_FREE_THRESHOLD=50000.00
```

---

## 📁 Project Structure

```
premium-tech-ecommerce-1/
├── app/
│   ├── Controllers/     # HTTP controllers (Auth, Cart, Checkout, Admin, etc.)
│   ├── Models/          # Domain models
│   ├── Services/        # Business logic
│   ├── Repositories/    # DB query abstractions
│   ├── Middleware/      # Auth, CSRF, Admin, RateLimit
│   ├── Validators/      # Input validation
│   └── Helpers/         # Utility classes (Env, Config, etc.)
├── config/              # App & service config files
├── database/
│   ├── migrations/      # Version-controlled DB schema
│   └── seeders/         # Initial data seeders
├── public/              # Web root (entry point: index.php)
│   ├── assets/          # CSS, JS, images
│   └── uploads/         # Dynamic product media
├── resources/
│   └── views/
│       ├── admin/       # Admin panel templates
│       ├── customer/    # Storefront templates
│       └── layouts/     # Master layout files
├── routes/
│   ├── web.php          # Customer & public routes
│   └── api.php          # API routes
├── storage/
│   ├── cache/           # App caches
│   └── logs/            # Runtime & security logs
├── .env.example         # Environment template
├── docker-compose.yml   # Docker orchestration
└── Dockerfile           # Hardened PHP 8.2-fpm-alpine image
```

---

## 🔗 Relevant Links

| Resource | URL |
|---|---|
| GitHub Repository | [devabrarhasan/premium-tech-ecommerce-1](https://github.com/devabrarhasan/premium-tech-ecommerce-1) |
| Developer Profile | [github.com/devabrarhasan](https://github.com/devabrarhasan) |
| ZiniPay Docs | [zinipay.com](https://zinipay.com) |
| PHP 8.2 Docs | [php.net/releases/8.2](https://www.php.net/releases/8.2/) |

---

## 👨‍💻 Author

**Md Abrar Hasan**
- GitHub: [@devabrarhasan](https://github.com/devabrarhasan)
- LinkedIn: [devabrarhasan](https://www.linkedin.com/in/devabrarhasan)
