    <div class="files-wraps view-grid">
    @php
    $skip_array = array();
      $i=1;
      if(!empty($media_selected) && $page ==1){
      foreach ($media_selected as $key => $img) {
        $skip_array[]=  $img->id;
    @endphp
    <div class="file-item image/png is-image">
      <div title="{{$img->file_name}}" class="inner active selecteddd" onclick="checkActive('{{$i}}');" data-value="1" id="dat{{$i}}"  data-media_val="{{$img->id}}" >
        <div class="file-thumb">
          <img src="{{ Helper::cdn_path('/uploads/media/'.$img->file_name) }}">
        </div>
        <div class="file-name">{{$img->file_name}}</div>
          <span class="file-checked-status"  id="tic{{$i}}">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M186.301 339.893L96 249.461l-32 30.507L186.301 402 448 140.506 416 110z"></path>
          </svg>
          </span>
      </div>
    </div>
    @php
    $i++;
      }}
    foreach ($media as $key => $img) {
      if(!in_array($img->id, $skip_array)){
    @endphp
    <div class="file-item image/png is-image">
      <div title="{{$img->file_name}}" class="inner" onclick="checkActive('{{$i}}');" data-value="0" id="dat{{$i}}"  data-media_val="{{$img->id}}" >
        <div class="file-thumb">
          <img src="{{ Helper::cdn_path('/uploads/media/'.$img->file_name) }}">
        </div>
        <div class="file-name">{{$img->file_name}}</div>
          <span class="file-checked-status" style="display:none;" id="tic{{$i}}">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M186.301 339.893L96 249.461l-32 30.507L186.301 402 448 140.506 416 110z"></path>
          </svg>
          </span>
      </div>
    </div>
    @php
    $i++;
    } 
  }
    @endphp
    </div>
    @if(!empty($media))
    <div class="paginationWrapper" data-url2="{{url('/fetch_media?page=')}}">
    {{ $media->links() }}
    </div>
    @endif