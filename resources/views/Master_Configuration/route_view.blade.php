@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
         <div>  					 
	      View Route
		 </div> 
    </div> <!--page-title-heading-->
	
        <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a href="{{route('route_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
         </div>
        </div> 
   </div> <!--page-title-wrapper-->
  </div>  <!--app-page-title-->          
					 
        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	      <div class="main-card mb-3 card">
	       <div class="card-body">
		    <form   class="" >
		     <div class="form-row">
		      <div class="col-md-4">
		       <div class="position-relative form-group">
	            <label class="font-weight-bold mb-2" for="route_code" class="font-weight-bold mb-2">Route Code</label><input  maxlength="20" class="mb-2 form-control" name="route_code" id="route_code"  value="{{$get_data->route_code}} - {{ucfirst($get_data->route_name)}}" readonly> 
	           </div>
	         </div> 
	   
											
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="route_description" class="font-weight-bold mb-2">Route Description </label><input  maxlength="120" name="route_description" id="route_description" type="text" class="form-control" value="{{ucfirst($get_data->route_description)}}" readonly></div>
	     </div>
		 
		 <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="sales_area_name" class="font-weight-bold mb-2">Sales Area </label><input name="sales_area_id" id="sales_area_name" type="text" class="form-control" value="{{ucfirst($get_data->sales_area_code)}} - {{ucfirst($get_data->sales_area_name)}}" readonly >
	      </div>
	     </div>
	    
        <div class="col-md-4">
	     <div class="position-relative form-group">
	      <label class="font-weight-bold mb-2" for="warehouse_name" class="font-weight-bold mb-2">Warehouse </label><input name="warehouse_id" id="warehouse_name"  type="text" class="form-control"  value="{{ucfirst($get_data->warehouse_code)}} - {{ucfirst($get_data->warehouse_name)}}"  readonly> 
	     </div>
	    </div>
		
        <div class="col-md-4">
	     <div class="position-relative form-group">
	      <label class="font-weight-bold mb-2" for="warehouse_name" class="font-weight-bold mb-2">Region </label><input name="warehouse_id" id="warehouse_name"  type="text" class="form-control"  value="{{ucfirst($get_data->region_code)}} - {{ucfirst($get_data->region_name)}}"  readonly> 
	     </div>
	    </div>
		
        <div class="col-md-4">
	     <div class="position-relative form-group">
	      <label class="font-weight-bold mb-2" for="warehouse_name" class="font-weight-bold mb-2">Sub Region </label><input name="warehouse_id" id="warehouse_name"  type="text" class="form-control"  value="{{ucfirst($get_data->sub_region_code)}} - {{ucfirst($get_data->sub_region_name)}}"  readonly> 
	     </div>
	    </div>

	
	    <div class="col-md-4">
         <div class="position-relative form-group">
	      <label class="font-weight-bold mb-2" for="vehicle_number" class="font-weight-bold mb-2">Vehicle  </label><input name="vehicle_id" id="vehicle_number"  type="text" class="form-control"  value="{{$get_data->vehicle_code}} - {{$get_data->vehicle_number}}"  readonly>
		 </div>
	   </div>
	   <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="status" class="ml-2 font-weight-bold">Status</label>
		    <input class="mb-2 form-control" name="status" id="status" value="{{ucfirst($get_data->status)}}" readonly >  
	      </div>
	     </div> 
      </div>      <!--form-row-->
										  
         
       </form>
	  </div>    <!--card-body-->
	 </div>    <!--main-card mb-3 card-->
    </div>   <!--tab-pane tabs-animation fade show active-->
   </div>    <!--tab-content-->
   </div>    <!--tab-content-->
   
 @include('theme_layout/footer')  