<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Services\ServiceBooking;
use App\Models\Staff\Staff;
use App\Models\Vendor;
use App\Models\OrderSystem;
use Auth;
use Illuminate\Http\Request;

class SystemOrderController extends Controller
{
  public function index(Request $request)
  {
    $misc = new MiscellaneousController();

    $language = $misc->getLanguage();
    $language_id = $language->id;

    $information['bgImg'] = $misc->getBreadcrumb();
    $information['pageHeading'] = $misc->getPageHeading($language);


    $information['appointments'] = OrderSystem::with([ 'packageContent' => function ($q) use ($language_id) {
      $q->where('language_id', $language_id);
    },'serviceContent' => function ($q) use ($language_id) {
      $q->where('language_id', $language_id);
    }])
    ->where('order_system.user_id', Auth::guard('web')->user()->id)->orderBy('created_at', 'desc')
    ->paginate(10);


    return view('frontend.user.system-order.index', $information);
  }


  public function details($id)
  {
    
    $misc = new MiscellaneousController();
    $language = $misc->getLanguage();
    $language_id = $language->id;


    $queryResult['bgImg'] = $misc->getBreadcrumb();
    $queryResult['pageHeading'] = $misc->getPageHeading($language);

    

    $appointment = OrderSystem::with(['packageContent' => function ($q) use ($language_id) {
      $q->where('language_id', $language_id);
    },'serviceContent' => function ($q) use ($language_id) {
      $q->where('language_id', $language_id);
    }])
      ->findOrFail($id);

    // return null;

    
    if ($appointment) {
      if ($appointment->user_id != Auth::guard('web')->user()->id) {
        return redirect()->route('user.dashboard');
      }
      $queryResult['appointment'] = $appointment;



      $queryResult['vendor'] = Admin::whereNull('role_id')->firstOrFail();

      return view('frontend.user.system-order.details', $queryResult);
    } else {
      return view('errors.404');
    }
  }
}
