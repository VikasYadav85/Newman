@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.swal2-popup{
	display: grid;
    width: 403px;
    height: 278px;
  margin-right: 70%; 
} 
</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">  
            <div> Spare Part Master View </div> 
           </div> 
		 <div class="page-title-actions"> 
           <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
		  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>
        </div>  
       </div>
      </div>   
     <br> 
        
	<div class="tab-content">
	 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	  <div class="main-card mb-3 card">
	   <div class="card-body">  
	    <div class="card-header card-header-tab-animation">
		 <ul class="nav nav-justified">
		  <li class="nav-item">
		   <a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Spare Details</a></li>
		    <li class="nav-item">
		     <a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Spare Location</a></li>   
		</ul>
	   </div><!--card-header card-header-tab-animation-->
	   
		      <div class="card-body">
		        <div class="tab-content">  
				  <div class="tab-pane active" id="tab-eg115-0" role="tabpanel"> 
				    <div class="form-row"> 
				     <div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Spare Code </label>
                           <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->spare_code}} "  readonly>  
					   </div>   
                      </div>
					<div class="col-md-4">
                        <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Description</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->spare_name}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Serial Number</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->serial_number}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">UOM</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->unit_notation}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Unit Price</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->unit_price}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Manufacturer Code</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->manufacturer_code}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Manufacturer</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->manufacturer}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Link to Asset</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->asset_code}} - {{$get_data->asset_description}} "  readonly>  
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Upload Pic</label>
						  <a href="{{asset('storage/app/'.$get_data->upload_pic)}}" data-lightbox="mygallery">
							<img src="{{asset('storage/app/'.$get_data->upload_pic)}}" alt="" height="80px" width="70px" class="ml-5"></a>
                       <!--   <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->upload_pic}} "  readonly>  -->
					   </div>   
                    </div>
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Status</label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->status}} "  readonly>  
					   </div>   
                    </div> 
				</div>   
			</div>   
   
    <div class="tab-pane" id="tab-eg115-1" role="tabpanel"> 
     <div class="form-row">
	  <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="location" class="">Location</label>
		   <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->location_name}} "  readonly>
		  <!--  <input autocomplete="off" required name="location" id="location" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->location : '' }}"  >   -->
	    </div>  
	  </div>
	 <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="bin_number" class="">Bin/Rack Number</label>
		  <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->bin_description}} "  readonly>
	   </div>  
	</div>
	 <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="mininum_order_qty" class="">Minimum Order Qty.</label>
		 <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->mininum_order_qty}} "  readonly>
	   </div>  
	</div>
	 <div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="safety_stock_qty" class="">Safety Stock Qty.</label>
		 <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->safety_stock_qty}} "  readonly> 
	   </div>  
	</div>
	     <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2" for="available_stock" class="">Available Stock</label>
		     <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control" value="{{$get_data->available_stock}} "  readonly> 
		   </div>  
		  </div> 
		 </div>
		</div> 
	   </div>  
	  </div>  
	 </div>   
    </div>
   </div>  
  </div>   
 </div> 
  @include('theme_layout/footer')
				 
 <script> 
 
	 var jq = $.noConflict();
	  function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
	 
	    jq(document).ready(function(){
			 jq("#back").click(function(){
		   window.history.back();
	   })
			
	$('#asset_class_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#uom_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#location').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
   });
 
 </script>
   
                

