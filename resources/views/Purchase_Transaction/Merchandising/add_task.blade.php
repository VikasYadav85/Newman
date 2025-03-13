@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
   <div class="app-page-title">
    <div class="page-title-wrapper">
     <div class="page-title-heading">
	  
		<div> {{ request()->route('id') ? 'Edit ' : 'Add ' }} Task 
		</div>
	   </div>   
	 
		<div class="page-title-actions">      			 
		 <div class="d-inline-block dropdown">
		  <a href="{{route('task_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		   <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 			 
		 </div>
		</div> 
	</div>
   </div>             
   	 
		<div class="tab-content">     
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card"> 
		   <div class="card-body"> 
			<form class="" onsubmit="return checkForm(this);" 
           id="task_type_form" action="{{ route('task_store') }}" method="post">
			 {{ csrf_field() }}
		      <div class="form-row">		
			   <div class="col-md-4">
				<div class="position-relative form-group">
				<label for="task_type_code" class="ml-2 font-weight-bold">Task Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				<input autocomplete="off" maxlength="20" name="task_code" id="task_code" placeholder="" value="{{ $last_code}}" readonly="readonly" type="text" class="form-control" required >
				</div>
			   </div>
			   
			<div class="col-md-4">
			 <div class="position-relative form-group">
			  <label for="task_name" class="ml-2 font-weight-bold">Task Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			   <input autocomplete="off" maxlength="120" name="task_type_name" id="task_type_name" placeholder=" " value="{{ request()->route('id') ? $get_data->assign_task_name : '' }}"  type="text" class="form-control" required >				
			    <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">			
			 </div>
			</div>
			
			<div class="col-md-4">  
			 <div class="position-relative form-group">
			  <label for="task_description" class="ml-2 font-weight-bold">Task Description<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			   <input autocomplete="off" maxlength="120" name="description_type_name" id="description_type_name" placeholder=" " value="{{ request()->route('id') ? $get_data->assign_task_description : '' }}"  type="text" class="form-control" required >				
			    <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">			
			 </div>
			</div>
			
	    <div class="col-md-4"> 
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select class="mb-2 form-control" name="status" id="status" required >
	        @if(request()->route('id')) 		
		     <option>   </option>
		     <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
		     <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>	   
		    @else 
		     <option>   </option>
		     <option value ="active">Active</option>
		     <option value="inactive">Inactive</option>
	        @endif			
		   </select>
		  </div>
	     </div>  <!--col-md-4-->  
        </div> <!--form-row-->
		
	    <div class="full-width-box text-center">
		 <div class="col-md-5"></div>
		  @if(request()->route('id'))
		   <button name="btnsubmit" type="submit" class="mt-3 btn btn-primary btn-lg">Update</button>	
		  @else
			<button name="btnsubmit" type="submit"  class="mt-3 btn btn-primary btn-lg">Save</button>
		  @endif
			<a href="{{route('task_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>			
		  </div>
	    </form>
       </div> <!--card-body-->
      </div> <!--main-card mb-3 card-->
     </div> <!--tab-pane tabs-animation fade show active-->
    </div> <!--tab-content-->
   </div> <!--app-main__inner-->
  @include('theme_layout/footer')
 </div> <!--app-main__outer-->
 
 <script>
 function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
	

  }
  jq(document).ready(function(){
		
		$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  
		   });
</script> 