@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Asset Master 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('asset_master_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('asset_master_save') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}
     <div class="mb-3 card">
		  <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
       <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Asset Detail</a></li>
	  <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Location Detail</a></li>
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Purchase Detail</a></li>
		  <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Depreciation Detail</a></li> 
	 </ul>
	</div>
	<div class="card-body">
	  <div class="tab-content">
	   <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
        <div class="form-row">
	     <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Asset Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
			 
				 <input name="asset_code" id="asset_code" placeholder="" type="hidden" maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->asset_code : $last_code }}" autocomplete="off" required>
                <input name="asset_c" id="asset_c" placeholder="" type="text" maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->asset_code : $last_code }}" autocomplete="off" disabled="true" required>
                </div>
            </div>
			
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="asset_description" class="ml-2 font-weight-bold">Asset Description<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label><input maxlength="500" name="asset_description" id="asset_description" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->asset_description : '' }}" class="form-control check_req" required> 
	  </div>
	 </div> 
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="asset_class" class="ml-2 font-weight-bold">Asset Class<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><select name="asset_class" id="asset_class" class="form-control check_req" required>
			<option value=""></option>   
			@if(request()->route('id'))
			@foreach($asset_class as $asset_class)
			<option {{$get_data->asset_class == $asset_class->id ? 'selected' : '' }} value="{{$asset_class->id}}">{{$asset_class->asset_class_code}} - {{ucfirst($asset_class->asset_class_name)}}</option>
			@endforeach
			@else
			@foreach($asset_class as $asset_class)
			<option value="{{$asset_class->id}}">{{$asset_class->asset_class_code}} - {{ucfirst($asset_class->asset_class_name)}}</option>
			@endforeach
			@endif
		 </select>
	    </div>
	 </div> 
	 
	  <div class="col-md-4">
		<div class="position-relative form-group">
		 <label for="asset_category" class="ml-2 font-weight-bold">Asset Category</label>
		 @if(request()->route('id')) 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
			  <input  name="asset_category" id="asset_category_edit" value="{{ request()->route('id') ? $get_data->asset_category_id: '' }}" type="hidden">			 
			<select class="mb-2 form-control check_req" name="asset_category" id="asset_category" > 
			</select>		                                                 
		  @else 
		<select class="mb-2 form-control check_req" name="asset_category" id="asset_category" > 
		</select>	
		@endif
		</div>
	  </div>
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="asset_tag_id" class="ml-2 font-weight-bold">Asset Tag Id</label><input maxlength="120" name="asset_tag_id" id="asset_tag_id" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->asset_tag_id : '' }}" class="form-control "> 
	  </div>
	 </div>  
	 
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="serial_number" class="">Serial Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> <input class="mb-2 form-control check_req" name="serial_number" id="serial_number" value="{{ request()->route('id') ? $get_data->serial_number : '' }}" required>  
      </div>
     </div>
	  
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="sap_code" class="">ERP Code</label> <input class="mb-2 form-control " name="sap_code" id="sap_code" value="{{ request()->route('id') ? $get_data->sap_code : '' }}" readonly>  
      </div>
     </div>
	 
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="model_number" class="">Model Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> <input class="mb-2 form-control check_req" name="model_number" id="model_number" value="{{ request()->route('id') ? $get_data->model_number : '' }}" required>  
      </div>
     </div>
	  
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="brand" class="">Brand<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> <input class="mb-2 form-control check_req" name="brand" id="brand" value="{{ request()->route('id') ? $get_data->brand : '' }}" required>  
      </div>
     </div>
	  
		@php
		  $img= request()->route('id');
		   @endphp													
		    @if($img!='')			
	         <div class="col-md-4">
	          <div class="position-relative form-group">
              <label for="asset_pic" class="font-weight-bold mb-2">Asset Picture</label>			
		        <!--<img src="{{asset('storage/app/'.$get_data->asset_pic)}}" alt="" height="80px" width="70px" class="ml-4">-->			
		  		 <a class="image-link" href="{{asset('storage/app/'.$get_data->asset_pic)}}">Show image</a>				
				<input name="asset_pic" value="{{$get_data->asset_pic}}" id="asset_pic" placeholder="" type="file" class="form-control " autocomplete="off">
		    </div> 
	     </div>		
		@else
			
		<div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="asset_pic" class="font-weight-bold mb-2">Asset Picture</label>
			 <input name="asset_pic" id="asset_pic" placeholder="" type="file" class="form-control " autocomplete="off" >
		    </div>
		   </div>												  
		@endif
	      
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="asset_bar_code" class="">Asset Barcode</label> <input class="mb-2 form-control " name="asset_bar_code" id="asset_bar_code" value="{{ request()->route('id') ? $get_data->asset_bar_code : '' }}" >  
      </div>
     </div>
	 
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="depreciable_asset" class="">Depreciable Asset<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> <select class="mb-2 form-control check_req" name="depreciable_asset" id="depreciable_asset" required>  
	    @if(request()->route('id')) 												
	            <option>   </option>
	            <option {{ $get_data->depreciable_asset == '1' ? 'selected' : '' }} value ="1">Yes</option>
	            <option {{ $get_data->depreciable_asset == '2' ? 'selected' : '' }}   value="2">No</option>                                            
	         @else 
	            <option>   </option>
	            <option value ="1">Yes</option>
	            <option value="2">No</option>
	         @endif	 
	   </select>
      </div>
     </div>
	 
	 <!-- <div class="col-md-4">
	      <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="status" class="">Status</label><select class="mb-2 form-control check_req" name="status" id="status" required  > 
	         @if(request()->route('id')) 												
	            <option>   </option>
	            <option {{ $get_data->status == 'available' ? 'selected' : '' }} value ="available">Available</option>
	             <option {{ $get_data->status == 'inactive' ? 'selected' : '' }}   value="inactive">Inactive</option>                                             
	         @else 
	            <option>   </option>
	            <option value ="1">Available</option>
	              <option value="inactive">Inactive</option>  
	         @endif	
	       </select>
         </div>
       </div>		 -->
	</div><!--form-row--> 
	</div>
	
  <div class="tab-pane " id="tab-eg115-1" role="tabpanel">
   <div class="form-row"> 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="site" class="ml-2 font-weight-bold">Site </label> <select name="site" id="site" class="form-control " >
			<option value=""></option>   
			@if(request()->route('id'))
			@foreach($site as $site)
			<option {{$get_data->site == $site->id ? 'selected' : '' }} value="{{$site->id}}">{{$site->site_code}} - {{ucfirst($site->site_name)}}</option>
			@endforeach
			@else
			@foreach($site as $site)
			<option value="{{$site->id}}">{{$site->site_code}} - {{ucfirst($site->site_name)}}</option>
			@endforeach
			@endif
		 </select>
	  </div>
	 </div> 
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="position" class="ml-2 font-weight-bold">Location </label><select name="location" id="location" class="form-control " >
			<option value=""></option>   
			@if(request()->route('id'))
			@foreach($location as $location)
			<option {{$get_data->location == $location->id ? 'selected' : '' }} value="{{$location->id}}">{{$location->asset_location_code}} - {{ucfirst($location->location_name)}}</option>
			@endforeach
			@else
			@foreach($location as $location)
			<option value="{{$location->id}}">{{$location->asset_location_code}} - {{ucfirst($location->location_name)}}</option>
			@endforeach
			@endif
		 </select>
	    </div>
	 </div> 

	 <div class="col-md-4" id="city_hidden1">
	 <div class="position-relative form-group">
	   <label for="mobile_no" class="ml-2 font-weight-bold">City</label> 
	   <select name="city" id="city_hidden" class="form-control "  disabled>
			 
		 </select>	
	    </div>
	 </div>

	<div class="col-md-4" style="display:none" id="city2">
	 <div class="position-relative form-group">
	   <label for="mobile_no" class="ml-2 font-weight-bold">City</label> 
	   <select name="city" id="city" class="form-control " >
			<option value=""></option>   
			@if(request()->route('id'))
			@foreach($city as $city)
			<option {{$get_data->city == $city->id ? 'selected' : '' }} value="{{$city->id}}">{{$city->city_code}} - {{ucfirst($city->city_name)}}</option>
			@endforeach
			@else
			@foreach($city as $city)
			<option value="{{$city->id}}">{{$city->city_code}} - {{ucfirst($city->city_name)}}</option>
			@endforeach
			@endif
		 </select>	
	    </div>
	 </div>
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="department" class="ml-2 font-weight-bold">Department</label><select name="department" id="department" class="form-control " >
			<option value=""></option>   
			@if(request()->route('id'))
			
			@foreach($department as $department)
			<option {{$get_data->department == $department->id ? 'selected' : '' }} value="{{$department->id}}">{{$department->department_code}} - {{ucfirst($department->name)}}</option>
			@endforeach
			@else
			@foreach($department as $department)
			<option value="{{$department->id}}">{{$department->department_code}} - {{ucfirst($department->name)}}</option>
			@endforeach
			@endif
		 </select>
	  </div>
	 </div> 

	 <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="department" class="ml-2 font-weight-bold">Person</label><select name="person" id="person" class="form-control " >
			<option value=""></option>   
			@if(request()->route('id'))
			
			@foreach($person as $person)
			<option {{$get_data->person == $person->id ? 'selected' : '' }} value="{{$person->id}}">{{$person->emp_code}} - {{ucfirst($person->emp_name)}}</option>
			@endforeach
			@else
			@foreach($person as $person)
			<option value="{{$person->id}}">{{$person->emp_code}} - {{ucfirst($person->emp_name)}}</option>
			@endforeach
			@endif
		 </select>
	  </div>
	 </div> 
	  
	 
	 <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="assigned_date" class="ml-2 font-weight-bold">Assiged Date </label><input maxlength="120" name="assigned_date" id="assigned_date" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->assigned_date : '' }}" class="form-control " > 
	  </div>
	 </div> 
	 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="valid_upto_date" class="ml-2 font-weight-bold">Valid Upto</label><input maxlength="120" name="valid_upto_date" id="valid_upto_date" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->valid_upto_date : '' }}" class="form-control " > 
	  </div>
	 </div> 
	</div><!--form-row--> 
   </div>
   
   <div class="tab-pane " id="tab-eg115-2" role="tabpanel">
     <div class="form-row">  
	   <div class="col-md-4">
	    <div class="position-relative form-group">
	     <label for="site" class="ml-2 font-weight-bold">Supplier </label> <select name="supplier_id" id="supplier_id" class="form-control check_req" required>
			<option value=""></option>   
			@if(request()->route('id'))			
			@foreach($supplier as $supplier)
			<option {{$get_data->supplier_id == $supplier->id ? 'selected' : '' }} value="{{$supplier->id}}">{{$supplier->supplier_code}} - {{ucfirst($supplier->supplier_name)}}</option>
			@endforeach
			@else
			@foreach($supplier as $supplier)
			<option value="{{$supplier->id}}">{{$supplier->supplier_code}} - {{ucfirst($supplier->supplier_name)}}</option>
			@endforeach
			@endif
		 </select>
	  </div>
	 </div> 

	  <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="manufacturer" class="ml-2 font-weight-bold">Manufacturer<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		<input name="manufacturer" id="manufacturer" placeholder="" type="text" maxlength="25" class="form-control check_req" value="{{ request()->route('id') ? ucfirst($get_data->manufacturer) : '' }}" autocomplete="off" required></div>
	  </div> 
	 
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="purchase_date" class="ml-2 font-weight-bold">Purchase Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
	   <input autocomplete="off" required type="date" name="purchase_date" maxlength="15" id="purchase_date" value="{{ request()->route('id') ? $get_data->purchase_date : '' }}" class="form-control check_req" >	
	    </div>
	 </div>
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="purchase_cost" class="ml-2 font-weight-bold">Purchase Cost<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="120" name="purchase_cost" id="purchase_cost" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->purchase_cost : '' }}" class="form-control check_req" required  onkeypress="return isNumberKey(event)"> 
	  </div>
	 </div>

	 <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="country_of_origin" class="ml-2 font-weight-bold">Country of Origin</label><input maxlength="120" name="country_of_origin" id="country_of_origin" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->country_of_origin : '' }}" class="form-control " > 
	  </div>
	 </div> 
	</div><!--form-row--> 
   </div>
   
  <div class="tab-pane " id="tab-eg115-3" role="tabpanel">
   <div class="form-row">
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="aquisition_date" class="ml-2 font-weight-bold">Acquisition Date </label><input maxlength="500" name="aquisition_date" id="aquisition_date" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->aquisition_date : '' }}" class="form-control " > 
	    <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden" autocomplete="off">
	  </div>
	 </div> 
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="deprecation_start_date" class="ml-2 font-weight-bold">Depreciation Start Date</label><input maxlength="500" name="deprecation_start_date" id="deprecation_start_date" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->deprecation_start_date : '' }}" class="form-control " >
	   </div>
	 </div> 
	 
	 <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="asset_life" class="ml-2 font-weight-bold">Asset Life (Months)</label><input maxlength="500" name="asset_life" id="asset_life" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->asset_life : '' }}" class="form-control " >
	   </div>
	 </div> 
	 
	 <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="deprecation_value" class="ml-2 font-weight-bold">Depreciation Value</label><input maxlength="500" name="deprecation_value" id="deprecation_value" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->deprecation_value : '' }}" class="form-control "  onkeypress="return isNumberKey(event)">
	   </div>
	 </div> 
	 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="salvage" class="ml-2 font-weight-bold">Salvage Value</label><input maxlength="500" name="salvage" id="salvage" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->salvage : '' }}" class="form-control "  onkeypress="return isNumberKey(event)">
	   </div>
	 </div> 
	 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="accum_deprecation" class="ml-2 font-weight-bold">Accum Depreciation</label><input maxlength="500" name="accum_deprecation" id="accum_deprecation" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->accum_deprecation : '' }}" class="form-control " >
	   </div>
	 </div> 
	 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="accum_method" class="ml-2 font-weight-bold">Depreciation Method</label> 
	    <select name="accum_method" id="accum_method" class="form-control " >
			<option value=""></option>   
			@if(request()->route('id'))
			@foreach($accum_method as $accum_method)
			<option {{$get_data->accum_method == $accum_method->id ? 'selected' : '' }} value="{{$accum_method->id}}">{{$accum_method->depresion_code}} - {{ucfirst($accum_method->description)}}</option>
			@endforeach
			@else
			@foreach($accum_method as $accum_method)
			<option value="{{$accum_method->id}}">{{$accum_method->depresion_code}} - {{ucfirst($accum_method->description)}}</option>
			@endforeach
			@endif
		 </select>
	   </div>
	 </div> 
	  
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="net_book_value" class="ml-2 font-weight-bold">Netbook Value</label><input maxlength="500" name="net_book_value" id="net_book_value" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->net_book_value : '' }}" class="form-control "  onkeypress="return isNumberKey(event)">
	   </div>
	 </div>   
	</div><!--form-row--> 
   </div>
  </div>
 </div>
