
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Asset Transfer 
	 </div>
	</div>      <!--page-title-heading-->
                            
	 <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>  
    </div>  
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content"> 
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{route('asset_transfer_save')}}" method="post">
			{{ csrf_field() }}
 
             
			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="asset_name" class="font-weight-bold mb-2">Asset: <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <select class="mb-2 form-control " name="asset_name" id="asset_name" required >
			   @if(request()->route('id')) 
					<option> </option> 
				 @foreach($asset_edit as $asset_edit)
				 <option {{$get_data->asset_name == $asset_edit->id ? 'selected': ''}} value="{{$asset_edit->id}}"> {{$asset_edit->asset_code}} - {{ucfirst($asset_edit->asset_description)}}</option> 
				 @endforeach
			   @else   
				 <option> </option>   
				 @foreach($asset as $asset)
				 <option value="{{$asset->id}}">{{$asset->assign_to_location_code}} / {{$asset->asset_code}} - {{ucfirst($asset->asset_description)}}</option> 
				 @endforeach
				 @endif 
			   </select>  
	          </div>
	         </div>
			 
			 <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="transfer_date" class="font-weight-bold mb-2">Transfer Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="transfer_date" id="transfer_date" placeholder="" type="date"   class="form-control" value="{{ request()->route('id') ? $get_data->transfer_date : '' }}" autocomplete="off" required>
	          </div>
	         </div> 
			 </div>	 
			 
              <div class="row"> 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="asset_tag_no" class="font-weight-bold mb-2">Asset Tag No.:</label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="asset_tag_no" id="asset_tag_no" placeholder="" type="text"   class="form-control" value="{{ request()->route('id') ? $get_data->asset_tag_no : '' }}" autocomplete="off"  readonly>
				  <input name="assign_to_location_id" id="assign_to_location_id" placeholder="" type="hidden"   class="form-control" value="{{ request()->route('id') ? $get_data->assign_to_location_id : '' }}" autocomplete="off"  readonly>
	          </div>
	         </div>
			 
			 <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="transfer_department" class="font-weight-bold mb-2">Transfer Department:</label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
               <select class="mb-2 form-control " name="transfer_department" id="transfer_department"   >
			   @if(request()->route('id')) 
					<option> </option> 
				 @foreach($tr_department_edit as $tr_department_edit)
				 <option {{$get_data->transfer_department == $tr_department_edit->id ? 'selected': ''}} value="{{$tr_department_edit->id}}"> {{$tr_department_edit->department_code}}-{{$tr_department_edit->name}}</option> 
				 @endforeach  
			   @else  
				 <option> </option>   
				 @foreach($tr_department as $tr_department)
				 <option value="{{$tr_department->id}}"> {{$tr_department->department_code}}-{{$tr_department->name}}</option> 
				 @endforeach
				 @endif 
			   </select>  
			  
	          </div>
	         </div> 
			 </div>	 
			 
              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="initial_assign_date" class="font-weight-bold mb-2">Initial Assign Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-4"> 
		        <div class="position-relative form-group">
                <input name="initial_assign_date" id="initial_assign_date" placeholder="" type=""   class="form-control" value="{{ request()->route('id') ? $get_data->initial_assign_date : '' }}" autocomplete="off" readonly required>
	          </div>
	         </div>
			 
			 <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="transfer_location" class="font-weight-bold mb-2">Transfer Location: <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group"> 
                <select class="mb-2 form-control " name="transfer_location" id="transfer_location" required >
			   @if(request()->route('id')) 
					<option> </option> 
				 @foreach($tr_location_edit as $tr_location_edit)
				 <option {{$get_data->transfer_location == $tr_location_edit->id ? 'selected': ''}} value="{{$tr_location_edit->id}}"> {{$tr_location_edit->asset_location_code}} - {{ucfirst($tr_location_edit->location_name)}}</option> 
				 @endforeach  
			   @else   
				 <option> </option>   
				 @foreach($tr_location as $tr_location)
				 <option value="{{$tr_location->id}}"> {{$tr_location->asset_location_code}} - {{ucfirst($tr_location->location_name)}}</option> 
				 @endforeach
				 @endif 
			   </select>  
	          </div>
	         </div> 
			 </div>	 
			
              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="department_id" class="font-weight-bold mb-2">Department:</label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group"> 
			   @if(request()->route('id'))  
                <input name="" id="department_name" placeholder="" type=""   class="form-control" value="" autocomplete="off"  readonly> 
				 <input name="department_id" id="department_id" placeholder="" type="hidden"   class="form-control" value="{{ request()->route('id') ? $get_data->department_id : '' }}" autocomplete="off"  > 
			   @else   
			     <input name="" id="department_name" placeholder="" type=""   class="form-control" value="" autocomplete="off"  readonly> 
			    <input name="department_id" id="department_id" placeholder="" type="hidden"   class="form-control" value="" autocomplete="off"  >
				 @endif 
	          </div>
	         </div>
		    
			 <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="transfer_return_date" class="font-weight-bold mb-2">Return Date:</label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="transfer_return_date" id="transfer_return_date" placeholder="" type="date"   class="form-control" value="{{ request()->route('id') ? $get_data->transfer_return_date : '' }}" autocomplete="off"  >
	          </div>
	         </div> 
			 </div>	 
			
              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="location_id" class="font-weight-bold mb-2">Location:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
               @if(request()->route('id'))  
                <input name="" id="location_name" placeholder="" type=""   class="form-control" value="" autocomplete="off"  readonly> 
				 <input name="location_id" id="location_id" placeholder="" type="hidden"   class="form-control" value="{{ request()->route('id') ? $get_data->location_id : '' }}" autocomplete="off" required > 
			   @else   
			     <input name="" id="location_name" placeholder="" type=""   class="form-control" value="" autocomplete="off"  readonly> 
			    <input name="location_id" id="location_id" placeholder="" type="hidden"   class="form-control" value="" autocomplete="off"  required>
				 @endif 
	          </div>
	         </div>
		    
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="transfer_responsible_person" class="font-weight-bold mb-2">Responsible Person: <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
               <select class="mb-2 form-control " name="transfer_responsible_person" id="transfer_responsible_person" required >
			   @if(request()->route('id')) 
					<option> </option> 
				 @foreach($employee_edit as $employee_edit)
				 <option {{$get_data->transfer_responsible_person == $employee_edit->id ? 'selected': ''}} value="{{$employee_edit->id}}"> {{$employee_edit->emp_code}} - {{ucfirst($employee_edit->emp_name)}}</option> 
				 @endforeach
			   @else  
				 <option> </option>   
				 @foreach($employee as $employee)
				 <option value="{{$employee->id}}"> {{$employee->emp_code}} - {{ucfirst($employee->emp_name)}}</option> 
				 @endforeach
				 @endif 
			   </select>  
	          </div>
	         </div>  
			 </div>	 
			 
              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="return_date" class="font-weight-bold mb-2">Return Date:</label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="return_date" id="return_date" placeholder="" type=""   class="form-control" value="{{ request()->route('id') ? $get_data->return_date : '' }}" autocomplete="off" readonly>
	          </div>
	         </div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="transfer_note" class="font-weight-bold mb-2">Transfer Note:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="transfer_note" id="transfer_note" placeholder="" type="text"   class="form-control" value="{{ request()->route('id') ? $get_data->transfer_note : '' }}" autocomplete="off" required>
	          </div>
	         </div> 
			 </div>	     

              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="responsible_person" class="font-weight-bold mb-2">Responsible Person:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                 
			   @if(request()->route('id'))  
                <input name="" id="responsible_person_name" placeholder="" type=""   class="form-control" value="" autocomplete="off"  readonly> 
				 <input name="responsible_person" id="responsible_person" placeholder="" type="hidden"   class="form-control" value="{{ request()->route('id') ? $get_data->responsible_person : '' }}" autocomplete="off"  required> 
			   @else   
			     <input name="" id="responsible_person_name" placeholder="" type=""   class="form-control" value="" autocomplete="off"  readonly> 
			    <input name="responsible_person" id="responsible_person" placeholder="" type="hidden"   class="form-control" value="" autocomplete="off"  required>
				 @endif 
	          </div>
	         </div>
		   
			 <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="entered_date_first" class="font-weight-bold mb-2">Entered By:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                
				@if(request()->route('id'))
				<input name="" id="enter_by123" placeholder=""   maxlength="25" class="form-control" value="{{$login_users[0]->first_name}} {{$login_users[0]->last_name}}" autocomplete="off" readonly >
				<input name="entered_date_first"  placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$login_users[0]->id}}" autocomplete="off" required>
			    @else
				<input name="" id="enter_by123" placeholder=""   maxlength="25" class="form-control" value="{{$login_user[0]->first_name}} {{$login_user[0]->last_name}}" autocomplete="off" readonly >
				<input name="entered_date_first"  placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$login_user[0]->id}}" autocomplete="off" required>
				@endif
	          </div>
	         </div> 
			 </div>	 

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="assign_note" class="font-weight-bold mb-2">Assign Note: <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="assign_note" id="assign_note" placeholder="" type="text"   class="form-control" value="{{ request()->route('id') ? ucfirst($get_data->assign_note) : '' }}" autocomplete="off" required readonly>
	          </div>
	         </div>
			 <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="entered_date_second" class="font-weight-bold mb-2">Entered Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				@if(request()->route('id'))	
				<input name="entered_date_second" id="entered_date_second" placeholder="" type="date" class="form-control" value="{{$get_data->entered_date_second}}" readonly autocomplete="off" required>
				@else
                <input name="entered_date_second" id="entered_date_second" placeholder="" type="date" class="form-control" value="{{date('Y-m-d')}}" readonly autocomplete="off" required>
				@endif 
               
	          </div>
	         </div> 
			 </div>	  
		
        @if(request()->route('id')) 
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ request()->route('id') ? $get_data->id : '' }}" >
        @endif 
	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@endif
			<a href="{{route('asset_check_out_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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

       	  jq("#back").click(function(){
	  window.history.back();
		}) 
		
		 $('#asset_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#transfer_location').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#responsible_person').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
		 $('#transfer_responsible_person').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
		 $('#location_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
		 $('#transfer_department').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 

		
		 var asset_id_edit = jq('#asset_name').val(); 
		 if(asset_id_edit!=''){
			
			get_assign_to_loaction_detils(asset_id_edit);
		}
		 $("#asset_name").change(function(){
		var asst_id = jq('#asset_name').val();
		if(asst_id!=''){
		    get_assign_to_loaction_detils(asst_id);
		}else{
			$('#asset_tag_no').val('');
			   
		}		
     });
		   function get_assign_to_loaction_detils(asst_id){
		 
	  jq.ajax({
		   url: "{{ URL('get_assign_to_loaction_detils/') }}"+"/" +asst_id,       
		   type:"GET",
		   
	   success:function(respons)
	   {
		 if(respons)
		 {
			 var json = JSON.parse(respons);
			 
			 $('#asset_tag_no').val(json.asset_tag_no);
			  $('#assign_to_location_id').val(json.id);
			   $('#initial_assign_date').val(json.assign_date);
			    $('#department_id').val(json.department);
				 $('#department_name').val(json.department_code +" - "+ json.name);
				  $('#location_id').val(json.location);
				   $('#location_name').val(json.asset_location_code +" - "+ json.location_name);
				    $('#return_date').val(json.return_date);
					 $('#responsible_person').val(json.responsible_person);
					  $('#responsible_person_name').val(json.emp_code +" - "+ json.emp_name);
					   $('#assign_note').val(json.assign_note); 
					     
		 }
	   }
	});
  } 
		
     });	 
</script>
       

