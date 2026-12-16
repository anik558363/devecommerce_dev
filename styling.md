# Styling Guide

## Frontend Technology Stack

| Technology | Usage |
|---|---|
| **CSS Framework** | Bootstrap 5 |
| **Icons** | Bootstrap Icons (`bi-*`), Flaticon UIcons (`fi fi-*`) |
| **JavaScript** | jQuery (core), vanilla JS |
| **Build Tool** | Laravel Mix (Webpack) |
| **Rich Text Editor** | Summernote |
| **Select Dropdowns** | Select2 |
| **Charts** | Chart.js |
| **Tooltips/Popovers** | Bootstrap 5 native |
| **Toasts** | brian2694/laravel-toastr |

## Theme Structure (Aster Theme)

```
resources/themes/theme_aster/
├── public/assets/
│   ├── css/               # Compiled stylesheets
│   ├── js/                # Theme JavaScript files
│   │   └── tracking-page.js
│   ├── img/
│   │   └── icons/         # Status/tracking icons
│   │       ├── track1.png → track5.png
│   │       ├── canceled.png
│   │       ├── returned.png
│   │       └── failed.png
│   └── plugins/           # Third-party plugins (Select2, etc.)
└── theme-views/
    └── layouts/
        └── app.blade.php  # Master layout
```

## CSS Class Conventions

### Utility Classes (Project-Specific)

| Class | Purpose |
|---|---|
| `.dark-support` | Applies dark mode compatibility to images |
| `.column-2` | Two-column key-value layout |
| `.track-order-details-info` | Order tracking info section |
| `.get-view-by-onclick` | Clickable element with `data-link` navigation |
| `.rest-part` | Hidden section shown after form step |
| `.color_image_column` | Container for color-wise image uploads |
| `.additional-image-column-section` | Container for additional images |
| `.upload-file` | File upload component wrapper |
| `.multi_image_picker` | Multi-image upload widget |
| `.show-for-digital-product` | Visible only for digital product forms |

### Bootstrap Customizations

The project extends Bootstrap 5 with custom badge styles and color utilities:

```css
/* Common badge patterns */
.badge.bg-danger.rounded-pill    /* Failed/canceled status */
.badge.bg-success.rounded-pill   /* Confirmed/delivered status */
.badge.bg-info.rounded-pill      /* Pending/other status */
.badge.bg-primary.rounded-pill   /* Verification codes */
```

### Font Size Utilities

| Class | Size |
|---|---|
| `.fs-12` | 12px — Used for timestamps and secondary info |
| `.fs-14` | 14px |
| Standard Bootstrap `fs-*` | Bootstrap 5 font size scale |

## JavaScript Patterns

### Data Attribute Conventions

The project uses `data-*` attributes extensively for behavior binding:

```html
<!-- Navigation via click -->
<div class="get-view-by-onclick" data-link="{{ route('...') }}">

<!-- Modal trigger -->
<button data-bs-toggle="modal" data-bs-target="#order_details">

<!-- Tooltip -->
<span data-bs-toggle="tooltip" data-bs-title="...">

<!-- Action URL for AJAX -->
<span class="d-none get-digital-product-download-url" 
      data-action="{{ route('...') }}">

<!-- Dynamic form data -->
<input data-imgpreview="pre_img_viewer">
```

### Common JS Patterns

```javascript
// Color image upload handling
$('.action-upload-color-image')  // File input for color images

// Digital product download
$('.digital-product-download')   // Download button trigger

// Order re-order
$('.order-again')                // Re-order button with data-order-id
```

## Admin Panel Styling

### Admin Views Location
```
resources/views/admin-views/
resources/views/vendor-views/
```

### Admin Asset Structure
```
public/assets/back-end/
├── css/
├── js/
├── img/
│   ├── icons/
│   ├── svg-src/
│   └── third-party-delivery.png    # Third-party delivery icon
├── plugins/
│   └── summernote/
└── webfonts/
```

### Admin CSS Classes

| Class | Purpose |
|---|---|
| `.node` | Hardware/system info card (from lshw output) |
| `.bg-light` | Light background sections |
| `.card` | Bootstrap card — primary container |
| `.card-body` | Card content area |
| `.upload-file` | File upload widget |
| `.upload-file__input` | Hidden file input |
| `.upload-file__wrapper` | Upload dropzone visual |

## Color Palette

### Status Colors

| Status | Color | Bootstrap Class |
|---|---|---|
| Delivered / Confirmed | Green | `bg-success`, `text-success` |
| Failed / Canceled | Red | `bg-danger`, `text-danger` |
| Pending / Processing | Blue | `bg-info`, `text-info` |
| Unpaid | Red | `text-danger` |
| Paid | Dark | `text-dark` |

### Theme Colors

The Aster theme uses a warm, modern color scheme:

| Element | Color |
|---|---|
| Primary | Bootstrap primary (customizable via CSS vars) |
| Backgrounds | `bg-light` for sections, white for cards |
| Text | `text-dark`, `text-muted` for secondary |
| Links | `hover-primary` class for hover effects |

## Component Patterns

### Order Tracking Timeline

```html
<div id="timeline">
    <div class="bar progress {one|two|three|four}"></div>
    <div class="state">
        <ul>
            <li>
                <div class="state-img"><img .../></div>
                <div class="badge active"><span>1</span><i class="bi bi-check"></i></div>
                <div class="state-text">Order Placed</div>
                <div class="mt-2 fs-12">Date</div>
            </li>
            <!-- ... more steps ... -->
        </ul>
    </div>
</div>
```

Progress bar states: `one` (placed), `two` (packaging), `three` (on the way), `four` (delivered).

### Product Image Upload

```html
<div class="upload-file">
    <input type="file" class="upload-file__input single_file_input action-upload-color-image">
    <label class="upload-file__wrapper">
        <div class="upload-file-textbox text-center">...</div>
        <img class="upload-file-img" loading="lazy">
    </label>
    <div class="overlay">
        <button class="btn btn-outline-info icon-btn edit_btn">...</button>
    </div>
</div>
```

### Key-Value Info Display

```html
<div class="column-2">
    <div>Label</div>
    <div class="fw-bold">Value</div>
</div>
```

## Translation System

All user-facing strings use the `translate()` helper:

```blade
{{ translate('order_placed') }}
{{ translate('Order_Status') }}
{{ translate('payment_status') }}
```

Translation keys use `snake_case` or `Title_Case_With_Underscores`.

## Responsive Design

- **Breakpoints**: Standard Bootstrap 5 breakpoints
- **Mobile-first**: Uses `d-none d-lg-flex` patterns for desktop-only elements
- **Tables**: `table-responsive` wrapper for horizontal scrolling
- **Flex layouts**: Heavy use of `d-flex`, `gap-*`, `flex-wrap`

## Dark Mode

- Images use `.dark-support` class for dark mode compatibility
- Theme supports dark mode toggle via the layout

---

*Last Updated: 2026-07-20*
