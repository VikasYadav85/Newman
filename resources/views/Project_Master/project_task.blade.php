@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Project Task 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('project_task_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('project_task_store') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}
     <div class="mb-3 card">
		  <div class="card-header card-header-tab-animation">
        
	</div>
	<div class="card-body">
	  <div class="tab-content">
	    <div class="form-row">
	     
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for=" " class="ml-2 font-weight-bold">Project<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	   <select name="project" id="project" class="form-control disabled" required>
			<option value=""></option>    
			@if(request()->route('id'))
			@foreach($project_type as $project_type)
			<option {{$result->project_id == $project_type->id ? 'selected' : '' }} value="{{$project_type->id}}">{{$project_type->project_no}}</option>
			@endforeach
			@else
			@foreach($project_type as $project_type)
			<option value="{{$project_type->id}}">{{$project_type->project_no}}</option>
			@endforeach
			@endif
		 </select>
		 <input maxlength="120" name="project_typehidden1" id="project_typehidden" type="hidden" class="form-control" value="{{request()->route('id') ? $result->project_id : ''}}" autocomplete="off" required>
	    </div>
	 </div> 
	  
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2">Project Phase<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
	 
	   @if(request()->route('id'))
	   <select name="project_phase" id="project_phase" class="form-control disabled" required>
	      @foreach($project_phase as $project_phase)
			<option {{$result->project_phase_id == $project_phase->id ? 'selected' : '' }} value="{{$project_phase->id}}">{{$project_phase->phases_title}}</option>
		  @endforeach
	   </select>
	  
	   @else
	   <select name="project_phase" id="project_phase" class="form-control disabled" required>
	   </select>
	   
	   @endif
	   <input maxlength="120" name="project_phase_typehidden1" id="project_phase_typehidden" type="hidden" class="form-control" value="{{request()->route('id') ? $result->project_phase_id : ''}}" autocomplete="off" required>
	   <input maxlength="120" name="updated_id" id="updated_id" type="hidden" class="form-control" value="{{request()->route('id') ? $result->id : ''}}">
	   </div> 
     </div>
	     
	 </div><!--form-row--> 
	 @if(request()->route('id'))
	 <div class="container1">
         <table class="table table-bordered" id="myTable1" style="width:100%;">
           <thead>
              <tr>
				<th>Task Title</th>
				<th>Task Description</th>
				<th>Status</th>
				<th style="width:16%">Assign</th>
				<th>Start Date</th>
				<th>End Date</th>
				<th>Duration(Days)</th>
				<th>Action</th>
              </tr>
           </thead>

		   <tbody>
			
			  
		   @foreach($details as $key => $details_data)
			  
			<tr>
				<td>
					<input value="{{$details_data->task_title}}" id="task_title_{{$key}}" type="text" name="task_title[]" class="form-control task_title" autocomplete="off">
				</td>
				<td>
					<input value="{{$details_data->task_description}}" id="task_description_{{$key}}" type="text" name="task_description[]" class="form-control task_description" autocomplete="off">

					 <!-- Modal Popup -->

				<div class="modal" id="exampleModal_{{$key}}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
				<div class="modal-dialog modal-dialog-centered modal-lg" style="box-shadow:0 0.0rem">
					<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Task Description</h5>
						  <button type="button" class="close bcl" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
					</div>
					<div class="modal-body">
						<form id="addform">
						
						  <div class="mb-3">
						    <div class="col-md-3">
							<label class="ml-2 font-weight-bold">Write Description:</label>
                            </div>
							<textarea class="form-control message_text" maxlength="200" id="message_text_{{$key}}" name="message_text" >{{$details_data->task_description}}</textarea>
						  </div>

						</form>
					</div>
					  
					</div>
				</div>
				</div>
				
				<!-- end modal -->

				</td>
				<td>
					<select type="text" id="status_{{$key}}" name="status[]" class="form-control status">
						 
						<option {{$details_data->status == 1 ? 'selected' : '' }} value="1">Open</option>
						<option {{$details_data->status == 2 ? 'selected' : '' }} value="2">Hold</option>
						<option {{$details_data->status == 3 ? 'selected' : '' }} value="3">Closed</option>
						<option {{$details_data->status == 4 ? 'selected' : '' }} value="4">InProgress</option>
					</select>
				</td>
				<td>
					<select type="text" id="assign_{{$key}}" name="assign[]" class="form-control assign">
						<option value=""></option>
						@foreach($assign as $assign_data)
							<option {{$details_data->assign_id == $assign_data->id ? 'selected' : '' }} value="{{$assign_data->id}}">{{$assign_data->emp_code}}-{{$assign_data->emp_name}}</option>
						@endforeach
					</select>
				</td>
				<td>
					<input value="{{$details_data->start_date}}" id="start_date_{{$key}}" type="date" name="start_date[]" class="form-control start-date" autocomplete="off">
				</td>
				<td>
					<input value="{{$details_data->end_date}}" id="end_date_{{$key}}" type="date" name="end_date[]" class="form-control end-date" autocomplete="off">
				</td>
				<td>
					<input value="{{$details_data->duration}}" id="duration_{{$key}}" type="text" name="duration[]" class="form-control duration" autocomplete="off" readonly>
				</td>
				<td>
					<button type="button" class="btn btn-danger font-weight-bold delete-row">
						<i class="fa fa-trash" aria-hidden="true"></i>
					</button>
				</td>
			</tr>
			@php
              $j=$key;
			@endphp
		    <input id="inc1" name="inc1" type="hidden" value="{{$j}}">  
			
		@endforeach
		    <input id="inc" name="inc" type="hidden" value="{{$j}}">  

           </tbody>
         </table>
		 <td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow1 disabled">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
    </div>
	 @else
	 <div class="container">
         <table class="table table-bordered" id="myTable" style="width:100%;">
           <thead>
              <tr>
				<th>Task Title</th>
				<th>Task Description</th>
				<th>Status</th>
				<th style="width:16%">Assign</th>
				<th>Start Date</th>
				<th>End Date</th>
				<th>Duration(Days)</th>
				<th>Action</th>
              </tr>
           </thead>

		   <tbody>
			 <tr>
			  <td> <input value="" id="task_title_0" type="text" name="task_title[]" class="form-control task_title" autocomplete="off"> </td>
			  <td> <input value="" id="task_description_0" type="text" name="task_description[]" class="form-control task_description" autocomplete="off"> 
			   <!-- Modal Popup -->

				<div class="modal" id="exampleModal_0" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
				<div class="modal-dialog modal-dialog-centered modal-lg" style="box-shadow:0 0.0rem">
					<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Task Description</h5>
						  <button type="button" class="close bcl" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
					</div>
					<div class="modal-body">
						<form id="addform">
						
						  <div class="mb-3">
						   <div class="col-md-3">
							<label class="ml-2 font-weight-bold">Write Description:</label>
                            </div>
							<textarea class="form-control message_text" maxlength="200" id="message_text_0" name="message_text" value=""></textarea>
						  </div>

						</form>
					</div>
					<!-- <div class="modal-footer">
						<button type="button" class="btn btn-secondary bcl" data-bs-dismiss="modal">Close</button>
						<button type="button" id="submitdesc" class="btn btn-primary">Add</button>
					</div> -->
					</div>
				</div>
				</div>
				
				<!-- end modal -->
            </td>
			  <td>

				 <select type="text" id="status_0" name="status[]" class="form-control status">
					<option value="1">Open</option>
					<option value="2">Hold</option>
					<option value="3">Closed</option>
					<option value="4">InProgress</option>
                 </select>

			  </td>
			  <td>
				 <select type="text" id="assign_0" name="assign[]" class="form-control assign">
				    <option  value=""> </option>
					@foreach($assign as $assign_data)
					 <option value="{{$assign_data->id}}">{{$assign_data->emp_code}}-{{$assign_data->emp_name}}</option>
					@endforeach
                 </select>
			  </td>
			  <td> <input value="" id="start_date_0" type="date" name="start_date[]" class="form-control start-date" autocomplete="off"> </td>
			  <td> <input value="" id="end_date_0" type="date" name="end_date[]" class="form-control end-date" autocomplete="off"> </td>
			  <td> <input value="" id="duration_0" type="text" name="duration[]" class="form-control duration" autocomplete="off" readonly>
			   </td>
			  <td> <button type="button" class="btn btn-danger font-weight-bold delete-row">
			  <i class="fa fa-trash" aria-hidden="true" ></i>
			 </button> </td>
             </tr>

           </tbody>
         </table>
		 <td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow disabled">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
    </div>
	@endif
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
    
     $('#project').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('.assign').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('.status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#project_phase').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	  
	 $('.addRow').prop('disabled', true);
	 $('.addRow1').prop('disabled', true);

	 $('#project').on('change',function(){
		 
		var project=$('#project').val();

		document.getElementById("project_typehidden").value = project;
        document.getElementById("project").disabled = true;

		 get_project_phase(project);
	     
	  });

	  $('#project_phase').on('change',function(){
        
		  var project_phase=$('#project_phase').val();
		document.getElementById("project_phase_typehidden").value = project_phase;
        document.getElementById("project_phase").disabled = true;

		  if ($(this).val() !== '')
		   {
			   $('.addRow').prop('disabled', false);
			   $('.addRow1').prop('disabled', false);
           }
	  });

	 function get_project_phase(id)
	  {
		jq.ajax({
			url:"{{URL('get_project_phase/')}}"+"/"+id,
			type:"GET",
			success:function(response)
			 {
               
				jq('#project_phase').html(response);
				$('#project_phase').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#project_phase')[0].sumo.reload();
			 }
		  })
	  }

	            
                 var j=0;
				$('.task_description').each(function(j) {
					$(this).on('click', function() {
						var modal = document.getElementById('exampleModal_' + j);
						if (modal) {
							modal.style.display = "block";
						}
					});
				});
 
				$('.bcl').each(function(j) {
					$(this).on('click', function() {
						var modal = document.getElementById('exampleModal_' + j);
						if (modal) {
							modal.style.display = "none";
						}
						 
						// const textarea = document.getElementById('message_text_'+j);
                        //   textarea.value = '';
					});
				});

				$('.message_text').each(function(j) {
				 $(this).keyup(function(){
				 	  var message=$(this).val();
				  	  var task_description1=$("#task_description_"+j).val(message);
 
				});
			});
 

		   const tableBody = $('#myTable tbody');
		   let i = 1;

		$('.addRow').click(function () {
			const newRow = $('<tr>');
			newRow.html(`
				<td><input value="" id="task_title_${i}" type="text" name="task_title[]" class="form-control task_title" autocomplete="off"></td>
				<td><input value="" id="task_description_${i}" type="text" name="task_description[]" class="form-control task_description" autocomplete="off">
				 
				<div class="modal" id="exampleModal_${i}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
				<div class="modal-dialog modal-dialog-centered modal-lg" style="box-shadow:0 0.0rem">
					<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Task Description</h5>
						<button type="button" class="close bcl" aria-label="Close">
							<span aria-hidden="true">&times;</span>
							</button>
					</div>
					<div class="modal-body">
						<form>
						
						<div class="mb-3">
						   <div class="col-md-3">
							<label class="ml-2 font-weight-bold">Write Description:</label>
                            </div>
							<textarea class="form-control" maxlength="200" id="message_text_${i}" name="message_text" value=""></textarea>
						</div>
						</form>
					</div>
				 
					</div>
				</div>
				</div>
				 
				</td>
				<td><select type="text" id="status_${i}" name="status[]" class="form-control status">
				    <option value="1">Open</option>
					<option value="2">Hold</option>
					<option value="3">Closed</option>
					<option value="4">InProgress</option>
				</select></td>
				<td><select type="text" id="assign_${i}" name="assign[]" class="form-control assign"></select></td>
				<td><input type="date" class="form-control start-date" id="start_date_${i}" name="start_date[]" value=""></td>
				<td><input type="date" class="form-control end-date" id="end_date_${i}" name="end_date[]" value=""></td>
				<td><input value="" id="duration_${i}" type="text" name="duration[]" class="form-control duration" autocomplete="off" readonly></td>
				<td><button type="button" class="btn btn-danger font-weight-bold delete-row"><i class="fa fa-trash" aria-hidden="true"></i></button></td>
			`);

			tableBody.append(newRow);
			get_assign_data(i);
 
				 $('.task_description').each(function(i) {
					$(this).on('click', function() {
						var modal = document.getElementById('exampleModal_' + i);
						if (modal) {
							modal.style.display = "block";
						}
					});
				});
 
				$('.bcl').each(function(i) {
					$(this).on('click', function() {
						var modal = document.getElementById('exampleModal_' + i);
						if (modal) {
							modal.style.display = "none";
						}
						 
						// const textarea = document.getElementById('message_text_'+i);
                        //   textarea.value = '';
					});
				});
 
				 
				 $('#message_text_'+i).keyup(function(){
				 	    var message=$(this).val();
				  	    const rowIndex = $(this).attr('id').split('_')[2];  
                        $('#task_description_' + rowIndex).val(message);
                       
				});
			   
				

			$('.end-date').each(function(i) {
				const rowIndex1 = $(this).attr('id').split('_')[2];  
			
			    var resultElement1 = document.getElementById('duration_'+rowIndex1);

			 $(this).on('change', function () {

				const startDateInput = $(this).closest('tr').find('.start-date');
				const endDateInput = $(this);

				const startDate = new Date(startDateInput.val());
				const endDate = new Date(endDateInput.val());
				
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
						resultElement1.value = `${daysDifference} day`;
					}
					else
					{
					    resultElement1.value = `${daysDifference} days`;
					}
				}
				else if (monthsDifference === 1)
				{
					resultElement1.value = `${monthsDifference} month and ${daysDifference} days`;
				}
				else
				{
					resultElement1.value = `${monthsDifference} months and ${daysDifference} days`;
				}

			  });
			  });

				$('.delete-row').on('click', function () {
					$(this).closest('tr').remove();
				});

				i++;
		 });

			tableBody.on('click', '.delete-row', function () {
				$(this).closest('tr').remove();
			});
  
		$('.end-date').on('change', function () {
			const row = $(this).closest('tr'); // Find the parent row of the changed input
			const startDateInput = row.find('.start-date');
			const endDateInput = $(this);
			const durationInput = row.find('.duration'); // Find the duration input within the same row

			const startDate = new Date(startDateInput.val());
			const endDate = new Date(endDateInput.val());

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
				if (daysDifference < 0) {
				monthsDifference--;
				const startMonthDays = new Date(startYear, startMonth + 1, 0).getDate();
				daysDifference += startMonthDays;
				}

				return { monthsDifference, daysDifference };
			}

			const { monthsDifference, daysDifference } = calculateMonthDayDifference(startDate, endDate);

			let resultElement;

			if (monthsDifference === 0) {
				if (daysDifference === 1) {
				resultElement = `${daysDifference} day`;
				} else {
				resultElement = `${daysDifference} days`;
				}
			} else if (monthsDifference === 1) {
				resultElement = `${monthsDifference} month and ${daysDifference} days`;
			} else {
				resultElement = `${monthsDifference} months and ${daysDifference} days`;
			}

			// Set the result in the corresponding .duration input for this row
			durationInput.val(resultElement);
			  
		});


		function get_assign_data(i)
		 {
			jq.ajax({
				url:"{{URL('get_assign_data/')}}",
				type:"GET",
				success:function(response)
				{
				 
					jq('#assign_'+i).html(response);
					$('#assign_'+i).SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
					$('#assign_'+i)[0].sumo.reload();
				}
			})
		 }

 
    });
        