</div> <!--mb-3 card-->
		 
	      <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1" >Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1">Save</button> 
			@endif
			<a href="{{route('asset_master_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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

			 function isNumberKey(evt)
			{
				var charCode = (evt.which) ? evt.which : evt.keyCode;
				if (charCode != 46 && charCode > 31 
				&& (charCode < 48 || charCode > 57))
				return false;
				return true;
			}
                 
			
			$(".submit1").click(function(){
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
     $('#supplier').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#city').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#site').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#location').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#accum_method').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#department').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#asset_class').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#person').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

     @if(request()->route('id'))
	 
        var asset_class  = jq('#asset_class').val(); 
        var asset_cat_select  = jq('#asset_category_edit').val(); 
       // alert(asset_class);
        get_asset_category(asset_class,asset_cat_select);
     
	 @endif
 
	  
$("#site").change(function(){
      
	   jq('#city_hidden1').hide();
	   jq('#city2').show(); 
		 
        }); 
	 
	 $("#asset_class").change(function(){ 
        var asset_class  = jq('#asset_class').val(); 
        var asset_cat_select  = 0; 
       // alert(asset_class);
        get_asset_category(asset_class,asset_cat_select);
     });
	 
	 function get_asset_category(asset_class,asset_cat_select)
     {
		 // alert(asset_classv);
		 jq.ajax({
		      url: "{{ URL('get_asset_category/') }}" +"/" + asset_class+"/"+asset_cat_select,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#asset_category').html(respons);
				 $('#asset_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#asset_category')[0].sumo.reload();
			}
         
          }
       });

     }



    	
    });
        
</script>   

<script>
  $(document).ready(function() {
   $('.image-link').magnificPopup({type:'image'});
  });
</script>	