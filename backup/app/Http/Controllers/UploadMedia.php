<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Models\Media;
use App\Models\ProfileSetting;
use Image;
use Auth;
use Alert;

class UploadMedia extends Controller
{
    
    public function getMedia(Request $request){
       $id=Auth::user()->id;
       $media=Media::where('user_id',$id)->orderBy('id', 'desc')->paginate(16);
       return view('admin.media',compact('media'))->render();
    }
    public function getMediaCount(){
        $id=Auth::user()->id;
        $countmedia=Media::where('user_id',$id)->count();
        return $countmedia;
    }
    public function store(Request $request){

        $user_id=Auth::user()->id;
        $path_load=public_path('/uploads/');
       // $path_load="/home/triproperties/domains/triagroproperties.com/public_html/keyproperty/uploads/";
            $validator = Validator::make($request->all(), [
                'icon' => 'mimes:jpg,png,jpeg|max:2048',
                ],
                [
                    'icon.max' => 'Icon size is too large user maximum 2 mb file',
                    'icon.mimes' => 'Icon must be of the following file type: jpeg, png or jpg.'
                ]
            );
            if ($validator->fails()) {
                    $html = "<ul style='list-style: none;'>";
                      $message = $validator->messages()->get('*');
                      foreach($message as $error) {
                          $html .= "<li>$error[0]</li>";
                        }
                        $html .= "</ul>";
                    
                    Alert::html('Error during the Image validate!', $html, 'fail');
                    return redirect()->back();
                    
                }else{

                     if($request->TotalFiles > 0)
                        {
                            for ($x = 0; $x < $request->TotalFiles; $x++) 
                            {

                                if ($request->hasFile('files'.$x)) 
                                {
                                    $file = $request->file('files'.$x);
                                    $icon = rand(100,999).time().$user_id.'.'.$file->getClientOriginalExtension();
                                    $waterMarkUrl = $path_load.'logo/header-logo.png';
                                    $imgFile = Image::make($file->getRealPath());
                                    $imgFile->insert($waterMarkUrl, 'center', 5, 5);
                                    //$imgFile->blur(2);
                                    $imgFile->resize(1000, 1000, function ($constraint) {

                                    $constraint->aspectRatio();

                                    })->save($path_load.'media/'.$icon);
                                    $insert['file_name'] = $icon;
                                    $insert['file_path'] = $path_load;
                                    $insert['user_id'] = $user_id;
                                    $insertData=Media::create($insert);
                                }
                            }
                         
                            
                            if($insertData){
                               $media=Media::where('user_id',$user_id)->orderBy('id', 'desc')->paginate(16);
                               return view('admin.media',compact('media'))->render();
                            }

                        }else
                        {
                                return response()->json(["message" => "File uploading error."]);
                        }

                } 
    }
    public function fetch_media(Request $request)
    {
    $user_id=Auth::user()->id;
     if($request->ajax())
     {
      $media=Media::where('user_id',$user_id)->orderBy('id', 'desc')->paginate(16);
      return view('admin.media', compact('media'))->render();
     }
    }
    
     public function getmultiplemedia(Request $request){
       $media=$request->value;
       $url=url('/')."/uploads/media/";
       foreach($media as $val){

        $img=Media::where('id',$val)->first();
        echo '<div class="image-item"><div class="inner"><img src="'.$url.$img->file_name.'" style="width:141px;height:190px;"></div></div>';
       }
        
    }
    public function getSinglemedia(Request $request){
        $media=$request->value;
        $url=url('/')."/uploads/media/";
        $img=Media::where('id',$media)->first();
        echo '<img src="'.$url.$img->file_name.'">';
    }
    public function removeMedia(Request $request){
        $user_id=Auth::user()->id;
        $value=$request->value;
        $delete=Media::whereIn('id',$value)->where('user_id',$user_id)->delete();
    }
}
