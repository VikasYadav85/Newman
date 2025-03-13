		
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
      
    <div>Check In List</div>
     </div>     <!--page-title-heading-->
         
     <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	     <a href="{{route('asset_check_in')}}" class="mb-2 mr-2 btn-square btn btn-primary"> <i class="fa fa-plus fa-w-20"></i>Add Check In</a>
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
	 
		 <form method="get" action="{{ route('asset_check_in_list') }}" >
    
	</form> 
	 <br>
	 <br>
	  
          <div class="overflow-visible overflow-x-auto">
            <table class="table table-bordered data-table" style="width:100% !important">
             <thead>
              <tr>
                <th style="width:80px;">Check In No.</th>
                <th style="width:100px;">Check In Date</th>
                <th style="width:90px;">Check Out No.</th> 
                <th style="width:95px;">Reservation No.</th> 
                <th style="width:95px;">Asset</th> 
                <th style="width:90px;">Employee Check In To</th> 
                <th style="width:90px;">Status</th> 
                <th style="width:40px;">Action</th> 
              </tr>
             </thead>
             <tbody>  
             </tbody>
            </table>
          </div>       

	</div>       <!--card-body-->
	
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
            url:"{{ URL('ajax_asset_check_in_list/') }}",
            type: 'GET',
            data: function (d){
                d.purchase_number = jq('#purchase_number').val(),
			          d.fromdate = jq('#fromdate').val()
			        }     
            },
        order: [[ 0 , "desc" ]],
	      columns: [
            {data: 'check_in_code', name: 'check_in_code', "class" : "align_left"},
            {data: 'check_in_date', name: 'check_in_date', "class" : "align_left"},
            {data: 'check_out_code', name: 'check_out_code', "class" : "align_left"},
            {data: 'reservation_no', name: 'reservation_no', "class" : "align_left"},
            {data: 'asset', name: 'asset', "class" : "align_left"},
            {data: 'emp_id', name: 'emp_id', "class" : "align_left"},
            {data: 'status', name: 'status', "class" : "align_left"},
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

});
</script>	

