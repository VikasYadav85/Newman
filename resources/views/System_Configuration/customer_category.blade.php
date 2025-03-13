@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 <div class="page-title-icon">
	  <i class="pe-7s-graph text-success">
	  </i>
	 </div>
	 
	  <div>  
		{{ request()->route('id') ? 'Edit ' : 'Add ' }}
		 Customer Category
	  </div>
	</div> <!--page-title-heading-->
		
		<div class="page-title-actions">			 
		 <div class="d-inline-block dropdown">
		  <a href="{{route('customer_category_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>								 
		 </div>
		</div>
   </div> <!--page-title-wrapper-->
  </div>   <!--app-page-title-->        
					 
    <div class="tab-content">
     <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
      <div class="main-card mb-3 card">
	   <div class="card-body"><h5 class="card-title"></h5>
		<form id="" class="" action="{{ route('customer_category_store') }}" method="post">
		 {{ csrf_field() }}
		  <div class="form-row">
		   <div class="col-md-4">
			<div class="position-relative form-group"><label for="customer_category_code" class="ml-2 font-weight-bold">Customer Category Code</label><input autocomplete="off" maxlength="20" name="customer_category_code" id="customer_category_code" placeholder=" " type="text" class="form-control" value="{{$last_code}}" readonly="readonly" required>
			</div>
		   </div>
		   
		<div class="col-md-4">
		 <label for="customer_category_name" class="ml-2 font-weight-bold">Customer Category Name</label><input autocomplete="off" maxlength="120" name="customer_category_name" id="customer_category_name" placeholder="  " type="text" class="form-control" value="{{ request()->route('id') ? $get_data->customer_category_name : '' }}" required>
		 <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
		</div>
				
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="customertype" class="ml-2 font-weight-bold">Customer Type</label><select class="mb-2 form-control" name="customer_type" id="customer_type" required>    
		   @if(request()->route('id')) 					
			@foreach($customer_type as $customertypename)
			 <option {{$get_data->customer_type == $customertypename->id ? 'selected' : '' }} value ="{{$customertypename->id}}">{{$customertypename->customer_type_code}} - {{$customertypename->customer_type_name}}</option>
			@endforeach
			@else 
			<option></option>
			@foreach($customer_type as $customertypename)
			 <option value ="{{$customertypename->id}}">{{$customertypename->customer_type_code}} - {{$customertypename->customer_type_name}}</option>
			@endforeach
		   @endif				  
			</select>
		 </div>
		</div> <!--col-md-4-->
		  </div> <!--form-row-->
		  
		<div class="form-row">
		 <div class="col-md-4">
		  <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status</label>
		   <select class="mb-2 form-control" name="status" id="status" required > 
			@if(request()->route('id')) 
			 <option value=""> </option>
			 <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
			 <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
			@else 
			 <option value=""> </option>
			 <option value ="active">Active</option>
			 <option value="inactive">Inactive</option>
			@endif		
		   </select>
		  </div>
		 </div> <!--col-md-4-->
		</div> <!--form-row-->
		
		   
	   <div class="form-row">
		<div class="col-md-5"></div>
		 @if(request()->route('id'))
		  <button class="mt-3 btn btn-primary btn-lg">Update</button>
		  <div class="col-md-0.5"></div>
		 @else
		  <button class="mt-3 btn btn-primary btn-lg">Save</button>
	 	 @endif
		  <div class="col-md-0.5"></div>
		   <a href="{{route('customer_category_list')}}" class="mt-3 btn btn-danger  btn-lg">Cancel</a>			
	   </div> <!--form-row-->
		</form>
	   </div> <!--card-body-->
     </div> <!--main-card mb-3 card-->
    </div>  <!--tab-pane tabs-animation fade show active"-->
   </div> <!--tab-content-->
  </div> <!--app-main__inner-->
   @include('theme_layout/footer')
<script>
var jq = $.noConflict();
jq(document).ready(function(){
 $('#customer_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
})
</script>