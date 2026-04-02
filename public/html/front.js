$.ajaxSetup({

      headers: {

          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

      }

  });
$('#search_city').on('keyup',function(){
     search_key=this.value;
     var url=$(this).data("url");
     $.ajax({
        type:'post',
        url: url,
        data: {key:search_key},
        cache:false,
      success: (res) => {
        $('.citysearch').html(res);          
        },
        
    });
 });
 $('#search_city_front_lp').on('keyup',function(){
  search_key=this.value;
  url=$(this).data("url");
  $.ajax({
   type:'post',
   url: url,
   data: {key:search_key},
   cache:false,
   success: (res) => 
   {
     $('.citysearchfront').show();
     $('.citysearchfront').html(res);          
   },
     
 });
});

$('#search_city_front_mb').on('keyup',function(){
  search_key=this.value;
  url=$(this).data("url");
  $.ajax({
   type:'post',
   url: url,
   data: {key:search_key},
   cache:false,
   success: (res) => 
   {
    $('.citysearchfront').show();
    $('.citysearchfront').html(res);            
   },
     
 });
});
$('#mbsearch_city').on('keyup',function(){
     search_key=this.value;
     url=$(this).data("url");
     $.ajax({
      type:'post',
      url: url,
      data: {key:search_key},
      cache:false,
      success: (res) => {
        $('#mbcitysearch').html(res);          
        },
        
    });
 });
