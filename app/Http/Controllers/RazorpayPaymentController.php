<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PaymentTransaction;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RazorpayPaymentController extends Controller
{
    public function index()
    {
        $id = Auth::user()->id;
        $user = User::where('id', $id)->first();
        $title = $user->name . " : Payment Status";
        $transactions = PaymentTransaction::all();
        return view('admin.payment.index', compact('title', 'transactions'));
    }
   
}
