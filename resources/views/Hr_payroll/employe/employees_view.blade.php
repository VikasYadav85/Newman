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
            <div>Employee View </div> 
           </div> 
		 <div class="page-title-actions"> 
           <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
		  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>
        </div>  
       </div>
      </div>   
     <br> 
        
	<div class="tab-content"> 
	 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	  <div class="main-card mb-3 card">
	   <div class="card-body">  
	    <div class="card-header card-header-tab-animation">
		 <ul class="nav nav-justified">
		  <li class="nav-item">
		   <a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Employee Tab</a></li>
		    <li class="nav-item">
		    <a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Details Tab</a></li>  
			<li class="nav-item">
			<a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Document Details</a></li>  
			<li class="nav-item">
			<a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Family Details</a></li>  
			<li class="nav-item">
			<a data-toggle="tab" href="#tab-eg115-4" class="nav-link">Education Details</a></li>   
		</ul>
	   </div><!--card-header card-header-tab-animation-->
	   
		      <div class="card-body">
		        <div class="tab-content">  
				  <div class="tab-pane active" id="tab-eg115-0" role="tabpanel"> 
				    <div class="form-row"> 
				     <div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Employee Code</label>
                           <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->emp_code}} "  readonly>  
					   </div>   
                      </div>
					<div class="col-md-4">
                        <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Employee Id</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->emp_id}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Employee Name</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->emp_name}} "  readonly>  
					   </div>   
                    </div>

					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Address</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->emp_address}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Country</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->country_name}} " readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">City</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->city_name}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Company Mobile No.</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->company_mob_no}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Personal Mobile No.</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->personal_mob_no}} "  readonly>  
					   </div>    
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Email Id</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->email_id}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Gender</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->gender == 1 ? 'male':'female'}} "  readonly>  
					   </div>   
                    </div>
					
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Photo</label>
						  <a href="{{asset('storage/app/'.$get_data->image)}}" data-lightbox="mygallery">
							<img src="{{asset('storage/app/'.$get_data->image)}}" alt="" height="80px" width="70px" class="ml-5"></a>
                       <!--   <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->image}} "  readonly>  -->
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Status</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->status}} "  readonly>  
					   </div>   
                    </div> 
				</div>   
			</div>   
   
    <div class="tab-pane" id="tab-eg115-1" role="tabpanel"> 
     <div class="form-row">
	  <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="location" class="">DOB</label>
		   <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->dob}} "  readonly>
		  <!--  <input autocomplete="off" required name="location" id="location" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->location : '' }}"  >   -->
	    </div>  
	  </div>
	 <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="bin_number" class="">Hire Date</label>
		  <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->hire_date}} "  readonly>
	   </div>  
	</div>
	 <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="mininum_order_qty" class="">Leave Date</label>
		 <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->leave_date}} "  readonly>
	   </div>  
	</div>
	
	<div class="col-md-4">
			 <div class="position-relative form-group">
			  <label class="font-weight-bold ml-2" for="country" class="">Grade<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			   <select class="mb-2 form-control check_req" name="grade_id" id="grade_id" required disabled>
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
		  <label class="font-weight-bold ml-2" for="safety_stock_qty" class="">Location</label>
		 <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->location_name}} "  readonly> 
	   </div>  
	</div>
	     <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2" for="available_stock" class="">Designation</label>
		     <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->position}} "  readonly> 
		   </div>  
		  </div> 
		  <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2" for="available_stock" class="">Department</label>
		     <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->dep_name}} "  readonly> 
		   </div>  
		  </div> 
		  <div class="col-md-4">
	   <div class="position-relative form-group">
		 <label class="font-weight-bold ml-2" for="Reporting_Supervisor" class="">Reporting Supervisor<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input autocomplete="off" required name="Reporting_Supervisor" id="Reporting_Supervisor" type="text" class="form-control" value="{{$get_data->Reporting_Supervisor}} "  readonly>  
	   </div>  
	</div>

	<div class="col-md-4">
	   <div class="position-relative form-group">
		 <label class="font-weight-bold ml-2" for="reporting_shift" class="">Reporting Shift<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <select class="mb-2 form-control" id="reporting_shift" name="reporting_shift" required disabled>
		 @if(request()->route('id'))  
   				 <option> </option>
   			 @foreach($reporting_shift as $reporting_shifts)
     		   <option {{ isset($get_data->reporting_shifts_id) && $get_data->reporting_shifts_id == $reporting_shifts->id ? 'selected' : '' }} value="{{$reporting_shifts->id}}">{{$reporting_shifts->shift_code}} - {{$reporting_shifts->shift_name}}</option>
   				 @endforeach
				@else 
   					 <option> </option> 
   			 @foreach($reporting_shift as $reporting_shifts)
     		   <option value="{{$reporting_shifts->id}}">{{$reporting_shifts->shift_code}} - {{$reporting_shifts->shift_name}}</option>
   			 @endforeach
				@endif
		 </select>
	   </div>  
	</div>

		<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="bank_name" class="">Bank Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->bank_name}} "  readonly>  
	   </div>  
	</div>
	<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="bank_account" class="">Bank Account Number <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input autocomplete="off" required name="bank_account_number" id="bank_account_number" type="text" class="form-control" value="{{$get_data->bank_account}} "  readonly>  
	   </div>  
	</div>
		 
		  
		 </div>
		</div> 

		<div class="tab-pane" id="tab-eg115-2" role="tabpanel">  
  <div class="container">
         <table class="table table-bordered" id="myTable" style="width:100%;">
           <thead>
              <tr>
				<th>Document Name</th>
				<th>Document Number</th> 
				<th>Issue Date</th>
				<th>Valid Upto</th>
				<th>File Upload</th>
			 
              </tr>
           </thead>

		   <tbody id="dynmic_row">
		   @foreach($document_details as $key=> $details_data)
			 <tr id="row_0"> 
			  <td> <input   id="document_no_0" type="text" name="document_no[]" value="{{$details_data->document_name}}" class="form-control document_no" autocomplete="off" readonly> 
			    </td>
			  <td> <input   id="document_no_0" type="text" name="document_no[]" value="{{$details_data->document_no}}" class="form-control document_no" autocomplete="off" readonly> 			  
            </td>
			  
			  <td> <input   id="issue_date_0" type="" value="{{$details_data->issue_date}}" name="issue_date[]" class="form-control issue_date" autocomplete="off" readonly> </td>
			  <td> <input value="{{$details_data->valid_date}}"  id="valid_date_0" type=""  name="valid_date[]" class="form-control valid_date" autocomplete="off" readonly>  </td>
			 
			  <td> <a class="image-link" href="{{asset('storage/app/'.$details_data->document_file)}}" data-lightbox="mygallery">Show image</a>					  
		     </td>
			     
             </tr>
			 @endforeach
           </tbody>
         </table>
		 
    </div>
  </div>  

  <div class="tab-pane" id="tab-eg115-3" role="tabpanel">  
  <div class="container">
         <table class="table table-bordered" id="myTable1" style="width:100%;">
           <thead>
              <tr>
				<th>Relationship</th>
				<th>Person Name</th> 
				<th>DOB</th>
				<th>Contact No</th>
				<th>Email Id</th>
				 
              </tr>
           </thead>

		   <tbody id="dynmic_row1">
		   @foreach($family_details as $key=> $details_family)
			 <tr id="row_0">
			  <td>  <input   id="document_no_0" type="text" name="document_no[]" value="{{$details_family->family_name}}" class="form-control document_no" autocomplete="off" readonly>   </td>
			  <td> <input value="{{$details_family->person_name}}" id="person_name_0" type="text" name="person_name[]" class="form-control person_name" autocomplete="off" readonly> 			  
            </td>			  
			  <td> <input value="{{$details_family->family_dob}}" id="family_dob_0" type="" name="family_dob[]" class="form-control family_dob" autocomplete="off" readonly> </td>
			  <td> <input value="{{$details_family->contact_no}}" id="contact_no_0" type="text" name="contact_no[]" class="form-control contact_no" autocomplete="off" readonly> </td>
			  <td> <input value="{{$details_family->family_email_id}}" id="family_email_id" type="text" name="family_email_id[]" class="form-control family_email_id" autocomplete="off" readonly>
			   </td>
			   
             </tr>
			 @endforeach
           </tbody>
         </table>
		 
    </div>
  </div>  

  <div class="tab-pane" id="tab-eg115-4" role="tabpanel">  
  <div class="container">
         <table class="table table-bordered" id="myTable2" style="width:100%;">
           <thead>
              <tr>
				<th>Qualification</th>
				<th>Course</th>
				<th>College</th> 
				<th>Year of Passing</th>
				<th>Passing Grade</th>
				
				 
              </tr>
           </thead>

		   <tbody id="dynmic_row2">
		   @foreach($educatioin_details as $key=> $details_eduction)
		   
			 <tr id="row_0">
			  <td> <input   id="document_no_0" type="text" name="document_no[]" value="{{$details_eduction->education_name}}" class="form-control document_no" autocomplete="off" readonly> 
				   </td>
		    <td> <input value="{{$details_eduction->education_course}}" id="education_email_id" type="text" name="education_email_id[]" class="form-control education_email_id" autocomplete="off" readonly>
			   </td>
			  <td> <input value="{{$details_eduction->college}}" id="college_0" type="text" name="college[]" class="form-control college" autocomplete="off" readonly> 			  
            </td>
			  <td> <input value="{{$details_eduction->year_passing}}" id="year_passing_0" type="" name="year_passing[]" class="form-control year_passing" autocomplete="off" readonly> </td>
			  <td> <input value="{{$details_eduction->passing_grade}}" id="passing_grade_0" type="text" name="passing_grade[]" class="form-control passing_grade" autocomplete="off" readonly> </td>
			 
			 
			   
             </tr>
			 @endforeach
           </tbody>
         </table>
		 
    </div>
  </div>  
	   </div>  
	  </div>  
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
	 
	    jq(document).ready(function(){
			 jq("#back").click(function(){
		   window.history.back();
	   })
			
	$('#asset_class_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#uom_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#location').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#reporting_shift').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
   });
 
 </script>
   
                

