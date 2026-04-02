<?php

namespace App\Imports;

use App\Models\Property;
use App\Models\Media;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Helper;
use Image;
use Auth;
use Storage;

class ImportSquareProperty implements ToModel, WithChunkReading,WithStartRow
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
                'gallery'  => json_encode(Helper::insertGallery($row[0])),
                'video_file'=>$row[1],
                'address'=> $row[2],
                'city_id'=> Helper::fetchCity_id($row[3]),
                'project_developer'=>$row[4],
                'project_size'=>$row[5],
                'low_cost'=>$row[6],
                'high_cost'=>$row[7],
                'title'=> $row[8],
                'slug'=> Helper::createSlug($row[8]),
                'page_url'=> $row[9],
                'map_lat'=> $row[10],
                'map_lng'=> $row[11],
                'min_price'=> $row[12],
                'def_price'=> $row[13],
                'square'=>$row[14],
                'area'=>$row[15],
                'possession'=>Helper::possessionStatus($row[16]),
                'total_unit'=>$row[17],
                'project_area'=>$row[18],
                'why_choose'=>$row[19],
                'rera_reg'=>$row[20],
                'short_content'=> $row[21],
                'price_list'=> $row[22],
                'content'=> $row[23],
                'unit_section'=>$row[24],
                'amenties'=>json_encode(Helper::insertAmeties($row[25])),
                'specification'=>$row[26],
                'connect_road'=>$row[27],
                'builder_logo'=>$row[28],
                'user_id'=>$user_id,
                'property_type'=>"Sale",
         ]);

    }
    public function startRow(): int
    {
        return 1;
    }
    public function chunkSize(): int
    {
        return 1000;
    }
  

}
