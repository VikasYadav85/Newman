
@include('theme_layout/header')
@include('theme_layout/nav')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Leave Type
	 </div>
	</div>      <!--page-title-heading-->
                                  
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('leave_type_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('leave_type_store') }}" method="post">
			{{ csrf_field() }}

  
        <div class="form-row">    
            <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold"> Leave Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="Leave_Code" id="department_code" placeholder="" type="hidden" maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->Leave_Code : $last_code }}" autocomplete="off" required>
                <input name="Leave_Code" id="department_code" placeholder="" type="text" maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->Leave_Code : $last_code }}" autocomplete="off" disabled="true" required>
                </div>
            </div>

          
		    <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Leave Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="Leave_Type" id="name" placeholder=""   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Leave_Type: '' }}" autocomplete="off" required>
                  </div>
            </div>

           <div class="col-md-4">
    <div class="position-relative form-group">
        <label for="asset_c" class="ml-2 font-weight-bold"> Leave Quota (Days) <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
        <input type='text' name="Leave_Quota" id="name" placeholder="" maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Leave_Quota: '' }}" autocomplete="off" oninput="validateNumber(this)" required>
    </div>
</div>




              <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Is it Carry Forward ?
             <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <select class="mb-2 form-control" name="Carry_Forward" id="Carry_Forward" required > 
                        <option value="">   </option>
                        @if(request()->route('id'))
                        <option {{$get_data->Carry_Forward == 'yes' ? 'selected' : '' }} value ="yes">yes</option>
                        <option {{$get_data->Carry_Forward == 'no' ? 'selected' : '' }} value="no">No</option>
                        @else
                        <option value ="yes">Yes</option>
                        <option value="no">No</option>
                        @endif
                </select>
            </div>
            </div>
             <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Leave Encashment
             <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <select class="mb-2 form-control" name="Leave_Encashment" id="Leave_Encashment" required > 
                        <option value="">   </option>
                        @if(request()->route('id'))
                        <option {{$get_data->Leave_Encashment == 'yes' ? 'selected' : '' }} value ="yes">yes</option>
                        <option {{$get_data->Leave_Encashment == 'no' ? 'selected' : '' }} value="no">No</option>
                        @else
                        <option value ="yes">Yes</option>
                        <option value="no">No</option>
                        @endif
                </select>
            </div>
            </div>
            <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Applied For
             <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input type="hidden" id="Applied_For_id" placeholder=""   maxlength="50" class="form-control" value="{{ request()->route('id') ? $get_data->Applied_For: '' }}" autocomplete="off" required>
              <select class="mb-2 form-control" name="Applied_For[]" id="Applied_For" multiple required>
				  
                  @if(request()->route('id'))
                     @foreach($material_type as $material)
                     <option value="{{$material->id}}" {{ in_array($material->id, (array)$get_data->Applied_For) ? 'selected' : '' }}>
                           {{$material->emp_id}} - {{$material->emp_name}}
                     </option>
                  @endforeach
                  @else
                  
                     @foreach($material_type as $material)
                           <option value="{{$material->id}}">{{$material->emp_id}} - {{$material->emp_name}}</option>
                     @endforeach
                  @endif
               </select>

            </div>
            </div>

            
               <div class="col-md-4">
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
            </div>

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
			<a href="{{route('leave_type_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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
$('#Carry_Forward').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('#Leave_Encashment').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('#Applied_For').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
 $('#Applied_For')[0].sumo.reload();  

$('#Applied_For').SumoSelect({
            placeholder: 'Select All', // Placeholder text
            csvDispCount: 0, // Number of items to display in the selection field
            captionFormat: '{0} selected', 
        });
    
var emp_ids=$('#Applied_For_id').val();
if(emp_ids =='')
    {
      var emp_id=0;
    }
    else
    {
     var emp_id=$('#Applied_For_id').val();

    }
var updated_id=$('#updated_id').val();
      jq.ajax({
              url: "{{ URL('leave_type_emp/') }}" +"/"+emp_id +'/'+updated_id,
              type:"GET",
                
          success:function(respons)
          {
			 console.log(respons);
                jq('#Applied_For').html(respons);  
				$('#Applied_For').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#Applied_For')[0].sumo.reload();  
          }
       });
});
</script>
       

<script>
    function validateNumber(input) {
        // Remove non-numeric characters and decimal points using a regular expression
        input.value = input.value.replace(/[^\d]/g, '');
    }
</script>