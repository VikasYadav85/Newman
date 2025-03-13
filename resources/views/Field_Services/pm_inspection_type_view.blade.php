@include('theme_layout/header')
@include('theme_layout/nav')	
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
       
		<div>View PM Inspection Type
		</div>
	</div> <!--page-title-heading-->
	
		<div class="page-title-actions"> 
		 <div class="d-inline-block dropdown">
	      <a href="{{route('pm_inspection_type_list')}}" class="mt-3 btn btn-primary btn-lg">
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
	            <label for="warehouse" class="font-weight-bold mb-2">Inspection Code </label>
				<input readonly="readonly" name="sales_area_code" id="sales_area_code" value="{{$get_data->inspection_code}}"  class="form-control">
	          </div>
	        </div>
									
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="warehouse" class="font-weight-bold mb-2">Description</label>
		  <input readonly="readonly" name="warehouse_id" id="warehouse" value="{{$get_data->description}}" type="text" class="form-control">
	     </div>
	    </div>
        <div class="col-md-4">
	      <div class="position-relative form-group">
	      <label for="warehouse" class="font-weight-bold mb-2">Status</label>
		    <select class="mb-2 form-control" name="status" id="status" readonly required > 
                        <option value="">   </option>
                        <option {{$get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
                        <option {{$get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
                       
                </select>
	      </div>
	    </div>		
       </div>   <!--form-row-->
       </form>
      </div> <!--card-body-->
     </div> <!--main-card mb-3 card-->
    </div> <!--tab-pane tabs-animation fade show active-->
   </div> <!--tab-content-->
  </div> <!--app-main__inner-->
 @include('theme_layout/footer')
</div> <!--app-main__outer-->