<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Alert;
use App\Models\Page;
use App\Models\User;
use App\Models\ProfileSetting;
use Illuminate\Support\Facades\View;
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    public function __construct()
    {
      
         $this->middleware(function($request,$next){
            if (session('success')) {
                Alert::success(session('success'));
            }

            if (session('error')) {
                Alert::error(session('error'));
            }
            if (session('pass')) {
                Alert::toast(session('pass'),'success');
            }

            if (session('fail')) {
                    Alert::toast(session('fail'),'error');
            }

            if (session('errorForm')) {
              $html = "<ul style='list-style: none;'>";
              $message = $validator->messages()->get('*');
              foreach($message as $error) {
                  $html .= "<li>$error[0]</li>";
                }
                $html .= "</ul>";
            
            Alert::html('Error during the form check!', $html, 'error');
            }

            //$path_load=public_path('/uploads/');
             $path_load="/home/triproperties/domains/triagroproperties.com/public_html/keyproperty/uploads/";

            return $next($request);
        });


        $data = Page::all();
        View::share('page', $data);
        $user_data=$profile=ProfileSetting::join('users','users.id','=','profile_setting.user_id')->where('profile_setting.id',1)->first();
         View::share('users', $user_data);

    }
}
