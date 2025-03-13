
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }}  
        Advance Payment 

	 </div>
	</div>      <!--page-title-heading-->
                                  
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('Advance-payable-list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('advance-payable-save') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}

  
        <div class="form-row">  


		    <div class="col-md-4">
        <div class="position-relative form-group">
        <label for="asset_c" class="ml-2 font-weight-bold">Employee Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
        <select class="mb-2 form-control" name="employee_name" id="employee_name" required>
            <option value=""></option>
            @if(request()->route('id'))
             @foreach($hr_employees as $hr_employeess)
                <option value="{{ $hr_employeess->id }}" {{ (request()->route('id') && $hr_employeess->id == $get_data->employee_name) ? 'selected' : '' }}>
                {{ $hr_employeess->emp_id }} - {{ $hr_employeess->emp_name }}
                </option>
            @endforeach
            @else
                @foreach($hr_employees as $hr_employeess)
              
                    <option value="{{ $hr_employeess->id}}">{{ $hr_employeess->emp_id }} - {{ $hr_employeess->emp_name }}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>  


 <div class="col-md-4">
    <div class="position-relative form-group">
        <label for="asset_c" class="ml-2 font-weight-bold"> Position <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
       <input name="Position" id="Position" placeholder=""   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Department: '' }}" autocomplete="off" required readonly> 
    </div>
</div>

             <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Department<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="Department" id="Department" placeholder=""   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Department: '' }}" autocomplete="off" required readonly> 
                  </div>
            </div>

       <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Advance Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <select class="mb-2 form-control" name="advance_type" id="advance_type" required>
            <option value=""></option>
            @if(request()->route('id'))
             @foreach($Earningdeduction as $Earningdeductions)
                <option value="{{ $Earningdeductions->id }}" {{ (request()->route('id') && $Earningdeductions->id == $get_data->Advance_Type) ? 'selected' : '' }}>
                   {{ $Earningdeductions->Description }}
                </option>
            @endforeach
            @else
                @foreach($Earningdeduction as $Earningdeductions)
              
                    <option value="{{ $Earningdeductions->id}}">{{ $Earningdeductions->Description }}</option>
                @endforeach
            @endif
        </select>
                  </div>
            </div>

    <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Amount</label>
                <input name="Amount" id="Amount" placeholder=""   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Amount: '' }}" autocomplete="off"  >
                  </div>
            </div>

            

            <div class="col-md-4">
    <div class="position-relative form-group">
        <label for="asset_c" class="ml-2 font-weight-bold">Advance Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
        <input name="Advance_Date" id="Advance_Date" placeholder="" type="date" maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->advance_date : date('Y-m-d') }}" autocomplete="off" required>
    </div>
</div>
 <div class="col-md-4">
                <div class="position-relative form-group">
                    <label for="asset_c" class="ml-2 font-weight-bold">Entered By</label>
                    <input type="text" maxlength="25" class="form-control" value="{{ request()->route('id') ? session('user_name') : session('user_name') }}" autocomplete="off" disabled="true">
                    <input name="Entered_By" id="Entered_By" placeholder="" type="hidden" maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Entered_By :   session('user_id')}}" autocomplete="off"  readonly>
                </div>
            </div>

            <div class="col-md-4">
                <div class="position-relative form-group">
                    <label for="asset_c" class="ml-2 font-weight-bold">Prepared Date</label>
                    <input name="Prepared_Date" id="Prepared_Date" placeholder="" type="date" maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Prepared_Date : date('Y-m-d') }}" autocomplete="off"  readonly>
                </div>
            </div>
             
             <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Approved By</label>
                <input name="Approved_By" id="Approved_By" placeholder=""   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Approved_By: '' }}" autocomplete="off"  readonly>
                  </div>
            </div>
        <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Advance Remark</label>
                <input name="Advance_Remark" id="Advance_Remark" placeholder=""   type="text"   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Advance_Remark: '' }}" autocomplete="off" >
                  </div>
            </div>
               <!-- <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">File Upload </label>
                <input name="image" id="image" placeholder=""   type="file"   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->file_d: '' }}" autocomplete="off" >
                  </div>
            </div> -->
            @php
		 $img= request()->route('id');
		@endphp													
		 @if($img!='')
		 @if($get_data->File_Upload!='')
		  <div class="col-md-4">
		   <div class="position-relative form-group">
		    <label for="image" class="font-weight-bold ml-2">Before </label>
			 <a class="image-link" href="{{asset('storage/app/'.$get_data->File_Upload)}}" data-lightbox="mygallery">Show image</a>			
			  <input name="image" value="{{$get_data->File_Upload}}" id="image" type="file" class="form-control" autocomplete="off" >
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
			  <label class="font-weight-bold ml-2" for="image" class="">Upload document </label>
			  <input autocomplete="off"  name="image" id="image" type="file" class="form-control" value="{{ request()->route('id') ? $get_data->File_Upload : '' }}"  > 
			 
		   </div>  
		</div>
		@endif 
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
			<a href="{{route('Advance-payable-list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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
$('#employee_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('#Employee_Id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('#advance_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});



});
</script>
       
<script>
    $(document).ready(function () {
        // Function to update Employee Name
        function updateEmployeeName() {
            var selectedEmployeeId = $('#employee_name').val();
            $.ajax({
                url: "{{URL('get-position-depart')}}"+"/"+selectedEmployeeId,
                method: 'GET',
                success: function (data) {
                    $('#Department').val(data.departments);
                    $('#Position').val(data.position);
                },
                error: function () {
                }
            });
        } 
        $('#employee_name').on('change', function () {     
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
