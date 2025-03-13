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
	 </div> <!--page-title-icon-->
	 
	    <div> View Trading Center</div>
	</div> <!--page-title-heading-->
	
	    <div class="page-title-actions"> 
	     <div class="d-inline-block dropdown">
	      <a href="{{route('trading_center_list')}}" class="mt-3 btn btn-primary btn-lg"> 
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
		 </div>
	    </div> 
   </div> <!--page-title-wrapper-->
  </div>  <!--app-page-title-->          
					 
		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	      <div class="main-card mb-3 card">
		   <div class="card-body">
		    <form  class="" >
		     <div class="form-row"> 
		      <div class="col-md-4">
		       <div class="position-relative form-group">
		        <label for="trading_center_code" class="ml-2 font-weight-bold">Trading Center Code
		       </label><input maxlength="30" name="trading_center_code" id="trading_center_code" placeholder="" type="text" value="{{$get_data->trading_center_code}}" readonly="readonly" class="form-control" autocomplete="off"  >
	         </div>
		    </div> 
											
		<div class="col-md-4">
		 <div class="position-relative form-group">
			<label for="trading_name" class="ml-2 font-weight-bold">Trading Name</label>			
			<input maxlength="100" name="trading_name" id="trading_name" placeholder="" type="text" value="{{$get_data->trading_name}}" class="form-control" autocomplete="off" readonly>
		  </div>
		</div>
											
		<div class="col-md-4">
		  <div class="position-relative form-group">
			<label for="route_code" class="ml-2 font-weight-bold">Route Code</label>
			<input maxlength="100" name="route_code" id="route_code" placeholder="" type="text" value="{{$get_data->route_code}}"  class="form-control" autocomplete="off" readonly>
			</div>
		  </div>
		</div>
											
		<div class="form-row">
	     <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="status" class="ml-2 font-weight-bold">Status</label>
		    <input class="mb-2 form-control" name="status" id="status" value="{{ucfirst($get_data->status)}}" readonly >  
		   </div>
		  </div> 
	     </div> 
	    </div>      <!--card-body-->
	   </form>  
	  </div>      <!--main-card mb-3 card-->
	 </div>      <!--tab-pane tabs-animation fade show active-->
	</div>     <!--tab-content-->
   </div>   <!--app-main__inner-->
 @include('theme_layout/footer')