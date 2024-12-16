@extends('admin.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Edit Product') }}</h4>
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
        <a href="#">{{ __('Products') }}</a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">{{ __('Edit Product') }}</a>
      </li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <div class="card-title d-inline-block">
            {{ __('Edit Product') . ' (' . __('Type') . ' - ' . ucfirst($priceType) . ')' }}
          </div>
          <a class="btn btn-info btn-sm float-right d-inline-block"
            href="{{ route('admin.shop_management.products', ['language' => $defaultLang->code]) }}">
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
                <label for=""><strong>{{ __('Slider Images')  }}{{$priceType!="system"?'*':''}}</strong></label>

                @php $sliderImages = json_decode($price->slider_images); @endphp

                @if (isset($sliderImages)&&count($sliderImages) > 0)
                  <div id="reload-slider-div">
                    <div class="row mt-2">
                      <div class="col">
                        <table class="table" id="img-table">
                          @foreach ($sliderImages as $key => $sliderImage)
                            <tr class="table-row" id="{{ 'slider-image-' . $key }}">
                              <td>
                                <img class="thumb-preview wf-150"
                                  src="{{ asset('assets/img/products/slider-images/' . $sliderImage) }}"
                                  alt="slider image">
                              </td>
                              <td>
                                <i class="fa fa-times-circle"
                                  onclick="rmvStoredImg({{ $price->id }}, {{ $key }})"></i>
                              </td>
                            </tr>
                          @endforeach
                        </table>
                      </div>
                    </div>
                  </div>
                @endif

                <form id="slider-dropzone" enctype="multipart/form-data" class="dropzone mt-2 mb-0">
                  @csrf
                  <div class="fallback"></div>
                </form>
                <p class="em text-danger mt-3 mb-0" id="err_slider_image"></p>
              </div>

              <form id="productForm" action="{{ route('admin.shop_management.update_pricing', ['id' => $price->id]) }}"
                enctype="multipart/form-data" method="POST">
                @csrf
                <input type="hidden" name="product_type" value="{{ $priceType }}">
                <input type="hidden" name="system_id " value="{{ $price->system_id }}">

                <div id="slider-image-id"></div>

                <div class="form-group">
                  <label for="">{{ __('Featured Image') . '*' }}</label>
                  <br>
                  <div class="thumb-preview">
                    <img src="{{ asset('assets/img/products/featured-images/' . $price->featured_image) }}"
                      alt="image" class="uploaded-img">
                  </div>

                  <div class="mt-3">
                    <div role="button" class="btn btn-primary btn-sm upload-btn">
                      {{ __('Choose Image') }}
                      <input type="file" class="img-input" name="featured_image">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('Status') . '*' }}</label>
                      <select name="status" class="form-control">
                        <option disabled>{{ __('Select a Status') }}</option>
                        <option value="active" {{ $price->status == 'active' ? 'selected' : '' }}>
                          {{ __('active') }}
                        </option>
                        <option value="inactive" {{ $price->status == 'inactive' ? 'selected' : '' }}>
                          {{ __('inactive') }}
                        </option>
                      </select>
                    </div>
                  </div>

                  @if ($priceType == 'digital')
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label>{{ __('Input Type') . '*' }}</label>
                        <select name="input_type" class="form-control">
                          <option disabled>{{ __('Select a Type') }}</option>
                          <option value="upload" {{ $price->input_type == 'upload' ? 'selected' : '' }}>
                            {{ __('File Upload') }}
                          </option>
                          <option value="link" {{ $price->input_type == 'link' ? 'selected' : '' }}>
                            {{ __('File Download Link') }}
                          </option>
                        </select>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group {{ $price->input_type == 'upload' ? '' : 'd-none' }}" id="file-input">
                        <label>{{ __('File') }}</label>
                        <br>
                        <input type="file" name="file">
                        <p class="text-warning mt-2 mb-0">
                          <small>{{ __('Only .zip file is allowed.') }}</small>
                        </p>
                      </div>

                      <div class="form-group {{ $price->input_type == 'link' ? '' : 'd-none' }}" id="link-input">
                        <label>{{ __('Link') }}</label>
                        <input type="url" class="form-control" name="link"
                          placeholder="{{ __('Enter Download Link') }}" value="{{ $price->link }}">
                      </div>
                    </div>
                  @endif

                  @if ($priceType == 'physical')
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label>{{ __('Stock') . '*' }}</label>
                        <input type="number" class="form-control" name="stock"
                          placeholder="{{ __('Enter Product Stock') }}" value="{{ $price->stock }}">
                      </div>
                    </div>
                  @endif

                  @if ($priceType == 'system')
                    <div class="col-lg-12">
                      <div class="col-12">
                        <div class="form-group">
                          <label>{{ __('buy_active') }}</label>
                          <div class="selectgroup w-100">
                            <?php
                            $Enable;
                            $Disable;
                            $Enable_demo;$Disable_demo;
                            $txt="display: none;";

                            if ($price->buy_active == true || is_null($price->buy_active) || $price->buy_active === '') {
                              $Enable="checked";
                              $Disable="";
                            }else{
                              $txt="";
                              $Enable="";
                              $Disable="checked";
                            }
                            ?>
                            <label class="selectgroup-item">
                              <input type="radio" name="buy_active" value="1" {{$Enable}}  class="selectgroup-input"
                                >
                              <span class="selectgroup-button">{{ __('Enable') }}</span>
                            </label>
  
                            <label class="selectgroup-item">
                              <input type="radio" name="buy_active" value="0" {{$Disable}} class="selectgroup-input"
                                >
                              <span class="selectgroup-button">{{ __('Disable') }}</span>
                            </label>
                          </div>
                        
                        </div>

                      </div>
                    
                      <div class="col-lg-12" id="url_buy" style="{{$txt}}">
                          <div class="form-group">
                            <label>{{ __('Previous Url Buy')  }}</label>
                            <input type="text"  class="form-control" value="{{$price->url_buy??''}}"  name="url_buy"
                              placeholder="{{ __('Enter Url Buy') }}">
                          </div>
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="col-12">
                        <div class="form-group">
                          <label>{{ __('demo_active') }}</label>
                          <div class="selectgroup w-100">
                          <?php
                            $Enable;
                            $Disable;
                            $txt="display: none;";
                            
                            if ($price->demo_active == false || is_null($price->demo_active) || $price->demo_active === '') {
                              $Enable="";
                              $Disable="checked";
                            }else{
                              $txt="";
                              $Enable="checked";
                              $Disable="";
                            }
                            ?>
                            <label class="selectgroup-item">
                              <input type="radio" name="demo_active" {{$Enable}} value="1"  class="selectgroup-input"
                                >
                              <span class="selectgroup-button">{{ __('Enable') }}</span>
                            </label>
    
                            <label class="selectgroup-item">
                              <input type="radio" name="demo_active" {{$Disable}} value="0"  class="selectgroup-input"
                                >
                              <span class="selectgroup-button">{{ __('Disable') }}</span>
                            </label>
                          </div>
                        </div>
                      </div>
  
                      <div class="col-lg-12" id="demo_url" style="{{$txt}}">
                        <div class="form-group">
                          <label>{{ __('Previous Url Demo')  }}</label>
                          <input type="text"  class="form-control" value="{{$price->demo_url??''}}"  name="demo_url"
                            placeholder="{{ __('Enter Url demo') }}">
                        </div>
                      </div>

                    </div>
                  @endif

                  @php $currencyText = $currencyInfo->base_currency_text; @endphp

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('Year Price')  }}*{{' (' . $currencyText . ')' }}</label>
                      <input type="number" step="0.01" class="form-control" value="{{ $price->price_year }}" name="price_year"
                        placeholder="{{ __('Enter Product Current Price') }}">
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('Month Price') . ' (' . $currencyText . ')' }}*</label>
                      <input type="number" step="0.01" class="form-control"  value="{{ $price->price_month }}"name="price_month"
                        placeholder="{{ __('Enter Product Previous Price') }}">
                    </div>
                  </div>

                <div id="accordion" class="mt-5">
                  @foreach ($languages as $language)
                    @php $priceData = $language->priceData; @endphp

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
                                  placeholder="{{ __('Enter Title') }}"
                                  value="{{ is_null($priceData) ? '' : $priceData->title }}">
                              </div>
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label>{{ __('Summary')  }}{{$priceType!="system"?'*':''}}</label>
                                <textarea class="form-control" name="{{ $language->code }}_summary" placeholder="{{ __('Enter Summary') }}"
                                  rows="4">{{ is_null($priceData) ? '' : $priceData->summary }}</textarea>
                              </div>
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label>{{ __('Content')  }}{{$priceType!="system"?'*':''}}</label>
                                <textarea class="form-control summernote" name="{{ $language->code }}_content" data-height="300">{{ is_null($priceData) ? '' : replaceBaseUrl($priceData->content, 'summernote') }}</textarea>
                              </div>
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label>{{ __('Meta Keywords') }}</label>
                                <input class="form-control" name="{{ $language->code }}_meta_keywords"
                                  placeholder="{{ __('Enter Meta Keywords') }}" data-role="tagsinput"
                                  value="{{ is_null($priceData) ? '' : $priceData->meta_keywords }}">
                              </div>
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label>{{ __('Meta Description') }}</label>
                                <textarea class="form-control" name="{{ $language->code }}_meta_description" rows="5"
                                  placeholder="{{ __('Enter Meta Description') }}">{{ is_null($priceData) ? '' : $priceData->meta_description }}</textarea>
                              </div>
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
                {{ __('Update') }}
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
    const imgDetachUrl = "{{ route('admin.shop_management.detach_slider_image') }}";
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
  </script>
  <script type="text/javascript" src="{{ asset('assets/js/slider-image.js') }}"></script>
  <script type="text/javascript" src="{{ asset('assets/js/admin-partial.js') }}"></script>
@endsection
