@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.swal2-popup{
	display: grid;
    width: 403px;
    height: 278px;
  margin-right: 70%;
   	
}

</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading"> 
      
            <div>  
		   {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			 Device Allotment
			 
		   </div> 
           </div>
		 <div class="page-title-actions"> 
          <div class="d-inline-block dropdown">
		<a href="{{route('device_allotment_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
      </div>
    </div>  
  </div>
</div>    
        
		<div class="tab-content">
          <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
             <div class="main-card mb-3 card">
               <div class="card-body">
                 <form id="" class="" action="{{ route('device_allotment_store') }}" method="post">
				  {{ csrf_field() }}
                   <div class="form-row">
						<div class="col-md-4">
                        <div class="position-relative form-group">
                       <label class="font-weight-bold ml-2" for="device_name" class="">Device Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					   <select required  name="device_name" id="device_name" class="form-control"> 
					   <option value=""></option>
					    @if(request()->route('id')) 
					   <option {{$deviceName_selected->id ? 'selected' : '' }} value="{{ $deviceName_selected->id }}"> {{ $deviceName_selected->device_code }} - {{ ucfirst($deviceName_selected->device_name) }}  ({{ $deviceName_selected->imei_1 }}) </option> 
					        
				    @foreach($deviceName as $deviceName)
				 <option  value ="{{ $deviceName->id }}">
							{{ $deviceName->device_code }} - {{ ucfirst($deviceName->device_name) }}  ({{ $deviceName->imei_1 }})</option>
				@endforeach					
			   @else   
					    @foreach($deviceName as $deviceName)
                     <option value="{{ $deviceName->id }}">
							{{ $deviceName->device_code }} - {{ ucfirst($deviceName->device_name) }} ({{ $deviceName->imei_1 }})
								</option>
						@endforeach
						@endif
					   </select>  
					   
					 </div> 
                    </div> 
					<input autocomplete="off" maxlength="120" name="device_name_hide_edit" id="device_name_hide_edit"  type="hidden" class="form-control" value="{{ request()->route('id') ? $deviceName_selected->id : '' }}" required > 
				   
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="user_id" class="">User Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
						    <select  required name="user_id" id="user_id" class="form-control">
					   <option value=""></option>
					     @if(request()->route('id')) 
				    @foreach($usertype as $usertype)
				 <option {{$get_data->user_type == $usertype->id ? 'selected' : '' }} value ="{{ $usertype->id }}">
							{{ $usertype->salesman_type_code }} - {{ $usertype->salesman_type_name }}</option>
				@endforeach					
			   @else 
					    @foreach($usertype as $usertype)
                     <option value="{{ $usertype->id }}">
							{{ $usertype->salesman_type_code }} - {{ $usertype->salesman_type_name }}
								</option>
						@endforeach
						@endif
					   </select> 
					   </div> 
                    </div>
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="user_name" class="">User Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
						     
					    @if(request()->route('id'))  
		    <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
		   <input  name="user_name" id="user_name_edit" value="{{ request()->route('id') ? $get_data->user_name : '' }}" type="hidden"> 
		    <select  name="user_name" id="user_name" class="form-control"> </select>
		   @else
		 <select required name="user_name" id="user_name" class="form-control"> 
			 </select> 
			  
					   @endif 
					   </div> 
                    </div>
					  
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="assign_date" class="">Assign Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <input autocomplete="off" maxlength="120" name="assign_date" id="assign_date"  placeholder=" " type="date" class="form-control" value="{{ request()->route('id') ? $get_data->assign_date : '' }}" required > 
						  
					   </div> 
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="validate_date" class="">Validate Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <input autocomplete="off" maxlength="120" name="validate_date" id="validate_date"  placeholder=" " type="date" class="form-control" value="{{ request()->route('id') ? $get_data->validate_date : '' }}" required > 
						  
					   </div> 
                    </div>
					 
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="registered_line" class="">Registered Line<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <input autocomplete="off" required name="registered_line" id="registered_line" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->registered_line : '' }}"  > 
						 
					   </div>  
                    </div>
					 
	  <div class="col-md-4">
         <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<select class="mb-2 form-control" name="status" id="status" required > 
			 @if(request()->route('id'))  
               <option> </option>
               <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
               <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option> 
			@else 
			 <option> </option>
             <option value ="active">Active</option>
             <option value="inactive">Inactive</option>
			@endif 
			</select>    
		</div>
     </div>
  </div>   
		<div class="full-width-box text-center">
			
				 @if(request()->route('id'))
				<button class="mt-3 btn btn-primary btn-lg">Update</button>
				 @else
				 <button id="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
				 @endif				
				<a href="{{route('device_allotment_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
		</div>
    </form>
   </div>
  </div>
 </div>
</div>   
 </div> 
                @include('theme_layout/footer')
				
				
 <script>
  
	 var jq = $.noConflict();
	  function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
	 
	    jq(document).ready(function(){
			
	$('#device_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#user_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
	$('#user_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});  
         $("#user_id").change(function(){
		 var user_id =  jq('#user_id').val();
		 var user_name=0;
	     get_username(user_id,user_name);
        });
		
		@if(request()->route('id'))
			var user_type =  jq('#user_id').val();
		    var user_name =  jq('#user_name_edit').val();
			get_username(user_type,user_name);
			
	     @endif		
		  
		
	 function get_username(user_id,user_name)
     { 
		 jq.ajax({ 
		      url: "{{ URL('user_name') }}" +"/" + user_id+"/" + user_name,
              type:"GET", 
          success:function(respons) 
		  {
			  if(respons)
			{
				jq('#user_name').html(respons);  
                $('#user_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#user_name')[0].sumo.reload();			  
			} 
          }
       });
     } 
		 
   });
 
 </script>
   
                

