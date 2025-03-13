 
@include('theme_layout/header')
@include('theme_layout/nav')

<style>
.righttext {display:block; width:x; height:y; text-align:right;}
.desinput {
    border: none;
    background-color: transparent;
    resize: none;
    outline: none;
	max-width: 30px;  
}
.switch {
  position: relative;
  display: inline-block;
  width: 35px;
  height: 20px;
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
  height: 13px;
  width: 13px;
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
  -webkit-transform: translateX(13px);
  -ms-transform: translateX(13px);
  transform: translateX(13px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 17px;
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
			Reservation 
	 </div>
	</div>  <!--page-title-heading-->
          
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
   <a href="{{route('asset_reservation_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>  <!--d-inline-block dropdown-->
	</div>  <!--page-title-actions-->
 </div>  <!--page-title-wrapper-->
  </div>   <!--app-page-title-->   
					 
  <div class="tab-content">
 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('asset_reservation_save') }}" method="post">
			{{ csrf_field() }}
   <div class="mb-3 card">
		 
	<div class="card-body">
	  <div class="tab-content">
	 <div class="form-row">
	  <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="asset_reservation_code" class="ml-2 font-weight-bold">Reservation<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
		<input name="asset_reservation_code" id="asset_reservation_code" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->asset_reservation_code : $last_code}}" readonly="readonly" autocomplete="off" required> 
		 
		</div>
	</div>
     
	
	 <div class="col-md-4">  
	 <div class="position-relative form-group"> 
	 
	 <label for="asset_id">Asset<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
	 
		@if(request()->route('id'))
		 <input  name="asset_id" id="asset_id" type="text" value="{{$assetdata[0]->asset_code}}-{{$assetdata[0]->asset_description}}" class="form-control check_req" readonly> 
	 <input  name="asset_id_hi" id="asset_id_hi" type="hidden" value="{{$assetdata[0]->id}}" class="form-control check_req" readonly> 
	 
			@else
			<select class="mb-2 form-control asset" name="asset_id" id="asset_id" required > 
			<option value=""> </option>
			@foreach($asset as $asset) 
			<option value="{{$asset->id}}">{{$asset->asset_code}}-{{$asset->asset_description}}</option>
			 @endforeach
			</select> 
			@endif
		 
	  </div>  
	  </div> 
	  
	  
	<div class="col-md-4" style="display: none" id="asset_div">  
	 <div class="position-relative form-group"> 
	  <label for="asset_tag_id"  >Asset Tag</label>  
		 
		 <input   name="asset_tag_id" id="asset_tag_id" placeholder="" type="text" value="{{ request()->route('id') ? $assetdata[0]->asset_tag_id : ''}}" class="form-control check_req" readonly> 
		 <!-- <input name="asset_tag_id" id="asset_tag_id" placeholder="" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->asset_tag_id : ''}}" autocomplete="off" disabled="true" required> -->
	  </div>  
	  </div> 


 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="reservation_type" class="">Reservation Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> <select class="mb-2 form-control check_req" name="reservation_type" id="reservation_type" required>  
	    @if(request()->route('id')) 												
	            <option>   </option>
	            <option {{ $get_data->reservation_type == 'Returnable' ? 'selected' : '' }} value ="Returnable">Returnable</option>
	            <option {{ $get_data->reservation_type == 'Non-Returnable' ? 'selected' : '' }}   value="Non-Returnable">Non-Returnable</option>                                            
	         @else 
	            <option>   </option>
	            <option value ="Returnable">Returnable</option>
	            <option  value="Non-Returnable">Non-Returnable</option>  
	         @endif	 
	   </select>
      </div>
     </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="remark" class="ml-2 font-weight-bold">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
		<input name="remark" id="remark" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->remark : ''}}" autocomplete="off" required> 
		 
		</div>
	</div>
	  </div> 
	  
	  <br> 
	 <div class="form-row">	 
	  <label for="usage" style="margin-right: 0px;" class="col-md-1 font-weight-bold">Usage: </label>
	 
	 @if(request()->route('id'))
	 <input type="radio" id="site_id" name="usage"  {{($get_data->usage==1) ? 'checked': ''}} value="1"> 
	 <label for="address" style="margin-right: 0px;" class="col-md-1 font-weight-bold" class="radio-inline">Job Site</label> 
	   
	  
	 <input type="radio" id="employee_id" name="usage" {{($get_data->usage==2) ? 'checked': ''}} value="2"> 
	 <label for="country" style="margin-right: 0px;" class="col-md-1 font-weight-bold">Employee</label> 
	  

	<input  type="radio" id="customer_id" name="usage"  {{($get_data->usage==3) ? 'checked': ''}}  value="3"> 
    <label for="city" class="col-md-0px font-weight-bold"> Customer</label>
		 @else

	 <input type="radio" id="site_id" name="usage" value="1"> 
	 <label for="address" style="margin-right: 0px;" class="col-md-1 font-weight-bold" class="radio-inline">Job Site</label> 
	  
	 <input type="radio" id="employee_id" name="usage" value="2">  
	 <label for="country" style="margin-right: 0px;" class="col-md-1 font-weight-bold">Employee</label> 	  

	 <input  type="radio" id="customer_id" name="usage" value="3"> 
	 <label for="city" class="col-md-0px font-weight-bold"> Customer</label> 
		 @endif
		 </div> 
      <br>
		 
    <input id="sites"  type="hidden" name="site_names"  value="{{$get_data->site_id ?? ''}}"> 
    <input  id="employees" type="hidden" name="employee_names"  value="{{$get_data->employee_id ?? ''}}"> 
    <input  id="customers" type="hidden" name="customer_names"  value="{{$get_data->customer_id ?? ''}}"> 
		 
		 <div class="form-row" >
		  
   <div class="col-md-4" style="display: none" id="site_div">  
	  <div class="position-relative form-group"> 
	  <label for="asset_id">Site</label>  
	 <select class="mb-2 form-control"  name="site_id" id="sites_id"> 
		<option value=""> </option>
		  
		@if(request()->route('id'))
		   
		@for($i=0 ; $total_site>$i; $i++)
			<option {{$get_site[$i]->id == $get_data->site_id ? 'selected' : '' }} value="{{$get_site[$i]->id}}" >{{$get_site[$i]->site_name}} </option>
			@endfor
    @else
			@foreach($site as $site)
			<option value="{{$site->id}}">{{$site->site_name}}</option>
			@endforeach
			@endif
		 </select>  
	  </div>  
	  </div> 
	  
  
	 
	  <div class="col-md-4" style="display: none" id="employee_div">  
	 <div class="position-relative form-group"> 
	  <label for="asset_id"  >Employee</label>  
	 <select class="mb-2 form-control"  name="employee_id" id="employees_id" > 
		<option value=""> </option>
		@if(request()->route('id'))

		@for($i=0 ; $total_employee>$i; $i++)
			<option {{$get_employee[$i]->id == $get_data->employee_id ? 'selected' : '' }} value="{{$get_employee[$i]->id}}" >{{$get_employee[$i]->emp_name}} </option>
			@endfor
 
			@else
    @foreach($employee as $employee)
			<option value="{{$employee->id}}">{{$employee->emp_name}}</option>
			@endforeach
			 @endif
		 </select>  
	  </div>  
	  </div> 
	 

	  @if(count($customer)>1)
	 
	  <div class="col-md-4" style="display: none" id="customer_div">  
	  <div class="position-relative form-group"> 
	  <label for="asset_id" >Customer</label>  
	  <select class="mb-2 form-control"  name="customer_id" id="customers_id" > 
		<option value=""> </option>
		@if(request()->route('id'))
		@for($i=0 ; $total_customer>$i; $i++)
			<option {{$customer[$i]->id == $get_data->customer_id ? 'selected' : '' }} value="{{$customer[$i]->id}}" >{{$customer[$i]->customer_name}} </option>
			@endfor
       @else
		@foreach($customer as $customer)
		<option value="{{$customer->id}}">{{$customer->customer_name}}</option>
		@endforeach
		@endif
		 </select>  
	  </div>  
	  </div> 
	  @else  
	     <input  maxlength="120" readonly name="customer_id" id="customers_id"  type="hidden" class="form-control" value="{{$customer[0]->id}}" autocomplete="off" required>
	 @endif
	</div><!--form-row--> 
 
	<div class="form-row" >
	<div class="col-md-4" style="display: none" id="site_name">  
	 <div class="position-relative form-group"> 
	  <label for="asset_id"  >Site Name</label>  
		 
		 <input   name="site_name" id="job_site" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->site_name : ''}}" class="form-control check_req" readonly> 
	  </div> 
	  </div> 

	  <div class="col-md-4" style="display: none" id="site_address">  
	 <div class="position-relative form-group"> 
	  <label for="asset_id"  > Address  </Address></label>  
		<input   name="site_address" id="job_address" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->address : ''}}" class="form-control check_req" readonly>  
	  </div>  
	  </div> 

	  <div class="col-md-4" style="display: none" id="site_city">  
	 <div class="position-relative form-group">  
	  <label for="asset_id"  >City</label>  
	  <input   name="" id="job_city" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->city_name : ''}}" class="form-control check_req" readonly>  
	 
	 <input   name="site_city_name" id="site_job_city" placeholder="" type="hidden" value="{{ request()->route('id') ? $get_data->city : ''}}" class="form-control check_req" readonly>  
	  
	</div>  
	  </div> 
   </div>  


	 <div class="form-row" >
	<div class="col-md-4" style="display: none" id="employee_name">  
	 <div class="position-relative form-group"> 
	  <label for="asset_id"  >Employee Name</label>  
		 
		  <input   name="" id="job_employee" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->emp_name : ''}}" class="form-control check_req" readonly>  
	  </div>  
	  </div> 

	  <div class="col-md-4" style="display: none" id="employee_position">  
	 <div class="position-relative form-group"> 
	  <label for="asset_id"  > Position  </Address></label>  
		<input   name="emp_position" id="job_position" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->position : ''}}" class="form-control check_req" readonly>  
		 
	</div>  
	  </div> 

	  <div class="col-md-4" style="display: none" id="employee_department">  
	 <div class="position-relative form-group">  
	  <label for="asset_id"  >Department</label>  
	  <input   name="" id="job_department" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->name : ''}}" class="form-control check_req" readonly>  
	  <input   name="emp_departments" id="emp_department" placeholder="" type="hidden" value="{{ request()->route('id') ? $get_data->department : ''}}" class="form-control check_req" readonly>  
	 
	</div>  
	  </div> 
   </div>


	 <div class="form-row" >
	<div class="col-md-4" style="display: none" id="customer_name">  
	 <div class="position-relative form-group"> 
	  <label for="asset_id"  >Customer Name</label>  
		 
		  <input   name="customer_name" id="customer_names" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->customer_name : ''}}" class="form-control check_req" readonly>  
	  </div>  
	  </div> 

	  <div class="col-md-4" style="display: none" id="region_customer">  
	 <div class="position-relative form-group"> 
	  <label for="asset_id"  > Region  </Address></label>  
		<input   name="region_name" id="customer_region" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->region_name : ''}}" class="form-control check_req" readonly>  
		<input   name="cust_region_id" id="cust_region_name" placeholder="" type="hidden" value="{{ request()->route('id') ? $get_data->region : ''}}" class="form-control check_req" readonly>  
	 
	</div>  
	  </div> 

	  <div class="col-md-4" style="display: none" id="address_customer">  
	 <div class="position-relative form-group">  
	  <label for="asset_id"  >Address</label>  
	  <input   name="cust_address" id="customer_address" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->address : ''}}" class="form-control check_req" readonly>  
	  </div>  
	  </div> 

	  <div class="col-md-4" style="display: none" id="city_customer">  
	 <div class="position-relative form-group">  
	  <label for="asset_id" >City</label>  
	  <input   name="city_name" id="customer_city" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->city_name : ''}}" class="form-control check_req" readonly>  
	  <input   name="cust_city_id" id="customer_citys" placeholder="" type="hidden" value="{{ request()->route('id') ? $get_data->city_id : ''}}" class="form-control check_req" readonly>  
	 
	</div>  
	  </div>
   </div>

	  </div>
	  </div>
	 
		<div class="mb-3 card">
		<div class="card-body">
		 
   <fieldset>
	 <legend>Duration:</legend>
		<div class="form-row" > 
		
		
		  <div class="col-md-2">
	  <div class="position-relative form-group">
	     
		 
	<label for="blank_sp" class="ml-2 font-weight-bold  control-label">&nbsp;</label><br> 
	<label class="ml-2 font-weight-bold righttext control-label">Check Out:</label><br><br> 
	<label class="ml-2 font-weight-bold righttext control-label">Return Date :</label><br><br> 
	<label class="ml-2 font-weight-bold righttext control-label">Reserve Date :</label>
	 
   
 </div>
	 </div> 
		 
		  <div class="col-md-3">
	  <div class="position-relative form-group">
	   
		 
	<label for="valid_to" class="ml-2 font-weight-bold  control-label">Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	
	<input name="check_out_date" id="out"   type="Date" value="{{ request()->route('id') ? $get_data->check_out_date : '' }}" class="form-control"  autocomplete="off" required>
  
  <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
	  <br> 
	  <input autocomplete="off" required name="check_in_date" id="ins" type="date" class="form-control" value="{{ request()->route('id') ? $get_data->check_in_date : '' }}" >
	 
	  <br> 
	  <input name="reserve_date" id="reserve_date"  type="Date" value="{{ request()->route('id') ? $get_data->reserve_date : '' }}" class="form-control" autocomplete="off" required> 	  
 </div>
	 </div>      
	  
	<div class="col-md-3">
	 <div class="position-relative form-group">
	  
	 <label for="position" class="ml-2 font-weight-bold">Time 
	 <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	 <input   name="check_out_time" id="check_out_time " placeholder="" type="time" value="<?php if(isset($get_data->check_out_time)) echo date('H:i',strtotime($get_data->check_out_time)); else echo date("Y-m-d"); ?>" class="form-control check_req" required> 
	 <br> 
   <input   name="check_in_time" id="check_in_time " placeholder="" type="time"  value="<?php if(isset($get_data->check_in_time)) echo date('H:i',strtotime($get_data->check_in_time)); else echo date("Y-m-d"); ?>" class="form-control check_req" required>
	  <br> 
   <input   name="check_reserve_time" id="check_reserve_time " placeholder="" type="time"  value="<?php if(isset($get_data->check_reserve_time)) echo date('H:i',strtotime($get_data->check_reserve_time)); else echo date("Y-m-d"); ?>" class="form-control check_req" required>
	 
	  </div>
	 </div> 
	 
	<div class="col-md-3">
	 <div class="position-relative form-group">
	  
	 <label for="mobile_no" class="ml-2 font-weight-bold">Hours </label> 
	 <input autocomplete="off"  type="text" name="check_out_hour"   id="check_out_hour" value="{{ request()->route('id') ?  ($get_data->check_out_hour)  : ''}}" class="form-control "   > <br> 
	 <input autocomplete="off"  type="text" name="check_in_hour"   id="check_in_hour" value="{{ request()->route('id') ? ($get_data->check_in_hour)  : ''}}" class="form-control "  > 
	 <br> 
	 <input autocomplete="off"  type="text" name="check_reserve_hour"   id="check_reserve_hour" value="{{ request()->route('id') ? ($get_data->check_reserve_hour)  : ''}}" class="form-control "  > 		
	  </div> 
	 </div>  
	 </div>  
	<hr>
	<table style="width:150%; cellspacing:4px; "> 
		<tr class="if_cc_field">
		<td width="50%">
	<span class="form-sub-label-container" style="vertical-align:top"></span> 
	<div class="form_textbox cc_numberMount"></div>
	<label class="form_sub_label" for="input_16_cc_number" style="min_height:13px; margin:0 0 3px 0" aria_hidden="false"><b>Assigned Period:</b></label>&nbsp;&nbsp;
	  
	 <input type="text" class="case desinput" value="{{ request()->route('id') ? $get_data->total_weeks : ''}}" id="week" name="total_weeks" readonly>Week(s)     
	 
	 <input id="updated_id" type="hidden" name="updated_id_total_weeks"  value="<?php if(isset($get_data->total_weeks)) echo $get_data->total_weeks; ?>"> 
	  
