@include('theme_layout/header')
@include('theme_layout/nav')	
 
<style>

.swal2-show{
	z-index:999999;
	
}
 
</style>
<div class="app-main__outer">                
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
        <div>  
         {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
	      Salesman
        </div> 
    </div> <!--page-title-heading-->
	
		<div class="page-title-actions"> 
		 <div class="d-inline-block dropdown">
		  <a href="{{route('salesman_list')}}" class="mt-3 btn btn-primary btn-lg">
			<i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
		 </div>
		</div>
	</div> <!--page-title-wrapper-->
  </div>  <!--app-page-title-->           
					 
		<div class="tab-content"> 
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body">
		    <form id="form1" class="" onsubmit="return checkForm(this);"
            action="{{ route('salesman_store') }}" method="post" enctype="multipart/form-data"> 
		     {{ csrf_field() }} 
		      <div class="mb-3 card">
		       <div class="card-header card-header-tab-animation">
			    <ul class="nav nav-justified">
			     <li class="nav-item">
				 <a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Salesman Details</a>
				</li>
			     <li class="nav-item">
				 <a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Transaction Details</a>
				</li>
			     <li class="nav-item">
				 <a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Block Salesman</a>
				</li>
				<li class="nav-item"  id="allocation_tab" style="display:none;"> 
				 <a data-toggle="tab" href="#tab-eg115-3" class="nav-link" >Allocation</a>
				</li>
		        </ul>
		      </div> <!--card-header card-header-tab-animation-->
			  
		<div class="card-body">
		 <div class="tab-content">
		  <div class="tab-pane active" id="tab-eg115-0" role="tabpanel"> 
		   <div class="form-row">
		    <div class="col-md-4">
		     <div class="position-relative form-group">
		      <label class="font-weight-bold mb-2" for="salesman_type" class="">Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		       <select class="mb-2 form-control check_req" name="salesman_type_id" id="salesman_type" required >   
			    @if(request()->route('id'))     
			     @foreach($salesman_type as $salesman_type_name)
				  <option {{$get_data->salesman_type_id == $salesman_type_name->id ? 'selected' : '' }} value ="{{$salesman_type_name->id}}"> {{$salesman_type_name->salesman_type_code}} - {{$salesman_type_name->salesman_type_name}}</option>
				 @endforeach 

				@else 
				  <option value=""> </option>
				 @foreach($salesman_type as $salesman_type_name)
				  <option value ="{{$salesman_type_name->id}}">{{$salesman_type_name->salesman_type_code}} -
				   {{$salesman_type_name->salesman_type_name}}</option>
				 @endforeach
			    @endif   
			   </select>
		     </div>    <!--position-relative form-group-->
		    </div> <!--col-md-4-->

			@if(request()->route('id')) 

		    <input name="salesman_type_id_edit" id="salesman_type_id_edit" type="hidden" value="{{$get_data->salesman_type_id}}" autocomplete="off">

			@endif

		<div class="col-md-4">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="salesman_code" class="">Salesman Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="20" name="salesman_code" id="salesman_code" placeholder="" type="text" class="form-control" value="{{$last_code}}" readonly="readonly" autocomplete="off" required>
		  </div>
		</div>
														 
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="salesman_name" class="">Salesman Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input  maxlength="120"  name="salesman_name" id="salesman_name" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->salesman_name : '' }}" required autocomplete="off"> 
		   <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
		  </div>
		 </div>
		 
		 <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="salesman_password" class="">Salesman Password<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <input  maxlength="20" name="salesman_password" id="salesman_password" type="password" class="form-control check_req password" value="{{ request()->route('id') ? $get_data->salesman_password : '' }}" autocomplete="off" required />
			<div class="input-group-text" style="  height: 45px;  margin: -45px 0 0 325px;"><i class="fas fa-eye-slash" id="eye"></i></div>
		  </div>
		</div>

		 
		 <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="salesman_password" class="">Security Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <input  maxlength="20" name="security_code" id="security_code" type="text" class="form-control check_req securty_id" value="{{ request()->route('id') ? $get_data->security_code : '' }}" autocomplete="off" required />
		   
		  </div>
		</div>   
				
		<div class="col-md-4">
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="contact_number" class="">Contact Number</label>
			<input required type="text" name="contact_number" maxlength="15" id="myinput" value="{{ request()->route('id') ? $get_data->contact_number : '' }}" class="form-control check_req"  onkeypress="return isNumberKey(event)" autocomplete="off" />
		  </div>
		</div>

		<div class="col-md-4">
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="erp_employee_code" class="">ERP Employee Code</label><input  maxlength="120" name="erp_employee_code" id="erp_employee_code" placeholder="" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->erp_employee_code : '' }}" autocomplete="off" readonly >
		  </div>
		 </div> 
		 
		@php
		 $img= request()->route('id');
		@endphp
		 @if($img!='')
		 @if($get_data->salesman_picture!='')		
	      <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="salesman_picture" class="">Salesman Picture</label>
	         <a class="image-link" href="{{asset('storage/app/'.$get_data->salesman_picture)}}">View image</a>
	          <input  maxlength="250"  name="salesman_picture" id="salesman_picture" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
          </div>
	    @else		
         <div class="col-md-4">
	      <div class="position-relative form-group">
	       
	       
		    <label class="font-weight-bold mb-2" for="salesman_picture" class="">Salesman Picture is not uploaded</label>
	        <input  maxlength="250"  name="salesman_picture" id="salesman_picture" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>  
	      </div>
	     @endif
        @else
	     <div class="col-md-4">
	      <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="salesman_picture" class="">Salesman Picture</label> 
		    <input  maxlength="250"  name="salesman_picture" id="salesman_picture" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
	      </div>	
	     @endif 
		 @if(count($route)>1)
		 @if(request()->route('id')) 
	      <div class="col-md-4" id="detail_route">
	       <div class="position-relative form-group ">
	        <label class="font-weight-bold mb-2" for="route" class="">Route<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	@if($get_data->salesman_type_id=='25' || $get_data->salesman_type_id=='2') 
				<select class="mb-2 form-control country1 check_req routename" name="routename[]" id="routename" required multiple> 
				
				@foreach($route as $routename)
					      <?php
								$routeArray=explode(",",$get_data->delivery_route); 
							?>
						<option <?php if(in_array($routename->id, $routeArray)) echo "selected";   else echo ""; ?> value  ="{{$routename->id}}">{{$routename->route_code}} - {{$routename->route_name}}</option>

				@endforeach 

				</select> 
		       @else
				<select class="mb-2 form-control country1 check_req routename" name="routename" id="routename" required > 
				   @foreach($route as $routename)
					<option {{$get_data->route_id == $routename->id ? 'selected' : '' }} value  ="{{$routename->id}}">{{$routename->route_code}} - {{$routename->route_name}}</option>
					@endforeach 
				</select> 	
		   	@endif		
	      </div>
    	</div> <!--col-md-4-->
		<div class="col-md-4" id="delivery_route" style="display:none;">
				<div class="position-relative form-group ">
					<label class="font-weight-bold mb-2" for="route" class="">Route<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					
						<select class="mb-2 form-control country1 check_req routename" name="routename[]" id="routename1" disabled  multiple> 
						@foreach($route as $routename)
							<option value  ="{{$routename->id}}">{{$routename->route_code}} - {{$routename->route_name}}</option>
							@endforeach 
						</select> 		
		 		 </div>
				</div> <!--col-md-4-->
				<div class="col-md-4" id="detail_route1" style="display:none;">
				<div class="position-relative form-group ">
					<label class="font-weight-bold mb-2" for="route" class="">Route<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					
						<select class="mb-2 form-control country1 check_req routename" name="routename" id="routename2"  disabled> 
						<option value="0" ></option>
						@foreach($route as $routename)
							<option value  ="{{$routename->id}}">{{$routename->route_code}} - {{$routename->route_name}}</option>
							@endforeach 
						</select> 		
		 		 </div>
				</div> <!--col-md-4-->
		@else
        	<div class="col-md-4" id="detail_route">
				<div class="position-relative form-group ">
					<label class="font-weight-bold mb-2" for="route" class="">Route<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					
						<select class="mb-2 form-control country1 check_req routename" name="routename" id="routename" required > 
						<option value="0" ></option>
						@foreach($route as $routename)
							<option value  ="{{$routename->id}}">{{$routename->route_code}} - {{$routename->route_name}}</option>
							@endforeach 
						</select> 		
		 		 </div>
				</div> <!--col-md-4-->

				<div class="col-md-4" id="delivery_route" style="display:none;">
				<div class="position-relative form-group ">
					<label class="font-weight-bold mb-2" for="route" class="">Route<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					
						<select class="mb-2 form-control country1 check_req routename" name="routename[]" id="routename" required multiple> 
						@foreach($route as $routename)
							<option value  ="{{$routename->id}}">{{$routename->route_code}} - {{$routename->route_name}}</option>
							@endforeach 
						</select> 		
		 		 </div>
				</div> <!--col-md-4-->

		@endif  
	@else  
          <input  maxlength="120" readonly name="routename" id="routename"  type="hidden" class="form-control" value="{{isset($route[0]->id) ? $route[0]->id : ''}}" autocomplete="off" required>
	 @endif

	   <div class="col-md-4" id="detail_warehouse" style="display:none;">
		<div class="position-relative form-group "><label class="font-weight-bold mb-2" for="route" class="">Warehouse</label>
		</select> 
		<input  maxlength="250"  name="warehouse_id" id="warehouse" placeholder="" type="hidden" class="form-control" autocomplete="off">
		<input  maxlength="250"  name="vwarehouse" id="vwarehouse" placeholder="" type="text" class="form-control" autocomplete="off" readonly>
	   </div> 
	  </div>

	     <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<select class="mb-2 form-control check_req" name="status" id="status" required > 
			 @if(request()->route('id')) 
			  <option> </option>
			  <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
			  <option {{ $get_data->status == 'inactive' ? 'selected' : '' }}   value="inactive">Inactive</option>
			 @else 
			  <option> </option>
			  <option value ="active">Active</option>
			  <option value="inactive">Inactive</option>
			 @endif 
			</select>
		  </div>
		 </div> <!--col-md-4-->
		 </div> <!--form-row-->

		<div class="form-row">
		 	<div id="changeError" style="display:none;" class="col-md-12">
				<div class="alert alert-warning alert-dismissible" >
					
					<strong>Warning!</strong> Here type field cann't be change.
				</div>
			</div>
	   	</div> <!--form-row-->	

	  	</div>      <!--tab-pane active-->
                                                
		<div class="tab-pane" id="tab-eg115-1" role="tabpanel">

		<div class="form-row" id="transaction_details">

			<div class="col-md-4">
			<div class="position-relative form-group">
			<label class="font-weight-bold mb-2 " for="customer_from" class="">Customer From<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<input  maxlength="20" name="customer_from" id="customer_from" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->customer_from : '' }}" autocomplete="off" required>
			</div> 
			</div>
														  
			<div class="col-md-4">
			<div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="invoice_from" class="">Invoice From<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<input  maxlength="20" name="invoice_from" id="invoice_from" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->invoice_from : '' }}" autocomplete="off" required>
			</div>
			</div>
																
			<div class="col-md-4">
			<div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="order_from" class="">Order From<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<input  maxlength="20" name="order_from" id="order_from" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->order_from : '' }}" autocomplete="off" required>
			</div>
			</div>

			<div class="col-md-4">
			<div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="delivery_from" class="">Delivery From<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<input  maxlength="20" name="delivery_from" id="delivery_from" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->delivery_from : '' }}" autocomplete="off" required>
			</div>
			</div>
   
			<div class="col-md-4">
			<div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="collection_from" class="">Collection From<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> 
			</label>
			<input  maxlength="20" name="collection_from" id="collection_from" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->collection_from : '' }}" autocomplete="off" required>
			</div>
			</div>
	
			<div class="col-md-4">
			<div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="return_order_from" class=""> Return Order From<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<input  maxlength="20" name="return_order_from" id="return_order_from" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->return_order_from : '' }}" autocomplete="off" required>
			</div>
			</div>

			<div class="col-md-4">
		    <div class="position-relative form-group">
		     <label class="font-weight-bold mb-2" for="exchange_from" class="">Exchange From<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <input  maxlength="20" name="exchange_from" id="exchange_from" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->exchange_from : '' }}" autocomplete="off" required>
			</div>
			</div>
			 
			<div class="col-md-4">
		 	<div class="position-relative form-group">
		  	<label class="font-weight-bold mb-2" for="load_from" class="">Load From<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   	<input  maxlength="20" name="load_from" id="load_from" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->load_from : '' }}" autocomplete="off" required>
			</div>
		  	</div>

			<div class="col-md-4">
		 	<div class="position-relative form-group">
		  	<label class="font-weight-bold mb-2" for="unload_from" class="">Unload From<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   	<input  maxlength="20" name="unload_from" id="unload_from" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->unload_from : '' }}" autocomplete="off" required>
			</div>
		  	</div>

			<div class="col-md-4">
		 	<div class="position-relative form-group">
		  	<label class="font-weight-bold mb-2" for="expense_from" class="">Expense From<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   	<input  maxlength="20" name="expense_from" id="expense_from" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->expense_from : '' }}" autocomplete="off" required>
			</div>
		  	</div>

		</div>	<!--form-row-->

		<div class="form-row" id="transaction_details_for_technician"  style="display:none;">

		<div class="col-md-4">
			<div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="daily_inspection" class=""> Daily Inspection </label>
			<input  maxlength="20" name="daily_inspection" id="daily_inspection" placeholder="" type="text" class="form-control" value="{{ request()->route('id') ? ucfirst($get_data->daily_inspection) : '' }}" autocomplete="off" >
			</div>
			</div>

			<div class="col-md-4">
		    <div class="position-relative form-group">
		     <label class="font-weight-bold mb-2" for="pm_services" class=""> PM Services </label>
			 <input  maxlength="20" name="pm_services" id="pm_services" placeholder="" type="text" class="form-control" value="{{ request()->route('id') ? ucfirst($get_data->pm_service) : '' }}" autocomplete="off" >
			</div>
			</div>
			 
			<div class="col-md-4">
		 	<div class="position-relative form-group">
		  	<label class="font-weight-bold mb-2" for="break_down" class="">Break Down</label>
		   	<input  maxlength="20" name="break_down" id="break_down" placeholder="" type="text" class="form-control" value="{{ request()->route('id') ? ucfirst($get_data->break_down) : '' }}" autocomplete="off" >
			</div>
		  	</div>

		</div>	<!--form-row-->

		</div>      <!--tab-pane-->

		<div class="tab-pane" id="tab-eg115-2" role="tabpanel">
		 <div class="form-row">
		  <div class="col-md-4">
			<div class="position-relative form-group">
			 <label class="font-weight-bold mb-2" for="block_from_date" class="">Block From Date  </label>
			  <input  maxlength="120" name="block_from_date" id="block_from_date" placeholder="" type="date" class="form-control" value="{{ request()->route('id') ? $get_data->block_from_date : '' }}" autocomplete="off">
		   </div>
		 </div>
		 
	    <div class="col-md-4">

		 	<div class="position-relative form-group">
		  	<label class="font-weight-bold mb-2" for="block_to_date" class="">Block To Date</label>
		   	<input  maxlength="120" name="block_to_date" id="block_to_date" placeholder="" type="date" class="form-control" value="{{ request()->route('id') ? $get_data->block_to_date : '' }}" autocomplete="off">
			</div>
	       
	    </div>

        </div> <!--form-row-->
        </div> <!--tab-pane-->


		<div class="tab-pane" id="tab-eg115-3" role="tabpanel">
		<div class="form-row" id="allocation">

		<div class="col-md-12">
		<div class="position-relative form-group">

		<label for="" class="h5">Allocation on</label>

		</div>
		</div>

		<div class="col-md-2">
		<div class="position-relative form-group mt-4 ml-3">
		@if(request()->route('id'))
		
		<input type="radio" class="form-check-input" id="customer_radio" name="radio" value="1" {{ ($get_data->allocation_radio == 1 ? 'checked' : '' )}}>

		@else
		<input type="radio" class="form-check-input" id="customer_radio" name="radio" value="1" >
		@endif
		<label class="form-check-label" for="check1">Customer</label>
		
		</div>
		</div>



	
		<div class="col-md-3" >
			<div class="position-relative form-group ">
				<label class="font-weight-bold mb-2" for="option" class="">Select Option</label>
				<select class="mb-2 form-control country1" name="option" id="option"  > 
				@if(request()->route('id')) 
				<option value=""> </option>

				<option {{($get_data->allocation_select == 1 ? 'selected' : '') }} value ="1">Job Site</option>
				<option {{ ($get_data->allocation_select == 2 ? 'selected' : '') }} value ="2">Customer</option>
								
				@else  
				<option value=""> </option>

				<option value ="1">Job Site</option>
				<option value ="2">Customer</option>
				
				@endif
				</select> 
		</div>
		</div> <!--col-md-4-->


		<div class="col-md-3" >
			<div class="position-relative form-group ">
				<label class="font-weight-bold mb-2" for="route" class="">Route</label>
				<select class="mb-2 form-control country1" name="allocation_routename" id="allocation_routename"  > 
			@if(request()->route('id')) 
			<option value=""> </option>
			@foreach($route as $all_routename)
			<option {{ ($get_data->allocation_route == $all_routename->id ? 'selected' : '') }} value ="{{$all_routename->id}}">{{$all_routename->route_code}} - {{ucfirst($all_routename->route_name)}}</option>
			@endforeach
			@else  
			<option value=""> </option>
			@foreach($route as $all_routename)
			<option value ="{{$all_routename->id}}">{{$all_routename->route_code}} - {{ucfirst($all_routename->route_name)}}</option>
			@endforeach
			@endif
			</select> 
		</div>
		</div> <!--col-md-4-->



		<div class="col-md-4" >
			<div class="position-relative form-group ">
			<label class="font-weight-bold mb-2" for="customer" class="">Customer</label>
			<select class="mb-2 form-control" name="allocation_customer" id="allocation_customer"  > 
			@if(request()->route('id')) 
			<option value=""> </option>
			@foreach($customer as $customers)
			<option {{ ($get_data->allocation_customer == $customers->id ? 'selected' : '') }} value ="{{$customers->id}}">{{$customers->customer_code}} - {{ucfirst($customers->customer_name)}}</option>
			@endforeach
			@else 
			<option value=""> </option>
			@endif
			</select> 
		</div>
		</div> <!--col-md-4-->
		
		<div class="col-md-2" >
		<div class="position-relative form-group mt-4 ml-3">
		@if(request()->route('id'))
		<input type="radio" class="form-check-input" id="employee_radio" name="radio" value="2" {{ ($get_data->allocation_radio == 2 ? 'checked' : '' )}}>

		@else
		<input type="radio" class="form-check-input" id="employee_radio" name="radio" value="2">
		@endif
		<label class="form-check-label" for="check2">Employee</label>
	
		</div>	<!--position-relative-->
		</div>	<!--form-row-->


		<div class="col-md-3" >
			<div class="position-relative form-group ">
			<label class="font-weight-bold mb-2" for="employee" class="">Employee List</label>
			<select class="mb-2 form-control" name="allocation_employee" id="allocation_employee"  > 
			<option value=""></option>
			@if(request()->route('id')) 
			@foreach($employee as $employe)

			<option	{{($employe->id == $get_data->allocation_employee_list ? 'selected' : '')}} value="{{$employe->id}}">{{ucfirst($employe->emp_name)}} </option>

			@endforeach
			@else  
			@foreach($employee as $employe)

			<option value="{{$employe->id}}">{{ucfirst($employe->emp_name)}} </option>

			@endforeach
			@endif
			</select> 
		</div>
		</div> <!--col-md-4-->


		</div> <!--form-row-->
        </div> <!--tab-pane-->


       </div> <!--tab-content-->
      </div> <!--card-body-->
     </div> <!--mb-3 card-->
								
        <div class="text-center full-width-box">
		  @if(request()->route('id'))
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg sub_btn">Update</button>
		  @else 
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg sub_btn">Save</button>
		  @endif
		   <a href="{{route('salesman_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
	      </div>
         </form>
        </div> <!--card-body-->
        </div> <!--card-body-->
       </div> <!--main-card mb-3 card-->
      </div> <!--tab-pane tabs-animation fade show active-->
     </div> <!--tab-content-->
    @include('theme_layout/footer')
