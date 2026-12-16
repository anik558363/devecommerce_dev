# Architecture Documentation

## System Architecture Overview

The 6Valley E-Commerce platform is a **multi-vendor marketplace** built on **Laravel 10** following a layered MVC architecture with Repository and Service patterns. It supports multiple user roles (Admin, Vendor/Seller, Customer, Delivery Man) and a pluggable theme system.

```
┌──────────────────────────────────────────────────────────────┐
│                      Client Layer                            │
│  ┌──────────┐  ┌────────────┐  ┌──────────────────────────┐ │
│  │ Customer  │  │ Admin      │  │ Vendor Panel             │ │
│  │ Frontend  │  │ Dashboard  │  │ (Seller Dashboard)       │ │
│  │ (Aster)   │  │            │  │                          │ │
│  └──────────┘  └────────────┘  └──────────────────────────┘ │
│  ┌──────────┐  ┌────────────┐                                │
│  │ REST API  │  │ Mobile App │                                │
│  │ (Passport)│  │ (Flutter)  │                                │
│  └──────────┘  └────────────┘                                │
├──────────────────────────────────────────────────────────────┤
│                   Application Layer                          │
│  ┌────────────────────────────────────────────────────────┐  │
│  │ Routes → Middleware → Controllers → Services/Utils     │  │
│  │                                   → Repositories       │  │
│  └────────────────────────────────────────────────────────┘  │
├──────────────────────────────────────────────────────────────┤
│                     Data Layer                               │
│  ┌──────────┐  ┌────────────┐  ┌──────────────────────────┐ │
│  │ Eloquent  │  │ Business   │  │ File Storage             │ │
│  │ Models    │  │ Settings   │  │ (Local / S3)             │ │
│  └──────────┘  └────────────┘  └──────────────────────────┘ │
│  ┌──────────────────────────────────────────────────────────┐│
│  │               MySQL Database                             ││
│  └──────────────────────────────────────────────────────────┘│
└──────────────────────────────────────────────────────────────┘
```

## Design Patterns

### 1. MVC (Model-View-Controller)
The primary architectural pattern. Controllers handle HTTP requests, Models manage data, and Blade views render the UI.

### 2. Repository Pattern
`app/Repositories/` — Abstracts data access logic from controllers, enabling testable and swappable data sources.

### 3. Service Layer
`app/Services/` — Business logic is encapsulated in service classes, keeping controllers thin.

### 4. Observer Pattern
`app/Observers/` — Eloquent model observers react to model lifecycle events (creating, updating, deleting).

### 5. Event-Listener Pattern
`app/Events/` + `app/Listeners/` — Decoupled event handling for cross-cutting concerns (notifications, logging).

### 6. Utility / Helper Pattern
`app/Utils/` — 16 globally auto-loaded utility files provide shared functions across the entire application (currency conversion, image management, order processing, etc.).

## Route Architecture

```
routes/
├── admin/                 # Admin panel routes (grouped by feature)
├── rest_api/              # Mobile/external API routes
├── vendor/                # Vendor dashboard routes (loaded via ServiceProvider)
├── web/                   # Customer-facing web routes
├── install.php            # Installation wizard routes
├── update.php             # Software update routes
├── shared.php             # Shared routes (admin + vendor)
├── test.php               # Test/debug routes
├── channels.php           # Broadcasting channels
└── console.php            # Console/Artisan routes
```

### Route Middleware Stack
- **Authentication**: `auth`, `auth:customer`, `auth:admin`
- **Role-based**: Admin role permissions
- **Installation Check**: Redirects to installer if not installed
- **Maintenance Mode**: Shows maintenance page when active
- **Localization**: Sets app locale

## Theme Architecture

### Multi-Theme Support
The platform supports swappable frontend themes via the `WEB_THEME` environment variable.

```
resources/themes/
├── default/                    # Default theme
│   ├── file_names.php
│   ├── public/
│   └── theme-views/
└── theme_aster/                # Active Aster theme
    ├── file_names.php          # View file name mappings
    ├── public/                 # Theme-specific assets
    │   └── assets/
    │       ├── css/
    │       ├── js/
    │       └── img/
    └── theme-views/
        ├── layouts/
        │   └── app.blade.php   # Main layout template
        ├── home.blade.php
        ├── product/
        ├── cart/
        ├── checkout/
        ├── order/
        │   ├── tracking.blade.php
        │   ├── tracking-page.blade.php
        │   └── invoice.blade.php
        ├── users-profile/
        │   ├── account-order-details/
        │   │   ├── _order-details-head.blade.php
        │   │   ├── account-order-summary.blade.php
        │   │   ├── delivery-man-info.blade.php
        │   │   ├── seller-info.blade.php
        │   │   └── track-order.blade.php
        │   ├── account-order-list.blade.php
        │   └── profile/
        ├── partials/
        ├── payment/
        └── seller-views/
```

