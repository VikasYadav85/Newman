@php
 $customer1='';
@endphp  
@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">               
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
       
		<div>View Asset	Tracking	   
		</div>
	</div> <!--page-title-heading-->
	
	    <div class="page-title-actions">                                
		 <div class="d-inline-block dropdown">
		   <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20">
	  </i> Back</a>                                  
		 </div>
	    </div>
   </div> <!--page-title-wrapper-->
  </div>   <!--app-page-title-->         
					 
		<div class="tab-content">
		 @if(request()->route('id'))
		  @php
			$customer1=explode(",",$get_data->customer);  
		  @endphp	
	     @endif
	      <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		   <div class="main-card mb-3 card">
		    <div class="card-body">
		     <form class="">
	          <div class="form-row">
		       <div class="col-md-4">
			  <div class="position-relative form-group">
			   <label for="asset_code" class="font-weight-bold ml-2">Asset Code</label><input readonly="readonly" name="asset_code" id="asset_code" placeholder="" value="{{$get_data->asset_code}}" type="text" class="form-control"></div>
		    </div>
			
        <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="asset_name" class="font-weight-bold ml-2">Asset Name</label><input readonly="readonly" name="asset_name" id="asset_name" placeholder="" value="{{$get_data->asset_name}}" type="text" class="form-control"></div>
	    </div>
		
        <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="asset_type" class="font-weight-bold ml-2">Asset Type</label><input readonly="readonly" name="asset_type" id="asset_type" placeholder="" value="{{$get_data->asset_type}}" type="text" class="form-control"></div>
	    </div>											
      </div>
	  
        <div class="form-row">
	     <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="asset_barcode" class="font-weight-bold ml-2">Asset Barcode</label><input readonly="readonly" class="mb-2 form-control" name="asset_barcode" id="asset_barcode" value="{{$get_data->asset_barcode}}"> 
		 </div>
	    </div>
		
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="serial_no" class="font-weight-bold ml-2">Serial Number</label><input readonly="readonly" class="mb-2 form-control" name="serial_no" id="serial_no" value="{{$get_data->serial_no}}"> 
		 </div>
	    </div>
		
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="image" class="font-weight-bold ml-2">Image</label>
		  <a href="{{asset('storage/app/'.$get_data->image)}}" data-lightbox="mygallery">
		  <img src="{{asset('storage/app/'.$get_data->image)}}" class="image hover gallery-image"  alt="" height="80px" width="70px" class="ml-4"></a> 
		 </div>
	    </div>
       </div> <!--form-row-->
	   
        <div class="form-row">
	     <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="longitude" class="font-weight-bold ml-2">Longitude</label><input readonly="readonly" class="mb-2 form-control" name="longitude" id="longitude" value="{{$get_data->longitude}}"> 
		  </div>
	    </div>
		
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="latitude" class="font-weight-bold ml-2">Latitude</label><input readonly="readonly" class="mb-2 form-control" name="latitude" id="latitude" value="{{$get_data->latitude}}"> 
		 </div>
	    </div>
		
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="valid_from" class="font-weight-bold ml-2">Valid From</label>
		  <input readonly="readonly" class="mb-2 form-control" name="valid_from" id="valid_from" value="{{$get_data->valid_from}}"> 
		 </div>
	    </div>
      </div> <!--form-row-->
	  
        <div class="form-row">
	     <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="valid_to" class="font-weight-bold ml-2">Valid To</label><input readonly="readonly" class="mb-2 form-control" name="valid_to" id="valid_to" value="{{date('d-m-Y',strtotime($get_data->valid_to))}}"> 
		  </div>
	     </div>
		 
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="region" class="font-weight-bold ml-2">Region</label><input readonly="readonly" class="mb-2 form-control" name="region" id="region" value="{{$get_data->region_code}} - {{$get_data->region_name}}"> 
		 </div>
	    </div>
		
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="sub_region" class="font-weight-bold ml-2">Sub Region</label>
		  <input readonly="readonly" class="mb-2 form-control" name="sub_region" id="sub_region" value="{{$get_data->sub_region_code}} - {{$get_data->sub_region_name}}"> 
		 </div>
	    </div>
       </div> <!--form-row-->
	   
        <div class="form-row">
	     <div class="col-md-4">
		  <div class="position-relative form-group"><label for="route" class="font-weight-bold ml-2">Route</label><input readonly="readonly" class="mb-2 form-control" name="route" id="route" value="{{$get_data->route_code}} - {{$get_data->route_name}}"> 
		 </div>
	    </div>
		
	   <div class="col-md-4">
		 <div class="position-relative form-group"><label for="customer" class="font-weight-bold ml-2">Customer</label>
		  <input readonly="readonly" class="mb-2 form-control" name="customer" id="customer_add" value="{{$get_data->customer_code}} - {{$get_data->customer_name}}"> 
		 </div>
	    </div>
		
		
	     <div class="col-md-4">
	      <div class="position-relative form-group"><label for="status" class="font-weight-bold ml-2">Status</label><input readonly="readonly" class="mb-2 form-control" name="status" id="status" value="{{$get_data->status}}">
	     </div>
	    </div>
       </div>   
      </form>
     </div> <!--card-body-->
    </div> <!--main-card mb-3 card-->                           
   </div>  <!--tab-pane tabs-animation fade show active-->                       
  </div>  <!--tab-content-->       
  </div>  <!--tab-content-->       
@include('theme_layout/footer')

<script>

   var jq = $.noConflict();
   jq(document).ready(function(){
	   jq("#back").click(function(){
		   window.history.back();
	   })
	     
   });
</script> 