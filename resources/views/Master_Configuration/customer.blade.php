@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">                
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
      
      <div>  
	   {{ request()->route('id') ? 'Edit ' : 'Add ' }}
          Customer
	  </div>
    </div><!--page-title-heading-->
	    		
    <div class="page-title-actions">
      <div class="d-inline-block dropdown">
		<a href="{{route('customer_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
      </div>
     </div>  
	 </div><!--page-title-wrapper-->
    </div> <!--app-page-title-->
			
    <div class="tab-content">
      <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
        <div class="main-card mb-3 card">
          <div class="card-body">
		  <form id="form_return" class="" onsubmit="return checkForm(this);"    " method="post">
           @csrf
		  <div class="mb-3 card">
         <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
       <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Customer Details</a></li>
	  <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Account Details</a></li>
	  <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Address Information</a></li>
	  <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Credit Management</a></li>
	 </ul>
	</div><!--card-header card-header-tab-animation-->
	
	<div class="card-body">
	  <div class="tab-content">

		<div class="tab-pane" id="tab-eg115-3" role="tabpanel">
			<div class="form-row">
				<div class="col-md-4">
					<div class="position-relative form-group">
					<label class="font-weight-bold mb-2" for="payment_term" class="">Payment Term<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
					</label>
					<select class="mb-2 form-control check_req" name="payment_term" id="payment_term" required> 
					@if(request()->route('id')) 
					@foreach($payment_term as $payment_termname)
					<option {{$get_data->payment_term == $payment_termname->id ? 'selected' : '' }} value ="{{$payment_termname->id}}">{{$payment_termname->payment_code}} - {{ucfirst($payment_termname->payment_term)}}</option>
					@endforeach
					@else 
					<option value=""> </option>
					@foreach($payment_term as $payment_termname)
					<option value ="{{$payment_termname->id}}">{{$payment_termname->payment_code}} -   {{ucfirst($payment_termname->payment_term)}}  </option>
					@endforeach
					@endif	 
					</select>
					</div><!--position-relative form-group-->
				</div> <!--col-md-4-->

				<div class="col-md-4">
					<div class="position-relative form-group">
					<label class="font-weight-bold mb-2">Credit Limit</label><input  maxlength="10" name="credit_limit" id="credit_limit"  type="text" class="form-control " value="{{ request()->route('id') ? $get_data->credit_limit : '' }}"  autocomplete="off">
					</div>
			  </div>
		 
		   <div class="col-md-4">
				<div class="position-relative form-group">
				<label class="font-weight-bold mb-2">Credit Day </label>
				<input  maxlength="20" name="credit_days" id="credit_days" p type="text" class="form-control " value="{{ request()->route('id') ? $get_data->credit_days : '' }}" autocomplete="off" >
				</div><!--position-relative form-group-->
			</div> <!--col-md-4-->
	
			<div class="col-md-4">
				<div class="position-relative form-group">
					<label class="font-weight-bold mb-2">Credit Balance</label><input  maxlength="30" name="credit_balance" id="credit_balance"  type="text" class="form-control " value="{{ request()->route('id') ? $get_data->credit_balance : '' }}" autocomplete="off"  >
				</div><!--position-relative form-group-->
			</div> <!--col-md-4-->

			<div class="col-md-4">
				<div class="position-relative form-group">
					<label class="font-weight-bold mb-2">Tolerance Percentage</label><input  maxlength="30" name="extra_credit_percentage" id="extra_credit_percentage"  type="text" class="form-control " value="{{ request()->route('id') ? $get_data->extra_credit_percentage : '' }}" autocomplete="off"  >
				</div><!--position-relative form-group-->
			</div> <!--col-md-4-->

			</div>

		</div>



		<div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
		  <div class="form-row">
		  
		
	  <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold mb-2" for="customer_type" class="">Customer Type <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		<select class="mb-2 form-control check_req" name="customer_type" id="customer_type"  required > 
		 @if(request()->route('id')) 
			 <option value=""> </option>
		  @foreach($customer_type as $customer_typename)
		   <option {{$get_data->customer_type == $customer_typename->id ? 'selected' : '' }} value ="{{$customer_typename->id}}"> {{$customer_typename->customer_type_code}} -   {{$customer_typename->customer_type_name}}</option>
		   @endforeach 
		    @else 
		    <option value=""> </option>
	       @foreach($customer_type as $customer_typename)
          <option value ="{{$customer_typename->id}}">{{$customer_typename->customer_type_code}} -   {{$customer_typename->customer_type_name}}</option>
	     @endforeach 
	    @endif 
	   </select>
      </div><!--position-relative form-group-->
    </div><!--col-md-4-->
		
	<div class="col-md-4" id="customer_category_dive">
	  <div class="position-relative form-group">
		<label class="font-weight-bold mb-2">Customer Category<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
		  @if(request()->route('id')) 												 
			<input name="customer_type_id" id="customer_type_id" value="{{ request()->route('id') ? $get_data->customer_type : '' }}" type="hidden" autocomplete="off" required>									 
			<input name="customer_category_id" id="customer_category_id" value="{{ request()->route('id') ? $get_data->customer_category : '' }}" type="hidden" autocomplete="off" required>									 
			<select class="mb-2 form-control" value="" name="customer_category" id="customer_category_add" required>
			</select>		                                                 
		  @else 
		<select class="mb-2 form-control" name="customer_category" id="customer_category_add" required>
		</select>	
		@endif
	  </div>
    </div>
