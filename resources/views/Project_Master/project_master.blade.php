@include('theme_layout/header')
@include('theme_layout/nav')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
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
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('project_master_store') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}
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
	   <label for=" " class="ml-2 font-weight-bold">Project Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><select name="project_type" id="project_type" class="form-control check_req" required>
			<option value=""></option>   
			@if(request()->route('id'))
			@foreach($project_type as $project_type)
			<option {{$result->project_type == $project_type->id ? 'selected' : '' }} value="{{$project_type->id}}">{{$project_type->project_type_code}} - {{ucfirst($project_type->project_type_name)}}</option>
			@endforeach
			@else
			@foreach($project_type as $project_type)
			<option value="{{$project_type->id}}">{{$project_type->project_type_code}} - {{ucfirst($project_type->project_type_name)}}</option>
			@endforeach
			@endif
		 </select>
	    </div>
	 </div> 
	 	 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="project_title" class="ml-2 font-weight-bold">Project Title<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label><input maxlength="100" name="project_title" id="project_title" placeholder="" type="text" value="{{ request()->route('id') ? $result->project_title : '' }}" class="form-control" required> 
	  </div>
	 </div> 

	  <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="project_description" class="ml-2 font-weight-bold">Project Description<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
	   <input maxlength="200" name="project_description" id="project_description" placeholder="" type="text" value="{{ request()->route('id') ? $result->project_description : '' }}" class="form-control" required> 
	  </div>
	 </div> 
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="project_estimation" class="ml-2 font-weight-bold">Project Estimation Cost</label><input maxlength="120" name="project_estimation" id="project_estimation" placeholder="" type="text" value="{{ request()->route('id') ? $result->project_estimation : '' }}" class="form-control " maxlength="100"> 
	  </div>
	 </div>  
	 
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="project_contact_person" class="">Project Manager Contact<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> <input class="mb-2 form-control check_req" name="project_contact_person" id="project_contact_person" value="{{ request()->route('id') ? $result->project_contact_person : '' }}" required maxlength="100">  
      </div>
     </div>
	  
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="project_contact_contact" class="">Person Contact Number</label> <input class="mb-2 form-control " name="project_contact_contact" id="project_contact_contact" value="{{ request()->route('id') ? $result->project_contact_contact : '' }}" onkeypress="return isNumberKey(event)" maxlength="20">  
      </div>
     </div>
	 
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="location" class="">Location<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
	   <input class="mb-2 form-control check_req" type="hidden" name="location1" id="location1" value="{{ request()->route('id') ? $result->location : '' }}" required maxlength="50"> 
	   <select name="location" id="location" class="form-control check_req" required> 
	        @if(request()->route('id'))
				@foreach($location as $location)
				  <option {{$result->location == $location->id ? 'selected' : '' }} value="{{$location->id}}">{{$location->asset_location_code}} - {{ucfirst($location->location_name)}}</option>
				@endforeach
			@else
			      <option value=""></option>   
				@foreach($location as $location)
				  <option value="{{$location->id}}">{{$location->asset_location_code}} - {{ucfirst($location->location_name)}}</option>
				@endforeach
			@endif
       </select>
      </div>
     </div>
	    
	  <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="project_start_date" class="ml-2 font-weight-bold">Project Start Date </label>
	   <input maxlength="120" name="project_start_date" id="project_start_date" placeholder="" type="date" value="{{ request()->route('id') ? $result->project_start_date : '' }}" class="form-control " > 
	   </div>
	 </div> 
	 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="project_end_date" class="ml-2 font-weight-bold">Project End Date </label><input maxlength="120" name="project_end_date" id="project_end_date" placeholder="" type="date" value="{{ request()->route('id') ? $result->project_end_date : '' }}" class="form-control " > 
	  </div>
	 </div>  
		 
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="total_estimate_time" class="">Total Estimate Time</label> <input class="mb-2 form-control " name="total_estimate_time" id="total_estimate_time" value="{{ request()->route('id') ? $result->total_estimate_time : '' }}" readonly maxlength="200">  
      </div>
     </div>

	  <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="status" class="">Status</label>
	   @if(request()->route('id'))
	   <select name="status" id="status" class="form-control" required> 
	    <option  @if ($result->status === 'Upcoming') selected @endif value="Upcoming">Upcoming</option>
        <option  @if ($result->status === 'Ongoing') selected @endif value="Ongoing">Ongoing</option>
        <option  @if ($result->status === 'Hold') selected @endif value="Hold">Hold</option>
        <option  @if ($result->status === 'Completed') selected @endif value="Completed">Completed</option>   
      </select>	 
	   @else
	    <input class="mb-2 form-control " name="status" id="status" value="{{ request()->route('id') ? $result->status : 'Upcoming' }}" readonly> 
		@endif 
      </div>
     </div> 	 
	 
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="status" class="">Upload File</label>
	   @if(request()->route('id'))
	   
	     @if($result->upload_file!="null")
	     <a href="{{ asset('storage/app/public/images/'.$result->upload_file) }}" data-lightbox="image-group"> File </a>
		 @endif
		 <input class="mb-2 form-control " type="file" name="file" id="file" value="{{ asset('storage/app/public/images/'.$result->upload_file) }}">
	   @else
	    <input class="mb-2 form-control " type="file" name="file" id="file" value=""> 
		@endif 
      </div>
     </div> 	 

	</div><!--form-row--> 
	</div>
	 
  <div class="tab-pane " id="tab-eg115-1" role="tabpanel">

  <div class="form-row"> 

   <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="project_phase" class="ml-2 font-weight-bold">Project Phases </label>
	   <input name="project_phases" id="project_phases" placeholder="" type="text" value="{{ request()->route('id') ? $result->project_phase : '' }}" class="form-control"> 
	  </div>
	 </div> 
	 </div> 
	  
	 @if(request()->route('id'))
     <div class="row_container1">
		   <table id="myTable" class="table table-bordered">
			 <thead>
				<tr>
					<th>Phases</th>
					<th>Phase Name</th>
					<th>Start Date</th>
					<th>End Date</th>
					<th>Estimate Time</th>
					<th>Estimate Cost</th>
					 
				</tr>
			 </thead>
            <tbody>
			@foreach($details as $key=> $details_data) 
          <tr id="templateRow">
            <td><span>{{$details_data->phase}} </span>
			 <input type="hidden" class="form-control phases1" id="phases1_{{$key}}" name="phases[]" value="{{$details_data->phase}}" readonly>  
           </td>

		   <td>
			 <input type="text" class="form-control phases_title1" id="phases_title1_{{$key}}" name="phases_title[]" value="{{$details_data->phases_title}}" >  
           </td>

            <td>
			<input type="date" class="form-control start_date_phashe1" id="start_date_phashe1_{{$key}}" name="start_date_phashe[]" value="{{$details_data->start_date}}">

			</td>

            <td>
			<input type="date" class="form-control end_date_phashe1" id="end_date_phashe1_{{$key}}" name="end_date_phashe[]" value="{{$details_data->end_date}}">

			</td>

            <td>
			<input type="text" class="form-control estimate_time_phase1" id="estimate_time_phase1_{{$key}}" name="estimate_time_phase[]" value="{{$details_data->estimate_time}}" readonly>

			</td>

            <td>
			<input type="text" class="form-control" id="estimate_cost_phase1_{{$key}}" name="estimate_cost_phase[]" value="{{$details_data->estimate_cost}}">
           </td>
            
        </tr>
	    	@php
			 $k=$key;
			@endphp
		<input value="{{$k}}" id="inc" type="hidden" name="" class="form-control">				 

		@endforeach

      </tbody>
     </table>
    <!-- <button class="btn btn-primary" id="addRow">Add Row</button> -->
   </div> 
     @else
	 <div class="row_container"> 
	 <table id="phaseTable" class="table table-bordered">
			 <thead>
				<tr>
					<th>Phases</th>
					<th>Phase Name</th>
					<th>Start Date</th>
					<th>End Date</th>
					<th>Estimate Time</th>
					<th>Estimate Cost</th>
					 
				</tr>
			 </thead>
            <tbody>
		 
           </tbody>
        </table>
     </div><!--form-row-->
	 @endif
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
			<a href="{{route('project_master_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	  </form> 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 
 <!-- Add Lightbox2 CSS and JavaScript -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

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
    
     $('#project_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#location').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	  

	 lightbox.option({
        'resizeDuration': 10,
        'wrapAround': true
    });

	var resultElement = document.getElementById('total_estimate_time');
 
	$('#project_end_date').on('change', function () {
     const startDateInput = document.getElementById('project_start_date');
     const endDateInput = document.getElementById('project_end_date');
	 const startDate = new Date(startDateInput.value);
     const endDate = new Date(endDateInput.value);
	 
	function calculateMonthDayDifference(startDate, endDate) {
      const startYear = startDate.getFullYear();
      const startMonth = startDate.getMonth();
      const startDay = startDate.getDate();

      const endYear = endDate.getFullYear();
      const endMonth = endDate.getMonth();
      const endDay = endDate.getDate();

      let monthsDifference = (endYear - startYear) * 12 + (endMonth - startMonth);
      let daysDifference = endDay - startDay;

      // Adjust for negative daysDifference
      if (daysDifference < 0) 
       {
          monthsDifference--;
          const startMonthDays = new Date(startYear, startMonth + 1, 0).getDate();
          daysDifference += startMonthDays;
       }

        return { monthsDifference, daysDifference };
    }
 
     const { monthsDifference, daysDifference } = calculateMonthDayDifference(startDate, endDate);

    if (monthsDifference === 0)
     {
        if (daysDifference === 1)
         {
			resultElement.value = `${daysDifference} day`;
         }
        else
         {
           resultElement.value = `${daysDifference} days`;
         }
      }
    else if (monthsDifference === 1)
      {
          resultElement.value = `${monthsDifference} month and ${daysDifference} days`;
      }
    else
      {
          resultElement.value = `${monthsDifference} months and ${daysDifference} days`;
      }
 
  });
 
    });
        