</script>   
 

<script>
 
 
    const tableBody = $('#myTable1 tbody');
	      var inc=$('#inc').val();
		  var a=1;
		  let i = (parseFloat(inc) +1);
       
		$('.addRow1').click(function () {
			const newRow = $('<tr>');
			newRow.html(`
				<td><input value="" id="task_title_${i}" type="text" name="task_title[]" class="form-control task_title" autocomplete="off"></td>
				<td><input value="" id="task_description_${i}" type="text" name="task_description[]" class="form-control task_description" autocomplete="off">
				
				<div class="modal" id="exampleModal_${i}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
				<div class="modal-dialog modal-dialog-centered modal-lg" style="box-shadow:0 0.0rem">
					<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Task Description</h5>
						<button type="button" class="close bcl" aria-label="Close">
							<span aria-hidden="true">&times;</span>
							</button>
					</div>
					<div class="modal-body">
						<form>
						
						<div class="mb-3">
						   <div class="col-md-3">
							 <label class="ml-2 font-weight-bold">Write Description:</label>
                            </div>
							<textarea class="form-control message_text" maxlength="200" id="message_text_${i}" name="message_text" value=""></textarea>
						</div>
						</form>
					</div>
				 
					</div>
				</div>
				</div>

				</td>
				<td><select type="text" id="status_${i}" name="status[]" class="form-control status">
				    <option value="1">Open</option>
					<option value="2">Hold</option>
					<option value="3">Closed</option>
					<option value="4">InProgress</option>
				</select></td>
				<td><select type="text" id="assign_${i}" name="assign[]" class="form-control assign"></select></td>
				<td><input type="date" class="form-control start-date" id="start_date_${i}" name="start_date[]" value=""></td>
				<td><input type="date" class="form-control end-date" id="end_date_${i}" name="end_date[]" value=""></td>
				<td><input value="" id="duration_${i}" type="text" name="duration[]" class="form-control duration" autocomplete="off" readonly></td>
				<td><button type="button" class="btn btn-danger font-weight-bold delete-row"><i class="fa fa-trash" aria-hidden="true"></i></button></td>
			`);

			tableBody.append(newRow);
			get_assign_data(i);
			  
			   $('.task_description').each(function(i) {
					$(this).on('click', function() {
						var modal = document.getElementById('exampleModal_'+i);
						if (modal) {
							modal.style.display = "block";
						}
					});
				});
 
				$('.bcl').each(function(i) {
					$(this).on('click', function() {
						var modal = document.getElementById('exampleModal_'+i);
						if (modal) {
							modal.style.display = "none";
						}
						 
						// const textarea = document.getElementById('message_text_'+i);
                        //   textarea.value = '';
					});
				});
 
				 
				 $('#message_text_'+i).keyup(function(){
				 	    var message=$(this).val();
				  	    const rowIndex = $(this).attr('id').split('_')[2];  
                        $('#task_description_' + rowIndex).val(message);
                       
				});

			var resultElement = document.getElementById('duration_'+i);

			$('.end-date').on('change', function () {
				
				const startDateInput = $(this).closest('tr').find('.start-date');
				const endDateInput = $(this);

				const startDate = new Date(startDateInput.val());
				const endDate = new Date(endDateInput.val());
				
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

				$('.delete-row').on('click', function () {
					$(this).closest('tr').remove();
				});

				i++;
		 });

			tableBody.on('click', '.delete-row', function () {
				$(this).closest('tr').remove();
			});

			function get_assign_data(i)
				{
					jq.ajax({
						url:"{{URL('get_assign_data/')}}",
						type:"GET",
						success:function(response)
						{
						
							jq('#assign_'+i).html(response);
							$('#assign_'+i).SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
							$('#assign_'+i)[0].sumo.reload();
						}
					})
				}
  
	</script>
 