@extends('frontend.layout')
@section('pageHeading')
  @if (!empty($pageHeading))
    {{ $pageHeading }}
  @endif
@endsection

@section('content')

<div class="container shop-single-area pt-100 pb-60">
        <div class="row" id="invoice">
            <!-- النموذج الخاص بانه -->
            <div class="col-lg-8 col-md-8">
            <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('Order Details') }}</h5>
                        <p class="card-text">
                            <strong>{{ __(' order number:') }}</strong> {{ $order->order_number }}
                        </p>
                        <p class="card-text">
                            <strong>{{ __('payment method:') }}</strong> {{ __($order->payment_method) }} 
                        </p>
                        <p class="card-text">
                            <strong>{{ __('customer name:') }}</strong> {{ __($order->customer_name) }} 
                        </p>
                        <p class="card-text">
                            <strong>{{ __('order status:') }}</strong> {{ __($order->order_status) }} 
                        </p>
                        <p class="card-text">
                            <strong>{{ __('amount:') }}</strong> {{ __($order->customer_paid??0) }} 
                        </p>
                    </div>
                </div>
            </div>

            <!-- عرض تفاصيل المنتج داخل Card -->
            <div class="col-lg-4 col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('System Details') }}</h5>
                        @if(!empty($system))
                        <p class="card-text">
                            <strong>{{ __(' System Name:') }}</strong> {{ $system }}
                        </p>
                        @endif

                        @if(!empty($package))
                            <p class="card-text">
                                <strong>{{ __(' Package:') }}</strong> {{ $package }}
                            </p>
                        @endif
                        
                    </div>
                </div>
            </div>

        </div>

        <button id="printBtn" class="btn btn-md btn-primary btn-gradient no-animation">{{__('print')}}</button>
</div>

@endsection

@section('script')
<script>
    $(document).ready(function() {
  $('#printBtn').on('click', function() {
    var printContent = $('#invoice').html(); // تحديد الجزء الذي سيتم طباعته
    var originalContent = $('body').html(); // حفظ المحتوى الأصلي للصفحة

    $('body').html(printContent); // استبدال محتوى الصفحة بالمحتوى المحدد
    window.print(); // أمر الطباعة
    $('body').html(originalContent); // إعادة المحتوى الأصلي
  });
});
</script>
<script>
  'use strict';
  let cartEmptyTxt = "{{ __('Cart is Empty') . '!' }}";
</script>
<script src="{{ asset('assets/frontend/js/shop.js') }}"></script>
@endsection