<!-- ****************** --> 
  
<div class="col-md-4" id="cash_customer" style="display:none;">
	  <div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="customer_category" class="">Distributor</label> 
		@if(request()->route('id' )) 		
		@if($get_data->customer_category=='23')
		
		<input type="text" class=" mb-2 form-control cash_customers23" value="{{$distribure_name}}" name="distributor" id="cash_customers" readonly>
		@else if
		  <select class="mb-2 form-control" value="" name="distributor" id="cash_customers" >
			</select>	
		@endif								 			 
		  @else 
		  <select class="mb-2 form-control" name="distributor" id="cash_customers" value="">
		</select>	
		@endif
		
	  </div>
    </div>

<!-- ****************** -->

	<div class="col-md-4">
	  <div class="position-relative form-group">
		 <label class="font-weight-bold mb-2"  for="customer_code" class="">Outlet Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input  maxlength="20" name="customer_code" id="customer_code"  type="text" class="form-control check_req" value="{{$last_code}}" autocomplete="off" readonly required>
	  </div>
    </div>
	<!--form-row-->
	
    
	  <div class="col-md-4">
		<div class="position-relative form-group">
		  <label class="font-weight-bold mb-2"  for="customer_name" class="">Outlet Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input  maxlength="100" name="customer_name" id="customer_name"  type="text" class="form-control check_req" value="{{ request()->route('id') ? ucfirst($get_data->customer_name) : '' }}" autocomplete="off" required ></div>
		  <input  name="created_by_salesman" id="created_by_salesman"  type="hidden" class="form-control check_req" value="0" autocomplete="off" required >
	  </div>

	  <div class="col-md-4">
		<div class="position-relative form-group">
		<label class="font-weight-bold mb-2">Owner<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input  maxlength="50" name="owner_name" id="owner_name"  type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->owner_name : '' }}" autocomplete="off">
		</div>
	</div>
		
	<div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold mb-2">Tin No </label><input maxlength="100" name="tin_no" id="tin_no" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->tin_no : '' }}" autocomplete="off">
		<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
      </div>
    </div>
	
	<div class="col-md-4">
		<div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="email" class="">Email</label>
		   <input  maxlength="50" name="email" id="email"  type="text" class="form-control " value="{{ request()->route('id') ? $get_data->email : '' }}" autocomplete="off" >
		</div>
	</div>
	<!--form-row-->
	
	
	   <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="contact_no" class="">Contact No. <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<input autocomplete="off"  type="text" name="contact_no" maxlength="15" id="myinput" value="{{ request()->route('id') ? $get_data->contact_no : '' }}" required class="form-control check_req" onkeypress="return isNumberKey(event)">
		  </div>
        </div>

	<div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="erp_customer" class="">Erp Customer
		 </label>
		<input readonly maxlength="30" class="mb-2 form-control" name="erp_customer" value="{{ request()->route('id') ? $get_data->erp_customer : '' }}" id="erp_customer" autocomplete="off"  > 
	  </div>
	</div>

	@if(count($route)>1)
	<div class="col-md-4" id="route_dive">
	    <div class="position-relative form-group ">
		 <label class="font-weight-bold mb-2" for="route" class="">Route<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select class="mb-2 form-control country1 " name="route" id="routename" >  
			@if(request()->route('id')) 
				@if($get_data->customer_type!='2')
					@foreach($route as $routename)
					<option {{$get_data->route_id == $routename->id ? 'selected' : '' }} value ="{{$routename->id}}">{{$routename->route_code}} - {{ucfirst($routename->route_name)}}</option>
					@endforeach
				@else
	 				<input type="hidden" name="route" id="route" value="" class="form-control" />
	 			@endif
			@else 
				<option value=""> </option>
				@foreach($route as $routename)
				<option value ="{{$routename->id}}">{{$routename->route_code}} - {{ucfirst($routename->route_name)}}</option>
				@endforeach
			@endif
		  </select>
		</div><!--position-relative form-group -->
     </div><!--col-md-4-->
	 @else  
          <input  maxlength="120" readonly name="route" id="routename"  type="hidden" class="form-control" value="{{isset($route[0]) ? $route[0]->id : ''}}" autocomplete="off" required>
	 @endif
	 <!-- show and hide based on route -->
	  <div style="display:none" id="routeregion_div" class="col-md-4">
          <div class="position-relative form-group"><label class="font-weight-bold mb-2" for="contact_no" class="">Region</label>
		    <input readonly type="text" name="region_id" id="region_id" value="" class="form-control">
			<input type="hidden" name="region" id="region" value="" class="form-control">
          </div>
	  </div>
	<!-- show and hide based route -->	 
   <div style="display:none" id="routsuberegion_div" class="col-md-4">
      <div class="position-relative form-group"><label class="font-weight-bold mb-2" for="contact_no" class="">Sub Region</label>
		  <input readonly type="text" name="sub_region_id" id="sub_region_id" value="" class="form-control" >
		  <input type="hidden" name="sub_region" id="sub_region" value="" class="form-control">
      </div>
   </div>
	
    <div class="col-md-4" id="trading_center_dive">
	  <div class="position-relative form-group">
		<label for="city" class="ml-2 font-weight-bold">Trading Center
		 </label>  
		 @if(request()->route('id')) 
		 <input name="route_id" id="route_id" value="{{ request()->route('id') ? $get_data->route_id : '' }}" type="hidden" autocomplete="off"> 
	     <input name="trading_center_id" id="trading_center_id" value="{{ request()->route('id') ? $get_data->trading_center_id : '' }}" type="hidden" autocomplete="off"> 
		 <select class="mb-2 form-control" name="trading_center" id="trading_add"  >
	     </select> 
	    @else  
	   <select class="mb-2 form-control" name="trading_center" id="trading_add"  >
	   </select> 
	   @endif  
	  </div><!--position-relative form-group-->
	</div> <!--col-md-4-->

	  <div class="col-md-4">
	  <div class="position-relative form-group">
	    <label class="font-weight-bold mb-2" for="revenu_gl" class="">EFRIS Customer Type</label><select name="efris_category" id="efris_category"  type="text" class="form-control" >
		@if(request()->route('id')) 
		<option value ="">  </option> 
		<option {{ $get_data->efris_category == '2' ? 'selected' : '' }} value ="2"> B2C - Business to Consumer </option> 
			@else 
		<option value ="">  </option> 
		<option value ="2"> B2C - Business to Consumer </option> 
		@endif
		<select>
	  </div>
	</div>

	<div class="col-md-4" id="route_dive">
	    <div class="position-relative form-group ">
		 <label class="font-weight-bold mb-2"> Revenue GL<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			@if(request()->route('id')) 
			  <select class="mb-2 form-control" name="revenu_gl" id="revenu_gl1" disabled style="appearance: none;">  
			     <option value=""> </option>

				 	@foreach($gl_revenu as $gl_r)
					<option {{$get_data->revenu_gl == $gl_r->id ? 'selected' : '' }} value ="{{$gl_r->id}}">{{ucfirst($gl_r->gl_name)}}</option>
					@endforeach
		      </select>
				 
			@else 
			<select class="mb-2 form-control" name="revenu_gl" id="revenu_gl" >  

				<option value=""> </option>
				@foreach($gl_revenu as $gl_r)
				<option value ="{{$gl_r->id}}">{{$gl_r->gl_code}} - {{ucfirst($gl_r->gl_name)}}</option>
				@endforeach
				</select>

			@endif
		</div><!--position-relative form-group -->
     </div><!--col-md-4-->

	 

	<div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="status" class="">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select class="mb-2 form-control check_req" name="status" id="status" required>  
		  @if(request()->route('id')) 
		  <option value="">  </option>
		  <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
		  <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
		  @else 
		  <option value="">   </option>
		  <option value ="active">Active</option>
		  <option value="inactive">Inactive</option>
		  @endif 
		  </select>
		</div><!--position-relative form-group-->
	   </div><!--col-md-4-->
      </div><!--row form-->
     </div><!--tab-pane active-->
		
    <div class="tab-pane" id="tab-eg115-1" role="tabpanel">
      <div class="form-row"> 
	    <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label  class="font-weight-bold mb-2">Bank Account Name1 </label>
		  <input  maxlength="130" name="bank_account_name1" id="bank_account_name1" type="text" class="form-control" value="{{ request()->route('id') ? ucfirst($get_data->bank_account_name1) : '' }}" autocomplete="off">
		 </div><!--position-relative form-group-->
	    </div>
			
	<div class="col-md-4">
		<div class="position-relative form-group">
		     <label class="font-weight-bold mb-2"  for="bank_account_number1" class=""> Bank Account Number1 </label>
			 <input  maxlength="130"name="bank_account_number1" id="bank_account_number1" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->bank_account_number1 : '' }}" autocomplete="off">
		</div>
	  </div>
	
	<div class="col-md-4">
		<div class="position-relative form-group">
		   <label class="font-weight-bold mb-2">Bank Branch1
		     </label>
		     <input  maxlength="130" name="bank_branch1" id="bank_branch1"  type="text" class="form-control" value="{{ request()->route('id') ? ucfirst($get_data->bank_branch1) : '' }}" autocomplete="off">
		  </div>
	    </div>
      </div>

    <div class="form-row"> 
	 <div class="col-md-4">
		<div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="bank_account_name2" class="">Bank Account Name2</label>
			<input  maxlength="130" name="bank_account_name2" id="bank_account_name2"  type="text" class="form-control" value="{{ request()->route('id') ? ucfirst($get_data->bank_account_name2) : '' }}" autocomplete="off">
		</div>
	  </div>
	
	    <div class="col-md-4">
		 <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="bank_account_number2" class="">Bank Account Number2</label>
			<input  maxlength="130" name="bank_account_number2" id="bank_account_number2"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->bank_account_number2 : '' }}" autocomplete="off" >
		   </div>
	    </div>
	
        <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="bank_branch2" class="">Bank Branch2
		  </label>
		   <input  maxlength="100" name="bank_branch2" id="bank_branch2"  type="text" class="form-control" value="{{ request()->route('id') ? ucfirst($get_data->bank_branch2) : '' }}" autocomplete="off">
		 </div>
		</div>
      </div>
    </div><!--tab-pane-->

	<div class="tab-pane" id="tab-eg115-2" role="tabpanel">
		<div class="form-row">
			<div class="col-md-4">
				<div class="position-relative form-group">
				   <label class="font-weight-bold mb-2" for="address" class="">Address<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				   <input  maxlength="100" name="address" id="address"  type="text" class="form-control check_req" value="{{ request()->route('id') ? ucfirst($get_data->address) : '' }}" autocomplete="off" required>
			    </div>
			</div>
			
    	<div class="col-md-4">
	    	<div class="position-relative form-group">
				<label class="font-weight-bold mb-2" for="country1" class="">Country<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				<select class="mb-2 form-control check_req" name="country" id="country1" required> 
					@if(request()->route('id')) 
					@foreach($country_id as $countryname)
					<option {{$get_data->country_id == $countryname->id ? 'selected' : '' }} value ="{{$countryname->id}}">{{$countryname->country_code}} - {{ucfirst($countryname->country_name)}}</option>
					@endforeach 
					@else 
					<option value=""> </option>
					@foreach($country_id as $countryname)
					<option value ="{{$countryname->id}}">{{$countryname->country_code}} - {{ucfirst($countryname->country_name)}}</option>
					@endforeach
					@endif 
				</select>
			</div>   
        </div>
	
		<div class="col-md-4">
		<div class="position-relative form-group">
			<label for="city" class="ml-2 font-weight-bold">City<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
				@if(request()->route('id'))  
				<input name="country_id" id="country_id" value="{{ request()->route('id') ? $get_data->country_id : '' }}" type="hidden" autocomplete="off"> 
				<input name="city_id" id="city_id" value="{{ request()->route('id') ? $get_data->city_id : '' }}" type="hidden" autocomplete="off"> 
				<select class="mb-2 form-control check_req" name="city" id="cityadd"  required> 
				</select>  
				@else 
				<select class="mb-2 form-control check_req" name="city" id="cityadd" required > 
				</select>   
				@endif  
		</div>
	    </div>
    </div>

		<div class="form-row">
			<div class="col-md-4">
				<div class="position-relative form-group">
				<label class="font-weight-bold  ml-2" for="latitude" class="">Latitude</label>
					<input  maxlength="130" name="latitude" id="latitude" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->latitude : '' }}" autocomplete="off">
				</div>
			</div>
		
			<div class="col-md-4">
				<div class="position-relative form-group">
					<label class="font-weight-bold mb-2" for="longitude" class="">Longitude</label>
					<input  maxlength="130" name="longitude" id="longitude" p type="text" class="form-control" value="{{ request()->route('id') ? $get_data->longitude : '' }}" autocomplete="off" >
				</div>
			</div>
	
			<div class="col-md-4">
				<div class="position-relative form-group">
					<label class="font-weight-bold mb-2" for="thresold_frequency" class="">Threshold Frequency (Mtr)</label>
					<input  maxlength="30" name="thresold_frequency" id="thresold_frequency"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->thresold_frequency : '' }}" autocomplete="off">
				</div>
	     	</div>	
	   	</div><!--form now-->

			<!--this form display when customer_type is 2 -->
		<div class="form-row">
		<div class="col-md-4" style="display:none" id="companyregion_div">
	    	<div class="position-relative form-group">
				<label class="font-weight-bold mb-2" for="c_region" class="">Region</label>
				<select class="mb-2 form-control region2" name="c_region[]" id="c_region" multiple> 
					@if(request()->route('id')) 
				    	@php 
			             $selected = explode(",", $get_data->region);
                        @endphp
						@foreach($region as $regionname)
		                <option {{ (in_array($regionname->id, $selected)) ? 'selected' : '' }} value ="{{$regionname->id}}">{{$regionname->region_code}} - {{$regionname->region_name}}</option>
					    @endforeach 
					@else 
						 
						@foreach($region as $regions)
						<option value ="{{$regions->id}}">{{$regions->region_code}} - {{$regions->region_name}}</option>
						@endforeach
					@endif 
				</select>
			</div>   
        </div>
	
		<div class="col-md-4" style="display:none" id="companysubregion_div">
		<div class="position-relative form-group">
			<label for="sub_region" class="ml-2 font-weight-bold">Sub Region</label> 
			<select class="mb-2 form-control sub_region2" name="sub_region[]" id="sub_region" multiple> 
				@if(request()->route('id'))  
		      	<select class="mb-2 form-control sub_region2" name="sub_region[]" id="sub_region" multiple>  
					<input name="customer_subregion[]" id="customer_subregion" value="{{ request()->route('id') ? $get_data->sub_region : '' }}" type="hidden">									  
				@endif
			</select>   
		</div>
	    </div>


		</div><!--form now-->
	   
	   
      </div><!--tab-pane-->	
     </div>				
    </div>	<!--card-body--> 
   </div> <!--mb-3 card-->
 	
	      </form>
		  
		  <div class="full-width-box text-center"> 
			@if(request()->route('id'))
			   <button name="btnsubmit" id="btnsubmit" class="mt-3 btn btn-primary btn-lg submit">Update</button>
			    @else 
			    <button name="btnsubmit" id="btnsubmit" class="mt-3 btn btn-primary btn-lg submit">Save</button>
			    @endif
			  <a href="{{route('customer_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
           </div>
        </div>	<!--card-body-->
      </div> <!--main-card mb-3 card-->
     </div> <!--tab-pane tabs-animation fade show active-->
    </div> <!--tab-content-->              
    </div> <!--tab-content-->    
	          
   @include('theme_layout/footer')  
 <script>
    var jq = $.noConflict();
