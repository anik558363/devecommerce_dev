@extends('theme-views.layouts.app')

@php
    use App\Models\Order;

    $ga4PurchaseItems = [];
    $ga4PurchaseValue = 0;
    $ga4TransactionId = '';
    if (isset($order_ids) && count($order_ids) > 0) {
        $ga4Orders = Order::with(['details.product'])->whereIn('id', $order_ids)->get();
        $ga4TransactionId = implode('-', $order_ids);
        foreach ($ga4Orders as $ga4Order) {
            $ga4PurchaseValue += (float)($ga4Order->order_amount ?? 0);
            foreach ($ga4Order->details as $detail) {
                $ga4PurchaseItems[] = [
                    'item_id' => (string)($detail->product_id ?? ''),
                    'item_name' => (string)(data_get($detail->product_details, 'name') ?? optional($detail->product)->name ?? 'Product'),
                    'item_category' => (string)(optional(optional($detail->product)->category)->name ?? ''),
                    'item_brand' => (string)(optional(optional($detail->product)->brand)->name ?? ''),
                    'price' => (float)($detail->price ?? 0),
                    'quantity' => (int)($detail->qty ?? 1),
                ];
            }
        }
    }
@endphp

@section('title', translate('order_Complete').' | '.$web_config['company_name'].' '.translate('ecommerce'))

@section('content')
    <main class="main-content d-flex flex-column gap-3 py-3 mb-5">
        <div class="container">
            <div class="card">
                <div class="card-body p-md-5">
                    <div class="row justify-content-center">
                        <div class="col-xl-6 col-md-10">
                            <div class="text-center d-flex flex-column align-items-center gap-3">
                                <img width="46" src="{{ theme_asset('assets/img/icons/check.png') }}" class="dark-support" alt="">
                                <h3 class="text-capitalize">
                                    @if(isset($isNewCustomerInSession) && $isNewCustomerInSession)
                                        {{ translate('Order_Placed_&_Account_Created_Successfully') }}!
                                    @else
                                        {{ translate('Order_Placed_Successfully') }}!
                                    @endif
                                </h3>
                                <p class="text-muted">{{ translate('thank_you_for_your_order') }}! {{ translate('your_order_has_been_processed') }}.</p>
                                @if(isset($order_ids) && count($order_ids) > 0)
                                <p class="text-muted">
                                    {{ translate('order_id') }}: <span class="fw-bold text-primary">{{ implode(', ', $order_ids) }}</span>
                                </p>
                                @endif
                                <p class="text-muted">{{ translate('check_your_email_to_get_the_order_id_and_details') }}.</p>
                                <div class="d-flex flex-wrap justify-content-center gap-3">
                                    <a href="{{route('home')}}" class="btn btn-outline-primary bg-primary-light border-transparent text-capitalize">{{ translate('continue_shopping') }}</a>
                                    <a href="{{ route('track-order.index') }}" class="btn btn-primary text-capitalize">{{ translate('track_order') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@if(!empty($ga4TransactionId) && count($ga4PurchaseItems) > 0)
    @php
        $ga4PurchasePayload = [
            'transaction_id' => $ga4TransactionId,
            'currency' => getCurrencyCode(),
            'value' => (float)$ga4PurchaseValue,
            'items' => $ga4PurchaseItems,
        ];
    @endphp
    <span id="ga4-purchase-payload" class="d-none" data-payload='@json($ga4PurchasePayload)'></span>
    @push('script')
        <script>
            "use strict";
            (function () {
                if (typeof window.pushDataLayerEvent !== "function") {
                    return;
                }
                const storageKey = "ga4_purchase_{{ $ga4TransactionId }}";
                if (sessionStorage.getItem(storageKey)) {
                    return;
                }

                const payloadNode = document.getElementById("ga4-purchase-payload");
                const purchasePayload = payloadNode?.dataset?.payload ? JSON.parse(payloadNode.dataset.payload) : null;
                if (!purchasePayload) {
                    return;
                }
                window.pushDataLayerEvent("purchase", purchasePayload);
                sessionStorage.setItem(storageKey, "1");
            })();
        </script>
    @endpush
@endif
