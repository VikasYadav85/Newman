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
            <div>  
		   {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			 Project Employees Master     
		   </div> 
           </div>
		 <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>  
    </div>  
  </div>
</div>    
        
		<div class="tab-content">
          <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
             <div class="main-card mb-3 card">
               <div class="card-body">
                 <form id="" class="" action="{{ route('project_emp_store') }}" method="post" enctype="multipart/form-data">  
				  {{ csrf_field() }}
	 <div class="mb-3 card"> 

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
				  <label class="font-weight-bold ml-2" for="emp_code" class="">Employee Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 <input autocomplete="off" required name="emp_code" id="emp_code" type="text" class="form-control check_req" value="{{request()->route('id') ? $get_data->emp_code : $last_code}}"  readonly> 
				 <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
			   </div>  
			</div>
			
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="emp_id" class="">Employee Id</label>
				  <input autocomplete="off"  name="emp_id" id="emp_id" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->emp_id : '' }}"  > 
				 
			   </div>  
			</div>
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="emp_name" class="">Employee Name</label>
				  <input autocomplete="off"  name="emp_name" id="emp_name" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->emp_name : '' }}"  > 
				 
			   </div>  
			</div>
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="emp_address" class="">Address</label>
				  <input autocomplete="off"  name="emp_address" id="emp_address" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->emp_address : '' }}"  > 
				 
			   </div>  
			</div>
		  
			
			<div class="col-md-4">
			 <div class="position-relative form-group">
			  <label class="font-weight-bold ml-2" for="country" class="">Country<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			   <select class="mb-2 form-control check_req" name="country" id="country" required >
			   @if(request()->route('id')) 
					<option> </option> 
				 @foreach($country_edit as $country_edit)
				 <option {{$get_data->country_id==$country_edit->id ? 'selected': ''}} value="{{$country_edit->id}}"> {{$country_edit->country_code}}-{{$country_edit->country_name}}</option> 
				 @endforeach
			   @else 
				 <option> </option> 
				 @foreach($country as $country)
				 <option value="{{$country->id}}"> {{$country->country_code}}-{{$country->country_name}}</option> 
				 @endforeach
				 @endif 
			   </select>
				 <!-- <input autocomplete="off" required name="uom_id" id="uom_id" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->uom_id : '' }}"  > -->
				 
			   </div>   
			</div>
			
			<div class="col-md-4">
			 <div class="position-relative form-group">
			  <label class="font-weight-bold ml-2" for="city" class="">City<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			  @if(request()->route('id')) 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
			  <input  name="city" id="city_edit_id" value="{{ request()->route('id') ? $get_data->city_id : '' }}" type="hidden">			 
			<select class="mb-2 form-control " name="city" id="city" > 
			</select>		                                                 
		  @else 
			   <select class="mb-2 form-control " name="city" id="city" required >
			   
			   </select>
			   @endif
				 <!-- <input autocomplete="off" required name="uom_id" id="uom_id" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->uom_id : '' }}"  > -->
				 
			   </div>  
			</div>
			 
			
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="company_mob_no" class="">Company Mobile No.</label>
				  <input autocomplete="off"  name="company_mob_no" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" id="company_mob_no" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->company_mob_no : '' }}"  > 
				 
			   </div>  
			</div>
			
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="personal_mob_no" class="">Personal Mobile No.</label>
				  <input autocomplete="off"  name="personal_mob_no" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" id="personal_mob_no" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->personal_mob_no : '' }}"  > 
				 
			   </div>  
			</div>
			 
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="email_id" class="">Email Id</label>
				  <input autocomplete="off"  name="email_id" id="email_id" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->email_id : '' }}"  > 
				 
			   </div>  
			</div>
			 
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="gender" class="">Gender</label>
				   <select class="mb-2 form-control" id="gender" name="gender">
				   @if(request()->route('id'))  
               <option> </option>
		  
               <option {{ $get_data->gender == '1' ? 'selected' : '' }} value ="1">Male</option>
               <option {{ $get_data->gender == '2' ? 'selected' : '' }} value="2">Female</option> 
               
			@else 
					 <option value=""></option>
					 <option value="1">Male</option>
					 <option value="2">Female</option>  
					  @endif
					 </select> 
				
			   </div>  
			</div>
					 
		
		 @php
		 $img= request()->route('id');
		@endphp													
		 @if($img!='')
		 @if($get_data->image!='')
		  <div class="col-md-4">
		   <div class="position-relative form-group">
		    <label for="image" class="font-weight-bold ml-2">Before</label>
			 <a class="image-link" href="{{asset('storage/app/'.$get_data->image)}}" data-lightbox="mygallery">Show image</a>			
			  <input name="image" value="{{$get_data->image}}" id="image" placeholder="" type="file" class="form-control" autocomplete="off">
		    </div>
          </div>
		 @else
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
	      
	       <label class="font-weight-bold ml-2" for="image" class="">Before image is not uploaded</label>
	        <input  maxlength="250"  name="image" id="image" placeholder="" type="file" class="form-control" autocomplete="off">
		  </div>  
		 </div>
		 @endif
		@else
		<div class="col-md-4">
		   <div class="position-relative form-group">
			  <label class="font-weight-bold ml-2" for="image" class="">Photo</label>
			  <input autocomplete="off"  name="image" id="image" type="file" class="form-control" value="{{ request()->route('id') ? $get_data->image : '' }}"  > 
			 
		   </div>  
		</div>
		@endif 
		<input autocomplete="off" maxlength="120" name="asset_emp_id_edit" id="asset_emp_id_edit"  type="hidden" class="form-control" value="{{ request()->route('id') ? $get_data->id : '' }}"  > 
				   
					 
	  <div class="col-md-4">
         <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<select class="mb-2 form-control check_req" name="status" id="status" required > 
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
     </div>
  </div>   
  </div>   
   
  <div class="tab-pane" id="tab-eg115-1" role="tabpanel"> 
   <div class="form-row">
   
   <div class="col-md-4" id="myDatepicker4">
   <div class="position-relative form-group">
	  <label for="dob" class="font-weight-bold mb-2">DOB</label>
		 <input type="date" class="form-control" name="dob" id="dob" value="{{ request()->route('id') ? $get_data->dob : '' }}" autocomplete="off">
	</div>
	</div>
	<div class="col-md-4" id="myDatepicker5">
	<div class="position-relative form-group">
	  <label for="hire_date" class="font-weight-bold mb-2">Hire Date</label>
		 <input type="date" class="form-control" name="hire_date" id="hire_date" value="{{ request()->route('id') ? $get_data->hire_date : '' }}" autocomplete="off">
	</div>
	</div>
	<div class="col-md-4" id="myDatepicker6"> 
	<div class="position-relative form-group">
	  <label for="leave_date" class="font-weight-bold mb-2">Leave Date</label>
		 <input type="date" class="form-control" name="leave_date" id="leave_date" value="{{ request()->route('id') ? $get_data->leave_date : '' }}" autocomplete="off">
	</div> 
	</div> 
   
	<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="location" class="">Location</label>
		   <select class="mb-2 form-control" name="location" id="location"  >
		    @if(request()->route('id')) 
				<option> </option> 
			 @foreach($location_edit as $location_edit)
			 <option {{$get_data->location==$location_edit->id ? 'selected': ''}} value="{{$location_edit->id}}"> {{$location_edit->location_name}}</option> 
			 @endforeach
		   @else
			 <option> </option> 
			 @foreach($location as $location)
			 <option value="{{$location->id}}"> {{$location->location_name}}</option> 
			 @endforeach
			 @endif
		   </select> 
		<!--  <input autocomplete="off" required name="location" id="location" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->location : '' }}"  >   -->
	   </div>   
	</div>
	
		<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="position" class="">Designation<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input autocomplete="off"  name="position" id="position" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->position : '' }}"  required>  
	   </div>  
	</div>
		<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="department" class="">Department<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select class="mb-2 form-control check_req" name="department" id="department"  required>
		  @if(request()->route('id')) 
				<option> </option> 
			 @foreach($department_edit as $department_edit)
			 <option {{$get_data->location==$department_edit->id ? 'selected': ''}} value="{{$department_edit->id}}"> {{$department_edit->department_code}}-{{$department_edit ->name}}</option> 
			 @endforeach
		   @else
			 <option> </option> 
			 @foreach($department  as $department )
			 <option value="{{$department ->id}}"> {{$department ->department_code}}-{{$department ->name}}</option> 
			 @endforeach
			 @endif
		   </select>
		<!--  <input autocomplete="off" required name="location" id="location" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->location : '' }}"  >   -->
	   </div>  
	</div>
	 <div class="col-md-4">
	   <div class="position-relative form-group">
		 <label class="font-weight-bold ml-2" for="id_proof" class="">Id Proof</label>
		 <select class="mb-2 form-control" id="id_proof" name="id_proof">
		  @if(request()->route('id'))  
               <option> </option>
		  
               <option {{ $get_data->id_proof == '1' ? 'selected' : '' }} value ="1">Passport</option>
               <option {{ $get_data->id_proof == '2' ? 'selected' : '' }} value="2">Driving License</option> 
               <option {{ $get_data->id_proof == '3' ? 'selected' : '' }} value="3">National Id</option> 
               <option {{ $get_data->id_proof == '4' ? 'selected' : '' }} value="4">Aadhar No.</option>  
			@else 
		 <option value=""></option>
		 <option value="1">Passport</option>
		 <option value="2">Driving License</option> 
		 <option value="3">National Id</option>
		 <option value="4">Aadhar No.</option>  
		 @endif
		 </select>
	   </div>  
	</div>
		<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="id_number" class="">Id Number</label>
		  <input autocomplete="off"  name="id_number" id="id_number" type="text"  class="form-control" value="{{ request()->route('id') ? $get_data->id_number : '' }}"  >  
	   </div>  
	</div>
	<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="expiry_date" class="">Expiry Date</label>
		  <input autocomplete="off"  name="expiry_date" id="expiry_date" type="date" class="form-control" value="{{ request()->route('id') ? $get_data->expiry_date : '' }}"  >  
	   </div>  
	</div>
	<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="labour_rate_hourly" class="">Labor Rate Hourly</label>
		  <input autocomplete="off"  name="labour_rate_hourly" id="labour_rate_hourly" type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control" value="{{ request()->route('id') ? $get_data->labour_rate_hourly : '' }}"  >  
	   </div>  
	</div>
	<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="billing_rate_hourly" class="">Billing Rate Hourly</label>
		  <input autocomplete="off"  name="billing_rate_hourly" id="billing_rate_hourly" type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control" value="{{ request()->route('id') ? $get_data->billing_rate_hourly : '' }}"  >  
	   </div>  
	</div>
	
	
	
	
  </div>
  </div>  
 
  </div>  
  </div>  
  </div>  
  
  
		<div class="full-width-box text-center"> 
				 @if(request()->route('id'))
				<button class="mt-3 btn btn-primary btn-lg submit2">Update</button>
				 @else
				 <button id="submit" class="mt-3 btn btn-primary btn-lg submit2">Save</button>
				 @endif				
				<a href="" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
		</div>
    </form>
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
			
			$(".submit2").click(function(){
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
	 jq("#back").click(function(){
	  window.history.back();
		})  
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('#location').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#country').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#department').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#gender').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#id_proof').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	  @if(request()->route('id'))
	 
        var country  = jq('#country').val(); 
        var for_edit  = jq('#city_edit_id').val(); 
        //alert(for_edit);
        get_emp_city(country,for_edit);
     
	 @endif
	
	$("#country").change(function(){ 
        var country  = jq('#country').val(); 
        var for_edit  = 0; 
       // alert(country);
        get_emp_city(country,for_edit);
     });
	 
	 function get_emp_city(country,for_edit)
     {
		 // alert(asset_classv);
		 jq.ajax({
		      url: "{{ URL('get_emp_project_city/') }}" +"/" + country+"/"+for_edit,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#city').html(respons);
				 $('#city').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#city')[0].sumo.reload();
			}
         
          }
       });

     }
    	
	 
   });
 
 </script>
   
                

