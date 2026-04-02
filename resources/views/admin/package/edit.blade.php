@include('admin.layout.header')
@include('admin.layout.navbar')
@include('admin.layout.mainsidebar')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-left">
             <li class="breadcrumb-item"><a href="{{route('home')}}" target="_blank"> <i class="fa fa-home"></i> Home</a></li>
              <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
              <li class="breadcrumb-item active"><a href="{{route('package.index')}}">Package List</a></li>
              <li class="breadcrumb-item active">Update Package</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Update Package</h1>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Package Information</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="post" action="{{route('package.update',$pkg_data->id)}}" enctype="multipart/form-data">
                    @method('PUT')
                    {{ csrf_field()}}
                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-lg-6">

                            <div class="form-group">
                              <label><strong>Name</strong></label>
                              <div class="form-controls">
                                  <input type="text" name="name" id="name" class="form-control" value="{{$pkg_data->name}}" required />
                              </div>
                            </div> 
                            <div class="form-group">
                             <label><strong>Package Mode</strong></label>
                            <select name="is_paid" id="is_paid" class="form-control" required>
                                <option value="">---Please choose Mode---</option>
                                <option value="0" {{!empty($pkg_data->is_paid==0)?'selected':''}}>FREE</option>
                                <option value="1" {{!empty($pkg_data->is_paid==1)?'selected':''}}>PAID</option>
                            </select>
                            </div>
                            <div class="form-group">
                              <label><strong>Amount</strong></label>
                              <div class="form-controls">
                                  <input type="text" name="amount" id="amount" class="form-control" value="{{$pkg_data->amount}}" required />
                              </div>
                            </div>
                            <div class="form-group">
                                  <label class="control-label"><strong>Short Description</strong></label>
                                  <textarea class="form-controls" placeholder="Short Description" name="short_description" id="short_description">{{ $pkg_data->short_description }}</textarea>
                            </div>
                            <div class="form-group form-group-image">
                                  <label class="control-label"><strong>Package Image</strong></label>
                                  <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                                @php $image=Helper::fetch_photo($pkg_data->pkg_image); @endphp
                                    <div class="attach-demo" title="Change file"
                                     data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="pkg_image" data-field3="pkg_photo">
                                      <span id="pkg_photo"><img src="{{url('/')}}/uploads/media/{{ !empty($image)?$image:'no-image.png' }}" class="image-responsive" style="width:100%;"></span>
                                    </div>
                                    <div class="upload-actions justify-content-between" v-show="value">
                                         <input type="hidden" name="pkg_image" id="pkg_image" value="{{$pkg_data->pkg_image}}">
                                       
                                    </div>
                                  </div>
                              </div>                 
                            
                        </div>
                        <div class="col-md-6 col-sm-6 col-lg-6">
                          <div class="form-group">
                                  <label class="control-label"><strong>Long Description</strong></label>
                                  <textarea class="form-controls" placeholder="Long Description" name="long_description" id="long_description">{{ $pkg_data->long_description }}</textarea>
                          </div>
                          <div class="form-group">
                              <label><strong>No of Posting</strong></label>
                              <div class="form-controls">
                                  <input type="text" name="posting_count" id="posting_count" class="form-control" value="{{ $pkg_data->posting_count }}" required />
                              </div>
                          </div>
                          <div class="form-group">
                              <label><strong>No of Users</strong></label>
                              <div class="form-controls">
                                  <input type="text" name="user_count" id="user_count" class="form-control" value="{{ $pkg_data->user_count }}" required />
                              </div>
                          </div>
                          <div class="form-group">
                              <label><strong>Keyword</strong></label>
                              <div class="form-controls">
                                  <input type="text" name="meta_keyword" id="meta_keyword" class="form-control" value="{{ $pkg_data->meta_keyword }}" required />
                              </div>
                          </div>
                          <div class="form-group">
                                  <label class="control-label"><strong>Meta Description</strong></label>
                                  <textarea class="form-control" placeholder="Meta Description" name="meta_description" id="meta_description">{{ $pkg_data->meta_description }}</textarea>
                          </div>
                          <div class="panel-title"><strong>is Default</strong></div>
                              <div class="panel-body">
                                  <div class="form-switch">
                                      <label>
                                          <input type="checkbox" name="is_default" value="1" {{($pkg_data->is_default==1)?'checked':''}}>
                                      </label>
                                  </div>
                              </div>
                              <div class="panel-title"><strong>Profile Page is allowed ?</strong></div>
                              <div class="panel-body">
                                  <div class="form-switch">
                                      <label>
                                          <input type="checkbox" name="profile_page_allowed" value="1" {{($pkg_data->profile_page_allowed==1)?'checked':''}}>
                                      </label>
                                  </div>
                              </div>
                          <div class="card-footer">
                              <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Update Package">
                          </div>
                        </div>
                    </div>
                  
                </form>
              </div>   
              <!-- /.card-body -->
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /.content -->
    
    <!-- /.content -->
  </div>
   <script>
   $(document).ready(function() {
    $('#short_description').summernote({
        toolbar: [
        // [groupName, [list of button]]
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']]
        ]     
   });
    $('#long_description').summernote({
        toolbar: [
        // [groupName, [list of button]]
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']]
        ]     
   });

    
    
  });
</script>
@include('admin.layout.footer')