
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'View ' : 'Add ' }}  
        Advance Payment 

	 </div>
	</div>      <!--page-title-heading-->
                                  
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <!-- <a id="back" class="mt-3 btn btn-primary btn-lg text-white">
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a> -->
			<a href="{{route('Advance-payable-list')}}" id="back" class="mt-3 btn btn-primary btn-lg text-white"><i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a> 

	  @if($get_data->Approved_By=="") 
	   
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6">
			  
					<a href="{{ URL::to('advance_payment_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div>
					 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div>
		   
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right-->
		  
				 
		@endif
	 </div>
	</div>         <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>          <!--app-page-title-->         
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
		 <!--start reson-->					
		 <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header">
          
          <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
         
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
									   <!--start region form-->
                                
		  <div class="container" id="region_body_id">
		  
		  <form id="" class="" action="{{ route('advance_payment_reject') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="route_id" name="route_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason</label>
			  <Textarea maxlength="120" name="reason_name" id="reason_name" required placeholder="" type="text" value="" class="form-control"></Textarea>
			  
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
       	   
		   <!--form-row-->
		   								
		   <div class="form-row">
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"   class="mt-3 btn btn-primary btn-lg">Save</button>
										 &nbsp
			<div class="col-md-0.5"></div>
			
			<a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>
			
		   </div>      <!--form-row-->
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
                		 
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
        <select class="mb-2 form-control" name="employee_name" id="employee_name" required @if(request()->route('id')) disabled @endif>
            <option value=""></option>
            @if(request()->route('id'))
                @foreach($hr_employees as $hr_employeess)
                    <option value="{{ $hr_employeess->id }}" {{ (request()->route('id') && $hr_employeess->id == $get_data->employee_name) ? 'selected' : '' }}>
                    {{ $hr_employeess->emp_id }} -  {{ $hr_employeess->emp_name }}
                    </option>
                @endforeach
            @else
                @foreach($hr_employees as $hr_employeess)
                    <option value="{{ $hr_employeess->id }}">{{ $hr_employeess->emp_name }}</option>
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
                <select class="mb-2 form-control" name="advance_type" id="advance_type" required disabled>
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
                <input name="Amount" id="Amount" placeholder=""   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Amount: '' }}" autocomplete="off" readonly >
                  </div>
            </div>

            

            <div class="col-md-4">
    <div class="position-relative form-group">
        <label for="asset_c" class="ml-2 font-weight-bold">Advance Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
        <input name="Advance_Date" id="Advance_Date" placeholder="" type="date" maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->advance_date : date('Y-m-d') }}" autocomplete="off" required readonly>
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
        <label for="Approved_By" class="ml-2 font-weight-bold">Approved By</label>
        <input
            type="text"
            name="Approved_By"
            id="Approved_By"
            placeholder=""
            maxlength="50"
            class="form-control"
            value="{{ request()->route('id') ? $get_data->user_name : '' }}"
            autocomplete="off"
            readonly
        >
    </div>
</div>
@if($get_data->rejected)
<div class="col-md-4">
    <div class="position-relative form-group">
        <label for="Approved_By" class="ml-2 font-weight-bold">Rejected Reason</label>
        <input
            type="text"
            name="Approved_By"
            id="Approved_By"
            placeholder=""
            maxlength="50"
            class="form-control"
            value="{{ request()->route('id') ? $get_data->rejected : '' }}"
            autocomplete="off"
            readonly
        >
    </div>
</div>
@endif
        <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Advance Remark</label>
                <input name="Advance_Remark" id="Advance_Remark" placeholder=""   type="text"   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Advance_Remark: '' }}" autocomplete="off" readonly>
                  </div>
            </div>


            <div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Upload </label>
						  <a href="{{asset('storage/app/'.$get_data->File_Upload)}}" data-lightbox="mygallery">
							<img src="{{asset('storage/app/'.$get_data->File_Upload)}}" alt="" height="80px" width="70px" class="ml-5"></a>
                       <!--   <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->image}} "  readonly>  -->
					   </div>   
                    </div>
               <!-- <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">File Upload </label>
                <input name="image" id="image" placeholder=""   type="file"   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->file_d: '' }}" autocomplete="off" >
                  </div>
            </div> -->
            <!-- @php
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
			  <label class="font-weight-bold ml-2" for="image" class="">Photo </label>
			  <input autocomplete="off"  name="image" id="image" type="file" class="form-control" value="{{ request()->route('id') ? $get_data->File_Upload : '' }}"  > 
			 
		   </div>  
		</div>
		@endif  -->
        </div><!--form-row-->

        @if(request()->route('id'))
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ request()->route('id') ? $get_data->id : '' }}" >
        @endif


	   <!-- <div class="full-width-box text-center">  
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@endif
			<a href="{{route('Advance-payable-list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>   -->
           <!--row-->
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
