@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
   <div class="app-page-title">
	<div class="page-title-wrapper">
	 <div class="page-title-heading">
	   
          <div>View Outlet  
          </div>
    </div> <!--page-title-heading-->
	
          <div class="page-title-actions"> 
           <div class="d-inline-block dropdown">
		    <a href="{{route('outlet_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
           </div>
          </div>
	</div> <!--page-title-wrapper-->
   </div> <!--app-page-title-->            
					 
		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body">
			<form class="">
			 <div class="form-row">
			  <div class="col-md-4">
			   <div class="position-relative form-group">
			   <label for="outlet_code" class="ml-2 font-weight-bold">Outlet Code</label><input readonly="readonly" name="outlet_code" id="outlet_code" placeholder="" value="{{$get_data->outlet_code}} - {{$get_data->outlet_name}}" type= "text" class="form-control">
		     </div>
		  </div>  
  
		<div class="col-md-4">
		  <div class="position-relative form-group">
			<label for="contact_persion" class="ml-2 font-weight-bold">Contact Person</label><input readonly="readonly" name="contact_persion" id="contact_persion" placeholder="" value="{{$get_data->contact_persion}}" type="text" class="form-control"></div>
		  </div> 
		 
		  <div class="col-md-4">
			 <div class="position-relative form-group">
			 <label for="contact_number" class="ml-2 font-weight-bold">Contact Number</label><input readonly="readonly" name="contact_number" id="contact_number" placeholder="" value="{{$get_data->contact_number}}" type="text" class="form-control">
		  </div>
		</div> 
		
		<div class="col-md-4">
		  <div class="position-relative form-group">
			<label for="country" class="ml-2 font-weight-bold">Country</label><input readonly="readonly" name="country" id="country1" placeholder="" value="{{$get_data->country_code}} - {{$get_data->country_name}}" type="text" class="form-control">
		  </div>
		</div> 
	
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="city" class="ml-2 font-weight-bold">City</label><input readonly="readonly" class="mb-2 form-control" placeholder=""  value="{{$get_data->city_code}} - {{$get_data->city_name}}" id="city"> 
		 </div>
		</div>
	  
		 <div class="col-md-4">
		  <div class="position-relative form-group">
		  <label for="address" class="ml-2 font-weight-bold">Address</label><input readonly="readonly" name="address" id="address" placeholder="" value="{{$get_data->address}}" type="text" class="form-control">
		 </div>
		</div>
												  
		<div class="col-md-4">
		 <div class="position-relative form-group">   
		  <label for="distibutor" class="ml-2 font-weight-bold">Distributor</label><input readonly="readonly" name="distibutor" id="distibutor" placeholder=" " value="{{$get_data->customer_code}} - {{$get_data->customer_name}}" type="text" class="form-control">
		 </div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="warehouse_name" class="ml-2 font-weight-bold">Warehouse </label><input readonly="readonly" name="warehouse_name" id="warehouse_name" placeholder=" " value="{{$get_data->warehouse_code}} - {{$get_data->warehouse_name}}" type="text" class="form-control">
		 </div>
		</div>
		 
		<div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="status" class="ml-2 font-weight-bold">Status</label><input readonly="readonly" class="mb-2 form-control" name="status" placeholder="" value="{{$get_data->status}}" id="status"> 
		  </div>
		 </div> 
		</div>    <!--form-row-->
	   </form>
	  </div>    <!--card-body-->
	 </div>     <!--main-card mb-3 card-->
	</div>     <!--tab-pane tabs-animation fade show active-->
   </div>      <!--tab-content-->
  </div>    <!--app-main__inner-->
 @include('theme_layout/footer')
</div>    <!--app-main__outer-->