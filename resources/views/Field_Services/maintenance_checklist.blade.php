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
	  Maintenance Checklist   
     </div> 
    </div>
	<div class="page-title-actions"> 
	<div class="d-inline-block dropdown">
	 
     <a href="{{route('maintenance_checklist_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->   
    </div>  
  </div>
</div>    
        
<div class="tab-content">
 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
  <div class="main-card mb-3 card">
   <div class="card-body">
	<form id="" class="" action="{{ route('maintenance_checklist_store') }}" method="post"> 
	{{ csrf_field() }}
	
	<div class="form-row">
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label class="font-weight-bold ml-2" for="checklist_code" class="">Checklist Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	   <input autocomplete="off" required name="checklist_code" id="checklist_code" type="text" class="form-control" value="{{request()->route('id') ? $get_data->checklist_code : $last_code}}"  readonly> 
	  </div>   
	 </div>
		   
	 <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="checklist_discription" class="">Checklist Description<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input autocomplete="off" required name="checklist_discription" maxlength="200" id="checklist_discription" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->checklist_discription : '' }}"  >  
	   </div>  
	 </div>
			
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	  <label class="font-weight-bold ml-2" for="maintenance_type_id" class="">Maintenance Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	   <select required  name="maintenance_type_id" id="maintenance_type_id" class="form-control"> 
		<option value=""></option>
		@if(request()->route('id'))  
		@foreach($asset_class as $get_data1)
		<option {{$get_data->maintenance_type_id == $get_data1->id ? 'selected' : '' }} value ="{{ $get_data1->id }}">
		  {{ $get_data1->type_code }}-{{ $get_data1->type_description }}   </option> 
		@endforeach		
        <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 				
	    @else    
		@foreach($get_data as $get_data)
		<option value="{{ $get_data->id }}">{{ $get_data->type_code }}-{{ $get_data->type_description }}  
		</option>
		@endforeach
		@endif
	   </select>  
			   
	  </div> 
	 </div> 
	 <input autocomplete="off" maxlength="120" name="asset_class_id_edit" id="asset_class_id_edit"  type="hidden" class="form-control" value="{{ request()->route('id') ? $get_data->id : '' }}" required > 
		   
			 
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
		<a href="{{route('maintenance_checklist_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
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
			
	$('#maintenance_type_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
   });
 
 </script>
   
                

