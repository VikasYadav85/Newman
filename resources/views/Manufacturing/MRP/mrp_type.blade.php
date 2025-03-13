@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			MRP Type
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('mrp_type_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{route('mrp_type_store')}}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}
     
	<div class="card-body">
	  <div class="tab-content">
	   <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
	     <div class="form-group row">


		 <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="fname" class="">MRP Type Code: <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="mrp_type_code"  name="mrp_type_code" class="form-control check_req " value="{{ request()->route('id') ? $get_data->mrp_type_code : $last_code}}" readonly="readonly" autocomplete="off" required>
				<span id="order_numbers" style="color:red;font-weight: bold;"></span>
		   </div>        
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="fname" class="">Description:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="description" name="description" class="form-control check_req " value="{{ request()->route('id') ? $get_data->description : ''}}" required>
		   </div>        
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="fname" class="">Abbreviation:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="abbreviation" name="abbreviation" class="form-control check_req " value="{{ request()->route('id') ? $get_data->abbreviation : ''}}" required>
				<input autocomplete="off"  type="hidden" id="updated_id" name="updated_id" class="form-control check_req " value="{{ request()->route('id') ? $get_data->id : ''}}" >
		   </div>        
	   </div>
		 
	   
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="" class="">Status:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<select class="mb-2 form-control check_req" name="status" id="status" required>  
					@if(request()->route('id')) 												
					<option></option>
						<option {{ $get_data->status == 'Active' ? 'selected' : '' }} value ="Active">Active</option>
						<option {{ $get_data->status == 'Inactive' ? 'selected' : '' }} value ="Inactive">Inactive</option>
					@else 
						<option></option>
						<option value ="Active">Active</option>
					<option value ="Inactive">Inactive</option> 				 
					@endif	 			 
					</select>
				</div>
				</div> 
				</div>	 
		
			 <div class="full-width-box text-center">
				@if(request()->route('id'))
				<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1" >Update</button> 
				@else
				<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1">Save</button> 
				@endif
				<a href="{{route('mrp_type_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
				</div>      
	   </div>      <!--row-->
	  </form> 
	   </div>         
	  </div>     
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 
