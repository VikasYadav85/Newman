@include('theme_layout/header')
@include('theme_layout/nav')	
@php
	$row1 = date("d-m-Y", strtotime($get_viewdata->reservation_date));
    $row2 = date("d-m-Y", strtotime($get_viewdata->check_out_date));
    $row3 = date("d-m-Y", strtotime($get_viewdata->resev_return_date));
	  $row4 = date("d-m-Y", strtotime($get_viewdata->check_in_date)); 
	    $row5 = date("d-m-Y", strtotime($get_viewdata->entered_date)); 
		  if($get_viewdata->usage_id=='1'){
			 	$site_name = 'Job Site';
				$lable_name = 'Site';
				$value_name = $get_viewdata->site_code .' - '. $get_viewdata->site_name;
			   }
			   else if($get_viewdata->usage_id=='2'){
			 	$site_name = 'Employee';
				$lable_name = 'Employee';
				$value_name = $get_viewdata->em_code .' - '. $get_viewdata->em_name;
			 }else{
			    if($get_viewdata->usage_id=='3')
			 	$site_name = 'Customer';
				$lable_name = 'Customer';
				$value_name = $get_viewdata->customer_code .' - '. $get_viewdata->customer_name;
			  }
			  
@endphp

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
       
		<div>View Check In  
		</div>
	</div> <!--page-title-heading-->
	
		<div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>  
    </div>   
   </div>     <!--page-title-wrapper-->
 </div>    <!--app-page-title-->       

        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
	       <div class="card-body">
		    <form class="">
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Check In Number: </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_viewdata->check_in_code }}"  class="form-control">
	          </div>
	         </div>
			 </div>	  
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Check Out Number: </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_viewdata->check_out_code }}"  class="form-control">
	          </div>
	         </div>
			 </div>	 
			
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Reservation No: </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_viewdata->asset_reservation_code }}"  class="form-control">
	          </div>
	         </div>
			 </div>	 

			  @if($get_viewdata->reservation_date!='')  
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Reservation Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$row1}}"  class="form-control">
	          </div>
	         </div>
			 </div>	
			 @else
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Reservation Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value=""  class="form-control">
	          </div>
	         </div>
			 </div>	

			 @endif
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset:</label>
               </div>
	         </div>
			 <div class="col-md-8"> 
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_viewdata->asset_code}} - {{$get_viewdata->asset_description}}"  class="form-control">
	          </div>
	         </div>
			 </div>  
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Check Out Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$row2}}"  class="form-control">
	          </div>
	         </div>
			 </div>  
			 
					
					
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Customer/Employee/Site:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$site_name}}"  class="form-control">
	          </div>
	         </div>
			 </div>  

			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">{{$lable_name}}:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$value_name}}"  class="form-control">
	          </div>
	         </div>
			 </div>  
			 
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Expected Return Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$row3}}"  class="form-control">
	          </div>
	         </div>
			 </div>  

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Employee Check In To:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_viewdata->emp_code}} - {{$get_viewdata->emp_name}}"  class="form-control">
	          </div>
	         </div>
			 </div>  
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Check In Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$row4}}"  class="form-control">
	          </div>
	         </div>
			 </div>  
             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Check in Note:</label>  
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<textarea id="w3review" name="w3review" rows="5" cols="101" readonly="readonly" >{{$get_viewdata->check_in_note}}</textarea>	
              </div>
	         </div>
			 </div> 

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="reservation_type" class="">Status</label>
	      </div>
			 </div> 	   
	    <div class="col-md-8">
	   <div class="position-relative form-group">
	     <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_viewdata->status}}"  class="form-control">	        
      </div>
     </div>
    </div> 

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered By:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_viewdata->first_name}} {{$get_viewdata->last_name}}"  class="form-control">
	          </div>
	         </div>
			 </div> 
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$row5}}"  class="form-control">
	          </div>
	         </div>
			 </div>		   
       </form>
      </div> <!--card-body-->
     </div> <!--main-card mb-3 card-->
    </div> <!--tab-pane tabs-animation fade show active-->
   </div> <!--tab-content-->
  </div> <!--app-main__inner-->
 @include('theme_layout/footer')
</div> <!--app-main__outer-->

<script>
var jq = $.noConflict();
jq(document).ready(function(){
		 jq("#back").click(function(){
	  window.history.back();
		}) 
});
</script>