//    function checkForm(form)
//   {  
//     form.btnsubmit.disabled = true;
//     return true;  
//   }

//   $(".submit").click(function(){
// 	 var flag='';
// 	   jq('.check_req').each(function(){
// 		   var check=jq(this).val();
		   
//         if(!check){
// 			flag=1;
           
		  
//         } 
	  
//     });
	
// 	if(flag==1){
		
// 		Swal.fire({
	   
// 	  icon: 'error',
// 	  title: 'Please Fill All Mandatory Fields',
// 	  showConfirmButton: false,
	
// 	  timer: 2000
// 		})
// 	}
	
//   });
 
function isNumberKey(evt)
			{
				var charCode = (evt.which) ? evt.which : evt.keyCode;
				if (charCode != 46 && charCode > 31 
				&& (charCode < 48 || charCode > 57))
				return false;
				return true;
			}  
   jq(document).ready(function(){

	@if(request()->route('id'))
	  @if($get_data->payment_term=='3')

			jq('#credit_balance').attr('readonly', true);
		    jq('#credit_days').attr('readonly', true);
		    jq('#credit_limit').attr('readonly', true);

		@endif
		
     @endif 	 
	
	$("#payment_term").change(function(){

		var payment_term=$("#payment_term").val();

		  if(payment_term=='3'){
		   jq('#credit_balance').attr('readonly', true);
		   jq('#credit_days').attr('readonly', true);
		   jq('#credit_limit').attr('readonly', true);

		  }else{

			jq('#credit_balance').attr('readonly', false);
		    jq('#credit_days').attr('readonly', false);
		    jq('#credit_limit').attr('readonly', false);
			
		  }

	});
	  
	  	@if(request()->route('id'))
	        @if($get_data->customer_type=='2')
			
				jq('#account_details').show();
		    	// jq('#bank_account_name1').attr("required","required");
		        // jq('#bank_account_number1').attr("required","required");
		        // jq('#bank_branch1').attr("required","required");
		        jq('.region2').attr("required","required");
		        jq('.sub_region2').attr("required","required");
		        jq('#routename').removeAttr("required","required"); 

				// jq('#bank_account_name1').addClass("check_req");
		        // jq('#bank_account_number1').addClass("check_req");
		        // jq('#bank_branch1').addClass("check_req");
				jq('.region2').addClass("check_req");
				jq('.sub_region2').addClass("check_req");
				jq('#routename').removeClass("check_req");


				jq('#routsuberegion_div').hide();
				jq('#routeregion_div').hide();
				jq('#companyregion_div').show();
				jq('#companysubregion_div').show();


				jq('#route_dive').hide();
				jq('#trading_center_dive').hide();
				var customer_region = jq('.region2').val();
				var customer_subregion = jq('#customer_subregion').val();
				get_customer_subregion(customer_region,customer_subregion);
 
			@elseif($get_data->customer_type=='3')
				jq('#routename').attr("required","required");
				jq('#routename').addClass("check_req");


				jq('#bank_account_name1').removeAttr("required","required"); 
				jq('#bank_branch1').removeAttr("required","required");
				jq('#bank_account_number1').removeAttr("required","required");

				jq('#bank_account_name1').removeClass("check_req");
		        jq('#bank_account_number1').removeClass("check_req");
		        jq('#bank_branch1').removeClass("check_req");
				jq('.region2').removeClass("check_req");
				jq('.sub_region2').removeClass("check_req");

				jq('#account_details').hide();
				jq('#companyregion_div').hide();
				jq('#companysubregion_div').hide();

				// var routename =  jq('#routename').val();
				// get_region(routename);

			@else
			jq('#routename').attr("required","required");
				jq('#routename').addClass("check_req");


				jq('#bank_account_name1').removeAttr("required","required"); 
				jq('#bank_branch1').removeAttr("required","required");
				jq('#bank_account_number1').removeAttr("required","required");

				jq('#bank_account_name1').removeClass("check_req");
		        jq('#bank_account_number1').removeClass("check_req");
		        jq('#bank_branch1').removeClass("check_req");
				jq('.region2').removeClass("check_req");
				jq('.sub_region2').removeClass("check_req");

				jq('#account_details').hide();
				jq('#companyregion_div').hide();
				jq('#companysubregion_div').hide();

				var routename =  jq('#routename').val();
				get_region(routename);
			@endif


			
	   	@endif 	    
	    
		   
		   $('#revenu_gl').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   
	    $('#customer_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#customer_category_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#sub_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		$('.region2').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('.sub_region2').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

	    $('#routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#trading_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#payment_term').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#country1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#efris_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

	  
	   var routename1 = '';
	   jq("#routename").click(function(){
		
		 var routename1 =  jq('#routename').val();
		  var trading ='0';
	
        get_trading(routename1, trading);
 
     });
	  
	 
	  if(routename1 =='') {
		 
	    var route_id =  jq('#route_id').val();
		 var trading_center_id =  jq('#trading_center_id').val();
		 
		 if(!route_id=='')
		 {
			 get_trading(route_id, trading_center_id);
		 } 
	 }  
	  
	 $("#customer_type").change(function(){
		
		 var customer_type =  jq('#customer_type').val();
		  if(customer_type=='2')
		  {
			
			jq('#route_dive').hide();
			jq('#trading_center_dive').hide();
			jq('#routsuberegion_div').hide();
			jq('#routeregion_div').hide();
			jq('#account_details').show();

			jq('#companyregion_div').show();
			jq('#companysubregion_div').show();
			
			// jq('#bank_account_name1').attr("required","required");
			// jq('#bank_account_number1').attr("required","required");
			// jq('#bank_branch1').attr("required","required");

			jq('#routename').removeAttr("required","required"); 

			jq('.region2').attr("required","required");
			jq('.sub_region2').attr("required","required");

			// jq('#bank_account_name1').addClass("check_req");
		    // jq('#bank_account_number1').addClass("check_req");
		    // jq('#bank_branch1').addClass("check_req");
			jq('.region2').addClass("check_req");
			jq('.sub_region2').addClass("check_req");
			jq('#routename').removeClass("check_req");

		
		     
		  }
		 else{
			  

			jq('#route_dive').show();
			jq('#trading_center_dive').show();
			
			jq('#account_details').hide();
			jq('#companyregion_div').hide();
			jq('#companysubregion_div').hide();
		
			
			jq('#bank_account_name1').removeAttr("required","required"); 
			jq('#bank_branch1').removeAttr("required","required");
			jq('#bank_account_number1').removeAttr("required","required");
			jq('#routename').attr("required","required");
			jq('.region2').removeAttr("required","required");
			jq('.sub_region2').removeAttr("required","required");

			jq('#bank_account_name1').removeClass("check_req");
		    jq('#bank_account_number1').removeClass("check_req");
		    jq('#bank_branch1').removeClass("check_req");
			jq('.region2').removeClass("check_req");
			jq('.sub_region2').removeClass("check_req");
			jq('#routename').addClass("check_req");

			  
		  }
	
        
     });

	@if(request()->route('id'))
	    @if($get_data->customer_type==1)
	
		jq('#tin_no').removeAttr("required","required");
		jq('#myinput').removeAttr("required","required");
		jq('#credit_limit').removeAttr("required","required");
		jq('#credit_days').removeAttr("required","required");
		jq('#credit_balance').removeAttr("required","required");
		jq('#payment_term').removeAttr("required","required");


		jq('#tin_no').removeClass("check_req");
		jq('#myinput').removeClass("check_req");
		jq('#credit_limit').removeClass("check_req");
		jq('#credit_days').removeClass("check_req");
		jq('#credit_balance').removeClass("check_req");
		jq('#payment_term').removeClass("check_req");


		@endif

		// jq('#tin_no').attr("required","required");
		// jq('#email').attr("required","required");
		// jq('#credit_limit').attr("required","required");
		// jq('#credit_days').attr("required","required");
		// jq('#credit_balance').attr("required","required");
		// jq('#payment_term').attr("required","required");


		// jq('#tin_no').addClass("check_req");
		// jq('#email').addClass("check_req");
		// jq('#credit_limit').addClass("check_req");
		// jq('#credit_days').addClass("check_req");
		// jq('#credit_balance').addClass("check_req");
		// jq('#payment_term').addClass("check_req");

		@if($get_data->customer_type==3)

		jq('#routename').removeAttr("required","required"); 
        jq('#routename').removeClass("check_req");
		$('#route_dive').css('display', 'none');
        $('#trading_center_dive').css('display', 'none');
		jq('#routsuberegion_div').hide();
		jq('#routeregion_div').hide();
		@endif

	@endif

	 $("#customer_type").change(function(){
		
		var customer_type =  jq('#customer_type').val();
		 if(customer_type=='1')
		{
		jq('#tin_no').removeAttr("required","required");
		jq('#myinput').removeAttr("required","required");
		jq('#credit_limit').removeAttr("required","required");
		jq('#credit_days').removeAttr("required","required");
		jq('#credit_balance').removeAttr("required","required");
		jq('#payment_term').removeAttr("required","required");


		jq('#tin_no').removeClass("check_req");
		jq('#myinput').removeClass("check_req");
		jq('#credit_limit').removeClass("check_req");
		jq('#credit_days').removeClass("check_req");
		jq('#credit_balance').removeClass("check_req");
		jq('#payment_term').removeClass("check_req");


		}else{

		// jq('#tin_no').attr("required","required");
		//jq('#email').attr("required","required");
		// jq('#credit_limit').attr("required","required");
		// jq('#credit_days').attr("required","required");
		// jq('#credit_balance').attr("required","required");
		jq('#payment_term').attr("required","required");


		// jq('#tin_no').addClass("check_req");
		jq('#myinput').addClass("check_req");
		// jq('#credit_limit').addClass("check_req");
		// jq('#credit_days').addClass("check_req");
		// jq('#credit_balance').addClass("check_req");
		jq('#payment_term').addClass("check_req");

		}

		if(customer_type=='3'){
			jq('#routename').removeAttr("required","required"); 
            jq('#routename').removeClass("check_req");
            $('#route_dive').css('display', 'none');
            $('#trading_center_dive').css('display', 'none');
			jq('#routsuberegion_div').hide();
		    jq('#routeregion_div').hide();
		}
		});

	 

			jq("#btnsubmit").click(function(){
				 
				var customer_category_add = jq('#customer_category_add').val(); 
				var revenu_gl =  jq('#revenu_gl').val(); 
 
				 
				// if (customer_type =='') {
				// 	Swal.fire({
				// 		icon: 'error',
				// 		title: 'Please Fill Customer Type Fields',
				// 		showConfirmButton: false,
				// 		timer: 2000
				// 	});
				// 	return false;
				// }  

				if (customer_category_add =='') {
					Swal.fire({
						icon: 'error',
						title: 'Please Fill Customer Category Fields',
						showConfirmButton: false,
						timer: 2000
					});
					return false;
				} 

				var flag='';
				jq('.check_req').each(function(){
					var check=jq(this).val();
					
					if(!check){
						flag=1;
					} 
				
				});
				
				if(flag==1){
					
					Swal.fire({
					icon: 'error',
					title: 'Please Fill All Mandatory Fields',
					showConfirmButton: false,
					timer: 2000
					});
					return false; 
				}       

				if (revenu_gl =='') {
					Swal.fire({
						icon: 'error',
						title: 'Please Fill Revenue GL Field',
						showConfirmButton: false,
						timer: 2000
					});
					return false;
				}  
				
				  	let formData = new FormData(jq('#form_return')[0])
					 
					jq.ajax({
							url:"{{route('customer_store')}}",
							data: formData,
							processData: false,
							contentType: false,
							type: 'POST',
							success:function(data) {
								//console.log(data);
								if(data.status==true){
							 Swal.fire({
								
								icon: 'success',
								title: ''+data.message,
								showConfirmButton: false,
								timer: 2000
								}); 
								location.replace("{{ URL('customer_list/') }}");  
							}else{
								Swal.fire({
								icon: 'error',
								title: ''+data.message,
								showCancelButton: false,
								confirmButtonText: 'Ok'
								}) 
								if(data.errors != ''){
								jq('#customer_name').val(data.errors);
								}
							}
							}
						});  
			 
			});
	 
function get_trading(route_id, trading_center_id)
     {
		
		 jq.ajax({
		      url: "{{ URL('customer/get_trading/') }}" +"/" + route_id +'/'+trading_center_id,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#trading_add').html(respons);
				 $('#trading_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	             $('#trading_add')[0].sumo.reload();
			} 
          }
       });
     }	
	 
	 
	 //city
	  var country = '';
	   jq("#country1").click(function(){ 
		 var country =  jq('#country1').val();
		 var city ='0';
        get_city(country, city); 
     });
	 
	 if(country =='') { 
	    var country_id =  jq('#country_id').val();
		 var city_id =  jq('#city_id').val();
		 
		 if(!country_id=='')
		 {
			 get_city(country_id, city_id);
		 } 
	 }  
	  
  function get_city(country_id, city)  
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('customer/get_country/') }}" +"/" + country_id +'/'+city,
              type:"GET", 
          success:function(respons)
          {
            if(respons)
			{
				jq('#cityadd').html(respons);
				 $('#cityadd').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
					$('#cityadd')[0].sumo.reload();
			} 
          }
       });
     }    
