function callConfirm(title,msg,btn,path){
  Swal.fire({
    title: title,
    text: msg,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: btn,
  
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = path;
    }else{
      return false;
    }
  
  });
}

  $.ajaxSetup({

      headers: {

          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

      }

  });
$('.attach-demo').on('click',function(){

  url=$(this).data("url");
  urlcnt=$(this).data("urlcnt");
  field=$(this).data("field");
  $('#field_name').val(field);
  field2=$(this).data("field2");
  $('#file_field').val(field2);
  field3=$(this).data("field3");
  $('#show_field').val(field3);
    $.ajax({
        type:'post',
        url: urlcnt,
        cache:false,
        beforeSend: function()
        {
            $("#imgloader").show();
        },
        success: function(response) 
        {
            //  console.log(response);
            $('#countData').html("Total: "+response+" files");
            $('.count-selected').html("0 File Selected");
        },
        complete:function(response)
        {
            $("#imgloader").hide();
        }
    });
    
  $('#cdn-browser-modal').modal('show');
  $.ajax({
      type:'post',
      url: url,
      cache:false,
      beforeSend: function(){
      $("#imgloader").show();
      },
      success: (response) => {

      //  console.log(response);
      $('#showmedia').html(response);
          
        },
        complete:function(response){
            $("#imgloader").hide();
        }
    });

});
function uploadFile(url){
    $("#iconshow").show();
    
  var formData = new FormData();
  let TotalFiles = $('#files')[0].files.length; //Total files
  let files = $('#files')[0];
  for (let i = 0; i < TotalFiles; i++) {
    formData.append('files' + i, files.files[i]);
  }
  formData.append('TotalFiles', TotalFiles);
    $('#mmsg').hide();
    $.ajax({
      type:'POST',
      url: url,
      data: formData,
      cache:false,
      contentType: false,
      processData: false,
      dataType: 'json',
      beforeSend: function(){
      $("#iconshow").attr('style', '');
      },
      success: (response) => {
        $('#showmedia').html(response);
        },
        complete:function(response){
            $.ajax({
              type:'post',
              url: 'https://keyproperty.in/account/portal/getMedia',
              cache:false,
              beforeSend: function()
              {
                $("#imgloader").show();
              },
              success: function(response)
              {
                $('#showmedia').html(response);
              },
              complete:function(response)
              {
                $("#imgloader").hide();
              }
            });
    
    
        $("#iconshow").css('display','none');
        }
    });
  
}
function checkActive(val){
  value = $('#dat'+val).data('value');
  if(value==0){
    $('#dat'+val).data('value',1);
    $('#dat'+val).addClass("active");
    $('#tic'+val).attr('style', '');
  }else{
    $('#dat'+val).data('value',0);
    $('#dat'+val).removeClass("active");
    $('#tic'+val).css('display', 'none');
  }
  var count = $('.inner.active').length;
  $('.count-selected').html(count+" File Selected");
  
}
$(document).ready(function(){

  url=$('.paginationWrapper').data("url2");
 $(document).on('click', '.pagination a', function(event){
  event.preventDefault(); 
  var page = $(this).attr('href').split('page=')[1];
  fetch_data(page,url);
 }); 
});
function fetch_data(page,url)
 {

  $.ajax({
      type:'post',
      url: url+"?page="+page,
      cache:false,
      beforeSend: function(){
      $("#imgloader").show();
      },
      success: (response) => {

      //  console.log(response);
      $('#showmedia').html(response);
          
        },
        complete:function(response){
        $("#imgloader").hide();
        }
    });
 }

 $('#use_btn').on('click',function(){
    var count = $('.inner.active').length;
      field=$('#field_name').val();
    if(count ==0){
        toastr.error('Please choose image for using')
      }
    if(field=="multiple"){
      url=$('#multiinput').data("upload");
      show= $('#show_field').val();
    var value=[];
    $('.inner.active').each(function() { value.push($(this).data('media_val')); });
      $("#gallery").val(value);
          $.ajax({
          type:'post',
          url: url,
          data: {value:value},
          cache:false,
          beforeSend: function(){
          $("#imgloader").show();
          },
          success: (res) => {
          $('#'+show).html(res);
          toastr.success('File changed successfully..!');
          $('#cdn-browser-modal').modal('hide');

          },
          complete:function(res){
          $("#imgloader").hide();
          }
          });

  }else{
        if(count > 1){
          toastr.warning('Your have selected more than 1 image for using here.');
        }else{

          url=$('#singleinput').data("upload");
          val= $('#file_field').val();
          show= $('#show_field').val();
          value=$('.inner.active').data("media_val");
          $('#'+val).val(value);
          $.ajax({
          type:'post',
          url: url,
          data: {value:value},
          cache:false,
          beforeSend: function(){
          $("#imgloader").show();
          },
          success: (res) => {
            console.log(res);
          $('#'+show).html(res);
            toastr.success('File changed successfully..!');
           $('#cdn-browser-modal').modal('hide');
          },
            complete:function(res){
            $("#imgloader").hide();
          }
          });

        }

    }
 });
 $('#state_id').on('change',function(){
     state_id=this.value;
     url=$(this).data("url");
     $.ajax({
      type:'post',
      url: url,
      data: {state_id:state_id},
      cache:false,
      beforeSend: function(){
      $("#imgloader").show();
      },
      success: (res) => {
        $('#city').html(res);          
        },
        complete:function(res){
        $("#imgloader").hide();
        }
    });
 });
 $('#removeMedia').on('click',function(){
    var count = $('.inner.active').length;
    url=$(this).data("url");
    if(count > 0){
      var value=[];
      $('.inner.active').each(function() { value.push($(this).data('media_val')); });
      $.ajax({
      type:'post',
      url: url,
      data: {value:value},
      cache:false,
      beforeSend: function(){
      $("#imgloader").show();
      },
      success: (res) => {
        toastr.success('Images delete successfully');
        $('#cdn-browser-modal').modal('hide');       
        },
        complete:function(res){
        $("#imgloader").hide();
        }
    });
      
    }else{
      toastr.error('Please choose image for delete')
    }
   
 });






