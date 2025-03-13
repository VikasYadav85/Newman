		
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list">
         <!--page-title-wrapper-->
  </div>         <!--app-page-title-->        
 			
  <div class="app-page-title" >
    <div class="page-title-wrapper">
     <div class="page-title-heading">
      
    <div>Check Out List</div>
     </div>     <!--page-title-heading-->
         
     <div class="page-title-actions"> 
      <div class="d-inline-block dropdown">
	     <a href="{{route('add_asset_check_out')}}" class="mb-2 mr-2 btn-square btn btn-primary"> <i class="fa fa-plus fa-w-20"></i>Add Check Out</a>
	    </div>
	   </div>         <!--page-title-actions-->

    </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title--> 

  <div class="main-card mb-3 card">
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
       @else
	     <input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">
	   @endif
	 
		  <form method="get" action="{{ route('asset_check_out_list') }}" >
      </form> 
	   <br>  
	   <br>
	 
        <!-- <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
          </div>  -->

          <div class="overflow-visible overflow-x-auto">
            <table class="table table-bordered data-table" style="width:100% !important">
               <thead>
                <tr>
                  <th style="width:80px;">Check Out Code</th>
                  <th style="width:100px;">Asset</th>
                  <th style="width:90px;">Reservation Number</th> 
                  <th style="width:95px;">Employee Check Out To</th> 
                  <th style="width:95px;">Reservation Date</th> 
                  <th style="width:95px;">Check Out Method</th> 
                  <th style="width:95px;">Entered By</th> 
                  <th style="width:90px;">Check Out Type Status</th> 
                  <th style="width:90px;">Return Status</th> 
                  <th style="width:40px;">Action</th> 
                </tr>
               </thead>
               <tbody>  
               </tbody>
            </table>
          </div>    

	</div>       <!--card-body-->


  <div  class="modal fade mt-5"  id="myModal_sales" tabindex="-3" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     	<div class="modal-dialog mt-5 "  role="document">
       	<div class="modal-content " style="width: 1102px; margin-left: 0px;; margin-bottom:80px; padding: 10px;"">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div  class="modal-body" id="sales_body_id"> 
            </div>
        </div>
     	</div>
    	
	</div>
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
  
@include('theme_layout/footer')	
</div>    <!--app-main__outer-->
 <style>
  .align_right{
		text-align: right  !important; 
	 }
	 .align_left{
		text-align: left  !important; 
	 }
 </style>
	  
<script>
 
 var jq = $.noConflict();
  jq(document).ready(function () {
    
    jq(function () {

      jq.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jq('meta[name="csrf-token"]').attr('content')
            }
       })
 
	    const table = jq('.data-table').DataTable({
		    processing: true,
        serverSide: true,
        ajax:{
            url:"{{ URL('ajax_asset_check_out_list/') }}",
            type: 'GET',
            data: function (d){
                d.purchase_number = jq('#purchase_number').val(),
			          d.fromdate = jq('#fromdate').val()
			        }     
            },
        order: [[ 0 , "desc" ]],
	      columns: [
            {data: 'check_out_code', name: 'check_out_code', "class" : "align_left"},
            {data: 'asset', name: 'asset', "class" : "align_left"},
            {data: 'emp_id', name: 'emp_id', "class" : "align_left"},
            {data: 'reservation_no', name: 'reservation_no', "class" : "align_left"},
            {data: 'usage_id', name: 'usage_id', "class" : "align_left"},
            {data: 'enter_name', name: 'enter_name', "class" : "align_left"},
            {data: 'returnable', name: 'returnable', "class" : "align_left"},
            {data: 'status', name: 'status', "class" : "align_left"},
            {data: 'check_out_type_status', name: 'check_out_type_status', "class" : "align_left"},
            {data: 'action', name: 'action'}, 
     	   ]
      });  

      jq("#submit").on('click', function () {
         table.draw();
       });
    });
  });
 </script> 
	  
<script>
var jq = $.noConflict();

jq(document).ready(function(){
	@if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
			if(toster!=''){
			Swal.fire({
			 
			icon: 'success',
			title: ''+toster,
			showConfirmButton: false,
			timer: 2000
			})
			}
			
			{{ Session::forget('successMessage') }}
			
      @elseif(Session::has('alertMessage'))
			var toster=jq('#toster_id').val();
			if(toster != ''){
			Swal.fire({
			 
			icon: 'warning',
			title: ''+toster,
			showConfirmButton: false,
			timer: 4000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif

    $(document).on('click', '.get_edit_id', function(e) { 
            e.preventDefault();
             var reson=(this.id); 
             
		      jq.ajax({
		       url: "{{ URL('print_check_out/') }}"+"/" +reson,       
               type:"GET",
             
					 success: function (responce) {
                        var data = jQuery.parseJSON(responce);
						
				        $('#sales_body_id').html(data.html);
                    }
                 });
            });

          //  jq("#popup_id").click(function(){  
       $(document).on('click', '.b_hide', function(e) {
			  
			   jq('.b_hide').hide();
              
			 });

      // function printpage() {
        //Get the print button and put it into a variable
      //  var printButton = document.getElementById("popup_id");
        //Set the print button visibility to 'hidden' 
      //  printButton.style.visibility = 'hidden';
        //Print the page content
      //  window.print()
      //  printButton.style.visibility = 'visible';
  //  }

});
</script>	

