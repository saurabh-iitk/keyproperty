<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Session;
use Exception;
use App\Models\Role;
use App\Models\User;
use App\Models\Package;
use App\Models\Payments;
use Illuminate\Support\Facades\Crypt;
use Auth;

class RazorpayController extends Controller
{
    public function razorpay(Request $request)
    {        
       $pid=Crypt::decrypt($request->id);
       
        if(empty(Auth::user()->email)){
            $title="Keyproperty.in : User Register";
            $role_data=Role::where('id','!=',1)->get();
            return view('front.register',compact('title','role_data'));
        }else{
           
            $user_id=Auth::user()->id;
            $checkPkg=User::where('id',$user_id)->where('pkg_id','>=',$pid)->count();
            if($checkPkg > 0){
            return redirect("/user/plans/")->with('fail', 'Oops! This plan is already upgraded.');
            }

           $user=User::where('id',$user_id)->first();
           $plan=Package::where('id',$pid)->first();
           $title=" Payment for Plan";
           $amount=$plan->amount*100;
            $rand=rand(100,1000);
            $date=date("dmyis");
            $receipt="Key".$rand.date("dmyhi").'#'.$plan->id.'#'.$user->id;
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $orderRequest = [
                'receipt'         => $receipt,
                'amount'          => $amount, // 39900 rupees in paise
                'currency'        => 'INR'
            ];

            $razorpayOrder = $api->order->create($orderRequest);
            $orderData = array(
                'order_id' => $razorpayOrder->id ,
                'user_id' => $user_id,
                'pkg_id' => $pid,
                'receipt' => $razorpayOrder->receipt,
                'name' => $user->name,
                'email' =>$user->email, 
                'short_description' => $plan->short_description,
                'plan_name'=>$plan->name,
                'amount'=>$amount,
            );
            $payment = Payments::create([
                'order_id' => $razorpayOrder->id ,
                'user_id' => $user_id,
                'pkg_id' => $pid,
                'receipt' => $razorpayOrder->receipt,
                'email' =>$user->email,
                'amount'=>$amount/100,
            ]); 
            $orderData = (object) $orderData;
            return view('front.razorTest',compact('title','orderData'));
        }
       
    }

    public function store(Request $request)
    {
        $success = true;

        $error = "Payment Failed";

        if (empty($request->razorpay_payment_id) === false)
        {
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

                try
                {
                    // Please note that the razorpay order ID must
                    // come from a trusted source (session here, but
                    // could be database or something else)
                    $attributes = array(
                    'razorpay_order_id' => $request->razorpay_order_id,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature
                    );

                    $api->utility->verifyPaymentSignature($attributes);
                    $response = $api->payment->fetch($request->razorpay_payment_id);
                }
                catch(SignatureVerificationError $e)
                {
                    $success = false;
                    $error = 'Razorpay Error : ' . $e->getMessage();
                }
        }

        if ($success === true)
        {
            $html = "<p>Your payment was successful</p>
            <p><strong>Payment ID: {$request->razorpay_payment_id}</strong></p>
            <p>Please Note this for Future Communication</p>
            <p><strong>Dear User, Your Plan is now upgraded successfully</strong></p>";
            $payementData = array(
                'r_payment_id' =>$response->id ,
                'contact' =>$response->contact ,
                'method' =>$response->method ,
                'payment_date' =>date('Y-m-d') ,
                'fee' =>$response->fee/100 ,
                'tax' =>$response->tax/100 ,
                'status'=>"PAID",
            );
            Payments::where('order_id',$response->order_id)->update($payementData);
            $data=Payments::where('order_id',$response->order_id)->first();
            $receipt=$data->receipt;
            $str_arr = explode ("#", $receipt);
            $pkg_id=$str_arr[1];
            $user_id=$str_arr[2];
            User::where('id',$user_id)->update(['pkg_id'=>$pkg_id]);
        }
        else
        {
            $html = "<p><strong>Your payment failed</strong></p>
            <p><strong>{$error}</strong></p>";
            $payementData = array(
                'contact' =>$response->contact ,
                'method' =>$response->method ,
                'payment_date' =>date('Y-m-d') ,
                'status'=>"Failed",
            );
            Payments::where('order_id',$response->order_id)->update($payementData);
        }

        echo $html;
        
      
    }
}
