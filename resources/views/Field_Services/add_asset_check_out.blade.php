
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Check Out
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>  
    </div>  
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('asset_check_out_save') }}" method="post">
			{{ csrf_field() }}

			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Check Out Number:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-8">
				<div class="position-relative form-group"> 
				<input name="check_out_code" id="check_out_code" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->check_out_code : $last_code}}" readonly="readonly" autocomplete="off" required>  
				</div>
			</div>
			</div>

			<div class="row">
		  <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for="reservation_type" class="">Check Out Method<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	        	  </div>
				 </div>  
				<div class="col-md-8">
				<div class="position-relative form-group">
					<select class="mb-2 form-control check_req" name="check_out_type" id="check_out_type" required>  
					@if(request()->route('id')) 												
						<option></option>
						<option {{ $get_data->check_out_type == '1' ? 'selected' : '' }} value ="1">Without Reservation</option>
						<option {{ $get_data->check_out_type == '2' ? 'selected' : '' }} value ="2">With Reservation</option> 
					@else 
						<option></option>
						<option value ="1">Without Reservation</option>
						<option value ="2">With Reservation</option> 
					@endif	 
				</select>
				</div>
				</div> 
			</div> 
  {{-- Without Reservation start --}}

			<div class="row" style="display: none" id="asset_name_dirc">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Asset:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>

		  <div class="col-md-8">
			 <div class="position-relative form-group"> 
			  @if(request()->route('id'))
			   <input  name="asset_id" id="" type="text" value="{{$assetdata[0]->asset_code}}-{{$assetdata[0]->asset_description}}" class="form-control check_req" readonly> 
				<input  name="asset_without_res" id="asset_dirc" type="hidden" value="{{$assetdata[0]->id}}" class="form-control " readonly> 
			   @else
			  <select class="mb-2 form-control asset asset_details" name="asset_id_without_res" id="asset_dirc"  > 
			   <option value=""> </option>
			  @foreach($asset as $asset) 
			 <option value="{{$asset->id}}">{{$asset->asset_code}}-{{$asset->asset_description}}</option>
			 @endforeach
			</select> 
			@endif
		   </div> 
	      </div>  
	     </div> 
  
			<div class="row" style="display: none" id="asset_tag_dirc">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Asset Tag:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-8">
				<div class="position-relative form-group"> 
				<input   name="asset_tag_id_without_res" id="asset_tag_id" placeholder="" type="text" value="{{ request()->route('id') ? $assetdata[0]->asset_tag_id : ''}}" class="form-control check_req" readonly>  
			</div>  
			</div> 
			</div> 

			 <div class="row" id="check_out_date_resrvation" style="display:none">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Check Out Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<input name="check_out_date_without_res" type="date" id="check_out_date_dirc" placeholder=""  class="form-control" value="" autocomplete="off"  >
	          </div>
	         </div>
			 </div> 

  		<div class="row" id="reservation_type_direct" style="display:none">
		  <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for=" " class="">Check Out Type:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	        	  </div>
				 </div>   
			<div class="col-md-8">
    		  <div class="position-relative form-group">
    		   <select class="mb-2 form-control check_req" name="reservation_type_without_res" id="reservation_type_dir" >  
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
			   </div>  

			   <div class="row" id="usages_direct" style="display:none">
		  <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for=" " class="">Assigned To:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	        	  </div>
				 </div>   
			<div class="col-md-8">
    		  <div class="position-relative form-group">
    		   <select class="mb-2 form-control check_req" name="usages_id_without_res" id="usage_dir" >  
	  			  @if(request()->route('id')) 												
					<option>   </option>
					<option {{ $get_data->usages_id == '1' ? 'selected' : '' }} value ="1">Site</option>
					<option {{ $get_data->usages_id == '2' ? 'selected' : '' }}   value="2">Employee</option>   
					<option {{ $get_data->usages_id == '3' ? 'selected' : '' }}   value="3">Customer</option>                                          
				@else 
					<option>   </option>
					<option value ="1">Site</option>
					<option  value="2">Employee</option>  
					<option  value="3">Customer</option> 
					@endif	 
				</select>
				</div>
				</div>
			   </div>  

		<div class="row" id="site_direct" style="display:none">
		  <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for=" " class="">Site:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	        	  </div>
				 </div>   
			<div class="col-md-8">
    		  <div class="position-relative form-group">
    		   <select class="mb-2 form-control"  name="site_name_id_without_res" id="sites_id"> 
				<option value=""> </option> 
				@if(request()->route('id')) 
				@for($i=0 ; $total_site>$i; $i++)
					<option {{$get_site[$i]->id == $get_data->site_id ? 'selected' : '' }} value="{{$get_site[$i]->id}}" >{{$get_site[$i]->site_name}} </option>
					@endfor
					@else
					@foreach($site as $site)
					<option value="{{$site->id}}">{{$site->site_code}} - {{$site->site_name}}</option>
					@endforeach
					@endif
				</select>  
				</div>
				</div>
			   </div>  
  
		<div class="row" id="employee_direct" style="display:none">
		  <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for=" " class="">Employee:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	        	  </div>
				 </div>   
			<div class="col-md-8">
    		  <div class="position-relative form-group">
    		   <select class="mb-2 form-control"  name="emp_id_without_res" id="employees_id" > 
		<option value=""> </option>
			@if(request()->route('id')) 
			@for($i=0 ; $total_employee>$i; $i++)
			<option {{$get_employee[$i]->id == $get_data->employee_id ? 'selected' : '' }} value="{{$get_employee[$i]->id}}" >{{$get_employee[$i]->emp_name}} </option>
			@endfor 
			@else
       		 @foreach($employee as $employee)
			<option value="{{$employee->id}}">{{$employee->emp_code}} - {{$employee->emp_name}}</option>
			@endforeach
			 @endif
			 </select>  
		  </div>
		 </div>
		</div>  

	  <div class="row" id="customer_direct" style="display:none">
		  <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for=" " class="">Customer:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	        	  </div>
				 </div>   
			<div class="col-md-8">
    		  <div class="position-relative form-group">
    		    <select class="mb-2 form-control"  name="customer_code_id_without_res" id="customers_id" > 
					<option value=""> </option>
					@if(request()->route('id'))
					@for($i=0 ; $total_customer>$i; $i++)
						<option {{$customer[$i]->id == $get_data->customer_id ? 'selected' : '' }} value="{{$customer[$i]->id}}" >{{$customer[$i]->customer_name}} </option>
						@endfor
				@else
					@foreach($customer as $customer)
					<option value="{{$customer->id}}">{{$customer->customer_code}} - {{$customer->customer_name}}</option>
					@endforeach
					@endif
					</select>  
				</div>
				</div>
			   </div>  

		  <div class="row" id="check_in_date_resrvation" style="display:none">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2"> Expected Return Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="resev_return_date_without_res" id="check_in_date_dirc" placeholder="" type="date" class="form-control" value="" autocomplete="off" >
				 
	          </div>
	         </div>
			 </div>  

  {{-- Without Reservation end --}}



          {{-- With Reservation start --}}
			<div class="row" id="resrvation_no_hide" style="display:none">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Reservation No:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				@if(request()->route('id'))
				   <input  placeholder="" type="text" maxlength="25" class="form-control" value="{{$get_editdata[0]->asset_reservation_code}}" readonly autocomplete="off" >
				   <input name="reservation_no" id="reservation_no" placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$get_editdata[0]->reservation_no}}" autocomplete="off" >
				   @else
                   <select class="mb-2 form-control" name="reservation_no" id="reservation_no"  > 
                   <option value="">Select  </option>
				  @foreach($reserve_data as $reserve_datas) 
			      <option  value="{{ $reserve_datas->id }}">{{ $reserve_datas->asset_reservation_code }}</option> 
                  @endforeach
                   @endif				   
                 </select>
	          </div>
	         </div>
			 </div>	 
			
             <div class="row" id="resrvation_date_hide" style="display:none">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Reservation Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<input name="status_code" id="status_code" placeholder="" type="hidden" maxlength="25" class="form-control" value="" autocomplete="off" >
				
				<input name="reservation_date" id="reservation_date" placeholder="" type="text" class="form-control" value="" autocomplete="off" readonly >
	          </div>
	         </div>
			 </div>	

			 <div class="row" id="asset_hide" style="display:none">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<input name="asset" id="asset" placeholder="" type="text" class="form-control" value="" autocomplete="off" readonly >
	            <input name="asset_id" id="asset_id"  placeholder="" type="hidden" maxlength="25" class="form-control" value="" autocomplete="off" >
			</div>
	         </div>
			 </div>  

             <div class="row" id="check_out_date_hide" style="display:none">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Check Out Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<input name="check_out_date" type="text" id="check_out_date" placeholder=""  class="form-control" value="" autocomplete="off" readonly >
	          </div>
	         </div>
			 </div>  
			   
			 <div class="row" id="usages_hide" style="display:none">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Customer/Employee/Site:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div> 
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="usages"  id="usages" placeholder=""  readonly  class="form-control" value="" autocomplete="off" >
                <input name="usages_id"  type="hidden" id="usages_id" placeholder=""  readonly  class="form-control" value="" autocomplete="off" >
	          </div>  
	         </div>
			 </div>

			 <div class="row cust" style="display:none;">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Customer :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="customer_code"  id="customer_code" placeholder=""  readonly  class="form-control" value="" autocomplete="off">
                <input name="customer_code_id"  type="hidden" id="customer_code_id" placeholder=""  readonly  class="form-control" value="" autocomplete="off"  >
				<input name="cust_address"  id="cust_address" type="hidden" placeholder=""  readonly  class="form-control" value="" autocomplete="off"  >
                <input name="cust_city"  id="cust_city" type="hidden" placeholder=""  readonly  class="form-control" value="" autocomplete="off"  >

	          </div>  
	         </div>
			 </div>
  
			 <div class="row sit" style="display:none;">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Site :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="site_name"  id="site_name" placeholder=""  readonly  class="form-control" value="" autocomplete="off" >
                <input name="site_name_id"  type="hidden" id="site_name_id" placeholder=""  readonly  class="form-control" value="" autocomplete="off" >
                <input name="address_site"  id="address_site" type="hidden" placeholder=""  readonly  class="form-control" value="" autocomplete="off" >
                <input name="city_site"  id="city_site"  type="hidden" placeholder=""  readonly  class="form-control" value="" autocomplete="off" >

	          </div>  
	         </div>
			 </div>
  
			 <div class="row emp" style="display:none;">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Employee:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="emp_name"  id="emp_name" placeholder=""  readonly  class="form-control" value="" autocomplete="off">
                <input name="emp_id"  type="hidden" id="emp_id" placeholder=""  readonly  class="form-control" value="" autocomplete="off">
                <input name="emp_city"  type="hidden" id="emp_city" placeholder=""  readonly  class="form-control" value="" autocomplete="off">
                <input name="emp_address"  type="hidden" id="emp_address" placeholder=""  readonly  class="form-control" value="" autocomplete="off">
	          </div>  
	         </div>
			 </div>
 
			 <div class="row" id="expected_return_date_hide" style="display:none">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2"> Expected Return Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="resev_return_date" id="resev_return_date" placeholder="" type="text" class="form-control" value="" autocomplete="off" readonly>
				 <input name="reservation_type" id="reservation_type" placeholder="" type="hidden" class="form-control" value="" autocomplete="off" readonly>
	          </div>
	         </div>
			 </div>  

  {{-- With Reservation End --}}

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Employee Check Out:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<select id="employee_check_out_to" name="employee_check_out_to" class="form-control ">
				<option value="">Select</option>
				{{ $total=count($get_data) }}
				 @if(request()->route('id'))
				  @for($i =0; $i < $total ; $i++ )
				 
			      <option {{$get_data[$i]->id == $get_editdata[0]->employee_check_out_to_id ? 'selected' : '' }} value="{{ $get_data[$i]->id }}">{{$get_data[$i]->emp_code}} - {{ $get_data[$i]->emp_name }}</option>
				 
                   @endfor 
				  @else
					@for($i =0; $i < $total; $i++ )
				 
			      <option  value="{{ $get_data[$i]->id }}">{{$get_data[$i]->emp_code}} - {{ $get_data[$i]->emp_name }}</option>  
				  @endfor 
				  
				  @endif
				</select>
	          </div>
	         </div>
			 </div>  
			 
			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Check Out Note:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				 @if(request()->route('id'))
                  <textarea name="check_out" id="check_out" rows="5" cols="30" class="form-control" value="" autocomplete="off" required>{{$get_editdata[0]->check_out_note}} </textarea>
			    @else
				  <textarea name="check_out" id="check_out" rows="5" cols="30" class="form-control" value="" autocomplete="off" required> </textarea>	
				@endif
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
	        <select class="mb-2 form-control check_req" name="status" id="status" required>  
	          @if(request()->route('id')) 												
	            <option></option>
				<option {{ $get_data->status == 'Pending' ? 'selected' : '' }} value ="Pending">Pending</option>
	            <option {{ $get_data->status == 'Received' ? 'selected' : '' }} value ="Received">Received</option>
	            <option {{ $get_data->status == 'Not-Received' ? 'selected' : '' }}   value="Not-Received">Not-Received</option>                                            
	         @else 
	            <option></option>
				<option value ="Pending">Pending</option>
	            <option value ="Received">Received</option>
	            <option  value="Not-Received">Not-Received</option>  
	         @endif	 
	      </select>
         </div>
        </div>
       </div> 
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered By:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				@if(request()->route('id'))
				<input name="enter_by34" id="enter_by123" placeholder=""   maxlength="25" class="form-control" value="{{$get_editdata[0]->first_name}} - {{$get_editdata[0]->last_name}}" autocomplete="off" readonly required>
				<input name="enter_by"  placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$get_editdata[0]->enterid}}" autocomplete="off" required>
			    @else
				<input name="enter_by34" id="enter_by123" placeholder=""   maxlength="25" class="form-control" value="{{$login_user[0]->first_name}} - {{$login_user[0]->last_name}}" autocomplete="off" readonly required>
				<input name="enter_by"  placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$login_user[0]->id}}" autocomplete="off" required>
				@endif
	          </div>
	         </div>
			 </div> 
            
			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				@if(request()->route('id'))	
				<input name="enter_date" id="enter_date" placeholder="" type="text" class="form-control" value="{{$get_editdata[0]->entered_date}}" readonly autocomplete="off" required>
				@else
                <input name="enter_date" id="enter_date" placeholder="" type="text" class="form-control" value="{{date('Y-m-d')}}" readonly autocomplete="off" required>
				@endif
			</div>
	         </div>
			 </div>		
		
        @if(request()->route('id'))
		
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ request()->route('id') ? $get_editdata[0]->id : '' }}" >
        @endif


	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@endif
			<a href="{{route('asset_check_out_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	 </form>
	   
	   
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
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
         $('#reservation_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#employee_check_out_to').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#check_out_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#reservation_type_dir').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#usage_dir').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#sites_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#employees_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#customers_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#asset_dirc').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    
	
		jq("#asset_dirc").click(function(){
			   var asset_dirc = jq('#asset_dirc').val();
               
			   get_asset(asset_dirc);
              
			 });
		    function get_asset(id)
             { 
				jq.ajax({
				url: "{{ URL('get_asset_tags/') }}"+"/" +id,   
				type:"GET",

			success:function(respons)
			  {
				  var json = JSON.parse(respons);
			      jq('#asset_tag_id').val(json.asset_tag_id);
			 
				}
			});
			}

			jq("#usage_dir").click(function(){
			   var usages_dire = jq('#usage_dir').val(); 
              
			   if(usages_dire=='1'){
				 
                jq('#site_direct').show();
 				jq('#customer_direct').hide();
				jq('#employee_direct').hide();
				jq('#customer_direct').val('');
				jq('#employee_direct').val('');
			   }else if(usages_dire=='2'){
				 
			     jq('#employee_direct').show();
				 jq('#site_direct').hide();
				 jq('#customer_direct').hide();
				 jq('#site_direct').val('');
				 jq('#customer_direct').val('');
			   }else if(usages_dire=='3'){
				 
			     jq('#customer_direct').show();
				 jq('#employee_direct').hide();
				 jq('#site_direct').hide();
				 jq('#employee_direct').val('');
				 jq('#site_direct').val('');
			   }
			 });
		    
  

		   $("#check_out_type").change(function(){
		var check_out_types = jq('#check_out_type').val();
		 
			 if(check_out_types=='2'){
				$('#resrvation_no_hide').show();
				$('#resrvation_date_hide').show();
				$('#asset_hide').show();
				$('#check_out_date_hide').show(); 
				$('#usages_hide').show();
				$('#expected_return_date_hide').show(); 

				 $('#asset_name_dirc').hide();
				 $('#reservation_type_direct').hide();
				 $('#usages_direct').hide();
				 $('#check_out_date_resrvation').hide();
				 $('#check_in_date_resrvation').hide();
                 $('#asset_tag_dirc').hide();
                 
				 $('#check_in_date_dirc').val('');
				 $('#check_out_date_dirc').val('');
				 $('#asset_dirc').val('');
			 	 $('#asset_tag_id').val(''); 
				 $('#reservation_type_dir').val('');
				 $('#usage_dir').val('');
				 $('#sites_id').val('');
			 	 $('#employees_id').val(''); 
				 $('#customers_id').val(''); 
				         
			 }else if(check_out_types=='1'){
				 
				 $('#asset_name_dirc').show();
				 $('#reservation_type_direct').show();
				 $('#usages_direct').show();
				 $('#check_out_date_resrvation').show();
				 $('#check_in_date_resrvation').show();
				 $('#asset_tag_dirc').show();

				$('#resrvation_no_hide').hide();
				$('#resrvation_date_hide').hide();
				$('#asset_hide').hide();
				$('#check_out_date_hide').hide(); 
				$('#usages_hide').hide();
				$('#expected_return_date_hide').hide();
					 

				$('#reservation_date').val('');
				$('#check_out_date').val('');
				$('#asset').val('');
				$('#usages').val(''); 
				$('#resev_return_date').val(''); 
				$('#emp_name').val(''); 
				$('#customer_code').val(''); 
				$('#site_name').val('');  
				$('#asset_id').val('');
				$('#usages_id').val('');
				$('#city_site').val('');
				$('#address_site').val('');
				$('#emp_id').val('');
				$('#emp_city').val('');
				$('#emp_address').val('');
				$('#cust_city').val('');
				$('#customer_code_id').val('');
				$('#site_name_id').val('');
				$('#cust_address').val(''); 
				$('#reservation_type').val('');
			 }
		 
		 	
     });
		
		var reserv_edit = jq('#reservation_no').val();
		if(reserv_edit!=''){
			
			get_reservedata(reserv_edit);
		}
	  $("#reservation_no").change(function(){
		var reserveno = jq('#reservation_no').val();
		if(reserveno!=''){
		    get_reservedata(reserveno);
		}else{
			$('#reservation_date').val('');
			$('#check_out_date').val('');
			$('#asset').val('');
			$('#usages').val(''); 
			$('#resev_return_date').val(''); 
			$('#emp_name').val(''); 
			$('#customer_code').val(''); 
			$('#site_name').val(''); 
		}		
     });
		<!--get_material_price-->
   function get_reservedata(reserveno){
		 
	  jq.ajax({
		   url: "{{ URL('get_reserve_data/') }}"+"/" +reserveno,       
		   type:"GET",
		   
	   success:function(respons)
	   {
		 if(respons)
		 {
			  var json = JSON.parse(respons);
			   
			 $('#reservation_date').val(json.reserve_date);
			 $('#check_out_date').val(json.check_out_date);
			 $('#asset').val(json.asset_code +" - "+ json.asset_description);
			 $('#asset_id').val(json.asset_id);
			 $('#usages_id').val(json.usage);
             $('#site_name').val(json.site_code +" - "+ json.site_name);
			 $('#city_site').val(json.city_site);
			 $('#address_site').val(json.address_site);
			 $('#emp_name').val(json.emp_code +" - "+ json.emp_name);
			 $('#emp_id').val(json.emp_id);
			 $('#emp_city').val(json.emp_city);
			 $('#emp_address').val(json.emp_address);
			 $('#cust_city').val(json.cust_city);
			 $('#customer_code').val(json.customer_code +" - "+ json.customer_name);
			 $('#customer_code_id').val(json.customer_id);
			 $('#site_name_id').val(json.site_id);
			 $('#cust_address').val(json.cust_address);
			 $('#resev_return_date').val(json.check_in_date);
			 $('#reservation_type').val(json.reservation_type);
 
			   var usage  =  json.usage;
                
			 if(usage=='2'){
				var new1 = "Employee"; 
				 $('.cust').hide();
				 $('.emp').show();
				 $('.sit').hide();
			 }else if(usage=='1'){
				 var new1 = "Job Site"; 
				 $('.cust').hide();
				 $('.emp').hide();
				 $('.sit').show();
			 }else if(usage=='3'){
				 var new1 = "Customer"; 
				 $('.cust').show();
				 $('.emp').hide();
				 $('.sit').hide();
			 }else{
				var new1 = ""; 
			 }
			 $('#usages').val(new1); 
		 }
	   }
	});
  }  
		  
     });	 
</script>
       