### Theme Resolution
- Theme helpers (`theme-helpers.php`) resolve view paths based on the active theme
- `theme_asset()` resolves public asset paths for the active theme
- `file_names.php` maps generic view names to theme-specific file names

## Database Architecture

### Key Entity Relationships

```
User (Customer) ─┬── Order ────── OrderDetail ──── Product
                  ├── Cart                          ├── Category
                  ├── Wishlist                      ├── Brand
                  ├── Review                        ├── ProductStock
                  └── ShippingAddress               ├── Color (variations)
                                                    └── ProductSeo
Seller ──── Shop
        ├── Product
        ├── Order (as seller)
        ├── SellerWallet
        └── WithdrawRequest

Admin ──── AdminRole
       └── AdminWallet

DeliveryMan ──── Order (assigned)
             └── DeliverymanWallet

Order ─┬── OrderDetail
       ├── OrderTransaction
       ├── OrderStatusHistory
       ├── OrderDeliveryVerification
       ├── ShippingAddress
       ├── DeliveryMan
       └── Coupon
```

### Business Settings
Dynamic configuration stored in the `business_settings` table via the `BusinessSetting` model. Key settings include:
- `colour_wise_product_image` — Enable/disable color-wise product images
- `order_verification` — Enable/disable delivery verification codes
- Theme configuration, payment gateway toggles, shipping options, etc.

## Product Architecture

### Product Types
- **Physical Products** (`default_type`) — Standard shippable products
- **Digital Products** — `ready_product` (instant download) or `ready_after_sell` (uploaded after purchase)

### Variation System
- **Attributes**: Configurable product attributes (e.g., Size, Material)
- **Colors**: Color variations with hex codes
- **Product Stock**: SKU-level stock tracking per variation combination
- **Color Images**: Optional per-color product images (controlled by `colour_wise_product_image` business setting)

### Product Image Hierarchy
```
Product
├── Thumbnail (single image)
├── Color-wise Images (one per color, optional)
├── Additional Images (gallery, multiple)
└── Digital Preview File (for digital products)
```

## Order Lifecycle

```
pending → confirmed → processing (packaging) → out_for_delivery → delivered
                                                                 → failed
         → canceled
         → returned
```

### Delivery Types
- **Self Delivery** — Platform/vendor handles delivery
- **Third-Party Delivery** — External delivery service with tracking ID (`third_party_delivery_tracking_id`)

### Order Tracking
- `OrderStatusHistory` model records each status transition with timestamps
- Public tracking page accessible via order ID
- Customer dashboard shows order tracking timeline

## API Architecture

- **Authentication**: Laravel Passport (OAuth2 bearer tokens)
- **Base Path**: `routes/rest_api/`
- **Versioning**: API v1+
- **Response Format**: JSON with standardized response helpers (`app/Library/Responses.php`)
- **Sanctum**: Available for SPA token-based authentication

## Notification System

| Channel | Technology |
|---|---|
| Push Notifications | Firebase Cloud Messaging (FCM) |
| Email | Laravel Mail (SMTP, configurable) |
| SMS | Twilio, Nexmo (configurable) |
| In-App | Database-stored notifications |
| Toast | brian2694/laravel-toastr |

## File Storage

- **Default**: Local filesystem (`storage/app/public/`)
- **CDN/Cloud**: AWS S3 (configured but optional)
- **Image Processing**: Intervention Image for resize/optimize
- **Symlink**: `public/storage → storage/app/public`

## Caching Strategy

- **Driver**: File-based caching
- **Query Cache**: `rennokki/laravel-eloquent-query-cache` available on models
- **Session**: File-based (60-minute lifetime)
- **Views**: Compiled Blade cache

## Security

- **CSRF**: Laravel default CSRF protection
- **Authentication**: Multi-guard (admin, customer, seller)
- **API Auth**: OAuth2 via Passport
- **Captcha**: `gregwar/captcha` for bot prevention
- **CORS**: Configurable via middleware
- **Password Hashing**: bcrypt (Laravel default)

---

*Last Updated: 2026-07-20*
