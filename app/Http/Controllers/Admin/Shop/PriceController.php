<?php

namespace App\Http\Controllers\Admin\Shop;

use App\Http\Controllers\Controller;
use App\Http\Helpers\UploadFile;
use App\Http\Requests\Shop\PriceStoreRequest;
use App\Http\Requests\Shop\PriceUpdateRequest;
use App\Models\Language;
use App\Models\PriceSystem;
use App\Models\PricingContent;
use App\Models\FuturePricing;
use App\Models\Shop\Product;
use App\Models\Shop\ProductContent;
use App\Models\Shop\ProductOrder;
use App\Models\Shop\ProductPurchaseItem;
use App\Rules\ImageMimeTypeRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use Mews\Purifier\Facades\Purifier;

class PriceController extends Controller
{
  public function pricing(Request $request,$id){
    
    $language = Language::where('code', $request->language)->firstOrFail();

    $information['langs'] = Language::all();

    $information['products'] = PriceSystem::query()
      ->join('pricing_contents', 'price_systems.id', '=', 'pricing_contents.price_system_id')
      ->where('pricing_contents.language_id', '=', $language->id)
      ->where('price_systems.system_id', '=', $id)
      ->select('price_systems.id',  'price_systems.featured_image', 'price_systems.price','price_systems.price_month','price_systems.price_year', 'pricing_contents.title', 'pricing_contents.slug',  'price_systems.is_featured')
      ->orderByDesc('price_systems.id')
      ->get();

    $information['currencyInfo'] = $this->getCurrencyInfo();
    $information['system'] = Product::findOrFail($id)->content()->where("language_id",$language->id)->first()?->title;
    $information['id'] = $id;
    // dump($information);
    // return null;
    $information['themeInfo'] = DB::table('basic_settings')->select('theme_version')->first();
    return view('admin.shop.product.price.index', $information);
  }

  public function system(Request $request)
  {
    
    $language = Language::where('code', $request->language)->firstOrFail();

    $information['langs'] = Language::all();

    $information['products'] = Product::query()
      ->join('product_contents', 'products.id', '=', 'product_contents.product_id')
      ->leftJoin('product_categories', 'product_categories.id', '=', 'product_contents.product_category_id')
      ->where('product_contents.language_id', '=', $language->id)->where('products.product_type', '=', "system")
      ->select('products.id', 'products.product_type', 'products.featured_image', 'products.current_price', 'product_contents.title', 'product_contents.slug', 'product_categories.name as categoryName', 'products.is_featured')
      ->orderByDesc('products.id')
      ->get();

    $information['currencyInfo'] = $this->getCurrencyInfo();

    $information['themeInfo'] = DB::table('basic_settings')->select('theme_version')->first();
    return view('admin.shop.product.system', $information);
  }

  public function index(Request $request)
  {
    $language = Language::where('code', $request->language)->firstOrFail();

    $information['langs'] = Language::all();

    $information['products'] = Product::query()
      ->join('product_contents', 'products.id', '=', 'product_contents.product_id')
      ->join('product_categories', 'product_categories.id', '=', 'product_contents.product_category_id')
      ->where('product_contents.language_id', '=', $language->id)->where('products.product_type', '!=', "system")
      ->select('products.id', 'products.product_type', 'products.featured_image', 'products.current_price', 'product_contents.title', 'product_contents.slug', 'product_categories.name as categoryName', 'products.is_featured')
      ->orderByDesc('products.id')
      ->get();

    $information['currencyInfo'] = $this->getCurrencyInfo();
    
    $information['themeInfo'] = DB::table('basic_settings')->select('theme_version')->first();
    return view('admin.shop.product.index', $information);
  }

  public function productType()
  {
    $information['digitalProductCount'] = Product::where('product_type', 'digital')->count();
    $information['physicalProductCount'] = Product::where('product_type', 'physical')->count();
    $information['systemProductCount'] = Product::where('product_type', 'system')->count();


    return view('admin.shop.product.product-type', $information);
  }

  public function create($id,$type)
  {
    $information['productType'] = $type;
    $information['id'] = $id;
    $information['currencyInfo'] = $this->getCurrencyInfo();
    $languages = Language::all();
    $languages->map(function ($language) {
      $language['categories'] = $language->productCategory()->where('status', 1)
        ->orderByDesc('id')->get();

      return $language;
    });
    $information['languages'] = $languages;
    return view(
      'admin.shop.product.price.create',
      $information
    );
  }
  
