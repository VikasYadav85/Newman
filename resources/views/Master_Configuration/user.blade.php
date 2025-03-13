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
	       Users
         </div>

    </div>
							
		<div class="page-title-actions"> 
		 <div class="d-inline-block dropdown">
		  <a href="{{route('user_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
		 </div>
		</div> 
   </div>
  </div>            
  		 
		<div class="tab-content">
	     <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body">
		    <form id="" class="" onsubmit="return checkForm(this);" action="{{ route('user_store') }}" method="post"  enctype="multipart/form-data">
		     {{ csrf_field() }}
		      <div class="mb-3 card">	
		       <div class="card-header card-header-tab-animation">
		        <ul class="nav nav-justified">
		         <li class="nav-item">
				  <a data-toggle="tab" href="#tab-eg115-0" class="active nav-link"> User Information</a></li>
			     <li class="nav-item">
				  <a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Business Territory</a></li>
		         <li class="nav-item">
				  <a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Block</a></li>
		        </ul>
		       </div>
											 
		<div class="card-body">	
		 <div class="tab-content">	
		  <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">									  
		   <div class="form-row">
	        <div class="col-md-4">
		     <div class="position-relative form-group">
		      <label class="font-weight-bold mb-2" for="user_role" class="">User Role<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			  <select class="mb-2 form-control" name="user_role" id="user_role" required >
			   @if(request()->route('id')) 
			    @foreach($user_role as $user_rolename)
			     <option {{$get_data->user_role == $user_rolename->id ? 'selected' : '' }} value ="{{$user_rolename->id}}">{{$user_rolename->role_code}} - {{$user_rolename->role_name}}</option>
			    @endforeach
			   @else 
			     <option value=""> </option>
			    @foreach($user_role as $user_rolename)
			     <option  value ="{{$user_rolename->id}}">{{$user_rolename->role_code}} - {{$user_rolename->role_name}}</option>
			    @endforeach 
			   @endif 
			 </select>
			</div>
		   </div> <!1--col-md-4-->
											
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="user_code" class="ml-2 font-weight-bold">User Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input maxlength="30" name="user_code" id="user_code" placeholder=" " type="text" value="{{$last_code}}" readonly="readonly" class="form-control" autocomplete="off" required>
		  <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden" autocomplete="off">
		 </div>
	    </div>
		
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="user_name" class="ml-2 font-weight-bold">First Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input maxlength="50" name="first_name" id="first_name" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->first_name : '' }}" class="form-control" autocomplete="off" required>
		 </div>
	    </div>
      </div> <!--form-row-->
	 
        <div class="form-row">	
	     <div class="col-md-4"> 
		  <div class="position-relative form-group">
		  <label for="last_name" class="ml-2 font-weight-bold">Last Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
		  <input maxlength="50" name="last_name" id="last_name" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->last_name : '' }}" class="form-control" autocomplete="off" required>
		 </div>
	    </div>
											
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="user_name" class="ml-2 font-weight-bold">User Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
		 <input maxlength="50" name="user_name" id="user_name" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->user_name : '' }}" class="form-control" autocomplete="off" required>
		</div>
	   </div> 
	   <div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="user_dob" class="ml-2 font-weight-bold">User DOB<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
		 <input maxlength="50" name="user_dob" id="user_dob" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->user_dob : '' }}" class="form-control" autocomplete="off" required>
		</div>
	   </div>
	
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="user_password" class="ml-2 font-weight-bold">User Password<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
		 <input maxlength="30" name="user_password" id="user_password" placeholder="" type="password" value="" class="form-control" autocomplete="off" {{ request()->route('id') ?  '' : 'required' }}></div>
	     </div> 
      
	     <div class="col-md-4">
		  <div class="position-relative form-group"><label for="address" class="ml-2 font-weight-bold">Address</label><input  name="address" id="address" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->address : '' }}" class="form-control" autocomplete="off">
		 </div>
	    </div>
	
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="city" class="ml-2 font-weight-bold">City</label>
		 <input maxlength="50" name="city" id="city" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->city : '' }}" class="form-control" autocomplete="off">
		 </div>
	    </div>

		<div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="user_country" class="ml-2 font-weight-bold">Country</label>
		 <input maxlength="50" name="user_country" id="user_country" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->user_country : '' }}" class="form-control" autocomplete="off">
		 </div>
	    </div>
	
	
	<div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="zip" class="ml-2 font-weight-bold">Zip </label>
	    <input maxlength="50" name="zip" id="zip" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->zip : '' }}" class="form-control" autocomplete="off">
	  </div>
	</div>																						
   										
	     <div class="col-md-4">
		  <div class="position-relative form-group"><label for="email" class="ml-2 font-weight-bold">Email<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="50" name="email" id="email" placeholder="" type="email" value="{{ request()->route('id') ? $get_data->email : '' }}" class="form-control" autocomplete="off" required>
		 </div>
	    </div>
	
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="contact_no" class="ml-2 font-weight-bold">Contact No.<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input type="text" name="contact_no" maxlength="15" id="myinput" value="{{ request()->route('id') ? $get_data->contact_no : '' }}" class="form-control" autocomplete="off" onkeypress="return isNumberKey(event)" required></div>
	    </div>
	
	    @php
		 $img= request()->route('id');
		@endphp	 
	      @if($img!='')
           <div class="col-md-4">
		    <div class="position-relative form-group"><label for="user_profile_pic" class="font-weight-bold mb-2">User Profile Photo </label>&nbsp; &nbsp; 
		     <!-- <img src="{{asset('storage/app/'.$get_data->user_profile_pic)}}" alt="" height="80px" width="70px" class="ml-4">   -->
			 <a class="image-link" href="{{asset('storage/app/'.$get_data->user_profile_pic)}}">Show image</a>	
		     <input  name="user_profile_pic" value="{{$get_data->user_profile_pic}}" id="user_profile" placeholder="" type="file"  class="form-control" autocomplete="off" ></div>
	       </div> 
		  @else
	       <div class="col-md-4">
		   <div class="position-relative form-group">
			<label for="user_profile_pic" class="font-weight-bold mb-2">User Profile Photo</label> 
		   <input name="user_profile_pic" id="user_profile" placeholder="" type="file"  class="form-control"  autocomplete="off" >
		 </div>
	   </div>
	    
		@endif 	
    <!--   
	     <di class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="company_name" class="ml-2 font-weight-bold">Company Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <select class="mb-2 form-control" name="company_name" id="company_name" required >  
			 @if(request()->route('id')) 
		      @foreach($company_name as $comp)
		       <option {{$get_data->company_name == $comp->id ? 'selected' : '' }} value ="{{$comp->id}}">{{$comp->company_code}} - {{$comp->company_name}}</option>
		      @endforeach 
		     @else 
		       <option value=""> </option>
		      @foreach($company_name as $comp)
		       <option  value ="{{$comp->id}}">{{$comp->company_code}} - {{$comp->company_name}}</option>
		      @endforeach 
		     @endif	 
		    </select> 
	       </div> 
	     </di> -->

		 
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select class="mb-2 form-control" name="status" id="status" required >  
		   @if(request()->route('id')) 
		    <option> </option>
		    <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
		    <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option> 
		  @else 
		    <option> </option>
		    <option value ="active">Active</option>
		    <option value="inactive">Inactive</option>
		  @endif	 
		</select> 
	   </div>
	 </div> <!--col-md-4-->
    </div> <!--form-row-->
   </div> <!--tab-pane active-->
   
		<div style="height:300px;" class="tab-pane" id="tab-eg115-1" role="tabpanel">
		<div class="form-row">
       
		<div class="col-4" style="padding: 0px 0px 0px 70px;">
			<label class="font-weight-bold ml-2" for="fin_start_date"  style="margin: 20px 0px 0px 0px;">Adminstrator</label> 
		</div>
		@if(request()->route('id'))
		 <div class="col-5">
			<label class='switch'  style="margin: 15px 0px 0px 0px;"> 
				<input class="all_gl" type='checkbox' id='checkbox' name='is_administrator' style='margin-left:100px'  value='1' {{ $get_data->is_administrator=="1"? 'checked':'' }}> 
					<span class='slider round'></span>
			</label> 
		</div>
