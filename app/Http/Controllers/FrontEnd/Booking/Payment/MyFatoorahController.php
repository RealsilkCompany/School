<?php

namespace App\Http\Controllers\FrontEnd\Booking\Payment;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FrontEnd\Booking\ServicePaymentController;
use App\Http\Controllers\FrontEnd\Shop\SystemPaymentController;
use App\Http\Helpers\CheckLimitHelper;
use App\Models\PaymentGateway\OnlineGateway;
use App\Models\Services\ServiceBooking;
use App\Models\Staff\Staff;
use App\Models\Staff\StaffGlobalHour;
use App\Models\Staff\StaffServiceHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use PayPal\Api\Amount;
use PayPal\Api\Item;
use PayPal\Api\ItemList;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\PaymentExecution;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Rest\ApiContext;
use App\Http\Controllers\FrontEnd\Booking\Payment\MyFatoorah\API\Payment\MyFatoorahPayment;
use App\Http\Controllers\FrontEnd\Booking\Payment\MyFatoorah\API\Payment\MyFatoorahPaymentStatus;
use Illuminate\Support\Facades\Auth;
use App\Models\PriceSystem;
use App\Models\Shop\Product;

class MyFatoorahController extends Controller
{
  private $api_context;
  private array $config;

  public function __construct()
  {
    $data = OnlineGateway::whereKeyword('myfatoorah')->first();
    $myfatoorahData = json_decode($data->information, true);

    // return $myfatoorahData['sandbox_status'];
      $this->config = [
        'apiKey' => $myfatoorahData['api_key'],//$tapSettings["value"],
        'vcCode' => "SAU",
        'isTest' => $myfatoorahData['sandbox_status'] == 1?true:false,
    ];

    // $this->api_context->setConfig($myfatoorah_conf['settings']);
  }

  public function index(Request $request, $paymentFor)
  {

    $this->api_context = new MyFatoorahPayment($this->config);
    $currencyInfo = $this->getCurrencyInfo();

    
    // $this->api_context = new PaymentMyfatoorahApiV2($myfatoorahData['api_key'],"KWT",$myfatoorahData['sandbox_status'] == 1?true:false);
    if($paymentFor!="System booking"){

      if (Session::has('serviceData')) {
        $serviceData = Session::get('serviceData');
      } else {
        return redirect()->back()->with('error', 'Something went wrong');
      }

      $amount=$serviceData["service_ammount"];
      if($amount<=0){
        return redirect()->back()->with('error', 'You Can Not Amount Paid 0 or less ');
      }

      $staff = Staff::find($request['staffId']);

      if ($staff->is_day == 1) {
        $staffHour = StaffServiceHour::find($request['serviceHourId']);
      } else {
        $staffHour = StaffGlobalHour::find($request['serviceHourId']);
      }

        $arrData = array(
          'zoom_status' => $serviceData['zoom_status'],
          'calender_status' => $serviceData['calendar_status'],
          'customer_name' => $request['name'],
          'customer_phone' => $request['phone'],
          'customer_email' => $request['email'],
          'customer_address' => $request['address'],
          'customer_zip_code' => $request['zip_code'],
          'customer_country' => $request['country'],
          'start_date' => $staffHour->start_time,
          'end_date' => $staffHour->end_time,
          'booking_date' => $request['bookingDate'],
          'service_hour_id' => $request['serviceHourId'],
          'staff_id' => $request['staffId'],
          'max_person' => $request['max_person'],
          'service_id' => $serviceData['service_id'],
          'user_id' => $request['user_id'],
          'vendor_id' => $serviceData['vendor_id'],
          'customer_paid' => $amount,
          'currencyText' => $currencyInfo->base_currency_text,
          'currencyTextPosition' => $currencyInfo->base_currency_text_position,
          'currencySymbol' => $currencyInfo->base_currency_symbol,
          'currencySymbolPosition' => $currencyInfo->base_currency_symbol_position,
          'paymentMethod' => 'MyFatoorah',
          'gatewayType' => 'online',
          'paymentStatus' => 'completed',
          'orderStatus' => 'pending',
          'refund' => 'pending'
        );
    }else{
      
        
        $amount=0;
        if($request['price_system']!="system"){
          $system=PriceSystem::findOrFail($request['system_id']);
          if($request['price_type']=="month"){
            $amount=$system->price_month;
          }else{
            $amount=$system->price_year;
          }
        }
        else{
          $system=Product::findOrFail($request['system_id']);
          if($system->previous_price)
            $amount=$system->previous_price;
          else
            $amount=$system->current_price;
        }
        
        $arrData = array(
          'customer_name' => $request['name'],
          'customer_phone' => $request['phone'],
          'customer_email' => $request['email'],
          'customer_address' => $request['address'],
          'customer_zip_code' => $request['zip_code'],
          'customer_country' => $request['country'],
          'system_id' => $request['system_id'],
          'price_system' => $request['price_system'],
          'user_id' => Auth::guard('web')->user()->id,
          'customer_paid' => $amount,
          'currency_text' => $currencyInfo->base_currency_text,
          'currency_text_position' => $currencyInfo->base_currency_text_position,
          'currency_symbol' => $currencyInfo->base_currency_symbol,
          'currency_symbol_position' => $currencyInfo->base_currency_symbol_position,
          'payment_method' => 'MyFatoorah',
          'gateway_type' => 'online',
          'payment_status' => 'completed',
          'order_status' => 'pending',
          'refund' => 'pending'
        );
    }




    $phone=strlen($request->phone)>9?substr($request->phone, (strlen($request->phone)-9)):$request->phone;
    $MobileCode=strlen($request->phone)>9?substr($request->phone, 0,strlen($request->phone) - 9):"+966";
    $Data=[
      'CustomerName'       => $request->name,
      'InvoiceValue'       => $amount,
      'DisplayCurrencyIso' => 'SAR',
      'CustomerEmail'      => $request->email,
      'CallBackUrl'        => route($paymentFor!="System booking"?'frontend.service_booking.myfatoorah.notify':'frontend.system.myfatoorah.notify'),
      'ErrorUrl'           => route($paymentFor!="System booking"?'frontend.service_booking.myfatoorah.error':'frontend.system.myfatoorah.error'),
      'MobileCountryCode'  => $MobileCode,
      'CustomerMobile'     => $phone,
      'Language'           => 'en',

    ];
    try {
    $data=$this->api_context->getInvoiceURL($Data, 0);
    $url=$data["invoiceURL"];

    } catch (Exception $ex) {
      echo $ex->getMessage();
    }



    $request->session()->put('paymentFor', $paymentFor);
    $request->session()->put('arrData', $arrData);

    return redirect($url);
  }

