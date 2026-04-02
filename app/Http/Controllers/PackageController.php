<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Models\Package;
use App\Models\User;
use Illuminate\Support\Str;
use Auth;
use Alert;

class PackageController extends Controller
{
    public function index()
    {
        if (in_array('package_index', Session::get('permissions')->toArray())) {
            $id = Auth::user()->id;
            $user = User::where('id', $id)->first();
            $title = $user->name . " : Package View";
            $pkg_data = Package::get();
            return view('admin.package.index', compact('title', 'pkg_data'));
        } else {
            return redirect()->route('dashboard')->with('fail', 'You are not authorized to use this Action');
        }
    }
    public function create()
    {
        if (in_array('package_index', Session::get('permissions')->toArray())) {
            $id = Auth::user()->id;
            $user = User::where('id', $id)->first();
            $title = $user->name . " : Add Package";
            $package_data = Package::get();
            return view('admin.package.add', compact('title', 'package_data'));
        } else {
            return redirect()->route('dashboard')->with('fail', 'You are not authorized to use this Action');
        }
    }



    // public function store(Request $request){

    //     if (in_array('package_store', Session::get('permissions')->toArray())){

    //     $id=Auth::user()->id;       
    //     $title=$request->name;
    //     $slug=Str::slug($title, '-');
    //     $name=$request->name;
    //     $update_data=array(
    //         'is_default'=>0,
    //     );
    //     Package::where('id', '>', 0)->update($update_data);
    //     $data_array=array(
    //         'name'=>$request->name,
    //         'is_paid'=>$request->is_paid,
    //         'slug'=>$slug,
    //         'amount'=>$request->amount,
    //         'short_description'=>$request->short_description,
    //         'pkg_image'=>$request->pkg_image,
    //         'long_description'=>$request->long_description,
    //         'posting_count'=>$request->posting_count,
    //         'user_count'=>$request->user_count,
    //         'meta_keyword'=>$request->meta_keyword,
    //         'meta_description'=>$request->meta_description,
    //         'is_default'=>$request->is_default,
    //         'profile_page_allowed'=>$request->profile_page_allowed,



    //     );

    //     $proerty=Package::create($data_array);

    //     if($proerty){
    //         return back()->with('pass', 'Package inserted Successfully...!'); 
    //     }else{

    //         return back()->with('fail', 'Error in insertion of Package'); 
    //     }
    // }else{
    //          return redirect()->route('dashboard')->with('fail', 'You are not authorized to use this Action');
    //     }  
    // }




    public function store(Request $request)
    {
        if (in_array('package_store', Session::get('permissions')->toArray())) {
            $id = Auth::user()->id;
            $title = $request->name;
            $slug = Str::slug($title, '-');
            $name = $request->name;

            $upload_path = public_path('uploads/icon');
            $pkg_image = null;

            $update_data = ['is_default' => 0];
            Package::where('id', '>', 0)->update($update_data);

            $pkg_image_path = null;
            
            if ($request->hasFile('pkg_image')) {
                $image1 = $request->file('pkg_image');
                $pkg_image = rand(100, 999) . time() . '.' . $image1->getClientOriginalExtension();
                $image1->move($upload_path, $pkg_image);
                $pkg_image_path = 'uploads/icon/' . $pkg_image;
            }

            $data_array = [
                'name' => $request->name,
                'is_paid' => $request->is_paid,
                'slug' => $slug,
                'amount' => $request->amount,
                'short_description' => $request->short_description,
                'long_description' => $request->long_description,
                'posting_count' => $request->posting_count,
                'user_count' => $request->user_count,
                'meta_keyword' => $request->meta_keyword,
                'meta_description' => $request->meta_description,
                'is_default' => $request->is_default,
                'profile_page_allowed' => $request->profile_page_allowed,
                'pkg_image' => $pkg_image_path, 
            ];

            $property = Package::create($data_array);

            if ($property) {
                return back()->with('pass', 'Package inserted Successfully...!');
            } else {
                return back()->with('fail', 'Error in insertion of Package');
            }
        } else {
            return redirect()->route('dashboard')->with('fail', 'You are not authorized to use this Action');
        }
    }


    public function edit(Request $request)
    {
        if (in_array('package_store', Session::get('permissions')->toArray())) {
            $id = $request->segment(4);
            $title = "Super Admin : Edit Package";
            $pkg_data = Package::where('id', $id)->first();
            return view('admin.package.edit', compact('title', 'pkg_data'));
        } else {
            return redirect()->route('dashboard')->with('fail', 'You are not authorized to use this Action');
        }
    }
    public function status(Request $request)
    {
        $id = $request->id;
        $data = Package::where('id', $id)->first();
        $status = $data->status;
        if ($status == 1) {
            Package::where('id', $id)->update(['status' => 0]);
            return $status = 0;
        } else {
            Package::where('id', $id)->update(['status' => 1]);
            return $status = 1;
        }
    }


    public function update(Request $request, $id)
    {

        if (!empty($request->is_default)) {
            $default = $request->is_default;
        } else {
            $default = 0;
        }
        $title = $request->name;
        $slug = Str::slug($title, '-');

        $upload_path = public_path('uploads');
        $pkg_image = null;

        if ($request->hasFile('pkg_image')) {
            $image1 = $request->file('pkg_image');
            $pkg_image = rand(100, 999) . time() . '.' . $image1->getClientOriginalExtension();
            $destinationPath = $upload_path . '/pkg_image/';
            $image1->move($destinationPath, $pkg_image);
        }

        $data_array = array(
            'name' => $request->name,
            'is_paid' => $request->is_paid,
            'slug' => $slug,
            'amount' => $request->amount,
            'short_description' => $request->short_description,
            'long_description' => $request->long_description,
            'posting_count' => $request->posting_count,
            'user_count' => $request->user_count,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'is_default' => $request->is_default,
            'profile_page_allowed' => $request->profile_page_allowed,
            'pkg_image' => $pkg_image,


        );
        $update_data = array(
            'is_default' => 0,
        );
        Package::where('id', '>', 0)->update($update_data);

        $update = Package::where('id', $id)->update($data_array);

        if ($update) {
            return back()->with('pass', 'Package updated Successfully...!');
        } else {

            return back()->with('fail', 'Error in updation of Package');
        }
    }
}
