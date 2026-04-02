<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BookmarkCategory;
use App\Models\BookmarkLink;
use App\Models\City;
use App\Models\State;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Helper;
use Alert;

class BookmarkController extends Controller
{
    function index(Request $request)
    {
        $title = 'All Bookmark Links';
        $bookmarks = BookmarkLink::select('bookmark_link.*', 'states.*', 'districts.*', 'bookmark_category.name as category_name')
            ->join('bookmark_category', 'bookmark_category.id', '=', 'bookmark_link.bookmark_category_id')
            ->join('states', 'states.state_id', '=', 'bookmark_link.state_id')
            ->join('districts', 'districts.district_id', '=', 'bookmark_link.city_id')
            ->get();
        return view('admin.bookmark.index',compact('title','bookmarks'));
    }

    function create()
    {
        $bookmark_category = BookmarkCategory::all();
        $state_data=State::get();
        $title = "Add Bookmark Link";
        return view('admin.bookmark.add',compact('title','bookmark_category','state_data'));
    }
    
    function store(Request $request)
    {
        $validator = Validator::make($request->all(),
            [
                'name' => 'required',
                'link' => 'required',
                'bookmark_category_id' => 'required',
            ],
            [
                'name.required'=>'Bookmark Name is Required',
                'link.required'=>'Link is Required',
                'bookmark_category_id.required'=>'Category is Required',
            ]
        );
        if ($validator->fails())
        {
            $html = "<ul style='list-style: none;'>";
            $message = $validator->messages()->get('*');
            foreach($message as $error) {
                $html .= "<li>$error[0]</li>";
            }
            $html .= "</ul>";
            Alert::html('Fail during the creation!', $html, 'error');
            return redirect()->back();
        }
        else
        {
            $bookmark= array(
                'name'=>$request->name,
                'link'=>$request->link,
                'state_id'=>$request->state_id,
                'city_id'=>$request->city_id,
                'bookmark_category_id'=>$request->bookmark_category_id
            );
            $insert= BookmarkLink::create($bookmark);;
            if($insert)
            {
                return back()->with('pass', 'Bookmark Link Created Successfully'); 
            }
            else
            {
                return back()->with('fail', 'Some Error in Bookmark Link Creation, Please try Again.'); 
            }
        }
    }


    function edit(Request $request, $id)
    {
        $bookmark=BookmarkLink::findOrFail($id);
        $bookmark_category = BookmarkCategory::all();
        $title='Edit Bookmark Link';
        return view('admin.bookmark.edit',compact('title','bookmark','bookmark_category'));
    }
    
    function update(Request $request, $id)
    {
        $update = BookmarkLink::where('id', $id)->update(
            [
                'name' => addslashes($request->name),
                'link' => addslashes($request->link),
                'city_id' =>  ($request->city_id),
                'state_id' =>  ($request->state_id),
                'bookmark_category_id' =>  ($request->bookmark_category_id),
            ]);
            
        if($update)
        {
            return back()->with('pass', 'Bookmark Link Updated Successfully...!'); 
        }
        else
        {
            return back()->with('fail', 'Some Error in Bookmark Link Updation, Please try Again.'); 
        }
    }

    public function destroy($id)
    {
        BookmarkLink::where('id', $id)->delete();
        return back()->with('fail', 'Bookmark Link Delete Successfully...!'); 
    }
}