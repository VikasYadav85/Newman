@include('theme_layout/header')
@include('theme_layout/nav')	
@php
	$row1 = date("d-m-Y", strtotime($get_viewdata->reservation_date));
    $row2 = date("d-m-Y", strtotime($get_viewdata->check_out_date));
    $row3 = date("d-m-Y", strtotime($get_viewdata->resev_return_date)); 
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

			 if($get_viewdata->check_out_type=='1'){
				$without_type ='Without Reservation';
			 }else{
				$without_type ='With Reservation';
			 }
			 
@endphp

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
       
		<div>View Check Out  
		</div>
	</div> <!--page-title-heading-->
	
		<div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		    @if($get_viewdata->check_out_type_status=="Pending")  
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6"> 
					<a href="{{ URL::to('checkout_approved/'.$get_viewdata->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div> 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div> 
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
		@endif
		 </div>  
    </div>   
   </div>     <!--page-title-wrapper-->
 </div>    <!--app-page-title-->       

        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
	       <div class="card-body">
		    <!--start reson-->					
	  <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header">
          
          <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
         
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
									   <!--start region form-->
                                
		  <div class="container" id="region_body_id">
		  
		  <form id="" class="" action="{{ route('rejected_checkout') }}" method="post">
			{{ csrf_field() }}   
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="load_id" name="load_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Write Reason For Rejected</label>
			  <Textarea maxlength="120" name="reason_name" id="reason_name" required placeholder="" type="text" value="" class="form-control"></Textarea>
			  	 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div>        	   
		   <!--form-row-->		   								
		    <center>
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"  class="mt-3 btn btn-primary btn-lg">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>			
		    </center>
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->                   
			<!--end reson -->	
		    <form class="">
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
			    <label for="fname" class="font-weight-bold mb-2">Check Out Method: </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$without_type}}"  class="form-control">
	          </div>
	         </div>
			 </div>
			 
			 	
		@if($get_viewdata->check_out_type=='2')
			  <form class="">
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
			@if($get_viewdata->check_out_type=='1')
				<div class="row">
				<div class="col-md-2">
				<div class="position-relative form-group">
				<label for="warehouse" class="font-weight-bold mb-2">Asset Tag:</label>
				</div>
				</div>
				<div class="col-md-8">
					<div class="position-relative form-group">
					<input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_viewdata->asset_tag}}"  class="form-control">
				</div>
				</div>
				</div>  
 		   @endif
			 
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
			   <label for="warehouse" class="font-weight-bold mb-2">Employee Check Out To:</label>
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
			   <label for="warehouse" class="font-weight-bold mb-2">Check Out Note:</label>  
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<textarea id="w3review" name="w3review" rows="5" cols="101" readonly="readonly" >{{$get_viewdata->check_out_note}}</textarea>	
              </div>
	         </div>
			 </div> 

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="reservation_type" class="">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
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

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Check Out Type Status:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_viewdata->check_out_type_status}}"  class="form-control">
	          </div>
	         </div>
			 </div>	

	 @if($get_viewdata->check_out_type_status=="Approved" && $get_viewdata->check_out_type=="1") 
	 	 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Approved By:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_viewdata->f_name}} {{$get_viewdata->l_name}}"  class="form-control">
	          </div>
	         </div>
			 </div>

			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Approved Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
               <input name="remark" readonly id="remark" placeholder="" type="text" class="form-control check_req" value="<?php if(isset($get_viewdata->approved_date)) echo date('d-M-Y H:i:s',strtotime($get_viewdata->approved_date)); else echo date("Y-m-d H:i:s"); ?>"> 
	          </div>
	         </div>
			 </div> 
	   @endif

	     @if($get_viewdata->check_out_type_status=="Rejected" && $get_viewdata->check_out_type=="1")   

		 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Rejected By:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_viewdata->user_name}} {{$get_viewdata->la_name}}"  class="form-control">
	          </div>
	         </div>
			 </div>

			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Rejected Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
               <input name="remark" readonly id="remark" placeholder="" type="text" class="form-control check_req" value="<?php if(isset($get_viewdata->cancel_date)) echo date('d-M-Y H:i:s',strtotime($get_viewdata->cancel_date)); else echo date("Y-m-d H:i:s"); ?>"> 
	          </div>
	         </div>
			 </div> 

			   <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Rejected Reason:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
               <input name="remark" readonly id="remark" placeholder="" type="text" class="form-control check_req" value="{{$get_viewdata->reject_reson}}"> 
	          </div>
	         </div>
			 </div> 
 
	   @endif	   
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

<script>
   var jq = $.noConflict(); 
   jq(document).ready(function(){
			 jq("#back").click(function(){
				   window.history.back();
			   }) 
			
	  jq("#submit").click(function(){  
		var reason_name = jq('#reason_name').val(); 
        if(reason_name == null || reason_name == ''){
            Swal.fire({
				  icon: 'error',
				  title: 'Please Enter Rejection Reason !', 
				})
        }  
	});

			});
</script> 