</script>   

<script>
  $(document).ready(function() {
 
     $('.image-link').magnificPopup({type:'image'});

	 $('#project_phases').on('change', function () {
            const phaseTable = $('#phaseTable tbody');
            const projectPhases = parseInt($(this).val());
            const rowCount = phaseTable.find('tr').length;

            if (projectPhases > rowCount) {
                for (let i = rowCount + 1; i <= projectPhases; i++) {
                    const newRow = `
                        <tr>
                            <td><span>${i}</span>
							<input type="hidden" class="form-control phases" id="phases_${i}" name="phases[]" value="${i}" readonly>
                            </td>

							<td> 
							<input type="text" class="form-control phases_title" id="phases_title_${i}" name="phases_title[]" value=""  >
                            </td>

                            <td>
							<input type="date" class="form-control start_date_phashe" id="start_date_phashe_${i}" name="start_date_phashe[]" value="">
                           </td>
                            <td>
							<input type="date" class="form-control end_date_phashe" id="end_date_phashe_${i}" name="end_date_phashe[]" value="">

							</td>
                            <td>
							<input type="text" class="form-control estimate_time_phase" id="estimate_time_phase_${i}" name="estimate_time_phase[]" value="" readonly>

							</td>
                            <td>
							<input type="text" class="form-control" id="estimate_cost_phase_${i}" name="estimate_cost_phase[]" value="">

							</td>
                           
                        </tr>
                    `;
                    phaseTable.append(newRow);

					jq("#end_date_phashe_"+i).on('change', function () {
								 
						 
								 const firstphasedate = document.getElementById('start_date_phashe_'+i);
								 const secondphasedate = document.getElementById('end_date_phashe_'+i);
								 const finaldate = document.getElementById('estimate_time_phase_'+i);
								  
								 
								 const startDate = new Date(firstphasedate.value);
								 const endDate = new Date(secondphasedate.value);
								
								function calculateMonthDayDifference(startDate, endDate) {
								const startYear = startDate.getFullYear();
								const startMonth = startDate.getMonth();
								const startDay = startDate.getDate();

								const endYear = endDate.getFullYear();
								const endMonth = endDate.getMonth();
								const endDay = endDate.getDate();

								let monthsDifference = (endYear - startYear) * 12 + (endMonth - startMonth);
								let daysDifference = endDay - startDay;

								// Adjust for negative daysDifference
								if (daysDifference < 0) 
								{
									monthsDifference--;
									const startMonthDays = new Date(startYear, startMonth + 1, 0).getDate();
									daysDifference += startMonthDays;
								}

									return { monthsDifference, daysDifference };
								}
							
								const { monthsDifference, daysDifference } = calculateMonthDayDifference(startDate, endDate);

								if (monthsDifference === 0)
								{
									if (daysDifference === 1)
									{
										finaldate.value = `${daysDifference} day`;
									}
									else
									{
									finaldate.value = `${daysDifference} days`;
									}
								}
								else if (monthsDifference === 1)
								{
									finaldate.value = `${monthsDifference} month and ${daysDifference} days`;
								}
								else
								{
									finaldate.value = `${monthsDifference} months and ${daysDifference} days`;
								}


								 });

                }
            } else if (projectPhases < rowCount) {
                // Remove extra rows if necessary
                phaseTable.find('tr').slice(projectPhases).remove();
            }
        });
 
     });
	</script>	

    <script>
          $('#project_phases').on('change', function () {
            const phaseTable = $('#myTable tbody');
            const projectPhases = parseInt($(this).val());
            const rowCount = phaseTable.find('tr').length;

            if (projectPhases > rowCount) {
                for (let i = rowCount + 1; i <= projectPhases; i++) {
                    const newRow = `
                        <tr>
                            <td><span> ${i}</span><input type="hidden" class="form-control phases1" id="phases1_${i}" name="phases[]" value="${i}" readonly>   </td>

							<td><input type="text" class="form-control phases_title1" id="phases_title1_${i}" name="phases_title[]" value=""  >   </td>

                            <td><input type="date" class="form-control start_date_phashe1" id="start_date_phashe1_${i}" name="start_date_phashe[]" value=""></td>
                            <td><input type="date" class="form-control end_date_phashe1" id="end_date_phashe1_${i}" name="end_date_phashe[]" value=""></td>
                            <td><input type="text" class="form-control estimate_time_phase1" id="estimate_time_phase1_${i}" name="estimate_time_phase[]" value="" readonly></td>
                            <td> <input type="text" class="form-control" id="estimate_cost_phase1_${i}" name="estimate_cost_phase[]" value=""> </td>
                          </tr>
                    `;
                    phaseTable.append(newRow);

					         jq("#end_date_phashe1_"+i).on('change', function () {
								  
								 const firstphasedate = document.getElementById('start_date_phashe1_'+i);
								 const secondphasedate = document.getElementById('end_date_phashe1_'+i);
								 const finaldate = document.getElementById('estimate_time_phase1_'+i);
								   
								 const startDate = new Date(firstphasedate.value);
								 const endDate = new Date(secondphasedate.value);
								
								function calculateMonthDayDifference(startDate, endDate) {
								const startYear = startDate.getFullYear();
								const startMonth = startDate.getMonth();
								const startDay = startDate.getDate();

								const endYear = endDate.getFullYear();
								const endMonth = endDate.getMonth();
								const endDay = endDate.getDate();

								let monthsDifference = (endYear - startYear) * 12 + (endMonth - startMonth);
								let daysDifference = endDay - startDay;

								// Adjust for negative daysDifference
								if (daysDifference < 0) 
								{
									monthsDifference--;
									const startMonthDays = new Date(startYear, startMonth + 1, 0).getDate();
									daysDifference += startMonthDays;
								}

									return { monthsDifference, daysDifference };
								}
							
								const { monthsDifference, daysDifference } = calculateMonthDayDifference(startDate, endDate);

								if (monthsDifference === 0)
								{
									if (daysDifference === 1)
									{
										finaldate.value = `${daysDifference} day`;
									}
									else
									{
									finaldate.value = `${daysDifference} days`;
									}
								}
								else if (monthsDifference === 1)
								{
									finaldate.value = `${monthsDifference} month and ${daysDifference} days`;
								}
								else
								{
									finaldate.value = `${monthsDifference} months and ${daysDifference} days`;
								}

								 });
                }
            } else if (projectPhases < rowCount) {
                // Remove extra rows if necessary
                phaseTable.find('tr').slice(projectPhases).remove();
            }
  	           
        });


		                var inc=$('#inc').val();
						 const project_phases=$('#project_phases').val();
						 
						 for (let i =inc; i <= project_phases; i++)
						  {

			             jq("#end_date_phashe1_"+i).on('change', function () {
							 
						         const firstphasedate = document.getElementById('start_date_phashe1_'+i);
								 const secondphasedate = document.getElementById('end_date_phashe1_'+i);
								 const finaldate = document.getElementById('estimate_time_phase1_'+i);
								  
								 const startDate = new Date(firstphasedate.value);
								 const endDate = new Date(secondphasedate.value);
								
								function calculateMonthDayDifference(startDate, endDate) {
								const startYear = startDate.getFullYear();
								const startMonth = startDate.getMonth();
								const startDay = startDate.getDate();

								const endYear = endDate.getFullYear();
								const endMonth = endDate.getMonth();
								const endDay = endDate.getDate();

								let monthsDifference = (endYear - startYear) * 12 + (endMonth - startMonth);
								let daysDifference = endDay - startDay;

								// Adjust for negative daysDifference
								if (daysDifference < 0) 
								{
									monthsDifference--;
									const startMonthDays = new Date(startYear, startMonth + 1, 0).getDate();
									daysDifference += startMonthDays;
								}

									return { monthsDifference, daysDifference };
								}
							
								const { monthsDifference, daysDifference } = calculateMonthDayDifference(startDate, endDate);

								if (monthsDifference === 0)
								{
									if (daysDifference === 1)
									{
										finaldate.value = `${daysDifference} day`;
									}
									else
									{
									finaldate.value = `${daysDifference} days`;
									}
								}
								else if (monthsDifference === 1)
								{
									finaldate.value = `${monthsDifference} month and ${daysDifference} days`;
								}
								else
								{
									finaldate.value = `${monthsDifference} months and ${daysDifference} days`;
								}
								
								 });

								}

	</script>