//region

          @if(count($route)<=1)
            var routename =  jq('#routename').val();
		    get_region(routename);
		   @endif

      var routename ='';
	   $("#routename").change(function(){
		 var routename =  jq('#routename').val();
		get_region(routename);
      
     });
	 
	function get_region(routename)    
     {
		  //alert('hi');
		 //alert(routename);
		 jq.ajax({
		      url: "{{ URL('customer/get_route_region/') }}" +"/" + routename,
              type:"GET",
              
          success:function(respons)
           {
            if(respons!=0)
			 {
				var data=respons.split('-');
			    jq('#region').val(data[0]);
			    jq('#sub_region').val(data[1]);
			    jq('#region_id').val(data[2]+' - '+data[3]);
			    jq('#sub_region_id').val(data[4]+' - '+data[5]);
				jq('#routeregion_div').show();
				jq('#routsuberegion_div').show();
					
			}else{
				  jq('#region_id').val('');
				  jq('#sub_region_id').val('');
				  jq('#routeregion_div').hide();
				  jq('#routsuberegion_div').hide();
                 }
		     }
         });
     }


//Customer Category  

		var customer_type = '';
	   jq("#customer_type").click(function(){
		
		 var customer_type =  jq('#customer_type').val();
		 var customer_category ='0';
        get_customer_category(customer_type, customer_category);
 
     });
	 
	 if(customer_type =='') {
		 
	    var customer_type_id =  jq('#customer_type_id').val();
		 var customer_category_id =  jq('#customer_category_id').val();
		 
		 if(!customer_type_id=='')
		 {
			 get_customer_category(customer_type_id, customer_category_id);
		 } 
	 } 