  public function uploadImage(Request $request)
  {
    $rules = [
      'slider_image' => new ImageMimeTypeRule()
    ];

    $validator = Validator::make($request->all(), $rules);
    if ($validator->fails()) {
      return Response::json([
        'error' => $validator->getMessageBag()->toArray()
      ], 400);
    }

    $imageName = UploadFile::store(public_path('assets/img/products/slider-images/'), $request->file('slider_image'));

    return Response::json(['uniqueName' => $imageName], 200);
  }

  public function removeImage(Request $request)
  {
    if (empty($request['imageName'])) {
      return Response::json(['error' => 'The request has no file name.'], 400);
    } else {
      @unlink(public_path('assets/img/products/slider-images/') . $request['imageName']);

      return Response::json(['success' => 'The file has been deleted.'], 200);
    }
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(PriceStoreRequest $request)
  {
    // MyCode 
    if($request->demo_active==true && empty($request->demo_url))
    {
      $request->session()->flash('message', 'Error The Url Demo Is required!');
      return Response::json(['message' => 'Error The Url Demo Is required.'], 400);
    }
    // store featured image in storage
    $featuredImgName =null;
    if($request->hasFile('featured_image'))
      $featuredImgName = UploadFile::store(public_path('assets/img/products/featured-images/'), $request->file('featured_image'));

    // store product zip file in storage
    if ($request->hasFile('file')) {
      $fileName = UploadFile::store(public_path('assets/file/products/'), $request->file('file'));
    }

    // store data in db
    $system = PriceSystem::create($request->except('featured_image', 'slider_images') + [
      'featured_image' => $featuredImgName,
      'slider_images' => json_encode($request['slider_images']),
    ]);
    // return $system->id;
    $languages = Language::all();


    foreach ($languages as $language) {
      $ch=$request->filled($language->code . '_summary') ||
      $request->filled($language->code . '_content') ||
      $request->filled($language->code . '_category_id')&&$request->productType != 'system';
      if (
        $request->filled($language->code . '_title') ||
        $ch
      ) {
        $productContent = new PricingContent();
        $productContent->language_id = $language->id;
        $productContent->price_system_id  = $system->id;
        $productContent->title = $request[$language->code . '_title'];
        $productContent->slug = $request[$language->code . '_title'];
        $productContent->summary = $request[$language->code . '_summary'];
        $productContent->content = Purifier::clean($request[$language->code . '_content'], 'youtube');
        $productContent->meta_keywords = $request[$language->code . '_meta_keywords'];
        $productContent->meta_description = $request[$language->code . '_meta_description'];
        $productContent->save();
        
        $featuredNames = $request->input($language->code ."_name_featured");

        // قم بحفظ كل عنصر في قاعدة البيانات
        if(isset($featuredNames)){
          foreach ($featuredNames as $name) {
            if (!empty($name)) {
              $futurePricing = new FuturePricing();
              $futurePricing->name=$name;
              $futurePricing->price_system_id=$system->id;
              $futurePricing->language_id=$language->id;
              $futurePricing->save();
            }
          }
        }
      }
    }

    $request->session()->flash('success', 'New product added successfully!');

    return Response::json(['status' => 'success'], 200);
  }

  /**
   * Update the 'featured' status of a specified resource.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function updateFeaturedStatus(Request $request, $id)
  {
    $product = Product::find($id);

    if ($request['is_featured'] == 'yes') {
      $product->update([
        'is_featured' => 'yes'
      ]);

      $request->session()->flash('success', 'Product featured successfully!');
    } else {
      $product->update([
        'is_featured' => 'no'
      ]);

      $request->session()->flash('success', 'Product unfeatured successfully!');
    }

    return redirect()->back();
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id, $type)
  {
    
    $information['priceType'] = $type;

    $price = PriceSystem::findOrFail($id);
    $information['price'] = $price;

    // get the currency information from db
    $information['currencyInfo'] = $this->getCurrencyInfo();

    // get all the languages from db
    $languages = Language::all();

    $languages->map(function ($language) use ($price) {
      // get price information of each language from db
      $language['priceData'] = $language->PriceContent()->where('price_system_id', $price->id)->first();


    });

    $information['languages'] = $languages;

    return view('admin.shop.product.price.edit', $information);
  }

  /**
   * Remove 'stored' slider image form storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function detachImage(Request $request)
  {
    $id = $request['id'];
    $key = $request['key'];

    $product = Product::find($id);

    if (empty($product)) {
      return Response::json(['message' => 'Product not found!'], 400);
    } else {
      $sliderImages = json_decode($product->slider_images);

      if (count($sliderImages) == 1) {
        return Response::json(['message' => 'Sorry, the last image cannot be delete.'], 400);
      } else {
        $image = $sliderImages[$key];

        @unlink(public_path('assets/img/products/slider-images/') . $image);

        array_splice($sliderImages, $key, 1);

        $product->update([
          'slider_images' => json_encode($sliderImages)
        ]);

        return Response::json(['message' => 'Slider image removed successfully!'], 200);
      }
    }
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(PriceUpdateRequest $request, $id)
  {
    // return null;
    $product = PriceSystem::find($id);
    // store featured image in storage
    if ($request->hasFile('featured_image')) {
      $newImage = $request->file('featured_image');
      $oldImage = $product->featured_image??'';
      $featuredImgName = UploadFile::update(public_path('assets/img/products/featured-images/'), $newImage, $oldImage);
    }

    // merge slider images with existing images if request has new slider image
    if ($request->filled('slider_images')) {
      $prevImages = json_decode($product->slider_images) ?? [];
      $newImages = $request['slider_images'];
      $imgArr = array_merge($prevImages, $newImages);
    }

    // store product zip file in storage
    if ($request->hasFile('file')) {
      $newFile = $request->file('file');
      $oldFile = $product->file??'';
      $fileName = UploadFile::update(public_path('assets/file/products/'), $newFile, $oldFile);
    }

    // if input type change from zip file to downloadable link, then delete the existing zip file from local storage.
    $productType = $request->product_type;

    if ($productType == 'digital' && $request->input_type == 'link' && !empty($product->file)) {
      @unlink(public_path('assets/file/products/') . $product->file);
    }

    // store data in db
    $product->update($request->except('featured_image', 'slider_images', 'file') + [
      'featured_image' => $request->hasFile('featured_image') ? $featuredImgName : $product->featured_image,
      'slider_images' => isset($imgArr) ? json_encode($imgArr) : $product->slider_images,
      'file' => $request->hasFile('file') ? $fileName : $product->file,
      ''
    ]);

    $languages = Language::all();

    foreach ($languages as $language) {
      $productContent = PricingContent::where('price_system_id', $product->id)->where('language_id', $language->id)->first();
      if (empty($productContent)) {
        $productContent = new PricingContent();
      }

      if (
        $language->is_default == 1 ||
        $request->filled($language->code . '_title') ||
        $request->filled($language->code . '_summary') ||
        $request->filled($language->code . '_content') 
      ) {
        $productContent->language_id = $language->id;
        $productContent->price_system_id  = $product->id;
        $productContent->title = $request[$language->code . '_title'];
        $productContent->slug = $request[$language->code . '_title'];
        $productContent->summary = $request[$language->code . '_summary'];
        $productContent->content = Purifier::clean($request[$language->code . '_content'], 'youtube');
        $productContent->meta_keywords = $request[$language->code . '_meta_keywords'];
        $productContent->meta_description = $request[$language->code . '_meta_description'];
        $productContent->save();
        
        $featuredNames = $request->input($language->code ."_name_featured");

        // قم بحفظ كل عنصر في قاعدة البيانات
        if(isset($featuredNames)){
          $i=0;
          $futuresPricing = FuturePricing::where('price_system_id', $product->id)->where('language_id', $language->id)->get();
          foreach ($featuredNames as $name) {

            if($futuresPricing->count()>$i){
                
              $futurePricing = $futuresPricing[$i];
              $futurePricing->name=$name;
              $futurePricing->price_system_id=$product->id;
              $futurePricing->language_id=$language->id;
              $futurePricing->save();

            }else{
              if (!empty($name)) {
                $futurePricing = new FuturePricing();
                $futurePricing->name=$name;
                $futurePricing->price_system_id=$product->id;
                $futurePricing->language_id=$language->id;
                $futurePricing->save();
              }
            }
            $i++;
          }
          for ($z=$i; $z < $futuresPricing->count(); $z++) { 
            $futurePricing = $futuresPricing[$z];
            $futurePricing->delete();
          }
        }
        // $productContent->language_id = $language->id;
        // $productContent->product_id = $product->id;
        // $productContent->title = $request[$language->code . '_title'];
        // $productContent->slug = createSlug($request[$language->code . '_title']);
        // $productContent->summary = $request[$language->code . '_summary'];
        // $productContent->content = Purifier::clean($request[$language->code . '_content'], 'youtube');
        // $productContent->meta_keywords = $request[$language->code . '_meta_keywords'];
        // $productContent->meta_description = $request[$language->code . '_meta_description'];
        // $productContent->save();
      }
    }

    $request->session()->flash('success', 'Product updated successfully!');

    return Response::json(['status' => 'success'], 200);
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  private function del($id){
    $product = PriceSystem::find($id);

    // delete the featured image
    @unlink(public_path('assets/img/products/featured-images/') . $product->featured_image);

    // delete the slider images
    $sliderImages = json_decode($product->slider_images);

    if($sliderImages && count($sliderImages)>0)
      foreach ($sliderImages as $sliderImage) {
        @unlink(public_path('assets/img/products/slider-images/') . $sliderImage);
      }

    // delete the product zip file
    @unlink(public_path('assets/file/products/') . $product->file);

    // delete contents of this product
    $productContents = $product->content()->get();

    foreach ($productContents as $productContent) {
      $productContent->delete();
    }
    $product->delete();
  }

  public function destroy($id)
  {
    $this->del($id);

    // // delete purchase item records of this product
    // $purchaseInfos = $product->purchase()->get();

    // if (count($purchaseInfos) > 0) {
    //   foreach ($purchaseInfos as $purchaseData) {
    //     $purchaseInfo = $purchaseData;
    //     $purchaseData->delete();

    //     // delete the order if, this order does not contain any other items
    //     $otherPurchaseItems = ProductPurchaseItem::query()->where('product_id', '<>', $product->id)
    //       ->where('product_order_id', '=', $purchaseInfo->product_order_id)
    //       ->get();

    //     if (count($otherPurchaseItems) == 0) {
    //       $order = ProductOrder::query()->find($purchaseInfo->product_order_id);

    //       // delete order receipt
    //       @unlink(public_path('assets/file/attachments/product/') . $order->receipt);

    //       // delete order invoice
    //       @unlink(public_path('assets/file/invoices/product/') . $order->invoice);

    //       $order->delete();
    //     }
    //   }
    // }

    // // delete all the reviews of this product
    // $reviews = $product->review()->get();

    // if (count($reviews) > 0) {
    //   foreach ($reviews as $review) {
    //     $review->delete();
    //   }
    // }


    return redirect()->back()->with('success', 'Product deleted successfully!');
  }

  /**
   * Remove the selected or all resources from storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function bulkDestroy(Request $request)
  {
    $ids = $request->ids;
    // return $ids;
    foreach ($ids as $id) {
      $this->del($id);
      // $product = PriceSystem::find($id);

      // delete the featured image
      // @unlink(public_path('assets/img/products/featured-images/') . $product->featured_image);

      // // delete the slider images
      // $sliderImages = json_decode($product->slider_images);

      // foreach ($sliderImages as $sliderImage) {
      //   @unlink(public_path('assets/img/products/slider-images/') . $sliderImage);
      // }

      // // delete the product zip file
      // @unlink(public_path('assets/file/products/') . $product->file);

      // // delete contents of this product
      // $productContents = $product->content()->get();

      // foreach ($productContents as $productContent) {
      //   $productContent->delete();
      // }

      // delete purchase item records of this product
      // $purchaseInfos = $product->purchase()->get();

      // if (count($purchaseInfos) > 0) {
      //   foreach ($purchaseInfos as $purchaseData) {
      //     $purchaseInfo = $purchaseData;
      //     $purchaseData->delete();

      //     // delete the order if, this order does not contain any other items
      //     $otherPurchaseItems = ProductPurchaseItem::query()->where('product_id', '<>', $product->id)
      //       ->where('product_order_id', '=', $purchaseInfo->product_order_id)
      //       ->get();

      //     if (count($otherPurchaseItems) == 0) {
      //       $order = ProductOrder::query()->find($purchaseInfo->product_order_id);

      //       // delete order receipt
      //       @unlink(public_path('assets/file/attachments/product/') . $order->receipt);

      //       // delete order invoice
      //       @unlink(public_path('assets/file/invoices/product/') . $order->invoice);

      //       $order->delete();
      //     }
      //   }
      // }

      // // delete all the reviews of this product
      // $reviews = $product->review()->get();

      // if (count($reviews) > 0) {
      //   foreach ($reviews as $review) {
      //     $review->delete();
      //   }
      // }

      // $product->delete();
    }

    $request->session()->flash('success', 'Products deleted successfully!');

    return Response::json(['status' => 'success'], 200);
  }
}
