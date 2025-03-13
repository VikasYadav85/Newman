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
			 Device Enrollment
		   </div> 
           </div>
		 <div class="page-title-actions"> 
          <div class="d-inline-block dropdown">
		<a href="{{route('device_enrollment_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
      </div>
    </div>  
  </div>
</div>    
        
		<div class="tab-content">
          <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
             <div class="main-card mb-3 card">
               <div class="card-body">
                 <form id="" class="" action="{{ route('device_enrollment_store') }}" method="post">
				  {{ csrf_field() }}
                   <div class="form-row">
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="device_code" class="">Device code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <input autocomplete="off" maxlength="120" name="device_code" id="device_code"  placeholder=" " type="text" class="form-control" value="{{$last_code}}" required readonly> 
						 
						  
					   </div>
					   
                    </div>
					
					<div class="col-md-4">
                     <div class="position-relative form-group">
                       <label class="font-weight-bold ml-2" for="device_name" class="">Device Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                       <input  maxlength="10" name="device_name" id="device_name" type="text" autocomplete="off" class="form-control" value="{{ request()->route('id') ? ucfirst($get_data->device_name) : '' }}" required>
					    <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
					 </div>
                    </div> 
					
						<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="device_description" class="">Device Discription<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <input autocomplete="off" maxlength="120" name="device_discription" id="device_description"  placeholder=" " type="text" class="form-control" value="{{ request()->route('id') ? $get_data->device_discription : '' }}" required > 
						  <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
						  
					   </div>
					   
                    </div>
					</div><!-- form row-->
					
					<div class="form-row">
					
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="brand" class="">Brand<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          
						  <select class="mb-2 form-control" name="brand" id="brand" required>
						  @if(request()->route('id'))  
						   <option> </option>
						  <option {{ $get_data->brand == 'HP' ? 'selected' : '' }} value ="HP">HP</option>
						  <option {{ $get_data->brand == 'SAMSUNG' ? 'selected' : '' }} value ="SAMSUNG">SAMSUNG</option>
						  <option {{ $get_data->brand == 'APPLE' ? 'selected' : '' }} value ="APPLE">APPLE</option>
						  <option {{ $get_data->brand == 'NOKIA' ? 'selected' : '' }} value ="NOKIA">NOKIA</option>
               
			           @else 
				          <option></option>
						  <option value="HP">HP</option>
						  <option value="SAMSUNG">SAMSUNG</option>
						  <option value="APPLE">APPLE</option>
						  <option value="NOKIA">NOKIA</option>
						  
						  @endif
						  </select>
						  
						  
					
						  <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
						  
					   </div>
					   
                    </div>
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="operating_sys" class="">Operating System<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <select class="mb-2 form-control" name="operating_sys" id="operating_sys" required>
						  @if(request()->route('id'))  
						   <option> </option>
						    <option {{ $get_data->operating_sys == 'Android' ? 'selected' : '' }} value ="Android">Android</option>
						  <option {{ $get_data->operating_sys == 'IOS' ? 'selected' : '' }} value ="IOS">IOS</option>
						  <option {{ $get_data->operating_sys == 'Windows' ? 'selected' : '' }} value ="Windows">Windows</option>
						  <option {{ $get_data->operating_sys == 'Linux' ? 'selected' : '' }} value ="Linux">Linux</option>
               
			           @else 
				          <option></option>
						  <option value="Android">Android</option>
						  <option value="IOS">IOS</option>
						  <option value="Windows">Windows</option>
						  <option value="Linux">Linux</option>
						  
						  @endif
						  </select>
						  
						  <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
						  
					   </div>
					   
                    </div>
					
					
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="imei_1" class="">IMEI Number 1<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <input autocomplete="off" maxlength="120" name="imei_1" id="imei_1"  placeholder=" " type="text" class="form-control" value="{{ request()->route('id') ? $get_data->imei_1 : '' }}" required > 
						  <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
						  
					   </div>
					   
                    </div>
					
					</div><!-- form row-->
					
					
					<div class="form-row">
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="imei_2" class="">IMEI Number 2<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <input autocomplete="off" maxlength="120" name="imei_2" id="imei_2"  placeholder=" " type="text" class="form-control" value="{{ request()->route('id') ? $get_data->imei_2 : '' }}" required > 
						  <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
						  
					   </div>
					   
                    </div>
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="serial_num" class="">Serial Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <input autocomplete="off" maxlength="120" name="serial_num" id="serial_num"  placeholder=" " type="text" class="form-control" value="{{ request()->route('id') ? $get_data->serial_num : '' }}" required > 
						  <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
						  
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
					
	</div><!-- form row-->			
	  
  
		<div class="full-width-box text-center">
				@if(request()->route('id'))
				<button class="mt-3 btn btn-primary btn-lg">Update</button>
				@else 
				 <button id="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
				@endif
				<a href="{{route('device_enrollment_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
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
	    jq(document).ready(function(){
			
	$('#brand').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('#operating_sys').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	
		});
</script>			
	
