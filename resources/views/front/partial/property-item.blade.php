<div class="item" >
    <div class="feat_property">
        <div class="thumb">
            <a class="thumb-image" target="_blank" href="{{$urlDetail}}">
                <img class="img-whp " src="{{$feature_img}}" alt="fp1.jpg" style="height: 229px;">
            </a>
                <div class="property-tag">
                @if($property->assurity)
                <a>{{($property->assurity==1)?'Keyproperty Assured':'NA'}}</a>
                @else
                    <a style="display:none"></a>
                @endif
                @if(!empty($property->property_type))
                <a>{{$property->property_type}}</a>
                @else
                    <a style="display:none"></a>
                @endif
            </div>
            <div class="property-action">
                
                @if($property->min_price>0)
                <a class="fp_price" href="#"><small class="price-text">₹ {{$priceShortMin}} to ₹ {{$priceShortMax}}</small></a>
                @else
                <a class="fp_price askforprice color-white" href="javascript:void(0);" onclick="save_lead('{{$property->title}}', '{{$property->id}}')"><small class="price-text">Ask for Price</small></a>
                @endif
            </div>
        </div>
        <div class="details">
            <div class="tc_content pb0">
                <a href="{{$urlDetail}}"><h4>{{$property->title}}</h4></a>
                <p class="text_green">
                    @if($property->category_id)
                        @php
                            $category_ids = explode(',', $property->category_id);
                            $category_names = [];
                            foreach ($category_ids as $category_id) {
                                $category_names[] = Helper::fetchCategoryData($category_id);
                            }
                            $combined_categories = implode(', ', $category_names);
                        @endphp
                        {{ $combined_categories }}
                    @endif
                </p>
                <p><span class="flaticon-placeholder"></span> {{$property->address}}, {{$city->districts}}</p>
                <ul class="prop_details mb0">
                    @if(!empty($property->no_bed))<li class="list-inline-item">Beds: <strong>{{$property->no_bed}}</strong></li>@endif
                    @if(!empty($property->no_bathroom))<li class="list-inline-item">Baths: <strong>{{$property->no_bathroom}}</strong></li>@endif
                    @if(!empty($property->project_size))<li class="list-inline-item"> <strong>{{$property->project_size}}</strong></li><br>@endif
                    @if(!empty($property->square))<li class="list-inline-item"><strong>{{$property->square}}</strong> to <strong>{{$property->area}}</strong></li><br>@endif
                    @if(!empty($property->possession))<li class="list-inline-item">Possession Status: <strong>{{($property->possession == 1)?'New':'Ongoing'}}</strong></li><br>@endif
                    @if(!empty($property->promoter_name))<li><strong>Promoter Name:</strong> {{$property->promoter_name}}</li><br>@endif
                    @if(!empty($property->brochure_link))<li><i class="fa fa-download bg-red"></i> <a href="{{$property->brochure_link}}" target="_blank"><strong>Download Brochure</strong></a></li><br>@endif
                    <li class="list-inline-item" style="width:100%">Property ID : <strong>{{$property->id}}</strong></li>
                </ul>
                
            </div>
            <div class="fp_footer pt0">
                <ul class="fp_meta float-left mb0">
                    
                <li class="list-inline-item"><a href="{{$urlDetail}}">Listed By:</a></li>
                    <li class="list-inline-item"><a href="{{$urlDetail}}">{{$property->name}}</a></li>
                </ul>
                
                <div class="fp_pdate float-right"><img src="{{$userPhoto}}" alt="pposter1.png" style="width: 34px;"></div>
            </div>
            <div class="fp_footer d-flex  pt0">
                <ul class="fp_meta float-left mb0">
                    @if (Auth::check())
                        <li class="list-inline-item"><a href="tel:{{$property->contact}}"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
                        <li class="list-inline-item"><a href="https://wa.me/{{$property->whatsapp}}?text=Hey%20KeyProperty%2C%0AI%27m%20interested%20in%20this%20property%20{{$urlDetail}}%0APrice%3A%20INR%20{{urlencode($property->def_price)}}%0ALocation%3A%20India%20%3E%20{{urlencode($city_name)}}%0APID%3A%20{{urlencode($property->id)}}%0APlease%20send%20me%20more%20information%0A"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
                    @else
                        <li class="list-inline-item"><a href="{{route('login')}}?ref=call&redirect={{route('login')}}?ref=whatsapp&redirect={{Helper::simple_crypt(url()->full())}}"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
                        <li class="list-inline-item"><a href="{{route('login')}}?ref=whatsapp&redirect={{route('login')}}?ref=whatsapp&redirect={{Helper::simple_crypt(url()->full())}}"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
                    @endif
                    <x-ShareLink :urlDetail="$urlDetail" />
                    <li class="list-inline-item" style="position: absolute;right: 24px;top: 7px;">
                        <a class="service-wishlist {{Helper::is_marked_favourite($property->id)}}" id="fav_{{$property->id}}" style="font-size: 20px;" onclick="mark_favourite('{{$property->id}}')"><i class="fa fa-heart"></i></a>
                    </li>
                </ul>	
            </div>
        </div>
    </div>
</div>