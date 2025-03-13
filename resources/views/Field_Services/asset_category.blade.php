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
			 Asset Category    
		   </div> 
           </div>
		 <div class="page-title-actions"> 
		 <div class="d-inline-block dropdown">
	 
          <a href="{{route('asset_categories_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
    </div>  
  </div>
</div>    
        
		<div class="tab-content">
          <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
             <div class="main-card mb-3 card">
               <div class="card-body">
                 <form id="" class="" action="{{ route('asset_category_store') }}" method="post"> 
				  {{ csrf_field() }}
                   <div class="form-row">
				   
				   <div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="asset_category_code" class="">Asset Category Code</label>
                          <input autocomplete="off" required name="asset_category_code" id="asset_category_code" type="text" class="form-control" value="{{request()->route('id') ? $get_data->category_code : $last_code}}"  readonly> 
						 
					   </div>   
                    </div>
				   
				   <div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="asset_category_name" class="">Asset Category Name</label>
                          <input autocomplete="off" required name="asset_category_name" id="asset_category_name" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->category_name : '' }}"  > 
						 
					   </div>  
                    </div>
				    
						<div class="col-md-4">
                        <div class="position-relative form-group">
                       <label class="font-weight-bold ml-2" for="asset_class_id" class="">Asset Class</label>
					   <select required  name="asset_class_id" id="asset_class_id" class="form-control"> 
					   <option value=""></option>
					    @if(request()->route('id')) 
					    
				    @foreach($asset_class as $get_data1)
				 <option {{$get_data->asset_class_id == $get_data1->id ? 'selected' : '' }} value ="{{ $get_data1->id }}">
				 {{ $get_data1->asset_class_code }} - {{ ucfirst($get_data1->asset_class_name) }} </option>
				@endforeach		
              <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 				
			   @else   
					    @foreach($get_data as $get_data)
                     <option value="{{ $get_data->id }}">
					  {{ $get_data->asset_class_code }} - {{ ucfirst($get_data->asset_class_name) }}
								</option>
						@endforeach
						@endif
					   </select>  
					   
					 </div> 
                    </div> 
					<input autocomplete="off" maxlength="120" name="asset_class_id_edit" id="asset_class_id_edit"  type="hidden" class="form-control" value="{{ request()->route('id') ? $get_data->id : '' }}" required > 
				    
	   <div class="col-md-4"> 
         <div class="position-relative form-group"><label for="pm_s_applied" class="ml-2 font-weight-bold">PM Service Applied</label>
			<select class="mb-2 form-control" name="pm_s_applied[]" id="pm_s_applied" multiple required > 
			 @if(request()->route('id'))  
			 
               <option {{ in_array('date', explode(',',$get_data->pm_s_applied))  ? 'selected' : '' }} value ="date">Date</option>
               <option {{ in_array('hours', explode(',',$get_data->pm_s_applied)) ? 'selected' : '' }} value="hours">Hours</option> 
               <option {{ in_array('mileage', explode(',',$get_data->pm_s_applied)) ? 'selected' : '' }} value="mileage">Mileage</option> 
			@else  
			 
             <option value ="date">Date</option>
             <option value="hours">Hours </option>
             <option value="mileage">Mileage</option>
			@endif 
			</select>    
		</div>
     </div>
					 
					 
	  <div class="col-md-4">
         <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status</label>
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
				<a href="{{route('asset_categories_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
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
			
	$('#asset_class_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#pm_s_applied').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
   });
 
 </script>
   
                

