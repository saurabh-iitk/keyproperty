<?php

namespace App\Imports;

use App\Models\Property;
use Maatwebsite\Excel\Concerns\ToModel;
use Helper;
use Auth;

class ImportProperty implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
     
      $user_id=Auth::user()->id;
         return new Property([
          'city_id'=> Helper::fetchCity_id($row[1]),
          'title'=> $row[2],
          'slug'=> Helper::createSlug($row[2]),
          'category_id'=> Helper::fetchCategory($row[3]),
          'address'=> $row[4],
          'address2'=> $row[5],
          'short_content'=> $row[6],
          'content'=> $row[6],
          'state_id'=> Helper::fetchState_id($row[8]),
          'map_lat'=> $row[9],
          'map_lng'=> $row[10],
          'promoter_email'=>$row[11],
          'promoter_mobile'=>$row[12],
          'promoter_name'=>$row[13],
          'brochure_link'=>$row[14],
          'def_price'=>$row[15],
          'square'=>$row[16],
          'area'=>$row[17],
          'possession'=>Helper::possessionStatus($row[18]),
          'user_id'=>$user_id,
          'property_type'=>"Sale",
          
         ]);
    }
}
