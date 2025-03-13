@include('theme_layout/header')
@include('theme_layout/nav')	
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
       
		<div>View Sales Area  
		</div>
	</div> <!--page-title-heading-->
	
		<div class="page-title-actions"> 
		 <div class="d-inline-block dropdown">
	      <a href="{{route('sales_area_list')}}" class="mt-3 btn btn-primary btn-lg">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
		 </div>
	    </div>  
   </div>     <!--page-title-wrapper-->
 </div>    <!--app-page-title-->       

        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
	       <div class="card-body">
		    <form class="">
		     <div class="form-row"> 
	          <div class="col-md-4">
		       <div class="position-relative form-group">
	            <label for="warehouse" class="font-weight-bold mb-2">Sales Area </label>
				<input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_data->sales_area_code}} - {{$get_data->sales_area_name}}"  class="form-control">
	          </div>
	        </div>
									
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="warehouse" class="font-weight-bold mb-2">Warehouse</label>
		  <input readonly="readonly" name="warehouse_id" id="warehouse" value="{{$get_data->warehouse_code}} - {{$get_data->warehouse_name}}" type="text" class="form-control">
	     </div>
	    </div>
        <div class="col-md-4">
	      <div class="position-relative form-group">
	      <label for="warehouse" class="font-weight-bold mb-2">Region</label>
		   <input readonly="readonly" name="region_id" id="region_name" value="{{$get_data->region_code}} - {{$get_data->region_name}}" type="text" class="form-control">
	      </div>
	    </div>		
       </div>   <!--form-row-->

	    <div class="form-row"> 
	    <div class="col-md-4">
	     <div class="position-relative form-group">
	      <label for="warehouse" class="font-weight-bold mb-2"> Sub Region</label>
		   <input readonly="readonly" name="region_id" id="region_name" value="{{$get_data->sub_region_code}} - {{$get_data->sub_region_name}}" type="text" class="form-control">
	      </div>
	    </div>
	
	    <div class="col-md-4">
	     <div class="position-relative form-group">
	      <label for="warehouse" class="font-weight-bold mb-2"> Status</label>
		  <input readonly="readonly" name="status" id="region_name" value="{{$get_data->status}}" type="text" class="form-control"></div>
	     </div>
        </div> <!--form-row-->
       </form>
      </div> <!--card-body-->
     </div> <!--main-card mb-3 card-->
    </div> <!--tab-pane tabs-animation fade show active-->
   </div> <!--tab-content-->
  </div> <!--app-main__inner-->
 @include('theme_layout/footer')
</div> <!--app-main__outer-->