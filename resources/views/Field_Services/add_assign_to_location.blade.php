 
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Assign To Location
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('assign_to_location_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('assign_to_location_save') }}" method="post">
			{{ csrf_field() }}

			<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="assign_to_location_code" class="ml-2 font-weight-bold">Assign To Location Code: <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
                <input name="assign_to_location_code" id="assign_to_location_code" placeholder=""  type="text"   class="form-control" value="{{ request()->route('id') ? $get_data->assign_to_location_code: $last_code }}" autocomplete="off" readonly  > 
                  </div>
            </div> 
            </div> 
  

        <div class="row">    
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Asset <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <select class="mb-2 form-control" name="asset_id" id="asset_id" required > 
                <option value=""> </option>
                   @if(request()->route('id'))
                        
                       @foreach($asset_i as $asset_id)
                       <option {{$get_data->asset_id == $asset_id->id ? 'selected' : '' }} value="{{$asset_id->id}}">{{$asset_id->asset_code}} - {{$asset_id->asset_description}} </option>
                       @endforeach

                       @else
                         @foreach($asset as $assets)
                       <option value="{{$assets->id}}">{{$assets->asset_code}} - {{$assets->asset_description}}</option>
                       @endforeach
                       @endif
                </select>
                </div>
            </div> 
           </div>
		   
		   
		   	<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="asset_tag_no" class="ml-2 font-weight-bold">Asset Tag No. </label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
                <input name="asset_tag_no" id="asset_tag_no" placeholder=""  type="text"   class="form-control" value="{{ request()->route('id') ? $get_data->asset_tag_no: '' }}" autocomplete="off" readonly  > 
                  </div>
            </div> 
            </div> 
  
			<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Assign Date <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="assign_date" id="assign_date" placeholder=""  type="date"   class="form-control" value="{{ request()->route('id') ? $get_data->assign_date: ''}}" autocomplete="off" required>
                  </div>
            </div>
			
            </div>
			
<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Department </label>
				 </div>
	         </div>
			 
        <div class="col-md-8">
		        <div class="position-relative form-group">
       <select name="department" id="department" class="form-control " >
			<option value=""></option>   
			@if(request()->route('id'))
			
			@foreach($department as $department)
			<option {{$get_data->department == $department->id ? 'selected' : '' }} value="{{$department->id}}">{{$department->department_code}} - {{ucfirst($department->name)}}</option>
			@endforeach
			@else
			@foreach($department as $department)
			<option value="{{$department->id}}">{{$department->department_code}} - {{ucfirst($department->name)}}</option>
			@endforeach
			@endif
		 </select>
	  </div>
	 </div>  
    </div><!--form-row-->
			 
         <div class="row">
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Location<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 </div>
	         </div>
			 
        <div class="col-md-8">
           <div class="position-relative form-group">
           <select name="location" id="location" class="form-control " >
			<option value=""></option>   
			@if(request()->route('id'))
			@foreach($location as $location)
			<option {{$get_data->location == $location->id ? 'selected' : '' }} value="{{$location->id}}">{{$location->asset_location_code}} - {{ucfirst($location->location_name)}}</option>
			@endforeach
			@else
			@foreach($location as $location)
			<option value="{{$location->id}}">{{$location->asset_location_code}} - {{ucfirst($location->location_name)}}</option>
			@endforeach
			@endif
		 </select>
	    </div>
	 </div> 
   </div> 

          <div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Return Date</label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="return_date" id="return_date" placeholder=""  type="date"   class="form-control" value="{{ request()->route('id') ? $get_data->return_date: '' }}" autocomplete="off" >
            </div>
            </div>
            </div>

<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Responsible Person<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <select class="mb-2 form-control" name="responsible_person" id="responsible_person" required > 
                <option value=""> </option>
                   @if(request()->route('id'))
                        
                       @foreach($employee_id as $employee_id)
                       <option {{$get_data->responsible_person == $employee_id->id ? 'selected' : '' }} value="{{$employee_id->id}}">{{$employee_id->emp_code}}-{{ucfirst($employee_id->emp_name)}} </option>
                       @endforeach

                       @else
                         @foreach($employee as $employee)
                       <option value="{{$employee->id}}">{{$employee->emp_code}}-{{ucfirst($employee->emp_name)}} </option>
                       @endforeach
                       @endif
                </select>
            </div>
            </div>

        </div><!--form-row-->

        <div class="row">
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Assign Note <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="assign_note" id="assign_note" placeholder=""     class="form-control" value="{{ request()->route('id') ? $get_data->assign_note: '' }}" autocomplete="off" required>
            </div>
            </div>
            </div>

<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Entered By <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 </div>
	         </div>
			 
             <div class="col-md-8">
		        <div class="position-relative form-group">
				@if(request()->route('id'))
				<input name="enter_by34" id="enter_by123" placeholder=""   maxlength="25" class="form-control" value="{{$login_users[0]->first_name}} {{$login_users[0]->last_name}}" autocomplete="off" readonly required>
				<input name="entered_by"  placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$login_users[0]->id}}" autocomplete="off" required>
			    @else
				<input name="enter_by34" id="enter_by123" placeholder=""   maxlength="25" class="form-control" value="{{$login_user[0]->first_name}} {{$login_user[0]->last_name}}" autocomplete="off" readonly required>
				<input name="entered_by"  placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$login_user[0]->id}}" autocomplete="off" required>
				@endif
	          </div>
	         </div> 
            </div>

		<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Entered Date <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 </div>
	         </div>
			 
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				@if(request()->route('id'))	
				<input name="entered_date" id="entered_date" placeholder="" type="date" class="form-control" value="{{$get_data->entered_date}}" readonly autocomplete="off" required>
				@else
                <input name="entered_date" id="entered_date" placeholder="" type="date" class="form-control" value="{{date('Y-m-d')}}" readonly autocomplete="off" required>
				@endif
			</div>
	         </div>
			 </div>		

        </div><!--form-row-->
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
			<a href="{{route('assign_to_location_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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

         $('#responsible_person').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#asset_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#department').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#location').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  
		 
		 var asset_id_edit = jq('#asset_id').val();
		 if(asset_id_edit!=''){
			
			get_ast_tag_no(asset_id_edit);
		}
		 $("#asset_id").change(function(){
		var asst_id = jq('#asset_id').val();
		if(asst_id!=''){
		    get_ast_tag_no(asst_id);
		}else{
			$('#asset_tag_no').val('');
			   
		}		
     });
		   function get_ast_tag_no(asst_id){
		 
	  jq.ajax({
		   url: "{{ URL('get_ast_tag_no/') }}"+"/" +asst_id,       
		   type:"GET",
		   
	   success:function(respons)
	   {
		 if(respons)
		 {
			 var json = JSON.parse(respons);
			 
			 $('#asset_tag_no').val(json.asset_tag_id);
			  
		 }
	   }
	});
  } 
		 
		  
     });
</script>
       

