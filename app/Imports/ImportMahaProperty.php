<?php

namespace App\Imports;

use App\Models\Property;
use Maatwebsite\Excel\Concerns\ToModel;
use Helper;
use Auth;

class ImportMahaProperty implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
         return new Property([
          'city_id'=> Helper::fetchCity_id($row[0]),
          'title'=> $row[1],
          'category_id'=> Helper::fetchCategory($row[2]),
          'address'=> $row[3],
          'address2'=> $row[4],
          'short_content'=> $row[5],
          'content'=> $row[5],
          'state_id'=> Helper::fetchState_id($row[6]),
          'total_unit' =>$row[7],
          'map_lat'=> $row[8],
          'map_lng'=> $row[9],
          'promoter_email'=>$row[10],
          'promoter_mobile'=>$row[11],
          'promoter_name'=>$row[12],
          'brochure_link'=>$row[13],
          'rera_reg'=>$row[14],
          'user_id'=>$row[15],
          'property_type'=>"Sale"
         ]);
    }
}
