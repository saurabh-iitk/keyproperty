<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\FindNearBy;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FindNearbyController extends Controller
{
    public function index()
    {
        $id = Auth::user()->id;
        $user = User::where('id', $id)->first();
        $title = $user->name . " : Find Nearby Status";
        $findNearbys = FindNearBy::all();
        return view('admin.findNearby.index', compact('title', 'findNearbys'));
    }
   
}
