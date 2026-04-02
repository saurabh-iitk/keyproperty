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
var selectedItems = [];
var field4 = '';
var gallery_data = '';
var gallery = '';
$('.attach-demo').on('click',function(){
  url=$(this).data("url");
  urlcnt=$(this).data("urlcnt");
  field=$(this).data("field");
  $('#field_name').val(field);
  field2=$(this).data("field2");
  $('#file_field').val(field2);
  field3=$(this).data("field3");
  $('#show_field').val(field3);
  if ($(this).data("field4"))
  {
    field4 = $(this).data("field4").toString();
    if (field4.indexOf(',') !== -1) {
        selectedItems = field4.split(',').map(function(item) {
            return parseInt(item.trim(), 10);
        });
    } else {
        selectedItems = [parseInt(field4.trim(), 10)];
    }
  }

  if(selectedItems.length > 0)
  {
    gallery_data = selectedItems.join(',');
  }
  else
  {
    gallery_data = '';
  }
  $("#gallery").val(gallery_data);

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
    data: {ids:field4},
    cache:false,
    beforeSend: function(){
      $("#imgloader").show();
      $("#showmedia").hide();
    },
    success: (response) => {
      $("#imgloader").show();
      $("#showmedia").show();
      $('#showmedia').html(response);

      var selectedItemsArray = selectedItems;
      $.each(selectedItemsArray, function(index, item) {
          $('[data-media_val="' + item+ '"]').addClass('active').find('span.file-checked-status').show();
      });
    },
    complete:function(response)
    {
      $("#imgloader").hide();  
    }
  });
});

function uploadFile(url)
{
  $("#iconshow").show();
  var formData = new FormData();
  let TotalFiles = $('#files')[0].files.length; //Total files
  let files = $('#files')[0];
  for (let i = 0; i < TotalFiles; i++)
  {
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



function checkActive(id)
{

  if (!$('#gallery_data').length)
  {
    // Create a new hidden field
    var hiddenField = $('<input>').attr({
        type: 'hidden',
        name: 'gallery_data',
        id: 'gallery_data',
    });
    $('body').append(hiddenField);
  }
  console.log('check active called' + id);
  var item_value = $('#dat'+id).data('media_val');
  var index = selectedItems.indexOf(item_value);
  if (index === -1) {
      // Item was not previously selected, so add it to selectedItems array
      selectedItems.push(item_value);
  } else {
      // Item was previously selected, so remove it from selectedItems array
      selectedItems.splice(index, 1);
  }
  updateHiddenInput();


  // var gallery_value=[];
  // $('.inner.active').each(function() { gallery_value.push($(this).data('media_val')); });

  value = $('#dat'+id).data('value');

  if(value==0){
    $('#dat'+id).data('value',1);
    $('#dat'+id).addClass("active");
    $('#tic'+id).attr('style', '');
  }else{
    $('#dat'+id).data('value',0);
    $('#dat'+id).removeClass("active");
    $('#tic'+id).css('display', 'none');
  }
  var count = $('.inner.active').length;
  $('.count-selected').html(count+" File Selected");
}

function updateHiddenInput() {
  $('#selectedGalleryItems').val(selectedItems.join(','));
}

function onPageChange() {
  // Check each item in the gallery
  $('#showmedia .inner').each(function() {
      var item_value = $(this).data('media_val');
      if (isItemSelected(item_value)) {
          // Item is selected, so add active class
          $(this).addClass('active');
          // $(this).click();  
      } else {
          // Item is not selected, so remove active class if present
          $(this).removeClass('active');
      }
  });
}

function isItemSelected(val) {
  return selectedItems.indexOf(val) !== -1;
}

$(document).ready(function(){
  var hiddenInput = $('<input>').attr({
    type: 'hidden',
    id: 'selectedGalleryItems',
    name: 'selectedGalleryItems',
    value: gallery,
  });
  $('body').append(hiddenInput);

  var hiddenField = $('<input>').attr({
      type: 'hidden',
      name: 'gallery_data',
      id: 'gallery_data',
      value: gallery,
  });
  $('body').append(hiddenField);
  
  url=$('.paginationWrapper').data("url2");
  $(document).on('click', '#cdn-browser .pagination a', function(event){
    event.preventDefault(); 
    onPageChange();
    var page = $(this).attr('href').split('page=')[1];
    $("#imgloader").show();
    fetch_data(page,url,field4);
  }); 
});
function fetch_data(page,url, ids)
{
  $.ajax({
    type:'POST',
    url: url+"?page="+page+"&ids="+ids,
    cache:false,
    beforeSend: function()
    {
      
      $("#imgloader").show();
      $("#showmedia").hide();
    },
    success: (response) => {
    //  console.log(response);
    $('#showmedia').html(response);
    $("#showmedia").show();
    },
    complete:function(response)
    {
      $("#imgloader").hide();
      var selectedItemsArray = $('#selectedGalleryItems').val().split(',');
      $.each(selectedItemsArray, function(index, item) {
          $('[data-media_val="' + item.trim() + '"]').addClass('active').find('span.file-checked-status').show();
      });
    }
  });
}
$('#use_btn').on('click',function(){

  var count = $('.inner.active').length;
  field=$('#field_name').val();
  if(count ==0)
  {
    toastr.error('Please choose image for using')
  }
  if(field=="multiple")
  {
    url=$('#multiinput').data("upload");
    show= $('#show_field').val();
    var gallery_data = $("#selectedGalleryItems").val();
    gallery_data_arr = gallery_data.split(',');
    $("#gallery").val(gallery_data_arr);
    $.ajax({
      type:'post',
      url: url,
      data: {value:gallery_data_arr},
      cache:false,
      beforeSend: function()
      {
        $("#imgloader").show();
      },
      success:function(res)
      {
        $('#'+show).html(res);
        toastr.success('File changed successfully..!');
        $('#cdn-browser-modal').modal('hide');
      },
      complete:function(res)
      {
        $("#imgloader").hide();
      }
    });
  }
  else
  {
    if(count > 1)
    {
      toastr.warning('Your have selected more than 1 image for using here.');
    }
    else
    {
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
        beforeSend: function()
        {
          $("#imgloader").show();
        },
        success:function(res)
        {
          $('#'+show).html(res);
          toastr.success('File changed successfully..!');
          $('#cdn-browser-modal').modal('hide');
        },
        complete:function(res)
        {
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