function get_customer_category(customer_type_id, customer_category_id)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('customer/get_customer_category/') }}" +"/" + customer_type_id +'/'+customer_category_id,
              type:"GET",
          success:function(respons)
          {
            if(respons)
			{
				jq('#customer_category_add').html(respons);
				 $('#customer_category_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#customer_category_add')[0].sumo.reload();
			}
         
          }
       });
	   if(customer_category_id==23)
       {
	jq('#cash_customer').show(); 
	jq.ajax({
		      url: "{{ URL('customer/get_cash_customer/') }}" +"/" + customer_category_id,
              type:"GET",
          success:function(respons)
          {
            if(respons)  
			{
				jq('#cash_customers').html(respons);
				 $('#cash_customers').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#cash_customers')[0].sumo.reload();
			}
          }
       });
}
     }	   


	//Customer region and subregion	
	var customer_region ='';
	var customer_subregion = 0;
	$(".region2").change(function(){
		var customer_region =  jq('.region2').val();
	get_customer_subregion(customer_region,customer_subregion);
	
	});
	
	function get_customer_subregion(customer_region,customer_subregion)
	{
		//alert('hi');
		//alert(routename);
		jq.ajax({
			url: "{{ URL('customer/get_cutomer_subregion/') }}" +"/" + customer_region+'/'+customer_subregion,
			type:"GET",
			
		success:function(respons)
		{
		if(respons)
			{

				jq('.sub_region2').html(respons);
				 $('.sub_region2').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('.sub_region2')[0].sumo.reload();

			}

		}
		});
	} 

//   

$("#customer_category_add").change(function(){
jq('#cash_customer').hide();
var id = jq('#customer_category_add').val();
var id2 = jq('#cash_customers').val(); 
 
 if(id==23)
 {
	jq('#cash_customer').show();
	jq.ajax({
		      url: "{{ URL('customer/get_cash_customer/') }}" +"/" + id,
              type:"GET",
          success:function(respons)
          {
            if(respons)  
			{
				
				jq('#cash_customers').html(respons);
				 $('#cash_customers').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#cash_customers')[0].sumo.reload();
			}
          }
       });
 }

});
// 

});
</script>	