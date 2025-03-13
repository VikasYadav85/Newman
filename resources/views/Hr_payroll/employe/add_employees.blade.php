@include('theme_layout/header')
@include('theme_layout/nav')
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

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
			 HR Employees 
		   </div> 
           </div>
		 <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>  
    </div>  
  </div>
</div>    
        <style>
		.nav-item:hover .nav-link {
  color: blue !important; 
}

.nav-item.active .nav-link {
  color: black !important; 
  background-color: #f8f9fa;
}</style>
		<div class="tab-content">
          <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
             <div class="main-card mb-3 card">
               <div class="card-body">
                 <form id="" class="" action="{{ route('hr_emp_store') }}" method="post" enctype="multipart/form-data">  
				  {{ csrf_field() }}
	 
<div class="mb-3 card" > 
		  <!-- <div class="card-header w3-black card-header-tab-animation" >
			<ul class="nav nav-justified">
			<li class="nav-item">
			<a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Employee Details</a></li>
			<li class="nav-item">
			<a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Details Tab</a></li>  
			<li class="nav-item">
			<a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Document Details</a></li>  
			<li class="nav-item">
			<a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Family Details</a></li>  
			<li class="nav-item">
			<a data-toggle="tab" href="#tab-eg115-4" class="nav-link">Education Details</a></li>  
			 
			</ul>
		 </div> -->
		 {{--  <div class="card-header card-header-tab-animation">
		         <ul class="nav nav-justified">
		         <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Employee Details</a></li>
		         <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Details Tab</a></li>  
			     <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Document Details</a></li>  
			     <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Family Details</a></li>  
			     <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-4" class="nav-link">Education Details</a></li>  
			                              
		         </ul>
		        </div>    --}}
				<style>
					.nav-link
					{
					
						color: white !important;
					}
					.nav-item {
						background-color: black;
					}
				
					.nav-item .nav-link.active {
						background-color: white;
						color: black !important;
						
					}
					a {
						color: inherit; /* or simply remove this line if you want to reset the color to default */
					}
					
				</style>
				
				<ul class="nav nav-tabs  nav-fill mb-3" id="ex2-tabs" role="tablist">
					<li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Employee Details</a></li>
					<li class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Details Tab</a></li> 
					<li class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Document Details</a></li>  
					<li class="nav-item"><a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Family Details</a></li>  
					<li class="nav-item"><a data-toggle="tab" href="#tab-eg115-4" class="nav-link">Education Details</a></li>   
				</ul>
				
  
		<!--card-header card-header-tab-animation-->

		<div class="card-body">
		<div class="tab-content">  
		 <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">  
		   <div class="form-row"> 
		   
		   <div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="emp_code" class="">Employee Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 <input autocomplete="off" required name="emp_code" id="emp_code" type="text" class="form-control check_req" value="{{request()->route('id') ? $get_data->emp_code : $last_code}}"  readonly> 
				 <input name="updated_id" id="updated_id" value="{{ request()->route('id') ? $get_data->id : '' }}" type="hidden">
			   </div>  
			</div>
			
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="emp_id" class="">Employee Id<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				  <input autocomplete="off"  name="emp_id" id="emp_id" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->emp_id : $emp_id_code }}"  required readonly> 
				 
			   </div>  
			</div>
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="emp_name" class="">Employee Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				  <input autocomplete="off"  name="emp_name" id="emp_name" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->emp_name : '' }}"  required> 
				 
			   </div>  
			</div>
			<!-- <div class="col-md-4">
			 <div class="position-relative form-group">
			  <label class="font-weight-bold ml-2" for="country" class="">Grade<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			   <select class="mb-2 form-control check_req" name="grade_id" id="grade_id" required >
			   @if(request()->route('id')) 
					<option> </option> 
				 @foreach($grades as $gradess)
				 <option {{$get_data->grade_id==$gradess->id ? 'selected': ''}} value="{{$gradess->id}}"> {{$gradess->Grade_Code}}-{{$gradess->name}}</option> 
				 @endforeach
			   @else 
				 <option> </option> 
				 @foreach($grades as $gradess)
				 <option value="{{$gradess->id}}"> {{$gradess->Grade_Code}}-{{$gradess->name}}</option> 
				 @endforeach
				 @endif 
			   </select>
				 
			   </div>   
			</div> -->

		
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="emp_address" class="">Address<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				  <input autocomplete="off"  name="emp_address" id="emp_address" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->emp_address : '' }}"  required> 
				 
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
			 
			   </div>  
			</div>
			 
			
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="company_mob_no" class="">Company Mobile No<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				  <input autocomplete="off"  name="company_mob_no" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" id="company_mob_no" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->company_mob_no : '' }}"  required> 
				 
			   </div>  
			</div>
			
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="personal_mob_no" class="">Personal Mobile No<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				  <input autocomplete="off"  name="personal_mob_no" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" id="personal_mob_no" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->personal_mob_no : '' }}"  required> 
				 
			   </div>  
			</div>
			 
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="email_id" class="">Email Id<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				  <input autocomplete="off"  name="email_id" id="email_id" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->email_id : '' }}"  required> 
				 
			   </div>  
			</div>

			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="email_id" class="">Password<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				  <input autocomplete="off"  name="password" id="password" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->password : '' }}"  required> 
				 
			   </div>  
			</div>
			 
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="gender" class="">Gender<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				   <select class="mb-2 form-control" id="gender" name="gender" required>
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
		    <label for="image" class="font-weight-bold ml-2">Before </label>
			 <a class="image-link" href="{{asset('storage/app/'.$get_data->image)}}" data-lightbox="mygallery">Show image</a>			
			  <input name="image" value="{{$get_data->image}}" id="image" type="file" class="form-control" autocomplete="off" >
		    </div>
          </div>
		 @else
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
	      
	       <label class="font-weight-bold ml-2" for="image" class="">Before image is not uploaded </label>
	        <input  maxlength="250"  name="image" id="image" type="file" class="form-control" autocomplete="off" >
		  </div>  
		 </div>
		 @endif
		@else
		<div class="col-md-4">
		   <div class="position-relative form-group">
			  <label class="font-weight-bold ml-2" for="image" class="">Photo </label>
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
	  <label for="dob" class="font-weight-bold mb-2">DOB<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input type="date" class="form-control" name="dob" id="dob" value="{{ request()->route('id') ? $get_data->dob : '' }}" autocomplete="off" required>
	</div>
	</div>
	<div class="col-md-4" id="myDatepicker5">
	<div class="position-relative form-group">
	  <label for="hire_date" class="font-weight-bold mb-2">Hire Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input type="date" class="form-control" name="hire_date" id="hire_date" value="{{ request()->route('id') ? $get_data->hire_date : date ('Y-m-d') }}" autocomplete="off" required>
	</div>
	</div>
	<div class="col-md-4" id="myDatepicker6"> 
	<div class="position-relative form-group">
	  <label for="leave_date" class="font-weight-bold mb-2">Leave Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input type="date" class="form-control" name="leave_date" id="leave_date" value="{{ request()->route('id') ? $get_data->leave_date :  date ('Y-m-d') }}" autocomplete="off" required>
	</div> 
	</div> 
	<div class="col-md-4" id="myDatepicker7">
			 <div class="position-relative form-group">
			  <label class="font-weight-bold ml-2" for="country" class="">Grade<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			   <select class="mb-2 form-control check_req" name="grade_id" id="grade_id" required >
			   @if(request()->route('id')) 
					<option> </option> 
				 @foreach($grades as $gradess)
				 <option {{$get_data->grade_id==$gradess->id ? 'selected': ''}} value="{{$gradess->id}}"> {{$gradess->Grade_Code}}-{{$gradess->name}}</option> 
				 @endforeach
			   @else 
				 <option> </option> 
				 @foreach($grades as $gradess)
				 <option value="{{$gradess->id}}"> {{$gradess->Grade_Code}}-{{$gradess->name}}</option> 
				 @endforeach
				 @endif 
			   </select>
			   </div>   
			</div>
   
	<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="location" class="">Location<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select class="mb-2 form-control" name="location" id="location"  required>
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
		 
	   </div>   
	</div>
	 
		<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="department" class="">Department<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select class="mb-2 form-control check_req" name="department" id="department"  required>
		  @if(request()->route('id')) 
				<option> </option> 
			 @foreach($department_edit as $department_edit)
			 <option {{$get_data->department==$department_edit->id ? 'selected': ''}} value="{{$department_edit->id}}"> {{$department_edit->department_code}}-{{$department_edit ->name}}</option> 
			 @endforeach
		   @else
			 <option> </option> 
			 @foreach($department  as $department )
			 <option value="{{$department ->id}}"> {{$department ->department_code}}-{{$department ->name}}</option> 
			 @endforeach
			 @endif
		   </select>
		 
	   </div>  
	</div>

	<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="department" class="">Position<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select class="mb-2 form-control check_req" name="position" id="position"  required>
		  @if(request()->route('id')) 
				<option> </option> 
			 @foreach($position as $position_edit)
			 <option {{$get_data->position==$position_edit->id ? 'selected': ''}} value="{{$position_edit->id}}"> {{$position_edit->Designation_Code}}-{{$position_edit->name}}</option> 
			 @endforeach
		   @else
			 <option> </option> 
			 @foreach($position  as $position_data )
			 <option value="{{$position_data->id}}"> {{$position_data ->Designation_Code}}-{{$position_data->name}}</option> 
			 @endforeach
			 @endif
		   </select>
	   </div>  
	</div>

 
	 <div class="col-md-4">
	   <div class="position-relative form-group">
		 <label class="font-weight-bold ml-2" for="Reporting_Supervisor" class="">Reporting Supervisor<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <select class="mb-2 form-control" id="Reporting_Supervisor" name="Reporting_Supervisor" required>
		  @if(request()->route('id'))  
               <option> </option>
			   @foreach( $emp_details as $results)
		<option value="{{$results->id}}">{{$results->emp_code}} - {{$results->emp_name}}</option>

		@endforeach
              
			@else 
		 <option value=""></option>
		@foreach( $emp_details as $results)
		<option value="{{$results->id}}">{{$results->emp_code}} - {{$results->emp_name}}</option>

		@endforeach
		 
		 @endif
		 </select>
	   </div>  
	</div>

	<div class="col-md-4">
	   <div class="position-relative form-group">
		 <label class="font-weight-bold ml-2" for="reporting_shift" class="">Reporting Shift<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <select class="mb-2 form-control" id="reporting_shift" name="reporting_shift" required>
		  @if(request()->route('id'))  
               <option> </option>
			   @foreach( $reporting_shift as $reporting_shifts)
		       <option {{$get_data->reporting_shifts_id==$reporting_shifts->id ? 'selected': ''}}value="{{$reporting_shifts->id}}">{{$reporting_shifts->shift_code}} - {{$reporting_shifts->shift_name}}</option>
				 @endforeach
			   @else 
				 <option> </option> 
				 @foreach( $reporting_shift as $reporting_shifts)
				 <option value="{{$reporting_shifts->id}}">{{$reporting_shifts->shift_code}} - {{$reporting_shifts->shift_name}}</option>
				 @endforeach
				 @endif 
		 </select>
	   </div>  
	</div>

		<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="bank_name" class="">Bank Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input autocomplete="off"  name="bank_name" id="bank_name" type="text"  class="form-control" value="{{ request()->route('id') ? $get_data->bank_name : '' }}"  required>  
	   </div>  
	</div>
	<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="bank_account" class="">Bank Account Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input type="text" autocomplete="off"  name="bank_account" id="bank_account" class="form-control" value="{{ request()->route('id') ? $get_data->bank_account : '' }}"  required>  
	   </div>  
	</div>
	<!-- <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="labour_rate_hourly" class="">Labor Rate Hourly<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input autocomplete="off"  name="labour_rate_hourly" id="labour_rate_hourly" type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control" value="{{ request()->route('id') ? $get_data->labour_rate_hourly : '' }}"  required>  
	   </div>  
	</div> -->
	<!-- <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="billing_rate_hourly" class="">Billing Rate Hourly<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input autocomplete="off"  name="billing_rate_hourly" id="billing_rate_hourly" type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control" value="{{ request()->route('id') ? $get_data->billing_rate_hourly : '' }}"  required>  
	   </div>  
	</div> -->
	 
  </div>
  </div>  

  @if(request()->route('id'))  
  <div class="tab-pane" id="tab-eg115-2" role="tabpanel">  
  <div class="container">
         <table class="table table-bordered" id="myTable" style="width:100%;">
           <thead>
              <tr>
				<th style="max-width: 265px;">Document Name</th>
				<th>Document Number</th> 
				<th>Issue Date</th>
				<th>Valid Upto</th>
				<th>File Upload</th>
				<th>Action</th>
              </tr>
           </thead>

		   <tbody id="dynmic_row">
		   @foreach($document_details as $key=> $details_data)
			 <tr id="row_0"> 
			  <td>  <select type="text" id="document_0" name="document[]" class="form-control document">
				    <option  value=""> </option>
					@foreach($hr_document as $hr_document_data)
					<option {{$details_data->document_id==$hr_document_data->id ? 'selected': ''}} value="{{$hr_document_data->id}}"> {{$hr_document_data->document_name}}</option>
					@endforeach
                 </select> </td>
			  <td> <input   id="document_no_0" type="text" name="document_no[]" value="{{$details_data->document_no}}" class="form-control document_no" autocomplete="off"> 			  
            </td>
			  
			  <td> <input   id="issue_date_0" type="" value="{{$details_data->issue_date}}" name="issue_date[]" class="form-control issue_date" autocomplete="off"> </td>
			  <td> <input value="{{$details_data->valid_date}}"  id="valid_date_0" type=""  name="valid_date[]" class="form-control valid_date" autocomplete="off"> </td>
			 
			  <td> <input  value="{{$details_data->document_file}}" id="document_file_0" type="file" name="document_file[]" class="form-control document_file" autocomplete="off">
			   </td>
			   <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
             </tr>
			 @endforeach
           </tbody>
         </table>
		 <td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
    </div>
  </div>  

  <div class="tab-pane" id="tab-eg115-3" role="tabpanel">  
  <div class="container">
         <table class="table table-bordered" id="myTable1" style="width:100%;">
           <thead>
              <tr>
				<th style="width: 265px;">Relationship</th>
				<th>Person Name</th> 
				<th>DOB</th>
				<th>Contact No</th>
				<th>Email Id</th>
				<th>Action</th>
              </tr>
           </thead>

		   <tbody id="dynmic_row1">
		   @foreach($family_details as $key=> $details_family)
			 <tr id="row_0">
			  <td>  <select type="text" id="relationship_0" name="relationship[]" class="form-control relationship">
			  <option  value=""> </option>
				@foreach($hr_family as $hr_family_data)
				<option {{$details_family->relationship_id==$hr_family_data->id ? 'selected': ''}} value="{{$hr_family_data->id}}"> {{$hr_family_data->family_name}}</option>
					@endforeach				 
                 </select> </td>
			  <td> <input value="{{$details_family->person_name}}" id="person_name_0" type="text" name="person_name[]" class="form-control person_name" autocomplete="off"> 			  
            </td>			  
			  <td> <input value="{{$details_family->family_dob}}" id="family_dob_0" type="" name="family_dob[]" class="form-control family_dob" autocomplete="off"> </td>
			  <td> <input value="{{$details_family->contact_no}}" id="contact_no_0" type="text" name="contact_no[]" class="form-control contact_no" autocomplete="off"> </td>
			  <td> <input value="{{$details_family->family_email_id}}" id="family_email_id" type="text" name="family_email_id[]" class="form-control family_email_id" autocomplete="off">
			   </td>
			   <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
             </tr>
			 @endforeach
           </tbody>
         </table>
		 <td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow1 ">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
    </div>
  </div>  

  <div class="tab-pane" id="tab-eg115-4" role="tabpanel">  
  <div class="container">
         <table class="table table-bordered" id="myTable2" style="width:100%;">
           <thead>
              <tr>
				<th style="min-width: 265px;">Qualification</th>
				<th>College</th> 
				<th>Year of Passing</th>
				<th>Passing Grade</th>
				<th>Email Id</th>
				<th>Action</th>
              </tr>
           </thead>

		   <tbody id="dynmic_row2">
		   @foreach($educatioin_details as $key=> $details_eduction)
		   
			 <tr id="row_0">
			  <td>  <select type="text" id="qualification_0" name="qualification[]" class="form-control qualification">
				    <option  value=""> </option>
					@foreach($hr_education as $hr_education_data)
					<option {{$details_eduction->qualification_id==$hr_education_data->id ? 'selected': ''}} value="{{$hr_education_data->id}}"> {{$hr_education_data->education_name}}</option>					
					@endforeach
                 </select> </td>
			  <td> <input value="{{$details_eduction->college}}" id="college_0" type="text" name="college[]" class="form-control college" autocomplete="off"> 			  
            </td>
			  <td> <input value="{{$details_eduction->year_passing}}" id="year_passing_0" type="" name="year_passing[]" class="form-control year_passing" autocomplete="off"> </td>
			  <td> <input value="{{$details_eduction->passing_grade}}" id="passing_grade_0" type="text" name="passing_grade[]" class="form-control passing_grade" autocomplete="off"> </td>
			 
			  <td> <input value="{{$details_eduction->courses}}" id="courses" type="text" name="courses[]" class="form-control courses" autocomplete="off">
			   </td>
			   <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
             </tr>
			 @endforeach
           </tbody>
         </table>
		 <td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow2 ">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
    </div>
  </div>  
  @else
  <div class="tab-pane" id="tab-eg115-2" role="tabpanel">  
  <div class="container">
         <table class="table table-bordered" id="myTable" style="width:100%;">
           <thead>
              <tr>
				<th style="width:265px;">Document Name</th>
				<th>Document Number</th> 
				<th>Issue Date</th>
				<th>Valid Upto</th>
				<th>File Upload</th>
				<th>Action</th>
              </tr>
           </thead>

		   <tbody id="dynmic_row">
			 <tr id="row_0">
			  <td>  <select type="text" id="document_0" name="document[]" class="form-control document">
				    <option  value=""> </option>
					@foreach($hr_document as $hr_document_data)
					 <option value="{{$hr_document_data->id}}">{{$hr_document_data->document_name}}</option>
					@endforeach
                 </select> </td>
			  <td> <input value="" id="document_no_0" type="text" name="document_no[]" class="form-control document_no" autocomplete="off"> 
			  
            </td>
			  
			  <td> <input value="" id="issue_date_0" type="date" name="issue_date[]" class="form-control issue_date" autocomplete="off"> </td>
			  <td> <input value="" id="valid_date_0" type="date" name="valid_date[]" class="form-control valid_date" autocomplete="off"> </td>
			 
			  <td> <input value="" id="document_file_0" type="file" name="document_file[]" class="form-control document_file" autocomplete="off">
			   </td>
			   <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
             </tr>

           </tbody>
         </table>
		 <td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
    </div>
  </div>  

  <div class="tab-pane" id="tab-eg115-3" role="tabpanel">  
  <div class="container">
         <table class="table table-bordered" id="myTable1" style="width:100%;">
           <thead>
              <tr>
				<th style="width:265px;">Relationship</th>
				<th>Person Name</th> 
				<th>DOB</th>
				<th>Contact No</th>
				<th>Email Id</th>
				<th>Action</th>
              </tr>
           </thead>

		   <tbody id="dynmic_row1">
			 <tr id="row_0">
			  <td>  <select type="text" id="relationship_0" name="relationship[]" class="form-control relationship">
			  <option  value=""> </option>
				@foreach($hr_family as $hr_family_data)
				 <option value="{{$hr_family_data->id}}">{{$hr_family_data->family_name}}</option>
				@endforeach
                 </select> </td>
			  <td> <input value="" id="person_name_0" type="text" name="person_name[]" class="form-control person_name" autocomplete="off"> 			  
            </td>			  
			  <td> <input value="" id="family_dob_0" type="date" name="family_dob[]" class="form-control family_dob" autocomplete="off"> </td>
			  <td> <input value="" id="contact_no_0" type="text" name="contact_no[]" class="form-control contact_no" autocomplete="off"> </td>
			  <td> <input value="" id="family_email_id_0" type="text" name="family_email_id[]" class="form-control family_email_id" autocomplete="off">
			   </td>
			   <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
             </tr>

           </tbody>
         </table>
		 <td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow1 ">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
    </div>
  </div>  

  <div class="tab-pane" id="tab-eg115-4" role="tabpanel">  
  <div class="container">
         <table class="table table-bordered" id="myTable2" style="width:100%;">
           <thead>
              <tr>
				<th style="width:265px;">Qualification</th>
				<th style="width:211px;">Course</th>
				<th>College</th> 
				<th>Year of Passing</th>
				<th>Passing Grade</th>
				
				<th>Action</th>
              </tr>
           </thead>

		   <tbody id="dynmic_row2">
			 <tr id="row_0">
			  <td>  <select type="text" id="qualification_0" name="qualification[]" class="form-control qualification">
				    <option  value=""> </option>
					@foreach($hr_education as $hr_education_data)
					 <option value="{{$hr_education_data->id}}">{{$hr_education_data->education_name}}</option>
					@endforeach
                 </select> </td>
				 <td>
				 <select  required  value="" id="courses_0" type="text" name="courses[]" class="form-control courses" autocomplete="off">
			   </td>
			  <td> <input value="" id="college_0" type="text" name="college[]" class="form-control college" autocomplete="off"> 			  
            </td>
			  <td> <input value="" id="year_passing_0" type="date" name="year_passing[]" class="form-control year_passing" autocomplete="off"> </td>
			  <td> <input value="" id="passing_grade_0" type="text" name="passing_grade[]" class="form-control passing_grade" autocomplete="off"> </td>
			 
			
			   <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
             </tr>

           </tbody>
         </table>
		 <td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow2 ">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
    </div>
  </div>  

  @endif

 
  </div>  
  </div>  
  </div>  
  
  
		<div class="full-width-box text-center"> 
				 @if(request()->route('id'))
				<button class="mt-3 btn btn-primary btn-lg submit2">Update</button>
				 @else
				 <button id="submit" class="mt-3 btn btn-primary btn-lg submit2">Save</button>
				 @endif				
				<a href="hr_employees_list" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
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
	$('#position').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#id_proof').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('.document').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('.qualification').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('.relationship').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('#Reporting_Supervisor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#reporting_shift').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#grade_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
	  @if(request()->route('id'))
	 
        var country  = jq('#country').val(); 
        var for_edit  = jq('#city_edit_id').val(); 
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
		 
		 jq.ajax({
		      url: "{{ URL('hr_get_emp_city/') }}" +"/" + country+"/"+for_edit,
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


	 $("#qualification_0").change(function(){ 
        var qualification  = jq('#qualification_0').val(); 
       // alert(qualification);
        get_emp_courses(qualification);
     });
	 
	 function get_emp_courses(qualification)
     {
		 
		 jq.ajax({
		      url: "{{ URL('get_emp_courses/') }}"+"/"+qualification,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#courses_0').html(respons);
				 $('#courses_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#courses_0')[0].sumo.reload();
			}
         
          }
       });

     }

	 
    	
	 
   });

   <!--add row	-->	
	var i=0;
    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
		
    });
	 
	  
    function addRow(value)
    {
		
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="document_'+value+'"  name="document[]" class="form-control document" required="" ></td>'+
		  
        '<td> <input  type="text" value="" id="document_no_'+value+'" name="document_no[]" class="form-control document_no" > </td>'+
		
          '<td ><input autocomplete="off" type="date" value="" id="issue_date_'+value+'" name="issue_date[]" class="form-control issue_date" required=""></td>'+		

		  '<td ><input autocomplete="off" type="date" value="" id="valid_date_'+value+'" name="valid_date[]" class="form-control valid_date" required="" ></td>'+

		  '<td ><input autocomplete="off" type="file" value="" id="document_file_'+value+'" name="document_file[]" class="form-control document_file" required="" ></td>'+	

        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);
		
		<!--getting material name-->   
		get_document(value);
			
		 
		      $('#document_'+value+'').change(function(){
				 
		       var documents =  jq('#document_'+value+'').val();
			  
			  // alert(documents);
			     setTimeout(function(){
                  
           
                }, 1000);
              });
			 
		
    };	


	<!--add row	-->	
	var i=0;
    jq('.addRow1').on('click',function(){
		i++;
        addRow1(i);
		
    });
	 
	  
    function addRow1(value)
    { 
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="relationship_'+value+'"  name="relationship[]" class="form-control relationship" required="" ></td>'+
		  
        '<td> <input  type="text" value="" id="person_name_'+value+'" name="person_name[]" class="form-control person_name" > </td>'+
		
          '<td ><input autocomplete="off" type="date" value="" id="family_dob_'+value+'" name="family_dob[]" class="form-control family_dob" required=""></td>'+		

		  '<td ><input autocomplete="off" type="text" value="" id="contact_no_'+value+'" name="contact_no[]" class="form-control contact_no" required="" ></td>'+

		  '<td ><input autocomplete="off" type="text" value="" id="family_email_id_'+value+'" name="family_email_id[]" class="form-control family_email_id" required="" ></td>'+	

        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row1').append(tr);
		
		get_family(value);			
		 
		      $('#relationship_'+value+'').change(function(){				 
		       var relationships =  jq('#relationship_'+value+'').val();			  
			  // alert(documents);
			     setTimeout(function(){                  
           
                }, 1000);
              });
			 
		
    };	


	<!--add row	-->	
	var i=0;
    jq('.addRow2').on('click',function(){
		i++;
        addRow2(i);
		
    });
	 
	  
    function addRow2(value)
    { 
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="qualification_'+value+'"  name="qualification[]" class="form-control qualification" required="" ></td>'+
		'<td ><select type="text" id="courses_'+value+'"  name="courses[]" class="form-control courses" required="" ></td>'+	
		  
        '<td> <input  type="text" value="" id="college_'+value+'" name="college[]" class="form-control college" > </td>'+
		
          '<td ><input autocomplete="off" type="date" value="" id="year_passing_'+value+'" name="year_passing[]" class="form-control year_passing" required=""></td>'+		

		  '<td ><input autocomplete="off" type="" value="" id="passing_grade_'+value+'" name="passing_grade[]" class="form-control passing_grade" required="" ></td>'+ 

        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row2').append(tr);
		
		get_qualification(value);			
		 
		      $('#qualification_'+value+'').change(function(){				 
		       var qualifications =  jq('#qualification_'+value+'').val();			  
			  // alert(documents);
			     setTimeout(function(){                  
           
                }, 1000);
              });
			 
			  $('#qualification_'+value+'').change(function(){ 
        var qualification  = jq('#qualification_'+value+'').val(); 
       // alert(qualification);
        get_emp_courses(qualification);
     });
	 
	 function get_emp_courses(qualification)
     {
		 
		 jq.ajax({
		      url: "{{ URL('get_emp_courses/') }}"+"/"+qualification,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#courses_'+value+'').html(respons);
				 $('#courses_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#courses_'+value+'')[0].sumo.reload();
			}
         
          }
       });

     }
		
    };	