@else
<div class="col-5">
			<label class='switch'  style="margin: 15px 0px 0px 0px;"> 
				<input class="all_gl" type='checkbox' id='checkbox' name='is_administrator' style='margin-left:100px'  value='1'> 
					<span class='slider round'></span>
			</label> 
		</div>
@endif
		</div>

		<div class="form-row" style="margin: 8px 0px 0px 0px;">
		 
		<div class="col-4" style="padding: 21px 0px 0px 66px;">
			<label class="font-weight-bold ml-2" for="fin_start_date">Warehouse Access</label> 
		</div>
		@if(request()->route('id'))
		<div class="col-5" >
		<label class='switch' style="margin: 15px 0px 0px 0px;"> 
			<input class="specific_gl"  type='checkbox' id='checkbox' name='is_route_access' style='margin-left:100px'  value='1' {{ $get_data->is_route_access=="1"? 'checked':'' }}> 
					<span class='slider round'></span>
			</label> 
		</div>
		 @else
		 <div class="col-5" >
		<label class='switch' style="margin: 15px 0px 0px 0px;"> 
			<input class="specific_gl"  type='checkbox' id='checkbox' name='is_route_access' style='margin-left:100px'  value='1'> 
					<span class='slider round'></span>
			</label> 
		</div>
		 @endif
		</div>
       <br>

		 <div class="form-row"> 

		 
		 <div class="col-md-4">
		 @if(request()->route('id'))
		 <div style="display:none" id="warehouse_div" class="position-relative form-group"><label class="font-weight-bold mb-2" for="sub_region" class="">
		   @else
		   <div style="display:none" id="warehouse_div" class="position-relative form-group"><label class="font-weight-bold mb-2" for="sub_region" class="">
           @endif
		
		  Company  </label> 
		   @if(request()->route('id'))  
		    <!-- <input name="sub_region_id" id="sub_region_id" value="{{ request()->route('id') ? $get_data->sub_region : '' }}" type="hidden">  -->
		    <input name="distribution" id="distribution_id" value="{{ request()->route('id') ? $get_data->distributor_id : '' }}" type="hidden"> 
			
		    <select  class="mb-2 form-control" name="warehouse_name[]" id="distributionadd" multiple> 
			  
			   @php 
			   $selected = explode(",", $get_data->company_id);
              @endphp
			   @foreach($company_name as $companyname)
		       <option {{ (in_array($companyname->id, $selected)) ? 'selected' : '' }} value ="{{$companyname->id}}">{{$companyname->company_code}} - {{$companyname->company_name}}</option>
		      @endforeach 
		    </select> 
		  @else 
		    <select  class="mb-2 form-control"  name="warehouse_name[]" id="distributionadd" multiple>
			  @foreach($company_name as $companydata)
			     <option value ="{{$companydata->id}}">{{$companydata->company_code}} - {{$companydata->company_name}}</option>
			  @endforeach 
		   </select>	
		  @endif   
		</div>
       </div> <!--col-md-4--> 

		 @if(count($region)>1)	
		  <div class="col-md-4">
		  @if(request()->route('id'))
		   <div class="position-relative form-group" id="pop" style="display: none;">
		   @else
		   <div class="position-relative form-group" id="pop" style="display: none;">
           @endif
		   <label class="font-weight-bold mb-2" class="">Region</label>
		   <select class="mb-2 form-control" name="region[]"  id="region" multiple >
			   @if(request()->route('id')) 
			   @php 
			   $selected = explode(",", $get_data->region);
              @endphp
			   @foreach($region as $regionname)
		       <option {{ (in_array($regionname->id, $selected)) ? 'selected' : '' }} value ="{{$regionname->id}}">{{$regionname->region_code}} - {{$regionname->region_name}}</option>
		      @endforeach 
		     @else 
		     
              @foreach($region as $regionname)
			  
		       <option value ="{{$regionname->id}}">{{$regionname->region_code}} - {{$regionname->region_name}}</option>
		      @endforeach
		     @endif   
		    </select>
		  </div>
	      </div> <!--col-md-4-->
		  @else  
          <input  maxlength="120" readonly name="region[]" id="region"  type="hidden" class="form-control" value="{{$region[0]->id}}" autocomplete="off"  multiple>
	     @endif

	    <div class="col-md-4">
		  <div style="display:none" id="sub_region_div" class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="sub_region" class="">Sub Region</label> 
		  @if(request()->route('id'))  
		   <input name="region_id" id="region_id" value="{{ request()->route('id') ? $get_data->region : '' }}" type="hidden"> 
		   <input name="sub_region_id" id="sub_region_id" value="{{ request()->route('id') ? $get_data->sub_region : '' }}" type="hidden"> 
		   <select class="mb-2 form-control subrgion" name="sub_region[]" id="subregionadd" multiple> 
		   </select> 
		 @else 
		   <select  class="mb-2 form-control subrgion" multiple name="sub_region[]" id="subregionadd"> 
		   </select>	
		 @endif   
		</div>
       </div> <!--col-md-4-->

	   @if(request()->route('id')) 		
				@if($get_data->id!='1')	
					<div class="col-md-4">
                     <div style="display:none" id="warehouse_type_div" class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Warehouse Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					   <select class="mb-2 form-control" name="warehouse_type" id="warehouse_type" > 
					   
							<option> </option>
							<option {{ $get_data->warehouse_type == '0' ? 'selected' : '' }} value ="0">Company Warehouse</option>
							<option {{ $get_data->warehouse_type == '4' ? 'selected' : '' }} value ="4">Sub Warehouse</option>
							<option {{ $get_data->warehouse_type == '1' ? 'selected' : '' }} value ="1">Distibutor Warehouse</option>
							<option {{ $get_data->warehouse_type == '2' ? 'selected' : '' }} value="2">Route Warehouse</option> 
							<option {{ $get_data->warehouse_type == '3' ? 'selected' : '' }} value="3">Branch/Outlet Warehouse</option> 
					   
					 </select> 
					
					</div>
                    </div>
				  @else
				
			    @endif
				@else
					<div class="col-md-4">
                     <div style="display:none" id="warehouse_type_div" class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Warehouse Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					   <select class="mb-2 form-control" name="warehouse_type" id="warehouse_type"> 
					   
							<option> </option>
							<option  value ="0">Company Warehouse</option>
							<option  value ="4">Sub Warehouse</option>
							<option  value ="1">Distributor  Warehouse</option>
							<option  value="2">Route Warehouse</option> 
							<option  value="3">Branch/Outlet Warehouse</option> 
					   
					  </select> 
					 
					</div>
                    </div>
					
				
           @endif
	  
	   <div class="col-md-4">
		 <div style="display:none" id="warehouse_drop" class="position-relative form-group"><label class="font-weight-bold mb-2" for="sub_region" class="">
		  Warehouse </label> 
		   @if(request()->route('id'))  
		    <input name="distribution_id" id="distribution_id" value="{{ request()->route('id') ? $get_data->distributor_id : '' }}" type="hidden"> 
		    <input name="warehouse" id="warehouse_id" value="{{ request()->route('id') ? $get_data->warehouse_id : '' }}" type="hidden"> 
			 <select  class="mb-2 form-control" name="warehouse_select[]" id="warehouseadd" multiple> 
		    </select> 
		  @else 
		    <select  class="mb-2 form-control"  name="warehouse_select[]" id="warehouseadd" multiple> 
		   </select>	
		  @endif   
		</div>
       </div> <!--col-md-4--> 

      </div> <!--form-row-->	
     </div> <!--tab-pane-->
        <div class="tab-pane" id="tab-eg115-2" role="tabpanel">
	     <div class="form-row">
		  <div class="col-md-4">
		    <div class="position-relative form-group"><label for="block_from" class="ml-2 font-weight-bold">Block From </label><input maxlength="30" name="block_from" id="block_from" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->block_from : '' }}" class="form-control" autocomplete="off"></div>
		  </div>
		  
		 <div class="col-md-4">
		  <div class="position-relative form-group"><label for="block_to" class="ml-2 font-weight-bold">Block To
		  </label>
		  <input maxlength="30" name="block_to" id="block_to" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->block_to : '' }}" class="form-control" autocomplete="off">
	      </div>
		 </div> 
	    </div> <!--form-row-->											
       </div> <!--tab-pane-->
      </div> <!--tab-content-->
     </div> <!--card-body-->
    </div> <!--mb-3 card-->
	
		<div class="full-width-box text-center">
		  @if(request()->route('id'))
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
		  @else 
		   <button name="btnsubmit" type="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
		  @endif
		   <a href="{{route('user_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
		  </div>
		 </form>
		</div> <!--card-body-->
       </div>  <!--main-card mb-3 card-->
      </div> <!--tab-pane tabs-animation fade show active-->
     </div> <!--tab-content-->
    </div> <!--app-main__inner-->
  @include('theme_layout/footer')
  
 <script>

   var jq = $.noConflict();
   function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
  }
    
