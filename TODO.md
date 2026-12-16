# TODO — Bug Fixes

## 🔴 Issue #1: Missing Order Tracking ID in Aster Theme

**Status**: `[x]` Completed  
**Priority**: High  
**Location**: Aster theme — Customer-facing order views

### Description

The order tracking ID (`third_party_delivery_tracking_id`) is **not displaying** anywhere in the Aster theme's customer-facing order views. When a third-party delivery service is assigned with a tracking ID, the customer cannot see it.

### Root Cause

The Aster theme Blade templates are missing the `third_party_delivery_tracking_id` field. The admin panel correctly displays it (see `resources/views/admin-views/order/order-details.blade.php` line 571), but the Aster theme's equivalent views omit it entirely.

### Affected Files

| File | Issue |
|---|---|
| `resources/themes/theme_aster/theme-views/order/tracking.blade.php` | No `third_party_delivery_tracking_id` reference. The "Order Details" section (lines 181–245) shows Order ID, Verification Code, Order Date, Estimated Delivery, Order Status, and Payment Status — but **no tracking ID**. |
| `resources/themes/theme_aster/theme-views/users-profile/account-order-details/_order-details-head.blade.php` | Shows order status, payment status, verification code — but **no tracking ID**. |
| `resources/themes/theme_aster/theme-views/users-profile/account-order-details/account-order-summary.blade.php` | No tracking ID reference at all. |
| `resources/themes/theme_aster/theme-views/users-profile/account-order-details/track-order.blade.php` | Shows order tracking timeline but **no tracking ID**. |

### Reference Implementation (Admin Panel)

The admin order details view (`resources/views/admin-views/order/order-details.blade.php`, lines 562–575) correctly displays the tracking ID:

```blade
<li class="mt-1 form-group" id="by_third_party_delivery_service_info">
    <div class="p-2 bg-light rounded">
        <div class="media m-1 gap-3">
            <img class="avatar rounded-circle"
                 src="{{ dynamicAsset(path: 'public/assets/new/back-end/img/third-party-delivery.png')}}"
                 alt="{{translate('image')}}">
            <div class="media-body">
                <h5 class="">{{$order->delivery_service_name ?? translate('not_assign_yet')}}</h5>
                <span class="fs-12 text-dark">
                    {{translate('track_ID').' '.':'.' '.$order->third_party_delivery_tracking_id}}
                </span>
            </div>
        </div>
    </div>
</li>
```

### Fix Plan

1. **`tracking.blade.php`** — Add tracking ID display in the "order details" section (after "Order Status" around line 233), conditionally shown when `$orderDetails->delivery_type == 'third_party'`:
   ```blade
   @if($orderDetails->delivery_type == 'third_party' && $orderDetails->third_party_delivery_tracking_id)
       <div class="column-2">
           <div>{{ translate('tracking_ID') }}</div>
           <div class="fw-bold">{{ $orderDetails->third_party_delivery_tracking_id }}</div>
       </div>
       @if($orderDetails->delivery_service_name)
           <div class="column-2">
               <div>{{ translate('delivery_service') }}</div>
               <div class="fw-bold">{{ $orderDetails->delivery_service_name }}</div>
           </div>
       @endif
   @endif
   ```

2. **`_order-details-head.blade.php`** — Add tracking ID display after verification code section (after line 42).

3. **`account-order-summary.blade.php`** — Add tracking ID in the order info section.

4. **`track-order.blade.php`** — Add tracking ID display in the tracking timeline details area.

### Data Source

The `Order` model (`app/Models/Order.php`) already has the `third_party_delivery_tracking_id` field in both `$fillable` (line 112) and `$casts` (line 161, cast as `string`). Also has `delivery_service_name` (line 111) and `delivery_type` (line 110). No backend changes needed.

---

## 🔴 Issue #2: Missing Image Upload Box for Color Variations

**Status**: `[x]` Completed  
**Priority**: High  
**Location**: Admin Panel → Product Add/Edit → Product Images Section

### Description

The **"Colour Wise Product Image"** option is enabled (via the `colour_wise_product_image` business setting), but the image upload boxes are **not visible** on the product add/edit interface. This prevents uploading separate product images for each specific color variation.

### Affected Files

| File | Role |
|---|---|
| `resources/views/admin-views/product/add/_product-images.blade.php` | Add product — image section partial (lines 55–85 contain the `color_image_column`) |
| `resources/views/admin-views/product/add-new.blade.php` | Add product — main form (line 660 references `color_image`) |
| `resources/views/admin-views/product/edit.blade.php` | Edit product — references `color_image` at multiple lines (217, 223, 232-235, 249, 256, 284-285, 343, 723, 839-840, 975) |
| `resources/views/admin-views/product/update/_product-images.blade.php` | Edit product — image section partial (line 57) |

### Technical Analysis

The color image upload section exists in the HTML (`_product-images.blade.php`, line 55):

```html
<div class="col-md-9 color_image_column">
    ...
    <div id="color-wise-image-section" class="d-flex justify-content-start flex-wrap gap-3"></div>
    ...
</div>
```

The `#color-wise-image-section` div is **empty by default** and is dynamically populated via JavaScript when colors are selected as a variation attribute. The issue is likely one of:

1. **JavaScript visibility toggle** — The `.color_image_column` div may be hidden by default (via CSS `display: none`) and the JS that toggles its visibility when "Color" is selected as an attribute is not executing properly.

2. **Color selection event not firing** — The JavaScript that listens for color attribute selection and dynamically generates upload boxes into `#color-wise-image-section` may have a binding issue.

3. **Business setting check** — The `colour_wise_product_image` setting may not be properly read or passed to the view, causing the section to remain hidden even when the setting is enabled.

### Areas to Investigate

1. **JavaScript in `add-new.blade.php`** (around line 660) — Check the function that handles color attribute selection and generates the color image upload boxes.

2. **CSS visibility** — Check if `.color_image_column` has `display: none` and what conditions trigger showing it.

3. **Business setting query** — Verify `getWebConfig(name: 'colour_wise_product_image')` or equivalent returns the correct value.

4. **Vendor product forms** — Check `resources/views/vendor-views/product/` for the same issue (vendors also need to upload color images).

### Fix Plan

1. Debug the JavaScript that toggles `.color_image_column` visibility and populates `#color-wise-image-section` with upload inputs for each selected color.

2. Ensure the `colour_wise_product_image` business setting is properly checked in the Blade view's `@if` condition.

3. Verify the same fix applies to vendor product forms if applicable.

4. Test by:
   - Creating a new product with "Color" as a variation attribute
   - Selecting multiple colors
   - Confirming the image upload boxes appear for each color
   - Uploading images and verifying they save correctly

---

## Summary

| # | Issue | Severity | Type | Effort |
|---|---|---|---|---|
| 1 | Missing Order Tracking ID (Aster theme) | 🔴 High | Missing Feature (Frontend) | Low — Template additions only |
| 2 | Missing Color Image Upload Box | 🔴 High | UI Bug (JavaScript/CSS) | Medium — JS/CSS debugging required |

---

*Last Updated: 2026-07-20*
