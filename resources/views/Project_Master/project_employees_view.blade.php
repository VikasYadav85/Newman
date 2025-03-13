@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.swal2-popup{
	display: grid;
    width: 403px;
    height: 278px;
  margin-right: 70%; 
} 
</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title"> 
   <div class="page-title-wrapper">
    <div class="page-title-heading">  
            <div>Employee View </div> 
           </div> 
		 <div class="page-title-actions"> 
           <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
		  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>
        </div>  
       </div>
      </div>   
     <br> 
        
	<div class="tab-content">
	 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	  <div class="main-card mb-3 card">
	   <div class="card-body">  
	    <div class="card-header card-header-tab-animation">
		 <ul class="nav nav-justified">
		  <li class="nav-item">
		   <a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Employee Tab</a></li>
		    <li class="nav-item">
		     <a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Detail Tab</a></li>   
		</ul>
	   </div><!--card-header card-header-tab-animation-->
	   
		      <div class="card-body">
		        <div class="tab-content">  
				  <div class="tab-pane active" id="tab-eg115-0" role="tabpanel"> 
				    <div class="form-row"> 
				     <div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Employee Code</label>
                           <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->emp_code}} "  readonly>  
					   </div>   
                      </div>
					<div class="col-md-4">
                        <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Employee Id</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->emp_id}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Employee Name</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->emp_name}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Address</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->emp_address}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Country</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->country_name}} " readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">City</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->city_name}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Company Mobile No.</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->company_mob_no}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Personal Mobile No.</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->personal_mob_no}} "  readonly>  
					   </div>    
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Email Id</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->email_id}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Gender</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->gender == 1 ? 'male':'female'}} "  readonly>  
					   </div>   
                    </div>
					
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Photo</label>
						  <a href="{{asset('storage/app/'.$get_data->image)}}" data-lightbox="mygallery">
							<img src="{{asset('storage/app/'.$get_data->image)}}" alt="" height="80px" width="70px" class="ml-5"></a>
                       <!--   <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->image}} "  readonly>  -->
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Status</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->status}} "  readonly>  
					   </div>   
                    </div> 
				</div>   
			</div>   
   
    <div class="tab-pane" id="tab-eg115-1" role="tabpanel"> 
     <div class="form-row">
	  <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="location" class="">DOB</label>
		   <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{date('d-m-Y',strtotime($get_data->dob))}} "  readonly>
		  <!--  <input autocomplete="off" required name="location" id="location" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->location : '' }}"  >   -->
	    </div>  
	  </div>
	 <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="bin_number" class="">Hire Date</label>
		  <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{date('d-m-Y',strtotime($get_data->hire_date))}} "  readonly>
	   </div>  
	</div>
	 <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="mininum_order_qty" class="">Leave Date</label>
		 <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{date('d-m-Y',strtotime($get_data->leave_date))}} "  readonly>
	   </div>  
	</div>
	 <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="safety_stock_qty" class="">Location</label>
		 <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->location_name}} "  readonly> 
	   </div>  
	</div>
	     <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2" for="available_stock" class="">Designation</label>
		     <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->position}} "  readonly> 
		   </div>  
		  </div> 
		  <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2" for="available_stock" class="">Department</label>
		     <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->dep_name}} "  readonly> 
		   </div>  
		  </div> 
		  <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2" for="available_stock" class="">Id Proof</label>
		     <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->id_proof ==1 ? 'Passport': ($get_data->id_proof ==2 ? 'Driving License': ($get_data->id_proof ==3 ? 'National Id': 'Aadhar No.' ))}} "  readonly>  
		   </div>  
		  </div> 
		  <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2" for="available_stock" class="">Id Number</label>
		     <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->id_number}} "  readonly> 
		   </div>  
		  </div> 
		  <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2" for="available_stock" class="">Expiry Date</label>
		     <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{date('d-m-Y',strtotime($get_data->expiry_date))}} "  readonly> 
		   </div>  
		  </div> 
		  <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2" for="available_stock" class="">Labor Rate Hourly</label>
		     <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->labour_rate_hourly}} "  readonly> 
		   </div>  
		  </div> 
		   <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2" for="available_stock" class="">Billing Rate Hourly</label>
		     <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->billing_rate_hourly}} "  readonly>    
		   </div>  
		  </div> 
		  
		 </div>
		</div> 
	   </div>  
	  </div>  
	 </div>   
    </div>
   </div>  
  </div>   
 </div> 
  @include('theme_layout/footer')
				 
 <script> 
 
	 var jq = $.noConflict();
	  function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
	 
	    jq(document).ready(function(){
			 jq("#back").click(function(){
		   window.history.back();
	   })
			
	$('#asset_class_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#uom_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#location').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
   });
 
 </script>
   
                

