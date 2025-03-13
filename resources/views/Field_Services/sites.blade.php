
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Sites 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('sites_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('save_site') }}" method="post">
			{{ csrf_field() }}
     <div class="mb-3 card">
		  <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
       <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Sites Detail</a></li>
	  <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Contact Detail</a></li>
	 
	 </ul>
	</div>
	<div class="card-body">
	  <div class="tab-content">
	<div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
       <div class="form-row">
	    <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="site_code" class="ml-2 font-weight-bold">Site Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
				<input maxlength="25" name="site_code" id="site_code" placeholder="" type="text" class="form-control check_req" value="{{$last_code}}" readonly="readonly" autocomplete="off" required> 
                </div>
            </div>
			
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="site_name" class="ml-2 font-weight-bold">Site Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label><input maxlength="500" name="site_name" id="site_name" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->site_name : '' }}" class="form-control check_req" required> 
	    <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden" autocomplete="off">
	  </div>
	 </div> 
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="address" class="ml-2 font-weight-bold">Address<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="500" name="address" id="address" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->address : '' }}" class="form-control check_req" required>
	    </div>
	 </div> 
	 
	 <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="country" class="ml-2 font-weight-bold">Country<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><select name="country" id="country" class="form-control check_req" required>
			<option value=""></option>   
			@if(request()->route('id'))
			@foreach($country as $country)
			<option {{$get_data->country == $country->id ? 'selected' : '' }} value="{{$country->id}}">{{$country->country_code}} - {{ucfirst($country->country_name)}}</option>
			@endforeach
			@else
			@foreach($country as $country)
			<option value="{{$country->id}}">{{$country->country_code}} - {{ucfirst($country->country_name)}}</option>
			@endforeach
			@endif
		 </select>
	    </div>
	 </div> 
	 
	  <div class="col-md-4">
		<div class="position-relative form-group">
		 <label for="city" class="ml-2 font-weight-bold"> City<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 @if(request()->route('id')) 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
			  <input  name="city" id="city_edit" value="{{ request()->route('id') ? $get_data->city: '' }}" type="hidden">			 
			<select class="mb-2 form-control check_req" name="city" id="city" required> 
			</select>		                                                 
		  @else 
		<select class="mb-2 form-control check_req" name="city" id="city" required> 
		</select>	
		@endif
		</div>
	  </div>
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="postal_code" class="ml-2 font-weight-bold">Postal Code</label><input maxlength="120" name="postal_code" id="postal_code" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->postal_code : '' }}" class="form-control " onkeypress="return isNumberKey(event)">
	    
	  </div>
	 </div>  
	  
	 <div class="col-md-4">
	      <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="status" class="">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><select class="mb-2 form-control check_req" name="status" id="status" required  >										
	         @if(request()->route('id')) 												
	            <option>   </option>
	            <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
	            <option {{ $get_data->status == 'inactive' ? 'selected' : '' }}   value="inactive">Inactive</option>                                            
	         @else 
	            <option>   </option>
	            <option value ="active">Active</option>
	            <option value="inactive">Inactive</option>
	         @endif	
	       </select>
         </div>
       </div>		
	</div><!--form-row--> 
	</div>
		<div class="tab-pane " id="tab-eg115-1" role="tabpanel">
		<div class="form-row">
	    
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="contact_person" class="ml-2 font-weight-bold">Contact Person<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label><input maxlength="500" name="contact_person" id="contact_person" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->contact_person : '' }}" class="form-control check_req" required> 
	    <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden" autocomplete="off">
	  </div>
	 </div> 
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="position" class="ml-2 font-weight-bold">Position<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="500" name="position" id="position" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->position : '' }}" class="form-control check_req" required>
	    </div>
	 </div> 
	 
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="mobile_no" class="ml-2 font-weight-bold">Mobile No.<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
	   <input autocomplete="off" required type="text" name="mobile_no" maxlength="15" id="myinput" value="{{ request()->route('id') ? $get_data->mobile_no : '' }}" class="form-control check_req" onkeypress="return isNumberKey(event)" >	
	    </div>
	 </div>
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="email_id" class="ml-2 font-weight-bold">Email Id</label><input maxlength="120" name="email_id" id="email_id" placeholder="" type="email" value="{{ request()->route('id') ? $get_data->email_id : '' }}" class="form-control " >
	    
	  </div>
	 </div> 
	</div><!--form-row--> 
   </div>
   </div>
   </div>
  </div> <!--mb-3 card-->
		 
	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit11">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit11">Save</button> 
			@endif
			<a href="{{route('sites_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg ">Cancel</a> 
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
			
	$(".submit11").click(function(){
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
   jq(document).ready(function(){
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    
     $('#country').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
 
     @if(request()->route('id')) 
        var country = jq('#country').val(); 
        var city_select  = jq('#city_edit').val(); 
       // alert(country);
        get_country_city(country,city_select);
     
	 @endif
	 
	 $("#country").change(function(){ 
        var country  = jq('#country').val(); 
        var city_select  = 0; 
       // alert(country);
        get_country_city(country,city_select);
     });
	 
	 function get_country_city(country,city_select)
     {
		 // alert(asset_classv);
		 jq.ajax({
		      url: "{{ URL('get_country_city/') }}" +"/" + country+"/"+city_select,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#city').html(respons);
				 $('#city').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				 $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

				$('#city')[0].sumo.reload();
			}
         
          }
       });

     }
		
    });
        
</script>   
 

