<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\FindNearBy;
use App\Models\PaymentTransaction;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrokerController extends Controller
{
    public function index()
    {
        $id = Auth::user()->id;
        $user = User::find($id);

        if (!$user) {
            abort(404);
        }

        $title = $user->name . " : Leads Find Nearby";
        $findNearby = FindNearBy::all();
        foreach($findNearby as $findId){
            $findId = $findId->reference_id;
        }

        $transaction = PaymentTransaction::where('user_id', $findId)->first();
        $data = [];

        if ($user->pkg_id == 2 || $user->pkg_id == 3) {
            if ($transaction  && $transaction->status === 'success') {
                $data = FindNearBy::where('city', $user->city)->get();
            }
        }

        return view('admin.leads-findNearby.index', compact('title', 'data'));
    }

   
}
