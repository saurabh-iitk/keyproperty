<?php

namespace App\Exports;

use App\Models\Property;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


class ExportProperty implements FromCollection,WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Property::all();
    }
    public function headings(): array
    {
        return [
            'bhk_id',
            'title',
            'code',
            'slug',
            'short_content',
            'content',
            'youtube_link',
            'floor_plan',
            'video_file',
            'feature_img',
            'gallery',
            'no_bed',
            'no_bathroom',
            'square',
            'no_garage',
            'year_built',
            'area',
            'state_id',
            'city_id',
            'address',
            'map_lat',
            'map_lng',
            'category_id',
            'furnishing',
            'amenties',
            'is_sold',
            'property_type',
            'user_id',
            'assurity',
            'possession',
            'status',
            'created_at',
            'updated_at',
            'deleted_at',

        ];
    }
}
