$.ajaxSetup({

      headers: {

          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

      }

  });
$('#user_search').on('keyup',function(){
     search_key=this.value;
     var url=$(this).data("url");
     $.ajax({
        type:'post',
        url: url,
        data: {key:search_key},
        cache:false,
      success: (res) => {
        $('#userSearch').show();
        $('#userSearch').html(res);          
        },
        
    });
 });
function getUser(val){
    id=$('#user'+val).data("id");
    val=$('#user'+val).text();
    $('#user_search_id').val(id);
    $('#user_search').val(val);
    $('#userSearch').hide();   
    
}