<script>
 var jq = $.noConflict();
 function checkForm(form)
  {
     form.btnsubmit.disabled = true;
    return true;
  }
   
  	$(".sub_btn").click(function(){
    $("#salesman_type").prop("disabled", false);
    var submit_type =  jq('#salesman_type').val();
	 if(submit_type == 20)		// Here "Type == 20" means salesman type is technician
	{
		 jq('#delivery_route').empty();	
		jq('#detail_warehouse').empty();
		jq('#transaction_details').empty();	

	}
	else{

		jq("#transaction_details_for_technician").empty();
		jq("#allocation_tab").empty();
 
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
        })
        }
    	});
  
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
   
		var saleman_type_edit = jq('#salesman_type_id_edit').val();
		
		/* if(saleman_type_edit == 20 || saleman_type_edit == 2){ */
	  if(saleman_type_edit == 20){
		jq('#detail_route').hide();	
		jq('#detail_warehouse').hide();
		jq('#transaction_details').hide();	
		jq("#transaction_details_for_technician").show();
		jq("#allocation_tab").show();

		$("#salesman_type").prop("disabled", true);


		$('#changeError').show();


		}else if(saleman_type_edit == 2){
			
		/* 	jq('#delivery_route').hide();	
			jq('#delivery_route').empty(); */
			/* jq('#detail_route1').empty();
			jq('#detail_route1').hide(); */
			

		} else{

			jq('#detail_route').show();	
			jq('#delivery_route').hide();	
			jq('#detail_warehouse').show();
			jq('#transaction_details').show();	
			jq("#transaction_details_for_technician").hide();
			jq("#allocation_tab").hide();

		}

	@endif
	   
	   <?php if(request()->route('id')!='') 
	  {
		  ?>
	   route='';
	   var route =  jq('#routename').val();
	     get_warehouse(route);
	    <?php
	   }
	   ?>
	   $('#salesman_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('.routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
	   $('#option').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});		
	   $('#allocation_routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#allocation_customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#allocation_employee').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

 	 
	   var route = '';
  
	   @if(count($route)<=1)
	         route =  jq('#routename').val();
			salesman_type =  jq('#salesman_type').val();
			@if(salesman_type=='3')
		  get_warehouse(route);  
		  @endif
		   @endif

	   $(".routename").change(function(){ 
		 
		  var route =  jq('#routename').val();
		 var salesman_type =  jq('#salesman_type').val();
			 if(salesman_type=='3'){
		  get_warehouse(route);  
		       }
          
		 });
		
		function get_warehouse(route)
         {
	     jq.ajax({
		      url: "{{ URL('get_warehouse_2') }}" +"/" + route,
              type:"GET",
              
          success:function(respons)
          {
		 
			var data;
			if(respons)
			{
				 var json = JSON.parse(respons);
			 // 	data=respons.split("-");
				 
				 $('#warehouse').val(json.warehouse_id);
			     $('#vwarehouse').val(json.warehouse_code +" - "+ json.warehouse_name);
				//	jq('#warehouse').val(data[0]);
				//	jq('#vwarehouse').val(data[1]+' - '+data[2]);

			}
			else
			{
				jq('#warehouse').val(' ');
				jq('#vwarehouse').val(' ');
			}
         
          }
       });
     }

	 


	$("#allocation_routename").change(function(){
		var allocation_route =  jq('#allocation_routename').val();
		 
        get_customer(allocation_route);  
		
	});




	 function get_customer(allocation_route)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('salesman/get_allocation_customer/') }}" +"/" + allocation_route,
               type:"GET",
              
                 success:function(respons)
                {
                if(respons)
			    {
				jq('#allocation_customer').html(respons);
				$('#allocation_customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#allocation_customer')[0].sumo.reload();
			   }
         
            }
         });
     }

	




	 $("#salesman_type").change(function(){

		$("#salesman_type").prop("disabled", true);

		var type =  jq('#salesman_type').val();
		 
        if(type == 20)		// Here "Type == 20" means salesman type is technician
		{
			
			jq('#detail_route').hide();	
			jq('#detail_warehouse').hide();
			jq('#transaction_details').hide();	
			jq("#transaction_details_for_technician").show();
			jq("#allocation_tab").show();
			jq('#detail_route').empty();
			jq('#delivery_route').show();	

		}else if(type == 2)		// Here "Type == 25" means salesman type is delivery
		{
			@if(request()->route('id'))	

			document.getElementById("routename1").removeAttribute("disabled");
			jq('#delivery_route').show();	
			jq('#detail_route').hide();	
			jq('#detail_route1').hide();	
			jq('#detail_route').empty();
			jq('#detail_route1').empty();
			jq('#detail_warehouse').hide();

			@else
			jq('#delivery_route').show();	
			jq('#detail_route').hide();	
			jq('#detail_route1').hide();	
			jq('#detail_route').empty();
			jq('#detail_route1').empty();
			jq('#detail_warehouse').hide();
			@endif

		}else if(type == 1)		// Here "Type == 25" means salesman type is delivery
		{

			@if(request()->route('id'))	

			document.getElementById("routename2").removeAttribute("disabled");
			jq('#delivery_route').hide();	
			jq('#detail_route1').show();	
			jq('#detail_route').hide();	
			jq('#detail_warehouse').hide();
			jq('#detail_route').empty();	
			jq('#delivery_route').empty();
			
			@else

			jq('#delivery_route').hide();	
			jq('#detail_route1').show();	
			
			jq('#detail_warehouse').hide();
			
			jq('#delivery_route').empty();
            @endif

		}else{
			jq('#delivery_route').empty();
			jq('#detail_route').show();	
			jq('#detail_warehouse').show();
			jq('#transaction_details').show();	
			jq("#transaction_details_for_technician").hide();
			jq("#allocation_tab").hide();


		}
		

		
		});


	 
		$(function(){
  
  $('#eye').click(function(){
       
        if($(this).hasClass('fa-eye-slash')){
           
          $(this).removeClass('fa-eye-slash');
          
          $(this).addClass('fa-eye');
          
          $('#salesman_password').attr('type','text');
            
        }else{
         
          $(this).removeClass('fa-eye');
          
          $(this).addClass('fa-eye-slash');  
          
          $('#salesman_password').attr('type','password');
        }
    });
});

   
	});
</script>
 