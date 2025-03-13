@include('theme_layout/header')
@include('theme_layout/nav')	
<div class="app-main__outer"> 
 <div class="app-main__inner">
   <div class="app-page-title">
    <div class="page-title-wrapper">
     <div class="page-title-heading">
        
		<div>View Vehicle 
		</div>
	 </div>
	 
	    <div class="page-title-actions"> 
	     <div class="d-inline-block dropdown">
	      <a href="{{route('vehicle_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
         </div>
        </div>
   </div>
  </div>            
					 
        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
           <div class="card-body">
            <form class="">
	         <div class="form-row">
		      <div class="col-md-4">
		       <div class="position-relative form-group">
		        <label for="vehicle_number" class="font-weight-bold mb-2">Vehicle</label>			
				<input readonly="readonly" name="vehicle_number" id="vehicle_number" placeholder="Vehicle Number" value="{{$get_data->vehicle_code}} - {{ucfirst($get_data->vehicle_number)}}" type="text" class="form-control">
	           </div>
             </div>
		    <div class="col-md-4">
	       <div class="position-relative form-group">
		  <label for="vehicle_number" class="font-weight-bold mb-2">Vehicle Brand</label><input readonly="readonly" name="brand" id="brand" placeholder="" value="{{$get_data->vehicle_brand_code}} - {{ucfirst($get_data->vehicle_brand_name)}}" type="text" class="form-control">
		 </div>
	    </div>
		<div class="col-md-4">
	      <div class="position-relative form-group">
	       <label for="manufacturer" class="font-weight-bold mb-2">Vehicle Type</label><input readonly="readonly" name="vehicle_number" id="vehicle_number" placeholder="Manufacturer" value="{{$get_data->vehicle_type_code}} - {{ucfirst($get_data->vehicle_type_name)}}" type="text" class="form-control">
	     </div>
	    </div>
		</div>
		
		<div class="form-row"> 
		 <div class="col-md-4">
	      <div class="position-relative form-group">
		  <label for="capacity" class="font-weight-bold mb-2">Vehicle Capacity (Kgs)</label><input readonly="readonly" name="capacity" id="capacity" placeholder="Capacity" value="{{$get_data->capacity}}" type="text" class="form-control">
	      </div>
	     </div>
											
        <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="manufacturer" class="font-weight-bold mb-2">Vehicle Owner</label><input readonly="readonly" name="vehicle_number" id="vehicle_number" placeholder="Manufacturer" value="{{ucfirst($get_data->vehicle_owner)}}" type="text" class="form-control">
		 </div>
	    </div>
		<div class="col-md-4">
	     <div class="position-relative form-group">
	      <label class="font-weight-bold mb-2" for="vehicle_chechis_number" class="">Vehicle Chassis Number</label><input readonly="readonly" name="vehicle_chechis_number" id="vehicle_chechis_number"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->vehicle_chechis_number : '' }}">
		 </div>
		</div>
		</div>		
		<div class="form-row"> 
		 <div class="col-md-4">
	      <div class="position-relative form-group">
	       <label class="font-weight-bold mb-2" for="tank_capacity" class="">Tank Capacity (Ltr)</label><input  readonly="readonly" name="tank_capacity" id="tank_capacity"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->tank_capacity : '' }}">
		  </div>
	    </div>
	   
	    <div class="col-md-4">
	     <div class="position-relative form-group">
	      <label class="font-weight-bold mb-2" for="vehicle_mileage" class="">Vehicle Mileage (L/Km)</label><input  readonly="readonly" name="vehicle_mileage" id="vehicle_mileage"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->vehicle_mileage : '' }}">
		 </div>
	    </div>
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="warehouse_name" class="font-weight-bold mb-2">Warehouse </label><input readonly="readonly" name="vehicle_owner" id="vehicle_owner" placeholder="Vehicle Owner" value="{{$get_data->warehouse_code}} - {{ucfirst($get_data->warehouse_name)}}" type="text" class="form-control">
	     </div>
	    </div>
	  	</div>			
        <div class="form-row">
         <div class="col-md-4">
	      <div class="position-relative form-group">
	       <label for="erp_asset_code" class="">Erp Asset Code</label><input readonly="readonly" name="vehicle_owner" id="vehicle_owner"  value="{{$get_data->erp_asset_code}}" type="text" class="form-control">
	      </div>
	    </div> 
	
	     <div class="col-md-4">
	      <div class="position-relative form-group">
		   <label for="status" class="">Status</label><input readonly="readonly"  name="status" id="status" placeholder="status" value="{{ucfirst($get_data->status)}}" type="text" class="form-control">
		  </div>
	     </div>
	     </div>	 
	    </div>
       </div>
      </div>
     </form>
    </div>
   </div> <!--app-main__inner-->
  </div> <!--app-main__outer-->
 </div>
</div>
@include('theme_layout/footer')
</div> 