  public function notify(Request $request)
  {
    // get the information from session
    $paymentPurpose = $request->session()->get('paymentFor');
    $arrData = $request->session()->get('arrData');


    $this->api_context = new MyFatoorahPaymentStatus($this->config);
    try {
      $result= $this->api_context->getPaymentStatus($request->paymentId,'PaymentId');
    } catch (Exception $ex) {
      echo $ex->getMessage();
    }
    if ($result->InvoiceStatus=="Paid") {
      $purchaseProcess = new ServicePaymentController();

      if($paymentPurpose!="System booking"){
        zoomCreate($arrData);
        calendarEventCreate($arrData);
  
        // store service booking information in database
        $bookingInfo = $purchaseProcess->storeData($arrData);
  
        $bookinId = ServiceBooking::where('service_id', $arrData['service_id'])->pluck('id')->first();
        $type = 'service_payment_approved';
        payemntStatusMail($type, $bookinId);

      }else{
          // return $paymentPurpose;

          $purchaseProcess2 = new SystemPaymentController();

          // store Order System information in database
          $bookingInfo = $purchaseProcess2->storeData($arrData);

          // $bookinId = ServiceBooking::where('service_id', $arrData['service_id'])->pluck('id')->first();
          // $type = 'service_payment_approved';
          // payemntStatusMail($type, $bookinId);
      }

      // remove this session datas
      $request->session()->forget('paymentFor');
      $request->session()->forget('arrData');
      $request->session()->forget('serviceData');

      // redirect url here after succesfully payment
      Session::put('complete', 'payment_complete');
      Session::put('paymentInfo', $bookingInfo);
      return redirect()->route($paymentPurpose!="System booking"?'frontend.services':'shop.systems.success',["Order"=>$bookingInfo])->with('success', 'successfuly payment');;
    } else {
      $request->session()->forget('paymentFor');
      $request->session()->forget('arrData');
      $request->session()->forget('serviceData');

      if ($paymentPurpose == 'service booking') {
        return redirect()->back();
      }
    }
  }

  public function error(Request $request){
    return redirect("/")->with('error', 'Error In Payment');
  }
}
