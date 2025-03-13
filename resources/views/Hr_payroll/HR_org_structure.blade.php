@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">               
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper"> 
	<div class="page-title-heading"> 
	  
	 <div>  
		{{ request()->route('id') ? 'Edit ' : 'Add ' }}
		 HR Org Structure
	 </div>	
	 
	</div>    <!--page-title-heading--> 
	
	<div class="page-title-actions">                                
	 <div class="d-inline-block dropdown">
	 
	  <a href="{{route('hr_org_structure_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>    
	  
	 </div>    <!--d-inline-block dropdown--> 
	</div>       <!--page-title-actions--> 
   </div>    <!--page-title-wrapper--> 
  </div>       <!--app-page-title-->          					 
  
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	 
	  <form id="" class="" onsubmit="return checkForm(this);"
      action="{{ route('hr_org_structure_store') }}" method="post">
	  {{ csrf_field() }}
	  
	  <div class="form-row">
       <div class="col-md-4">
	    <div class="position-relative form-group">
		
		 <label class="font-weight-bold ml-2" for="name" class="">Position Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <select class="mb-2 form-control" name="name" id="name">
			@if(request()->route('id')) 
				@foreach($result as $resultData)
					<option {{ $get_data->name == $resultData->id ? 'selected' : '' }} value="{{ $resultData->id }}">
						{{ $resultData->Designation_Code }} - {{ $resultData->name }}
					</option>
				@endforeach
			@else   
				<option value=""> </option>
				@foreach($result as $resultData)
					<option value="{{ $resultData->id }}">
						{{ $resultData->Designation_Code }} - {{ $resultData->name }}
					</option>
				@endforeach
			@endif 
		</select>
		

		 <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden">
		 
		</div>    <!--position-relative form-group--> 
	   </div>    <!--col-md-4--> 
	   
	   <div class="col-md-4">
	    <div class="position-relative form-group">
		
		 <label  class="font-weight-bold ml-2" for="parent" class="">Reporting To</label>
		 <select class="mb-2 form-control" name="parent" id="parent">
			@if(request()->route('id'))
				@foreach($parent as $pare)
					<option {{ $get_data->parent == $pare->parent ? 'selected' : '' }} value="{{ $pare->parent }}">{{ $pare->parent }}</option>
				@endforeach
			@else
				<option value=""> </option>
				@foreach($parent as $pare)
					<option value="{{ $pare->parent }}">{{ $pare->parent }}</option>
				@endforeach
			@endif
		</select>
		
		  
	    </div>    <!--position-relative form-group--> 
	   </div>    <!--col-md-4-->  
	  </div>    <!--form-row--> 		
						
	  <div class="full-width-box text-center">
	   @if(request()->route('id'))
	   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
	   @else 
	   <button name="btnsubmit" type="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
	   @endif
	   <a href="{{route('hr_org_structure_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
	   
	  </div>    <!--form-row--> 
	 </form>
	 </div>    <!--card-body--> 
	</div>       <!--main-card mb-3 card-->                          
   </div>       <!--tab-pane tabs-animation fade show active-->                       
  </div>    <!--tab-content--> 
 </div>    <!--app-main__inner-->  
 
	@include('theme_layout/footer')
<script>
function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
  }
     var jq = $.noConflict();
	 
	 jq(document).ready(function(){

	$('#name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#parent').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

	 });

</script>