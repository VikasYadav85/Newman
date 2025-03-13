
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Leave Application Self
	 </div>
	</div>      <!--page-title-heading-->
                                  
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('leave_application_self_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('leave_application_self_save') }}" method="post">
			{{ csrf_field() }}

  
        <div class="form-row">    
            <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold"> Application Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="Application_Code" id="department_code" placeholder="" type="hidden" maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->Application_Code : $last_code }}" autocomplete="off" required>
                <input name="Application_Code" id="Application_Code" placeholder="" type="text" maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->Application_Code : $last_code }}" autocomplete="off" disabled="true" required>
                </div>
            </div>
<?php
$ldate = new DateTime('today');
?>

           <div class="col-md-4">
    <div class="position-relative form-group">
        <label for="asset_c" class="ml-2 font-weight-bold"> Application Date <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
        <?php
            $ldate = new DateTime('today');
        ?>
        <input type="date" name="Application_Date" id="name" placeholder="" maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Application_Date: $ldate->format('Y-m-d') }}" autocomplete="off" required readonly>
    </div>
</div>

		    <div class="col-md-4">
        <div class="position-relative form-group">
        <label for="asset_c" class="ml-2 font-weight-bold">Annual Leave (AL)<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
        <select class="mb-2 form-control" name="Leave_Type" id="Leave_Type" required>
            <option value=""></option>
            $leave_type
            @if(request()->route('id'))
             @foreach($leave_type as $leave_types)
                <option value="{{ $leave_types->id }}" {{ (request()->route('id') && $leave_types->id == $get_data->Leave_Type) ? 'selected' : '' }}>
                    {{ $leave_types->Leave_Code }} - {{ $leave_types->Leave_Type }}
                </option>
            @endforeach
            @else
                @foreach($leave_type as $leave_types)
              
                    <option value="{{ $leave_types->id}}">{{ $leave_types->Leave_Code }} - {{ $leave_types->Leave_Type }}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>

           <div class="col-md-4">
    <div class="position-relative form-group">
        <label for="asset_c" class="ml-2 font-weight-bold"> Employee Id<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
        <select class="mb-2 form-control" name="Employee_Id" id="Employee_Id" required>
            <option value=""></option>

            @if(request()->route('id'))
                 @foreach($Hr_employees as $Hr_employee)
                <option value="{{ $Hr_employee->id }}" {{ (request()->route('id') && $Hr_employee->id == $get_data->Employee_Id) ? 'selected' : '' }}>
                    {{ $Hr_employee->emp_id }} -{{ $Hr_employee->emp_name }} 
                </option>
            @endforeach    
            @else
                @foreach($Hr_employees as $Hr_employee)
                    <option value="{{ $Hr_employee->id }}">{{ $Hr_employee->emp_id }}-{{ $Hr_employee->emp_name }}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>



             <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Employee Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="Employee_Name" id="Employee_Name" placeholder=""   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Employee_Name: '' }}" autocomplete="off" required readonly> 
                  </div>
            </div>

       <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Position<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="Position" id="Position" placeholder=""   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Position: '' }}" autocomplete="off" required readonly>
                  </div>
            </div>

    <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Balance Leave</label>
                <input name="Balance_Leave" id="Balance_Leave" placeholder=""   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Balance_Leave: '' }}" autocomplete="off"  readonly>
                  </div>
            </div>
             <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Start Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="Start_Date" id="Start_Date" placeholder="" type="date"  maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Start_Date: '' }}" autocomplete="off" required>
                  </div>
            </div>
             <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">End Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="End_Date" id="End_Date" placeholder=""   type="date"   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->End_Date: '' }}" autocomplete="off" required>
                  </div>
            </div>
            
            <div class="col-md-4">
                <div class="position-relative form-group">
                    <label for="asset_c" class="ml-2 font-weight-bold">Leave Days</label>
                    <input type="text" id="Leave_Days" name="leave_days" class="form-control" readonly maxlength="50" value="" autocomplete="off" required>
                </div>
            </div>
            
             <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="Remark" id="Remark" placeholder=""   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Remark: '' }}" autocomplete="off" required>
                  </div>
            </div>

            {{--  <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <select class="mb-2 form-control" name="status" id="status" required > 
                        <option value="">   </option>
                        @if(request()->route('id'))
                        <option {{$get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
                        <option {{$get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
                        @else
                        <option value ="active">Active</option>
                        <option value="inactive">Inactive</option>
                        @endif
                </select>
            </div>
            </div>  --}}

        </div><!--form-row-->

        @if(request()->route('id'))
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ request()->route('id') ? $get_data->id : '' }}" >
        @endif


	   <div class="full-width-box text-center">  
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@endif
			<a href="{{route('leave_application_self_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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

$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('#Leave_Type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('#Employee_Id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});



});
</script>
       
<script>
    $(document).ready(function () {
        // Function to update Employee Name
        function updateEmployeeName() {
            var selectedEmployeeId = $('#Employee_Id').val();
            $.ajax({
                url: "{{URL('get-employee-name')}}"+"/"+selectedEmployeeId,
                method: 'GET',
                success: function (data) {
                    $('#Employee_Name').val(data.employee_name);
                    $('#Position').val(data.designation_name);
                },
                error: function () {
                }
            });
        }
        $('#Employee_Id').on('change', function () {     
            updateEmployeeName();
        });
        updateEmployeeName();
    });
 //

 $('#Employee_Id').change(function(){

    var employee=$('#Employee_Id').val();
    var leave_quata=$('#Leave_Type').val();
   
    get_employee_name_bal(employee,leave_quata);
    function get_employee_name_bal(employee,leave_quata)
   {
       jq.ajax({
       url:"{{URL('/get_employee_name_bal_self')}}"+"/"+employee+"/"+leave_quata,
       type:"GET",
       success:function(response)

     {
       if(response.leave_quata)
       {
          $('#Balance_Leave').val(response.leave_quata);
          $('#submit').prop('disabled', false);
       }
       else    
       {
          $('#Balance_Leave').val('0');
          $('#submit').prop('disabled', true);
       }
     }
  })
}
});


//

$(document).ready(function () {
 $('#Employee_Id').on('click', function () {
    
     var previous_column = $('#Leave_Type').val();  
     if (!previous_column) {
         Swal.fire({
             icon: 'error',
             title: 'Please selected Leave Type' + previous_column,
             showCancelButton: false,
             confirmButtonText: 'Ok'
         });
     } 
 });
});

//

    var startDate = $('#Start_Date').val();  
   
    var endDate = $('#End_Date').val();
   
    var startDateObj = new Date(startDate);
    var endDateObj = new Date(endDate);
    if (endDateObj <= startDateObj) {
        Swal.fire({
            icon: 'error',
            title: 'End Date must be later than Start Date',
            showCancelButton: false,
            confirmButtonText: 'Ok'
        });
    }
   
     
    
    var differenceInMilliseconds = endDateObj - startDateObj;
    var differenceInDays = Math.ceil(differenceInMilliseconds / (1000 * 60 * 60 * 24)) + 1;

    $('#Leave_Days').val(differenceInDays);

//
$(document).ready(function () {
    $('#End_Date').change(function(){
     var startDate = $('#Start_Date').val();  
     if (!startDate) {
         Swal.fire({
             icon: 'error',
             title: 'Please select a Start Date',
             showCancelButton: false,
             confirmButtonText: 'Ok'
         });
     } 
     var endDate = $('#End_Date').val();
    
     var startDateObj = new Date(startDate);
     var endDateObj = new Date(endDate);
     if (endDateObj <= startDateObj) {
         Swal.fire({
             icon: 'error',
             title: 'End Date must be later than Start Date',
             showCancelButton: false,
             confirmButtonText: 'Ok'
         });
     }
    
      
     
     var differenceInMilliseconds = endDateObj - startDateObj;
     var differenceInDays = Math.ceil(differenceInMilliseconds / (1000 * 60 * 60 * 24)) + 1;

     $('#Leave_Days').val(differenceInDays);
   
 });
});






</script>