//documents
	function get_document(value){
				 
				 jq.ajax({
					  url: "{{ URL('get_documents/') }}",
					  type:"GET",
					  
				 success:function(respons)
				  {
					if(respons)
					{
						jq('#document_'+value+'').html(respons);
						$('#document_'+value+'').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
						$('#document_'+value+'')[0].sumo.reload();   
					}
				  }
			   });
			 }
		
//relationship family 

function get_family(value){
				 
				 jq.ajax({
					  url: "{{ URL('get_familys/') }}",
					  type:"GET",
					  
				 success:function(respons)
				  {
					if(respons)
					{
						jq('#relationship_'+value+'').html(respons);
						$('#relationship_'+value+'').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
						$('#relationship_'+value+'')[0].sumo.reload();   
					}
				  }
			   });
			 }
	//get_qualification 

	function get_qualification(value){
				 
				 jq.ajax({
					  url: "{{ URL('get_educations/') }}",
					  type:"GET",
					  
				 success:function(respons)
				  {
					if(respons)
					{
						jq('#qualification_'+value+'').html(respons);
						$('#qualification_'+value+'').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
						$('#qualification_'+value+'')[0].sumo.reload();   
					}
				  }
			   });
			 }

  <!-- Deleting row-->
   function deleteRow(r,row) {
	  $('#submit').prop('disabled', true);	
	 
	 
        if(row==0){
            			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
	 
		$('#submit').prop('disabled', false);	

        }
		else{
	 		var i = r.parentNode.parentNode.rowIndex;
            document.getElementById("myTable").deleteRow(i);
		}
      }

	  <!-- Deleting row-->
   function deleteRow(r,row) {
	  $('#submit').prop('disabled', true);	
	 
	 
        if(row==0){
            			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
	 
		$('#submit').prop('disabled', false);	

        }
		else{
	 		var i = r.parentNode.parentNode.rowIndex;
            document.getElementById("myTable1").deleteRow(i);
		}
      }

	  <!-- Deleting row-->
   function deleteRow(r,row) {
	  $('#submit').prop('disabled', true);	
	 
	 
        if(row==0){
            			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
	 
		$('#submit').prop('disabled', false);	

        }
		else{
	 		var i = r.parentNode.parentNode.rowIndex;
            document.getElementById("myTable2").deleteRow(i);
		}
      }
 
 </script>
   
                

