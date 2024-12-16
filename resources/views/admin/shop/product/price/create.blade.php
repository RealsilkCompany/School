@extends('admin.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Add Product') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('admin.dashboard') }}">
          <i class="flaticon-home"></i>
        </a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">{{ __('Shop Management') }}</a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">{{ __('Manage Products') }}</a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="{{route('admin.shop_management.systems',['language' => $defaultLang->code])}}">{{ __('system') }}</a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="{{route('admin.shop_management.systems.price', ['id' => $id, 'language' => $defaultLang->code])}}">{{ __('pricing') }}</a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">{{ __('Add Price') }}</a>
      </li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <div class="card-title d-inline-block">
            {{ __('Add Price') . ' (' . __('Type') . ' - ' . ucfirst($productType) . ')' }}
          </div>
          <a class="btn btn-info btn-sm float-right d-inline-block"
            href="{{ route('admin.shop_management.select_product_type') }}">
            <span class="btn-label">
              <i class="fas fa-backward"></i>
            </span>
            {{ __('Back') }}
          </a>
        </div>

        <div class="card-body">
          <div class="row">
            <div class="col-lg-8 offset-lg-2">
              <div class="alert alert-danger pb-1 dis-none" id="productErrors">
                <button type="button" class="close" data-dismiss="alert">×</button>
                <ul></ul>
              </div>

              <div class="ml-2">
                <label for=""><strong>{{ __('Slider Images') }}{{$productType!="system"?'*':''}}</strong></label>
                <form id="slider-dropzone" enctype="multipart/form-data" class="dropzone mt-2 mb-0">
                  @csrf
                  <div class="fallback"></div>
                </form>
                <p class="em text-danger mt-3 mb-0" id="err_slider_image"></p>
              </div>

              <form id="productForm" action="{{ route('admin.shop_management.store_pricing') }}"
                enctype="multipart/form-data" method="POST">
                @csrf
                <input type="hidden" name="product_type" value="{{ $productType }}">
                <input type="hidden" name="system_id" value="{{ $id }}">
                <input type="hidden" name="is_system" value="{{ $productType=='system'?true:false }}">

                <div id="slider-image-id"></div>

                <div class="form-group">
                  <label for="">{{ __('Featured Image').'*' }}  </label>
                  <br>
                  <div class="thumb-preview">
                    <img src="{{ asset('assets/img/noimage.jpg') }}" alt="..." class="uploaded-img">
                  </div>

                  <div class="mt-3">
                    <div role="button" class="btn btn-primary btn-sm upload-btn">
                      {{ __('Choose Image') }}
                      <input type="file" class="img-input" name="featured_image">
                    </div>
                  </div>
                </div>

                <div class="row">



                  @if ($productType == 'system')
                    <div class="col-lg-12">
                      <div class="col-12">
                        <div class="form-group">
                          <label>{{ __('buy_active') }}</label>
                          <div class="selectgroup w-100">
                            
                            <label class="selectgroup-item">
                              <input type="radio" name="buy_active" value="1" checked class="selectgroup-input"
                                >
                              <span class="selectgroup-button">{{ __('Enable') }}</span>
                            </label>
  
                            <label class="selectgroup-item">
                              <input type="radio" name="buy_active" value="0" class="selectgroup-input"
                                >
                              <span class="selectgroup-button">{{ __('Disable') }}</span>
                            </label>
                          </div>
                        
                        </div>

                      </div>
                    
                      <div class="col-lg-12" id="url_buy" style="display: none;">
                          <div class="form-group">
                            <label>{{ __('Previous Url Buy')  }}</label>
                            <input type="text"  class="form-control"   name="url_buy"
                              placeholder="{{ __('Enter Url Buy') }}">
                          </div>
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="col-12">
                        <div class="form-group">
                          <label>{{ __('demo_active') }}</label>
                          <div class="selectgroup w-100">
                            
                            <label class="selectgroup-item">
                              <input type="radio" name="demo_active" value="1"  class="selectgroup-input"
                                >
                              <span class="selectgroup-button">{{ __('Enable') }}</span>
                            </label>
    
                            <label class="selectgroup-item">
                              <input type="radio" name="demo_active" value="0" checked class="selectgroup-input"
                                >
                              <span class="selectgroup-button">{{ __('Disable') }}</span>
                            </label>
                          </div>
                        </div>
                      </div>
  
                      <div class="col-lg-12" id="demo_url" style="display: none;">
                        <div class="form-group">
                          <label>{{ __('Previous Url Demo')  }}</label>
                          <input type="text"  class="form-control"   name="demo_url"
                            placeholder="{{ __('Enter Url demo') }}">
                        </div>
                      </div>

                    </div>
                  @endif

                  @php $currencyText = $currencyInfo->base_currency_text; @endphp

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('Year Price')  }}{{$productType!="system"?'*':''}}{{' (' . $currencyText . ')' }}</label>
                      <input type="number" step="0.01" class="form-control" name="price_year"
                        placeholder="{{ __('Enter Product Current Price') }}">
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('Month Price') . ' (' . $currencyText . ')' }}{{$productType!="system"?'*':''}}</label>
                      <input type="number" step="0.01" class="form-control" name="price_month"
                        placeholder="{{ __('Enter Product Previous Price') }}">
                    </div>
                  </div>
                </div>

                <div id="accordion" class="mt-5">
                  @foreach ($languages as $language)
                    <div class="version">
                      <div class="version-header" id="heading{{ $language->id }}">
                        <h5 class="mb-0">
                          <button type="button"
                            class="btn btn-link {{ $language->direction == 1 ? 'rtl text-right' : '' }}"
                            data-toggle="collapse" data-target="#collapse{{ $language->id }}"
                            aria-expanded="{{ $language->is_default == 1 ? 'true' : 'false' }}"
                            aria-controls="collapse{{ $language->id }}">
                            {{ $language->name . __(' Language') }} {{ $language->is_default == 1 ? '(Default)' : '' }}
                          </button>
                        </h5>
                      </div>

                      <div id="collapse{{ $language->id }}"
                        class="collapse {{ $language->is_default == 1 ? 'show' : '' }}"
                        aria-labelledby="heading{{ $language->id }}" data-parent="#accordion">
                        <div class="version-body {{ $language->direction == 1 ? 'rtl text-right' : '' }}">
                          <div class="row">
                            <div class="col-lg-6">
                              <div class="form-group">
                                <label>{{ __('Title') . '*' }}</label>
                                <input type="text" class="form-control" name="{{ $language->code }}_title"
                                  placeholder="{{ __('Enter Title') }}">
                              </div>
                            </div>

                          </div>

                          <div class="row">
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label>{{ __('Summary') }}{{$productType!="system"?'*':''}}</label>
                                <textarea class="form-control" name="{{ $language->code }}_summary" placeholder="{{ __('Enter Summary') }}" rows="4"></textarea>
                              </div>
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label>{{ __('Content') }}{{$productType!="system"?'*':''}}</label>
                                <textarea class="form-control summernote" name="{{ $language->code }}_content" data-height="300"></textarea>
                              </div>
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label>{{ __('Meta Keywords') }}</label>
                                <input class="form-control" name="{{ $language->code }}_meta_keywords"
                                  placeholder="{{ __('Enter Meta Keywords') }}" data-role="tagsinput">
                              </div>
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label>{{ __('Meta Description') }}</label>
                                <textarea class="form-control" name="{{ $language->code }}_meta_description" rows="5"
                                  placeholder="{{ __('Enter Meta Description') }}"></textarea>
                              </div>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label>{{ __('Featured') }}</label>
                                <button onclick="add_featured('{{ $language->code }}');" class="btn btn-primary" type="button">+</button>
                                <div class="featured_{{ $language->code }}">
                                  
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-lg-12">
                              @php $currLang = $language; @endphp
                              @foreach ($languages as $language)
                                @continue($language->id == $currLang->id)
                                <div class="form-check py-0">
                                  <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox"
                                      onchange="cloneInput('collapse{{ $currLang->id }}', 'collapse{{ $language->id }}', event)">
                                    <span class="form-check-sign">{{ __('Clone for') }} <strong
                                        class="text-capitalize text-secondary">{{ $language->name }}</strong>
                                      {{ __('language') }}</span>
                                  </label>
                                </div>
                              @endforeach
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="card-footer">
          <div class="row">
            <div class="col-12 text-center">
              <button type="submit" form="productForm" class="btn btn-success">
                {{ __('Save') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('script')
  <script>
    'use strict';
    const imgUpUrl = "{{ route('admin.shop_management.upload_slider_image') }}";
    const imgRmvUrl = "{{ route('admin.shop_management.remove_slider_image') }}";
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // حدد جميع الخيارات
      const buyActiveRadios = document.querySelectorAll('input[name="buy_active"]');
      const reasonFieldContainer = document.getElementById('url_buy');

      // إضافة مستمع للأحداث على الخيارات
      buyActiveRadios.forEach(radio => {
          radio.addEventListener('change', function () {
              if (this.value === '0') {
                  reasonFieldContainer.style.display = 'block'; // إظهار الحقل النصي
              } else {
                  reasonFieldContainer.style.display = 'none'; // إخفاء الحقل النصي
              }
          });
      });
      
      // حدد جميع الخيارات
      const demoActiveRadios = document.querySelectorAll('input[name="demo_active"]');
      const demoFieldContainer = document.getElementById('demo_url');

      // إضافة مستمع للأحداث على الخيارات
      demoActiveRadios.forEach(radio => {
          radio.addEventListener('change', function () {
              if (this.value === '0') {
                demoFieldContainer.style.display = 'none'; // إخفاء الحقل النصي
              } else {
                demoFieldContainer.style.display = 'block'; // إظهار الحقل النصي
              }
          });
      });
  });


  function add_featured($lang){
    $var=`
    <div class="row">
      <div class="col-6">
      <label>{{ __('Name Featured') }}</label>
      </div>
      <div class="col-6">
      

        <input class="form-control" name="`+$lang+`_name_featured[]"
        placeholder="{{ __('Enter Featured') }}" data-role="tagsinput">
      </div>
    </div>
    `;
    $(".featured_"+$lang).append($var);
  }
  </script>

  <script type="text/javascript" src="{{ asset('assets/js/slider-image.js') }}"></script>
  <script type="text/javascript" src="{{ asset('assets/js/admin-partial.js') }}"></script>
@endsection