function isNumberKey(evt)
			{
				var charCode = (evt.which) ? evt.which : evt.keyCode;
				if (charCode != 46 && charCode > 31 
				&& (charCode < 48 || charCode > 57))
				return false;
				return true;
			}  
   jq(document).ready(function(){
	   $('#region').SumoSelect({okCancelInMulti:true, selectAll:true });
	   $('#user_role').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#warehouse_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#company_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#distributionadd').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('.image-link').magnificPopup({type:'image'}); 

	   
	       @if(count($region)<=1)
		   var region =  jq('#region').val();  
		    get_sub_region(region);
		   @endif

		   var region ='';
	   $("#region").change(function(){
		 var region =  jq('#region').val();  
		 var subregion ='0';
		 
	    get_sub_region(region,subregion);

     });
	 
	 
	 @if(request()->route('id'))
	    	@if($get_data->is_route_access=="1")
			      $('#pop').show();
				  $('#warehouse_div').show();

         @endif
	 @endif


	 if(region =='') 
	 {
		 
	      var region_id =  jq('#region_id').val();
		  var sub_region_id =  jq('#sub_region_id').val();
		  
		 if(!region_id=='')
		 {
			 
			 get_sub_region(region_id, sub_region_id);
		 } 
	 }  
	 
	 
	 var subregionadd = '';
	   $('#subregionadd').change(function(){
		 var subregionadd =  jq(this).val();
		 var company_id =  jq("#distributionadd").val();
		 var warehouse ='0';
		 /* get_warehouse(subregionadd,warehouse,company_id); */
         
     });
	  
	 
	 if(subregionadd =='') 
	 {
		 
	    var sub_region_id =  jq('#sub_region_id').val();
		var warehouse_id =  jq('#warehouse_id').val();
		var company_id =  jq("#distributionadd").val();
		 if(!sub_region_id=='')
		 {
			/* get_warehouse(sub_region_id,warehouse_id,company_id); */
			 
		 } 
	 } 

	 $('#warehouse_type').change(function(){
		 var warehouse_type =  jq(this).val();
		 var subregionadd =  jq('#subregionadd').val();
		 var company_id =  jq("#distributionadd").val();
		 var warehouse ='0';
		 get_warehouse(subregionadd,warehouse,company_id,warehouse_type);
         
     });
 
  function get_sub_region(region, subregion)
     { 
		 jq.ajax({
		      url: "{{ URL('user/get_subregion/') }}" +"/" + region +'/'+subregion,
              type:"GET",
              
          success:function(respons)
          { 
				$('#sub_region_div').show();
				$('#warehouse_type_div').show();
				$('#subregionadd').html(respons);
				$('#subregionadd').SumoSelect({okCancelInMulti:true, selectAll:true });
                $('#subregionadd')[0].sumo.reload();

				@if(request()->route('id'))
				    var region =  jq('#region').val();  
					var sub_region_id =  jq('#sub_region_id').val();
					var warehouse_id =  jq('#warehouse_id').val();
					var company_id =  jq("#distributionadd").val();
					var warehouse_type = jq("#warehouse_type").val();
					 get_warehouse(sub_region_id,warehouse_id,company_id,warehouse_type);
		         @endif
          }
       });
     }	
	 
	 function get_distibutors(subregion,distibutors)
     {
		 
		 jq.ajax({
		      url: "{{ URL('user/get_distibutors/') }}" +"/" + subregion +'/'+distibutors,
              type:"GET",
               
          success:function(respons)
          {
            
				      $('#warehouse_div').show();
				      $('#distributionadd').html(respons);
				      $('#distributionadd').SumoSelect({okCancelInMulti:true, selectAll:true });
                        $('#distributionadd')[0].sumo.reload();
			
          }
       });
     }

	 function get_warehouse(subregionadd,warehouse,company_id,warehouse_type)
     {
		 
		 jq.ajax({
		      url: "{{ URL('user/get_warehouse/') }}" +"/" + subregionadd +'/'+warehouse+'/'+company_id+'/'+warehouse_type,
              type:"GET",
               
          success:function(respons)
          {   
            
				      $('#warehouse_drop').show();
				      $('#warehouseadd').html(respons);
				      $('#warehouseadd').SumoSelect({okCancelInMulti:true, selectAll:true });
                      $('#warehouseadd')[0].sumo.reload();
			
          }  
       });
     }

	 function get_region()
     {
		 
		 jq.ajax({
		      url: "{{ URL('get_region_user') }}",
              type:"GET",
              
          success:function(respons)
          {   
             
				      $('#region').html(respons);
				      $('#region').SumoSelect({okCancelInMulti:true, selectAll:true });
                      $('#region')[0].sumo.reload();
			
          }  
       });
     }
	 @if(count($region)<=1)
	  
	 $(".specific_gl").change(function(){
		  if(this.checked){
				 $(".all_gl").prop('checked', false);
				 jq('.specific_gl').val(1);
				   $('#sub_region_div').hide();
				   var region =  jq('#region').val();  
		            var subregion ='0';
		            get_sub_region(region,subregion);

					}else{ 


				   jq('.specific_gl').val(0);
				   $('#sub_region_div').show();
				   $('#warehouse_div').hide();
				   $('#warehouse_drop').hide();
				   $('#warehouse_type_div').hide();
				   
				   
			}
			
	   });
		   @endif
	 $(".specific_gl").change(function(){
		 
        if(this.checked){
			    $(".all_gl").prop('checked', false);
				jq('.specific_gl').val(1);
			  	$('#pop').show();
				  $('#warehouse_div').show();
				 
				   }else{ 
				
			 	jq('.specific_gl').val(0);
			    $('#pop').hide();
			    $('#sub_region_div').hide();
		        $('#warehouse_div').hide();
		        $('#warehouse_drop').hide();
				$('#warehouse_type_div').hide();
               get_region();
		   }

	  });
	 
 
	  $(".all_gl").change(function(){
		
		   if(this.checked){
			 $(".specific_gl").prop('checked', false);
			 jq('.all_gl').val(1);
			 
		   }else{
			jq('.all_gl').val(0);
		   }
		    $('#pop').hide();
		   $('#sub_region_div').hide();
		   $('#warehouse_div').hide();
		   $('#warehouse_drop').hide();
		   $('#warehouse_type_div').hide();

		   get_region();
	  });

	
});

 
		
</script>	 