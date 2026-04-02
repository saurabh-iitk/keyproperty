<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ImportProperty;
use App\Imports\ImportSquareProperty;
use App\Exports\ExportProperty;
use App\Models\Property;
use App\Models\User;
use Auth;


class ExcelController extends Controller
{
    public function propertyData(Request $request){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name."Import/Export DB";
        return view('admin.importFile',compact('title'));
    }

    public function import(Request $request){
       $button=$request->import;
        if($button=="normal"){

            try {
                    Excel::import(new ImportProperty,$request->file('file')->store('files'));
                    return redirect()->back()->with('pass', 'File import Successfully...!'); 
                } catch (\Exception $e) {
                    dd($e->getMessage());
                    return back()->with('error', __('Invalid File Structure!'));
                }
             
        }else{

            try {
                    Excel::import(new ImportSquareProperty,$request->file('file')->store('files'));
                    return redirect()->back()->with('pass', 'File import Successfully...!'); 
                } catch (\Exception $e) {
                    dd($e->getMessage());
                    return back()->with('error', __('Invalid File Structure!'));
                }
           
        }
       
    }

    public function export(Request $request){
        $date=date("d-m-Y H:i:s");
        return Excel::download(new ExportProperty, $date.'.xlsx');
    }
}
