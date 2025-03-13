@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
</style>
 
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	    <div>  
		 {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
	       Maintenance Request
	    </div> 
	</div>
		
	<div class="page-title-actions">
     <div class="d-inline-block dropdown">
	   <a href="{{route('asset_maintenance_request_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a></div>

	   </div>
    </div>   <!--page-title-wrapper-->
   </div>     <!--app-page-title-->

						 
        <div class="tab-content">
	     
           <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	       <div class="main-card mb-3 card">
		   <div class="card-body">
		   <form id="checked_date" class="" onsubmit="return checkForm(this);" action="{{ route('asset_maintenance_request_store') }}" method="post" enctype="multipart/form-data">
	        {{ csrf_field() }}
			
			
			<div class="page-title-heading text-white "><h4 style="background:#5bb6e6;"> Inspections Details</h4></div>	
	       <div class="form-row">   
		   <div class="col-md-4">
		  <div class="position-relative form-group">
	     <label for="time_in" class="ml-2 font-weight-bold">Maintainance Request No<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="125" class="mb-2 form-control" name="maintainance_request" id="maintainance_request" value="{{$last_code}}" type="text" autocomplete="off" required readonly> 
	    </div>
	   </div>  

		   <div class="col-md-4">
		  <div class="position-relative form-group">
	     <label for="time_in" class="ml-2 font-weight-bold">Time In<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="125" class="mb-2 form-control" name="time_in" id="time_in" value="" type="time" autocomplete="off" required> 
	    </div>
	   </div>  

	   <div class="col-md-4" id="valid_from1">
		   <div class="position-relative form-group">
			<label for="valid_from" class="ml-2 font-weight-bold">Time Out<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="25" name="time_out" id="time_out" placeholder="" type="time" value="" class="form-control" autocomplete="off" required>
			 
		  </div>
		</div>
		
		<div class="col-md-4" id="valid_to1" >
		   <div class="position-relative form-group">
			<label for="valid_to" class="ml-2 font-weight-bold">Call Duratiion<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="25" name="call_duration" id="call_duration" placeholder="" type="text" value="" class="form-control" autocomplete="off" required>
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
		  </div>
		</div>
	   </div> 
       <div class="container" id="all_data">
		 <div class="page-title-heading text-white"><h4 style="background:#5bb6e6;" >Customer Details</h4></div>
		 <div class="form-row">
		 @include('Common_dropdown.commonDropdown', ['type' => 'customer', 'customerdata' => $customer_data])
            
			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Address<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 <input maxlength="25" name="address" id="address" placeholder="" type="text" value="" class="form-control" autocomplete="off" required>
			  </div>
            </div>
			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Country<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 <input maxlength="25" name="time_out" id="time_out" placeholder="" type="text" value="" class="form-control" autocomplete="off" required>
			  </div>
            </div>

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">City<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 <input maxlength="25" name="time_out" id="time_out" placeholder="" type="text" value="" class="form-control" autocomplete="off" required>
			  </div>
            </div>

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Contact Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
				 <input maxlength="25" name="contanct_no" id="contanct_no" placeholder="" type="text" value="" class="form-control" autocomplete="off" required>
			  </div>
            </div>

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Email<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 <input maxlength="25" name="email" id="email" placeholder="" type="text" value="" class="form-control" autocomplete="off" required>
			  </div>
            </div>

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Technician Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 <input maxlength="25" name="time_out" id="time_out" placeholder="" type="text" value="" class="form-control" autocomplete="off" required>
			  </div>
            </div>

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Technician Comment<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 <input maxlength="25" name="time_out" id="time_out" placeholder="" type="text" value="" class="form-control" autocomplete="off" required>
			  </div>
            </div>

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Show On Map</label></br>
				<i class='fas fa-map-marker-alt' style='font-size:40px; color:red; margin-left: 50px;' > </i>
			  </div>
            </div>
		</div>  

		<div class="page-title-heading text-white"><h4 style="background:#5bb6e6;" >Asset Details</h4></div>
		 <div class="form-row">
          
		 <div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Asset Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
				 <input maxlength="25" name="asset_code" id="asset_code" placeholder="" type="text" value="" class="form-control" autocomplete="off" required>
			  </div>
            </div> 

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Model Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 <input maxlength="25" name="model_number" id="model_number" placeholder="" type="text" value="" class="form-control" autocomplete="off" required>
			  </div>
            </div>
			

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Serial Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 <input maxlength="25" name="serial_number" id="serial_number" placeholder="" type="text" value="" class="form-control" autocomplete="off" required>
			  </div>
            </div>

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
			  <label for='cat_region' class='ml-2 font-weight-bold' type='text'><i class='fas fa-qrcode qrcode' aria-hidden='true'> View QR Code </i></label>
          </br>
             <i  class='fa fa-qrcode'  style='font-size:45px'  type='text'> </i>
			  </div>
            </div>
       </div>  

	 	<div class="page-title-heading text-white"><h4 style="background:#5bb6e6; padding: 8px 3px 8px 10px;" >Ticket</h4></div>
		<label for="cat_region" class="ml-2 font-weight-bold">Do you want to generate BD ticket?</label>
		<div class="form-row">	<!--form-row open-->	
           	<div class="col-md-2"  id="">
			  	<div class="position-relative form-group">
				<br>
                <input type="radio" id="bd_ticket" name="any_bd_ticket" value="1" class="ml-3 yes_any_bd_ticket">
				<label >Yes</label><br> 
				<input type="radio" id="bd_ticket" name="any_bd_ticket" value="2" class="ml-3 no_any_bd_ticket">
			    <label >No</label><br>
             	</div>
            </div>

				<!--ticket_bd_yes div open-->	
			<div class="col-md-3 ticket_bd_yes"  id="" style="display:none;" >
			<div class="position-relative form-group">
				<label for="price_applied_on" class="ml-2 font-weight-bold">Ticket Type</label>
				<select class="mb-2 form-control " name="ticket_type" id="ticket_type" > 
					  <option></option> 
					   
				       <option value="BD">BD</option>  
		    	  </select> 
				</div>
            </div>

			<div class="col-md-3 ticket_bd_yes"  id="" style="display:none;">
			<div class="position-relative form-group">
				<label for="price_applied_on" class="ml-2 font-weight-bold">Ticket Number</label>
				<input maxlength="25" name="maintainance_request_ticket_no" id="maintainance_request_ticket_no" placeholder="" type="text" value="{{$maintenance_bd_last_code}}" class="form-control" autocomplete="off" readonly>
				</div>
            </div>

			<div class="col-md-3 ticket_bd_yes"  id="" style="display:none;">
				<div class="position-relative form-group">
				<label for="price_applied_on" class="ml-2 font-weight-bold">Ticket Date</label>
				<input maxlength="25" name="ticket_date" id="ticket_date" placeholder="" type="date" value="" class="form-control" autocomplete="off" >
				</div>
            </div>
			<div class='col-md-3 ticket_bd_yes'  id='' style='display:none;'>
				<div class='position-relative form-group'>
				<label for='price_applied_on' class='ml-2 font-weight-bold'>Complaint</label>
				<input maxlength='25' name='complaint' id='complaint' placeholder='' type='text' value='' class='form-control' autocomplete='off' >
			     <input maxlength='25' name='technician_id' id='technician_id'  type='hidden'  class='form-control' autocomplete='off' required value='{{$login_user->id}}' readonly>
         	</div>
            </div>
			 
			 
				<div class='col-md-3 ticket_bd_yes'  id='' style='display:none;'>
				<div class='position-relative form-group'>
				<label for='price_applied_on' class='ml-2 font-weight-bold'>Status</label>
				<input maxlength='25' name='status' id='status' placeholder='Pending' type='text' value='Pending' class='form-control' autocomplete='off' readonly >
				</div>
            </div>

				<!--ticket_bd_yes div close-->
        </div>  <!--form-row close-->

	   <div class="page-title-heading text-white"><h4 style="background:#5bb6e6;" >Check List </h4></div>
		 <div class="form-row">
           <div class="col-md-4">
				<div class="position-relative form-group">
				<label for="price_applied_on" class="ml-2 font-weight-bold">Asset Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				<input maxlength="25" name="asset_number" id="asset_number" placeholder="" type="text" value="" class="form-control" autocomplete="off" required>
				</div>
			</div> 
      </div>  

</div>
      <div class="page-title-heading text-white"><h4 style="background:#5bb6e6;"> Asset Condition</h4></div>
        <div class="form-row">
		@php
		 $img= request()->route('id');
		@endphp
		 @if($img!='')
		 @if($get_data->before_service_image!='')		
	      <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="before_service_image" class="">Before Service Image</label>
	         <a class="image-link" href="{{asset('storage/app/'.$get_data->before_service_image)}}">View image</a>
	          <input  maxlength="250"  name="before_service_image" id="before_service_image" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
          </div>
	    @else		
         <div class="col-md-4">
	      <div class="position-relative form-group">
	       
	       
		    <label class="font-weight-bold mb-2" for="before_service_image" class="">Before Service Image is not uploaded</label>
	        <input  maxlength="250"  name="before_service_image" id="before_service_image" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>  
	      </div>
	     @endif
        @else
	     <div class="col-md-4">
	      <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="before_service_image" class="">Before Service Image</label> 
		    <input  maxlength="250"  name="before_service_image" id="before_service_image" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
	      </div>	
	     @endif 
		 
		 
		 
		 @php
		 $img= request()->route('id');
		@endphp
		 @if($img!='')
		 @if($get_data->after_service_image!='')		
	      <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="after_service_image" class="">After Service Image</label>
	         <a class="image-link" href="{{asset('storage/app/'.$get_data->after_service_image)}}">View image</a>
	          <input  maxlength="250"  name="after_service_image" id="after_service_image" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
          </div>
	    @else		
         <div class="col-md-4">
	      <div class="position-relative form-group">
	       
	       
		    <label class="font-weight-bold mb-2" for="after_service_image" class="">After Service Imagee is not uploaded</label>
	        <input  maxlength="250"  name="after_service_image" id="after_service_image" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>  
	      </div>
	     @endif
        @else
	     <div class="col-md-4">
	      <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="after_service_image" class="">After Service Image</label> 
		    <input  maxlength="250"  name="after_service_image" id="after_service_image" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
	      </div>	
	     @endif 
		 
		 
		 @php
		 $img= request()->route('id');
		@endphp
		 @if($img!='')
		 @if($get_data->asset_working_image!='')		
	      <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="asset_working_image" class="">Asset Working Image</label>
	         <a class="image-link" href="{{asset('storage/app/'.$get_data->asset_working_image)}}">View image</a>
	          <input  maxlength="250"  name="asset_working_image" id="asset_working_image" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
          </div>
	    @else		
         <div class="col-md-4">
	      <div class="position-relative form-group">
	       
	       
		    <label class="font-weight-bold mb-2" for="asset_working_image" class="">Asset Working Image is not uploaded</label>
	        <input  maxlength="250"  name="asset_working_image" id="asset_working_image" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>  
	      </div>
	     @endif
        @else
	     <div class="col-md-4">
	      <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="asset_working_image" class="">Asset Working Image</label> 
		    <input  maxlength="250"  name="asset_working_image" id="asset_working_image" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
	      </div>	
	     @endif 
		 
		 @php
		 $img= request()->route('id');
		@endphp
		 @if($img!='')
		 @if($get_data->customre_singnature!='')		
	      <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="customre_singnature" class="">Customer Signature</label>
	         <a class="image-link" href="{{asset('storage/app/'.$get_data->customre_singnature)}}">View image</a>
	          <input  maxlength="250"  name="customre_singnature" id="customre_singnature" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
          </div>
	    @else		
         <div class="col-md-4">
	      <div class="position-relative form-group">
	       
	       
		    <label class="font-weight-bold mb-2" for="customre_singnature" class="">Customer Signature is not uploaded</label>
	        <input  maxlength="250"  name="customre_singnature" id="customre_singnature" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>  
	      </div>
	     @endif
        @else
	     <div class="col-md-4">
	      <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="customre_singnature" class="">Customer Signature</label> 
		    <input  maxlength="250"  name="customre_singnature" id="customre_singnature" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
	      </div>	
	     @endif 
		    
		 <div class="col-md-12 ">
		   <div class="position-relative form-group">
			  <label for="" class="ml-2 font-weight-bold">Any Comment</label>
			   <textarea name="any_comment" id="any_comment" placeholder=""  class="form-control" autocomplete="off" style="height: 130px;"></textarea>
			</div>
		 </div>
	 </div> 
		
		 <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content" 
    style="margin-top: 130px; width:650px; height: 350px;">
        <div class="modal-header">
		<button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div id="map-body" class="modal-body">
          <p>Some text in the modal.</p>
        </div>
        <div class="modal-footer">
        </div>
      </div>
      
    </div>
  </div>
	   
        <div class="full-width-box text-center">
        @if(request()->route('id'))
         <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
		@else 
	     <button name="btnsubmit" id="save_button"   class="mt-3 btn btn-primary btn-lg submit"  >Save</button>
		@endif
	     <a href="{{route('asset_maintenance_request_list')}}"  class="mt-3 btn btn-secondary ml-2 btn-lg">Cancel</a>
        </div>
       </form>
     <span>
     </span>
      </div> 
     </div>
    </div> <!--tab-pane tabs-animation fade show active-->
   </div> <!--tab-content-->
  </div> <!--app-main__inner-->
 @include('theme_layout/footer') 
     
       
<script>
 
    var jq = $.noConflict();
	 
	 
    jq(document).ready(function(){
		
		  $('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  $('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  $('#ticket_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});


		// On time out select
		$("#time_out").change(function(){


		var timeOfCall = $('#time_in').val();
        var timeOfResponse = $('#time_out').val();
        var hours = timeOfResponse.split(':')[0] - timeOfCall.split(':')[0];
        var minutes = timeOfResponse.split(':')[1] - timeOfCall.split(':')[1];

		minutes = minutes.toString().length<2?'0'+minutes:minutes;
		if(minutes<0){ 
			hours--;
			minutes = 60 + minutes;
		}
		hours = hours.toString().length<2?'0'+hours:hours;
		$('#call_duration').val(hours + ':' + minutes);

		});
           
		   @if(count($customer_data)<=1)
		    var customer_id=$("#customer").val();
            get_customer_asset_request(customer_id);  
		   @endif

          $("#customer").change(function(){
			   	var customer_id=$("#customer").val();
                get_customer_asset_request(customer_id);
             });
     
		function get_customer_asset_request(customer_id){
			var edit_id=0;
		   jq.ajax({
					url: "{{ URL('get_customer_asset_request/') }}"+"/" +customer_id,
					type:"GET",
                  success:function(respons)
					{
						var data = jQuery.parseJSON(respons);
						$('#all_data').html(data.html);
						$(".yes_any_bd_ticket").click(function(){
						$(".ticket_bd_yes").show();
						});
						$(".no_any_bd_ticket").click(function(){
						$(".ticket_bd_yes").hide();
						});

		  				$('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  				$('#ticket_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						  @if(count($customer_data)<=1)
								var customer_id=$("#customer").val();
								get_customer_asset_request(customer_id);  
							@endif
						$("#customer").change(function(){
						var customer_id=$("#customer").val();

						get_customer_asset_request(customer_id);
								
						});

						var customer_latitude=$("#customer_latitude").val();
						var customer_longitude=$("#customer_longitude").val();

						myMap(customer_latitude,customer_longitude)
                        
						  $("#checkbox").change(function(){
								if($(this).prop("checked") == true){
								  
								}else{
								    
								}
							});  
					 }
			});
			
			
		}
		   
			//On Any BD Ticket "yes" radio check
			$(".yes_any_bd_ticket").click(function(){
			   $(".ticket_bd_yes").show();
			   });
	 
		// On Any BD Ticket "no" radio check
		$(".no_any_bd_ticket").click(function(){
           $(".ticket_bd_yes").hide();
         	});

	 
    
	function fun_change_item_plan(){
	var material =$("#material_id").val();
	    if(material=='')
		 	   {
					Swal.fire({
					icon: 'error',
					title: 'Please Select Material',
					})
              }
            else{
				  get_material_plan_price(material);
                }
    }

	function get_material_plan_price(material){
		  var edit_id=0;
		 jq.ajax({
					url: "{{ URL('pricing_get_price_plan/') }}"+"/" +material+"/"+edit_id,
					type:"GET",

                    success:function(respons)
					{
						if(respons){
							$('#save_button').prop("disabled", false);
								
							jq('#dynmic_row').html(respons);
						}
						else{
                            $('#save_button').prop("disabled", true);
						 }
					}
			   });
	}
  
		/* function get_route(sub_region){
			var edit_id=0;
		   jq.ajax({
					url: "{{ URL('pricing_get_route/') }}"+"/" +sub_region+"/" +edit_id,
					type:"GET",

					success:function(respons)
					{
				
						jq('#route_id').html(respons);
						$('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		                $('#route_id')[0].sumo.reload(); 
						$(".route_div").show();
					
		    	}
			});
		} */
		
		 
	});


function myMap(lat,long) {
	
var mapProp= {
  center:new google.maps.LatLng(lat,long),
  zoom:10,
};
var map = new google.maps.Map(document.getElementById("map-body"),mapProp);
}

</script>

<script src="https://maps.googleapis.com/maps/api/js?key=&callback=myMap"></script>
 