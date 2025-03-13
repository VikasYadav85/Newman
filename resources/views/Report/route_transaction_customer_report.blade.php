 @include('theme_layout/header')
 @include('theme_layout/nav')
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{
     max-width: 900px;
     overflow-x: auto !important;
     }
	 
	 .scroll_dive{
     max-width: 900px;
     overflow-x: auto !important;
     }
	 
	 .container{
      min-width: 1100px;
     overflow-x: auto !important; 
     }
	 
    </style> 

   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>   
      <div class="app-page-title">
       <div class="page-title-wrapper"> 
        <div class="page-title-heading">
         
	<div> Route Transaction Report    
	  @if(Session::has('successMessage'))
	   <div class="alert  alert-success mt-3" >
	    {{ Session::get('successMessage') }}
		</div>
		@endif
	   </div>
     </div>
							
    <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
      <div class="page-title-actions"> 
        </div> 
         <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu dropdown-menu-right">
           <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link">
               <i class="nav-link-icon lnr-inbox"></i>
               <span>
	           Inbox
               </span>
              <div class="ml-auto badge badge-pill badge-secondary">86</div>
              </a>
            </li>
			
    <li class="nav-item">
     <a class="nav-link">
      <i class="nav-link-icon lnr-book"></i>
        <span>
	       Book
        </span>
       <div class="ml-auto badge badge-pill badge-danger">5</div>
      </a>
    </li>
	
   <li class="nav-item">
    <a class="nav-link">
      <i class="nav-link-icon lnr-picture"></i>
        <span>
	     Picture
        </span>
      </a>
    </li>
	
    <li class="nav-item">
     <a disabled class="nav-link disabled">
      <i class="nav-link-icon lnr-file-empty"></i>
         <span>
	      File Disabled
         </span>
        </a>
       </li>
      </ul>
     </div>
    </div>
   </div>
  </div>        <!--page-title-wrapper-->
</div>          <!--app-page-title-->  

  <div class="main-card mb-3 card">
   <div class="card-body">
    <!-- date filte-->
     <div class="form-row">
    
 <!-- <div class="col-md-6" id="myDatepicker4">
	 <label for="" class="font-weight-bold mb-2"> From Date</label>
		 <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
	</div> -->
 
  <!-- <div class="col-md-6" id="myDatepicker5">
     <label for="" class="font-weight-bold mb-2"> To Date</label>
	  <input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
     </div>							 -->

	</div>
	</br>
   <div class="form-row">
	<div class="col-md-6">
	  <label  class="font-weight-bold mb-2" for="route" class="">Route</label>
		<select class="mb-2 form-control" name="route" id="route_add" > 
    <option></option>
    @foreach( $get_route as $get_routes)
      <option value="{{$get_routes->id}}">{{$get_routes->route_code}}-{{$get_routes->route_name}} </option>
      @endforeach
		</select>
    </div> 
   
	<div class="col-md-6">
	  <label  class="font-weight-bold mb-2" for="customer" class="">Customer</label> 
		<select class="mb-2 form-control" name="customer" id="customer_addss" >   
    
		</select>
    </div> 
	
    </div>
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="#" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
  <br><br>  
  
   <form id="" class="" action="{{route('get_route_transaction_customer_report_excelpdf_export')}}" method="post"> 
    {{ csrf_field() }}
         <input autocomplete="off" name="route1" id="route1" value="s" type="hidden">
         <input autocomplete="off" name="customer1" id="customer1" value="s" type="hidden">
        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		  
        </form>

		<div class="container" id="report_data">
    <table class="table table-bordered data-table">
				<thead>
					<tr>
          <th style="min-width:100px;">Customer Code</th>
						<th style="min-width:100px;">Customer Name</th>
						<th style="min-width:90px;">Credit Limit</th>
						<th style="min-width:140px;">Credit Days</th>
						<th style="min-width:70px;">Utilized CL</th>
						<th style="min-width:70px;">Remaining CL % Of Utilization</th>
						 
					</tr>
				 </thead>
				 <tbody id="tbldata_id">

				</tbody  >
           </table>
      </div>
       
    </div>  
   </div> 
 </div> 
 </div> 
    </div >
			   
	@include('theme_layout/footer')	
  	
  <script>
     var jq = $.noConflict();
     jq(document).ready(function(){ 
      $('#route_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      $('#route_add')[0].sumo.reload(); 
      $("#submit").click(function(){

         var route_id=$('#route_add').val();
        
        var customer_id=$('#customer_addss').val();
        jq('#customer1').val(customer_id);
     
        jq('#route1').val(route_id);

        jq.ajax({
      url: "{{ URL('customer_report_ajax_list') }}"+"/" +customer_id,
      type:"GET",
      success:function(respons) 
          {
           
			 if(respons){ 

				 var data = jQuery.parseJSON(respons); 
				$('#tbldata_id').html(data.html);
				var  no_data= jq('#no_data').text();	
        if(no_data)
				   jq('#export').hide();
				 else
                   jq('#export').show(); 			
			  }  
			
	      }
		});

      });

      

      // route filter

 $("#route_add").change(function(){
var route_id=$('#route_add').val();

jq.ajax({
url: "{{ URL('route_report_ajax_list/') }}"+"/" +route_id,
type:"GET",
success:function(respons) 
  {
  //  alert(respons);
$('#customer_addss').html(respons);
$('#customer_addss').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('#customer_addss')[0].sumo.reload(); 


}
});

});

      // 

      // fromdate
//  $("#fromdate").change(function(){
// var fromdate=$('#fromdate').val();
// // alert(fromdate);
// jq.ajax({
// url: "{{ URL('route_report_ajax_fromdate') }}"+"/" +fromdate,
// type:"GET",
// success:function(respons) 
//   {
//   //  alert(respons);
// $('#customer_addss').html(respons);
// $('#customer_addss').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
// $('#customer_addss')[0].sumo.reload(); 


// }
// });

// });

      // 


      
  
      });


	
</script>
   