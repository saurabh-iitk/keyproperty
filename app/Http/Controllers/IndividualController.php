<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\FindNearBy;
use App\Models\PaymentTransaction;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndividualController extends Controller
{
    public function index()
    {
        $id = Auth::user()->id;
        $user = User::where('id', $id)->first();
        $title = $user->name . " : Find Brokers Nearby";
        
        $findNearby = FindNearBy::where('email',$user->email)->get();
        foreach($findNearby as $find){
            $findId = $find->reference_id;
            $city = $find->city;
        }

        $transaction = PaymentTransaction::where('user_id', $findId)
                                         ->whereIn('status', ['success'])
                                         ->get();
                                         
        $data = [];
        if ($transaction->isNotEmpty()) {

            $data = User::where('city',$city)->whereIn('pkg_id', [2, 3])->get();
        }

        return view('admin.brokersNearby.index', compact('title', 'data'));
    }
   
}
