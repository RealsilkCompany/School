@extends('frontend.layout')
@section('pageHeading')
  @if (!empty($pageHeading))
    {{ $pageHeading }}
  @endif
@endsection

@section('content')

<div class="container shop-single-area pt-100 pb-60">
    <form id="billing-form" class="{{ !Auth::guard('web')->user() ? 'd-none' : 'd-block' }}"
    action="{{ route('frontend.system.payment') }}" method="post">
    @csrf
        <div class="row">
            <!-- النموذج الخاص بالفوترة -->
            <div class="col-lg-8">

                    <div class="section-title title-center mb-30 mt-4">
                        <h3 class="title col-lg-8">{{ __('Billing Details') }}</h3>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group mb-30">
                                <label for="name">{{ __('Name') . '*' }}</label>
                                <input id="name" type="text" class="form-control" name="name"
                                    placeholder="{{ __('Enter Full Name') }}" value="{{ $authUser ? $authUser->name : '' }}">
                                <span id="err_name" class="mt-2 mb-0 text-danger em"></span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-30">
                                <label for="phone">{{ __('Phone Number') . '*' }}</label>
                                <input id="phone" type="text" class="form-control" name="phone"
                                    placeholder="{{ __('Phone Number') }}" value="{{ $authUser ? $authUser->phone : '' }}">
                                <span id="err_phone" class="mt-2 mb-0 text-danger em"></span>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group mb-30">
                                <label for="email">{{ __('Email Address') }}*</label>
                                <input id="email" type="email" class="form-control" name="email"
                                    placeholder="{{ __('Email Address') }}" value="{{ $authUser ? $authUser->email : '' }}">
                                <span id="err_email" class="mt-2 mb-0 text-danger em"></span>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group mb-30">
                                <label for="address">{{ __('Address') }}*</label>
                                <input id="address" type="text" name="address" class="form-control"
                                    placeholder="{{ __('Address') }}" value="{{ $authUser ? $authUser->address : '' }}">
                                <span id="err_address" class="mt-2 mb-0 text-danger em"></span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-30">
                                <label for="address">{{ __('Postcode/Zip') }}</label>
                                <input id="zip_code" type="text" name="zip_code" class="form-control"
                                    placeholder="{{ __('Postcode/Zip') }}" value="{{ $authUser ? $authUser->zip_code : '' }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-30">
                                <label for="">{{ __('Country') }}</label>
                                <input id="country" type="text" class="form-control" name="country"
                                    placeholder="{{ __('Country') }}" value="{{ $authUser ? $authUser->country : '' }}">
                            </div>
                        </div>
                    </div>
                    <input hidden name="price" value="{{ $price }}" id="price">
                    <input hidden name="price_type" value="{{ $sel??'' }}" id="price">
                    <input hidden name="system_id" value="{{ $id }}">
                    <input hidden name="price_system" value="{{ $type }}">

            </div>

            <!-- عرض تفاصيل المنتج داخل Card -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('System Details') }}</h5>
                        <p class="card-text">
                            <strong>{{ __(' Name:') }}</strong> {{ $content->title }}
                        </p>
                        <p class="card-text">
                            <strong>{{ __('Price:') }}</strong> {{ $price }} 
                        </p>
                        <!-- Select لخيارات إضافية مثل اللون أو الحجم -->
                        <div class="form-group">
                            <label for="product-options">{{ __('Select Payment Method') }}</label>
                            <select class="form-control" id="product-options" name="gateway">
                                    <option selected disabled>{{ __('Choose a Payment Method') }}*</option>
                                @foreach ($online_gateways as $getway)
                                    <option @selected(old('gateway') == $getway->keyword) value="{{ $getway->keyword }}">
                                    {{ __($getway->name) }}
                                    </option>
                                @endforeach
                                @if (count($offline_gateways) > 0)
                                    @foreach ($offline_gateways as $offlineGateway)
                                    <option @selected(old('gateway') == $offlineGateway->id) value="{{ $offlineGateway->id }}">
                                        {{ __($offlineGateway->name) }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary">{{ __('buy') }}</button>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

@endsection

@section('script')
<script>
  'use strict';
  let cartEmptyTxt = "{{ __('Cart is Empty') . '!' }}";
</script>
<script src="{{ asset('assets/frontend/js/shop.js') }}"></script>
@endsection
