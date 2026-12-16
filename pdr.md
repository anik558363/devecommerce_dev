# Project Documentation Reference (PDR)

## Project Overview

| Property | Value |
|---|---|
| **Project Name** | 6Valley Multi-Vendor E-Commerce Platform |
| **Framework** | Laravel 10.x |
| **PHP Version** | ^8.1 |
| **Active Theme** | `theme_aster` |
| **Software Version** | 15.2 |
| **App URL** | `https://ecommerce.pserp.xyz` |
| **Database** | MySQL |

## Tech Stack

| Layer | Technology |
|---|---|
| Backend Framework | Laravel 10 |
| Frontend | Blade Templating, Bootstrap 5, jQuery |
| CSS Preprocessor | Webpack Mix (Laravel Mix) |
| Database ORM | Eloquent |
| Authentication | Laravel Passport (API), Session (Web) |
| PDF Generation | DomPDF, mPDF |
| Image Processing | Intervention Image |
| Excel/CSV | Maatwebsite Excel, Fast Excel |
| Push Notifications | Firebase (kreait/firebase-php) |
| Module System | nwidart/laravel-modules |
| Barcode | milon/barcode |
| Sitemap | spatie/laravel-sitemap |

## Payment Gateways Integrated

| Gateway | Package |
|---|---|
| Stripe | `stripe/stripe-php` |
| Razorpay | `razorpay/razorpay` |
| PayPal | `paypal/rest-api-sdk-php` |
| SSLCommerz | Custom (`config/sslcommerz.php`) |
| Paystack | `unicodeveloper/laravel-paystack` |
| Flutterwave | Custom (`config/flutterwave.php`) |
| Mercado Pago | `mercadopago/dx-php` |
| PhonePe | `phonepe/phonepe-pg-php-sdk` |
| Xendit | `xendit/xendit-php` |
| iyzico | `iyzico/iyzipay-php` |
| Offline Payment | Built-in |

## Theme System

The application supports a multi-theme architecture:

- **Active Theme**: `theme_aster` (set in `.env` as `WEB_THEME=theme_aster`)
- **Available Themes**: `default`, `theme_aster`
- **Theme Location**: `resources/themes/{theme_name}/`
- **Theme Structure**:
  - `file_names.php` — Theme file name mappings
  - `public/` — Public assets (CSS, JS, images)
  - `theme-views/` — Blade template views

## Module System

Uses `nwidart/laravel-modules` for extensible modular architecture:

- **Module Location**: `Modules/`
- **Status File**: `modules_statuses.json`
- **Current Modules**: `Blog`

## Key Directory Structure

```
php-ecommerce/
├── app/
│   ├── Console/          # Artisan commands
│   ├── Contracts/         # Interfaces
│   ├── Enums/            # Enumerations
│   ├── Events/           # Event classes
│   ├── Exports/          # Excel exports
│   ├── Http/
│   │   ├── Controllers/  # Request handlers
│   │   ├── Middleware/    # HTTP middleware
│   │   ├── Requests/     # Form request validation
│   │   └── Resources/    # API resources
│   ├── Jobs/             # Queue jobs
│   ├── Library/          # Constants & responses
│   ├── Listeners/        # Event listeners
│   ├── Mail/             # Mailables
│   ├── Models/           # Eloquent models (104 models)
│   ├── Observers/        # Model observers
│   ├── Providers/        # Service providers
│   ├── Repositories/     # Repository pattern
│   ├── Services/         # Business logic services
│   ├── Traits/           # Reusable traits
│   └── Utils/            # Utility helpers (16 files, autoloaded)
├── config/               # Configuration files (30 files)
├── database/             # Migrations, seeders, factories
├── Modules/              # nwidart modules (Blog)
├── public/               # Public web root & assets
├── resources/
│   ├── lang/             # Language files
│   ├── themes/           # Frontend themes
│   └── views/            # Backend Blade views
│       ├── admin-views/  # Admin panel views
│       ├── vendor-views/ # Vendor panel views
│       └── layouts/      # Shared layouts
├── routes/
│   ├── admin/            # Admin routes
│   ├── rest_api/         # API routes
│   ├── vendor/           # Vendor routes (via service provider)
│   └── web/              # Customer-facing routes
├── storage/              # App storage (logs, cache, uploads)
└── tests/                # PHPUnit tests
```

## Autoloaded Utility Files

These utility files are auto-loaded via `composer.json` and available globally:

| File | Purpose |
|---|---|
| `Helpers.php` | General helper functions |
| `BackEndHelper.php` | Admin panel helpers |
| `ImageManager.php` | Image upload/resize/storage |
| `OrderManager.php` | Order processing logic |
| `ProductManager.php` | Product data management |
| `CartManager.php` | Shopping cart operations |
| `CategoryManager.php` | Category tree management |
| `BrandManager.php` | Brand management |
| `CustomerManager.php` | Customer operations |
| `SMSModule.php` | SMS gateway integration |
| `FileManagerLogic.php` | File upload/delete operations |
| `Convert.php` | Data conversion utilities |
| `currency.php` | Currency conversion |
| `file_path.php` | File path constants |
| `language.php` | Multi-language utilities |
| `settings.php` | Business settings access |
| `theme-helpers.php` | Theme-specific helpers |
| `panel-helpers.php` | Admin panel helpers |

## Key Models

| Model | Description |
|---|---|
| `User` | Customer accounts |
| `Seller` | Vendor/seller accounts |
| `Admin` | Admin accounts with roles |
| `Product` | Product catalog (physical + digital) |
| `Order` | Order records |
| `OrderDetail` | Order line items |
| `Category` | Product categories (hierarchical) |
| `Brand` | Product brands |
| `Cart` | Shopping cart items |
| `Coupon` | Discount coupons |
| `FlashDeal` | Flash sale campaigns |
| `Review` | Product/delivery reviews |
| `Shop` | Vendor shop profiles |
| `ShippingMethod` | Shipping options |
| `DeliveryMan` | Delivery personnel |
| `BusinessSetting` | Dynamic app configuration |

## Environment & Deployment

- **Environment**: `live` (APP_ENV)
- **Debug Mode**: Enabled (APP_DEBUG=true)
- **Cache Driver**: `file`
- **Session Driver**: `file` (60 min lifetime)
- **Queue Driver**: `sync` (synchronous)
- **Storage**: Local filesystem (AWS S3 configured but empty)

## API

- **Authentication**: Laravel Passport (OAuth2)
- **API Routes**: `routes/rest_api/`
- **Sanctum**: Also available for SPA authentication

---

*Last Updated: 2026-07-20*
