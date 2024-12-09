<?php

namespace App\Http\Controllers\FrontEnd\Booking\Payment;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FrontEnd\Booking\ServicePaymentController;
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
use MyFatoorah\Library\PaymentMyfatoorahApiV2;
use App\Http\Controllers\FrontEnd\Booking\Payment\MyFatoorah\API\Payment\MyFatoorahPayment;
use App\Http\Controllers\FrontEnd\Booking\Payment\MyFatoorah\API\Payment\MyFatoorahPaymentStatus;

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
    // $this->api_context = new PaymentMyfatoorahApiV2($myfatoorahData['api_key'],"KWT",$myfatoorahData['sandbox_status'] == 1?true:false);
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
    $currencyInfo = $this->getCurrencyInfo();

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




    $phone=strlen($request->phone)>9?substr($request->phone, (strlen($request->phone)-9)):$request->phone;
    $MobileCode=strlen($request->phone)>9?substr($request->phone, 0,strlen($request->phone) - 9):"+966";
    $Data=[
      'CustomerName'       => $request->name,
      'InvoiceValue'       => 0.1,
      'DisplayCurrencyIso' => 'SAR',
      'CustomerEmail'      => $request->email,
      'CallBackUrl'        => route('frontend.service_booking.myfatoorah.notify'),
      'ErrorUrl'           => route('frontend.service_booking.myfatoorah.error'),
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

      zoomCreate($arrData);
      calendarEventCreate($arrData);

      // store service booking information in database
      $bookingInfo = $purchaseProcess->storeData($arrData);

      $bookinId = ServiceBooking::where('service_id', $arrData['service_id'])->pluck('id')->first();
      $type = 'service_payment_approved';
      payemntStatusMail($type, $bookinId);

      // remove this session datas
      $request->session()->forget('paymentFor');
      $request->session()->forget('arrData');
      $request->session()->forget('serviceData');

      // redirect url here after succesfully payment
      Session::put('complete', 'payment_complete');
      Session::put('paymentInfo', $bookingInfo);
      return redirect()->route('frontend.services');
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