</td>
   @if(request()->route('id')) 
	  <td width="50%" >
  <label class="font-weight-bold ml-2 switch " for="exclude_weakends" class="">
  <input type="checkbox" class="case"  id="exclude_weakends" name="exclude_weakends" <?php echo ($get_data->exclude_weakends == 'on' ? 'checked' : '');?> ><span class="slider round"></span></label>&nbsp; Exclude Weekends
		</td> 			@else 
<td width="50%" >
<label class="font-weight-bold ml-2 switch " for="exclude_weakends" class="">
	 <input type="checkbox" class="case"  id="exclude_weakends" name="exclude_weakends" ><span class="slider round"></span></label>&nbsp; Exclude Weekends
	 @endif
</td> 
</tr>
</table>
 <!-- </div> -->
 </div>
 </fieldset> 
   
 </div>
  </div> <!--mb-3 card-->
    
 
	 <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit11">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit11">Save</button> 
			@endif
			<a href="{{route('asset_reservation_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg ">Cancel</a> 
	 </div>  <!--row-->
	 </form> 
	
	 </div>  <!--card-body-->
  </div>  <!--main-card mb-3 card-->
 </div>  <!--tab-pane tabs-animation fade show active-->
  </div>  <!--tab-content-->
 </div>  <!--app-main__inner-->
 @include('theme_layout/footer')
 
 
