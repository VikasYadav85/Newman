@include('theme_layout/header')
@include('theme_layout/nav')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	  <div> Update Attendance </div>

	</div>      <!--page-title-heading-->
                                  
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
    <div class="loadering" style="display: none;"></div>
 
	 <form id="closeForm_save" >
		{{ csrf_field() }}
        <div class="form-row mb-3">    
          <div class="col-md-4">
            <div class="position-relative form-group">
             <label for="asset_c" class="ml-2 font-weight-bold"> Month</label>
              <select class="form-control" name="month" id="month_id">
                 <option value=""></option>
                 @for($month = 1; $month <= 12; $month++)
                  <option value="{{ $month }}">{{ date('F', mktime(0, 0, 0, $month, 1)) }}</option>
                 @endfor
              </select>
              <input class="form-control" name="month" id="month_ids" type="hidden">

            </div>
           </div> 
 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label for="asset_c" class="ml-2 font-weight-bold">Employee</label>
             <select class="form-control" name="employee" id="employee_id">
                <option value=""></option>
                <option value="{{$all_data}}" data-value="{{$all_data}}">Select All</option>
               @foreach($employee as $data) 
                <option value="{{$data->id}}">{{$data->emp_id}} - {{$data->emp_name}}</option>
               @endforeach
             </select>
             <input class="form-control" name="employee_name" id="employee_name" type="hidden">
          </div>
         </div>
        </div><!--form-row-->
 
        <div class="container" id="half_table" style="display:none;">
         <table class="table table-bordered">   
          <thead>
            <tr>
                <th style="width:270px;">Date</th>
                <th style="width:270px;">Days</th>
                <th style="width:400px;">Employee</th>
                <th>First Half</th>
                <th>Second Half</th>
            </tr>
          </thead>
          <tbody id="shift_data_id">
           
          </tbody>
         </table>
        </div>
        </form>

	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg" style="width: 15%;"onclick="showConfirmation()">Update Attendance</button> 
			@endif
			<a href="{{route('update_attendance')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
  
 <script>
        var jq = $.noConflict();
	    jq(document).ready(function(){
          $('#month_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#employee_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('.process_second_half').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('.process_first_half').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          
          $('#employee_id').on('change',function(){
                 $('#half_table').show();
                 var emp_id=$('#employee_id').val();
                 $('#employee_name').val(emp_id);
                 var month=$('#month_id').val();
                 $('#month_ids').val(month);
                 var emp_id = $(this).val(); 
                 $(this).prop('disabled', true);
                 $('#month_id').prop('disabled', true);
                 $('.loadering').show();

                 get_shift_data(emp_id,month);
          });

          function get_shift_data(emp_id,month){
             jq.ajax({
                url:'{{URL('get_shift_data_update')}}'+'/'+emp_id+'/'+month,
                type:'GET',
                success:function(response)
                 {
                     
                  if (response == 0)
                   {
                     
                        var message = 'Attendance Of This Month Not Processed';
                        var tableRow = '<tr><td colspan="5" class="text-bold" style="color:red;">' + message + '</td></tr>';
                        document.getElementById("shift_data_id").innerHTML = tableRow;
                        $('.loadering').hide();
		                  $('#submit').prop('disabled', true);	
 
                   } 
                   else if (response == 4)
                   {
                     
                        var message = 'Attendance Of This Month Already Posted';
                        var tableRow = '<tr><td colspan="5" class="text-bold" style="color:red;">' + message + '</td></tr>';
                        document.getElementById("shift_data_id").innerHTML = tableRow;
                        $('.loadering').hide();
		                  $('#submit').prop('disabled', true);	
 
                   } 
                  else
                   {
                     
                     $('#shift_data_id').html(response);
                     $('.loadering').hide();
                   }
                     
                 }

             });
          }
    });
</script>

<script>
    function showConfirmation() {
        Swal.fire({
            title: 'Are you sure to Update Attendance ?',
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: 'Yes',
            denyButtonText: 'No',
            customClass: {
            actions: 'my-actions',
            cancelButton: 'order-1 right-gap',
            confirmButton: 'order-2',
            denyButton: 'order-3',
       },
    }).then((result) => {
       if (result.isConfirmed)
        {
         $('.loadering').show();

		   $('#submit').prop('disabled', true);	
          //let formData = new FormData($('#closeForm_save')[0])
          const process_dates=[];
			 const process_days=[]; 
			 const process_employee=[]; 
			 const process_employee_ids=[]; 
			 const process_first_half=[]; 
			 const process_second_half=[]; 
			 const updated_id=[]; 
			 const details_id=[]; 
			
			var month_id=$('#month_id').val();
			var employee_id=$('#employee_id').val();

			//var updated_id=$('#updated_id').val();
			var status=$('#status').val();
			

			$.each($(".details_id"), function() {
				details_id.push($(this).val()); 
			}); 
         	$.each($(".updated_id"), function() {
				updated_id.push($(this).val()); 
			}); 
	       $.each($(".process_dates"), function() {
				process_dates.push($(this).val()); 
			}); 
			$.each($(".process_days"), function() {
				process_days.push($(this).val()); 
			});

			$.each($(".process_employee"), function() {
				process_employee.push($(this).val()); 
			});

			$.each($(".process_employee_ids"), function() {
				process_employee_ids.push($(this).val()); 
			});
			$.each($(".process_first_half"), function() {
				process_first_half.push($(this).val()); 
			});
			$.each($(".process_second_half"), function() {
				process_second_half.push($(this).val()); 
			});
			$('#submit').attr('disabled',true);  

			let formData = new FormData();
			formData.append("month_id", month_id);  
			formData.append("employee_id", employee_id);  
			formData.append("updated_id", updated_id);  
			formData.append("process_dates", process_dates);  
			formData.append("process_days", process_days);
			formData.append("process_employee", process_employee);
			formData.append("process_employee_ids", process_employee_ids);
			formData.append("process_first_half", process_first_half);
			formData.append("process_second_half", process_second_half);
			formData.append("details_id", details_id);
          $.ajax({
             headers: {
                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
               },
                url: "{{ URL('update_attendance_store/') }}" ,
			       data: formData,
                processData: false,
		   		 contentType: false,
                type: 'POST',
			    success:function(responce) {
                 $('.loadering').hide();
                
               if(responce==302)
                 {
                      Swal.fire({
                        icon: 'error',
                        title: 'Future Month Not Allowed',
                        showCancelButton: false,
                        confirmButtonText: 'Ok'
                        }); 
                 }
                else
                 {
                   if(responce.status==true)
                     {
                        
                        Swal.fire({
                           icon: 'success',
                           title: ''+responce.message,
                           showConfirmButton: false,
                           timer: 1000
                           });
                           setTimeout(function(){
                                 location.replace("{{ URL('update_attendance/') }}");
                        }, 1000); 
                              
				        }
                   else
                    {
                        Swal.fire({
                           icon: 'error',
                           title: ''+responce.message,
                           showCancelButton: false,
                           confirmButtonText: 'Ok'
                        }); 
					     }
                  }  
				  }
			  }); 
            } 
           else if (result.isDenied) 
             {
                   $('.loadering').hide();

                    Swal.fire('Cancel Update Attendance ?', '', 'info');
             }
       })
     }
</script>

<!-- CSS -->
<style>
    .btn-confirm-class
     {
        background-color: blue;
        color: white;
     }

    .btn-cancel-class
     {
        background-color: red;
        color: white;
     }
     .loadering
         {
               position: absolute;
               top:0px;
               right:0px;
               width:100%;
               height:100%;
               background-color:#978e8e8c;
               background-size:115px;
               background-repeat:no-repeat;
               background-position:center;
               z-index:10000000;
               background-image: url(http://174.138.3.35/sfa_demo/public/images/logos/load.png.gif);
         }
</style>
 