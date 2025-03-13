@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Project Master 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('project_master_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="">
		 
     <div class="mb-3 card">
		  <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
       <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Project Detail</a></li>
	  <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Project Phases</a></li>	    
	 </ul>
	</div>
	<div class="card-body">
	  <div class="tab-content">
	   <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
        <div class="form-row">
	     <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Project Master Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
				 <input name="project_no" id="project_no" placeholder="" type="text" maxlength="25" class="form-control" value="{{ request()->route('id') ? $result->project_no : $last_code }}" autocomplete="off" required readonly> 
				 <input name="updated_id" id="updated_id" placeholder="" type="hidden" maxlength="25" class="form-control" value="{{ request()->route('id') ? $result->id : '' }}" autocomplete="off" required readonly> 
                </div>
            </div>		
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for=" " class="ml-2 font-weight-bold">Project Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	   <input name="project_no" id="project_no" placeholder="" type="text" maxlength="25" class="form-control" value="{{ request()->route('id') ? ($result->project_type_code).'-'.($result->project_type_name) : $last_code }}" autocomplete="off" required readonly> 
	    </div>
	 </div> 
	 	 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="project_title" class="ml-2 font-weight-bold">Project Title<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label><input maxlength="100" name="project_title" id="project_title" placeholder="" type="text" value="{{ request()->route('id') ? $result->project_title : '' }}" class="form-control" required readonly> 
	  </div>
	 </div> 

	  <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="project_description" class="ml-2 font-weight-bold">Project Description<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
	   <input maxlength="200" name="project_description" id="project_description" placeholder="" type="text" value="{{ request()->route('id') ? $result->project_description : '' }}" class="form-control" required readonly> 
	  </div>
	 </div> 
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="project_estimation" class="ml-2 font-weight-bold">Project Estimation Cost</label><input maxlength="120" name="project_estimation" id="project_estimation" placeholder="" type="text" value="{{ request()->route('id') ? $result->project_estimation : '' }}" class="form-control " maxlength="100" readonly> 
	  </div>
	 </div>  
	 
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="project_contact_person" class="">Project Contact Person<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> <input class="mb-2 form-control check_req" name="project_contact_person" id="project_contact_person" value="{{ request()->route('id') ? $result->project_contact_person : '' }}" required maxlength="100" readonly>  
      </div>
     </div>
	  
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="project_contact_contact" class="">Person Contact Number</label> <input class="mb-2 form-control " name="project_contact_contact" id="project_contact_contact" value="{{ request()->route('id') ? $result->project_contact_contact : '' }}" onkeypress="return isNumberKey(event)" maxlength="20" readonly>  
      </div>
     </div>
	 
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="location" class="">Location<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
	   <input class="mb-2 form-control check_req" type="hidden" name="location1" id="location1" value="{{ request()->route('id') ? $result->location : '' }}" required maxlength="50" > 
	   <input name="project_no" id="project_no" placeholder="" type="text" maxlength="25" class="form-control" value="{{ request()->route('id') ? ($result->asset_location_code).'-'.($result->location_name) : $last_code }}" autocomplete="off" required readonly>
      </div>
     </div>
	    
	  <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="project_start_date" class="ml-2 font-weight-bold">Project Start Date </label>
	   <input maxlength="120" name="project_start_date" id="project_start_date" placeholder="" type="date" value="{{ request()->route('id') ? $result->project_start_date : '' }}" class="form-control " readonly> 
	   </div>
	 </div> 
	 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="project_end_date" class="ml-2 font-weight-bold">Project End Date </label><input maxlength="120" name="project_end_date" id="project_end_date" placeholder="" type="date" value="{{ request()->route('id') ? $result->project_end_date : '' }}" class="form-control " readonly> 
	  </div>
	 </div>  
		 
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="total_estimate_time" class="">Total Estimate Time</label> <input class="mb-2 form-control " name="total_estimate_time" id="total_estimate_time" value="{{ request()->route('id') ? $result->total_estimate_time : '' }}" readonly maxlength="200" readonly>  
      </div>
     </div>

	  <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="status" class="">Total Estimate Cost</label>
	    <input class="mb-2 form-control " name="status" id="status" value="{{ request()->route('id') ? number_format($result->total_phase_cost,2) : '' }}" readonly> 
	   </div>
     </div> 
	  
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="status" class="">Status</label>
	    <input class="mb-2 form-control " name="status" id="status" value="{{ request()->route('id') ? $result->status : '' }}" readonly> 
	   </div>
     </div> 

	</div><!--form-row--> 
	</div>
	
  <div class="tab-pane " id="tab-eg115-1" role="tabpanel">

  <div class="form-row"> 

   <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="project_phase" class="ml-2 font-weight-bold">Project Phases </label>
	   <input name="project_phases" id="project_phases" placeholder="" type="text" value="{{ request()->route('id') ? $result->project_phase : '' }}" class="form-control" readonly> 
	  </div>
	 </div> 
	 </div> 
	  
	 <!-- @if(request()->route('id'))
     <div class="row_container1">
		@foreach($details as $details_data) 
	     <div class="row">

           <div class="col-md-2">
			<div class="position-relative form-group">
			 <label>Phases </label>
			 <input type="text" class="form-control phases" id="phases_" name="phases[]" value="{{$details_data->phase}}" readonly>
			</div>
			</div> 

			<div class="col-md-2">
			<div class="position-relative form-group">
			<label>Start Date </label>
			<input type="date" class="form-control start_date_phashe" id="start_date_phashe_" name="start_date_phashe[]" value="{{$details_data->start_date}}" readonly>
			</div>
			</div>

			<div class="col-md-2">
			<div class="position-relative form-group">
			<label>End Date </label>
			<input type="date" class="form-control end_date_phashe" id="end_date_phashe_" name="end_date_phashe[]" value="{{$details_data->end_date}}" readonly>
			</div>
			</div>

			<div class="col-md-2">
			<div class="position-relative form-group">
			<label>Estimate Time </label>
			<input type="text" class="form-control estimate_time_phase" id="estimate_time_phase_" name="estimate_time_phase[]" value="{{$details_data->estimate_time}}" readonly>
			</div>
			</div>

			<div class="col-md-2">
			<div class="position-relative form-group">
			<label>Estimate Cost </label>
			<input type="text" class="form-control" id="estimate_cost_phase_" name="estimate_cost_phase[]" value="{{number_format($details_data->estimate_cost,2)}}" readonly>
			</div>
           </div>
			</div>

			@endforeach
      </div> 
     @else
	 <div class="row_container"> 

     </div> 
	 @endif -->

	 @if(request()->route('id'))
     <div class="row_container1">
		   <table id="myTable" class="table table-bordered">
			 <thead>
				<tr>
					<th>Phases</th>
					<th>Start Date</th>
					<th>End Date</th>
					<th>Estimate Time</th>
					<th>Estimate Cost</th>
					 
				</tr>
			 </thead>
            <tbody>
			@foreach($details as $key=> $details_data) 
          <tr id="templateRow">
            <td>{{$details_data->phase}} </td>

            <td>
			<input type="date" class="form-control start_date_phashe1" id="start_date_phashe1_{{$key}}" name="start_date_phashe[]" value="{{$details_data->start_date}}" readonly>

			</td>

            <td>
			<input type="date" class="form-control end_date_phashe1" id="end_date_phashe1_{{$key}}" name="end_date_phashe[]" value="{{$details_data->end_date}}" readonly>

			</td>

            <td>
			<input type="text" class="form-control estimate_time_phase1" id="estimate_time_phase1_{{$key}}" name="estimate_time_phase[]" value="{{$details_data->estimate_time}}" readonly>

			</td>

            <td>
			<input type="text" class="form-control" id="estimate_cost_phase1_{{$key}}" name="estimate_cost_phase[]" value="{{$details_data->estimate_cost}}" readonly>
           </td>
            
        </tr>
	    @endforeach

      </tbody>
     </table>
    <!-- <button class="btn btn-primary" id="addRow">Add Row</button> -->
   </div> 
   @endif
   </div>
  
  </div>
 </div>
</div> <!--mb-3 card-->
	    
	  </form> 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
  