<script>

var jq = $.noConflict();
	function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
      jq(document).ready(function(){
	//	$('#customers_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	//	$('#sites_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		//$('#employees_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 	 $('#reservation_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
  
	  $("#exclude_weakends").change(function() {
         var is_checked = $(this).is(":checked");
			if(!is_checked) {
				
				}else{
					$("#week").val("");   
				} 
			});  
				
		 	 var asset_id = jq('#asset_id').val();
		 
			if(asset_id!=''){
			  jq('#asset_div').show();
			}
		   jq("#asset_id").change(function(){
			   var asset_id = jq('#asset_id').val();
			   get_asset(asset_id);
               jq('#asset_div').show();
			 });
	  
			   var sites = jq('#sites').val();
			   var customers = jq('#customers').val();
			 
           if(sites!='')
			 {     
			   jq('#site_div').show(); 
		       jq('#employee_div').hide(); 
		       jq('#customer_div').hide();  
			 }

			 var employees = jq('#employees').val();
			 
		   if(employees!='')
			 {
			  jq('#site_div').hide(); 
		      jq('#employee_div').show(); 
		      jq('#customer_div').hide(); 
			 }

     
			if(customers!='')
			 { 
			   jq('#site_div').hide(); 
		       jq('#employee_div').hide(); 
		       jq('#customer_div').show(); 
			  
             }
			 
		   jq("#site_id").change(function(){
			   jq('#site_div').show(); 
		       jq('#employee_div').hide(); 
		       jq('#customer_div').hide(); 
		   });
		
		    jq("#employee_id").change(function(){
			    jq('#site_div').hide(); 
		        jq('#employee_div').show(); 
		        jq('#customer_div').hide(); 
			  });

		    jq("#customer_id").change(function(){
			    jq('#site_div').hide(); 
		        jq('#employee_div').hide(); 
		        jq('#customer_div').show(); 
 
				@if(is_countable($customer)<=1)
			 
			  var customer_id = jq('#customers_id').val();
			  get_customer(customer_id);
			  jq('#employee_name').hide(); 
			  jq('#employee_position').hide(); 
			  jq('#employee_department').hide(); 
			  jq('#site_name').hide(); 
			  jq('#site_address').hide(); 
			  jq('#site_city').hide();
			  jq('#customer_name').show(); 
			  jq('#region_customer').show(); 
			  jq('#address_customer').show();
			  jq('#city_customer').show();
    
	             @endif

              });
    
			
		   
			 var sites  = jq('#sites').val();
		   if(sites!='')
			 {
				get_site(sites);
				jq('#site_name').show(); 
				jq('#site_address').show(); 
			    jq('#site_city').show(); 
			    jq('#employee_name').hide(); 
				jq('#employee_position').hide(); 
			    jq('#employee_department').hide(); 
			    jq('#customer_name').hide(); 
				jq('#region_customer').hide(); 
			    jq('#address_customer').hide();
			    jq('#city_customer').hide();

				 
			 }
     
			 var employees = jq('#employees_id').val();
			 
			if(employees!='')
			 {
				 get_employee(employees);
				 jq('#employee_name').show(); 
				 jq('#employee_position').show(); 
				 jq('#employee_department').show(); 
				 jq('#site_name').hide(); 
				 jq('#site_address').hide(); 
				 jq('#site_city').hide();
				 jq('#customer_name').hide(); 
				 jq('#region_customer').hide(); 
				 jq('#address_customer').hide();
				 jq('#city_customer').hide();
 
			 }
     
			 var customers = jq('#customers_id').val();
			 
           if(customers!='')
			  {
				 get_customer(customers);
				 jq('#employee_name').hide(); 
				 jq('#employee_position').hide(); 
				 jq('#employee_department').hide(); 
				 jq('#site_name').hide(); 
				 jq('#site_address').hide(); 
				 jq('#site_city').hide();
				 jq('#customer_name').show(); 
				 jq('#region_customer').show(); 
				 jq('#address_customer').show();
				 jq('#city_customer').show();
 
			  }
 
			jq("#sites_id").change(function(){
				var sites_id = jq('#sites_id').val();
				get_site(sites_id);
			  jq('#site_name').show(); 
			  jq('#site_address').show(); 
			  jq('#site_city').show(); 
			  jq('#employee_name').hide(); 
			  jq('#employee_position').hide(); 
			  jq('#employee_department').hide(); 
			  jq('#customer_name').hide(); 
			  jq('#region_customer').hide(); 
			  jq('#address_customer').hide();
			  jq('#city_customer').hide();

			 
		    });


		    jq("#employee_div").change(function(){
			  var employee_id = jq('#employees_id').val();
			  get_employee(employee_id);
			 
			  jq('#employee_name').show(); 
			  jq('#employee_position').show(); 
			  jq('#employee_department').show(); 
			  jq('#site_name').hide(); 
			  jq('#site_address').hide(); 
			  jq('#site_city').hide();
			  jq('#customer_name').hide(); 
			  jq('#region_customer').hide(); 
			  jq('#address_customer').hide();
			  jq('#city_customer').hide();
			   
		    }); 

		    jq("#customer_div").change(function(){
			  var customer_id = jq('#customers_id').val();
			  get_customer(customer_id);
			  jq('#employee_name').hide(); 
			  jq('#employee_position').hide(); 
			  jq('#employee_department').hide(); 
			  jq('#site_name').hide(); 
			  jq('#site_address').hide(); 
			  jq('#site_city').hide();
			  jq('#customer_name').show(); 
			  jq('#region_customer').show(); 
			  jq('#address_customer').show();
			  jq('#city_customer').show();

 
		    });


	       function get_site(id)
             {
			    jq.ajax({
				url: "{{ URL('get_site_data/') }}"+"/" +id,   
				type:"GET",
               success:function(respons)
				{
				 	var json = JSON.parse(respons);
					$('#job_site').val(json.site_code +" - " + json.site_name);
					$('#job_address').val(json.address);
					$('#job_city').val(json.city_name); 
					$('#site_job_city').val(json.city); 
					
             	}
				});
			  }

		    function get_employee(id)
             {
			    jq.ajax({
				url: "{{ URL('get_employee_data/') }}"+"/" +id,   
				type:"GET",
                success:function(respons)
				{
					var json = JSON.parse(respons);
					$('#job_employee').val(json.emp_code +" - " +json.emp_name);
					$('#job_position').val(json.position);
					$('#job_department').val(json.name); 
					$('#emp_department').val(json.department); 
				}
				});
			}

		    function get_customer(id)
              {
			 
				jq.ajax({
				url: "{{ URL('get_customer_data/') }}"+"/" +id,   
				type:"GET",

				success:function(respons)
				{
				  var json = JSON.parse(respons);
				    $('#customer_names').val(json.customer_code+"-"+json.customer_name);
					$('#customer_region').val(json.region_name);
					$('#customer_address').val(json.address);
					$('#customer_city').val(json.city_name); 
					$('#cust_region_name').val(json.region); 
					$('#customer_citys').val(json.city_id); 
							
			    }
			    });
			}

		    function get_asset(id)
             {
			 
				jq.ajax({
				url: "{{ URL('get_asset_data/') }}"+"/" +id,   
				type:"GET",

			success:function(respons)
			  {
				  var json = JSON.parse(respons);
			      jq('#asset_tag_id').val(json.asset_tag_id);
			 
				}
			});
			}


		   var total_id = jq('#total_id').val();
			if(total_id!='') 
				{
			 
			     get_duration(total_id);
				 jq('#week').show();
		     }  
		 
		 jq("#ins").change(function(){
				 var out = jq('#out').val(); 
				  var ins = jq('#ins').val(); 
				 
				 get_duration(out,ins);
				 jq('#week').show(); 
				 
				 
		  });

		 function get_duration(outdate,indate)
          {
			 
			jq.ajax({
			url: "{{ URL('get_duration_data/') }}"+"/"+outdate+"/"+indate,   
			type:"GET",

			success:function(respons)
			{
				  var json = JSON.parse(respons);
				   jq('#week').val(json.totalweek);
			  
				}
				});
			}
		 
	     });
	 
</script> 
 

  