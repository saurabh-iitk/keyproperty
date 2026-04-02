<?php

namespace App\Imports;

use App\Models\Property;
use Maatwebsite\Excel\Concerns\ToModel;
use Helper;
use Auth;

class ImportMPProperty implements ToModel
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
          'state_id'=> Helper::fetchState_id($row[4]),
          'total_unit' =>$row[5],
          'promoter_email'=>$row[6],
          'promoter_mobile'=>$row[7],
          'promoter_name'=>$row[8],
          'user_id'=>$row[9],
          'property_type'=>"Sale"
         ]);
    }
}
