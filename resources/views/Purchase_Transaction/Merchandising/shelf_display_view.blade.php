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
      
	 
	    <div>View Shelf Display	   
	   </div>
    </div> <!--page-title-heading-->
	
        <div class="page-title-actions">                                
	     <div class="d-inline-block dropdown">
	      <a href="{{route('shelf_display_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
		   <i class="fa fa-arrow-left fa-w-20"></i> Back</a>                                  
	     </div>
        </div>
       </div> <!--page-title-wrapper-->
     </div> <!--app-page-title-->
	 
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
				<label for="name" class="font-weight-bold ml-2">Shelf Name</label>
				<input readonly="readonly" name="name" id="name" placeholder="" value="{{$get_data->name}}" type="text" class="form-control"></div>
			</div>
			
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="valid_from" class="font-weight-bold ml-2">Valid From</label>
		   <input readonly="readonly" name="valid_from" id="valid_from" placeholder="" value="{{date('d-m-Y',strtotime($get_data->valid_from))}}" type="text" class="form-control"></div>
		 </div>  
		 
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="valid_to" class="font-weight-bold ml-2">Valid To</label>
		   <input readonly="readonly" name="valid_to" id="valid_to" placeholder="" value="{{date('d-m-Y',strtotime($get_data->valid_to))}}" type="text" class="form-control"></div>
		 </div>											
	    </div>		
		
	    <div class="form-row">
		 <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="height" class="font-weight-bold ml-2">Height(CM)</label>
		    <input readonly="readonly" name="height" id="height" placeholder="" value="{{$get_data->height}}" type="text" class="form-control"></div>
		   </div>
		   
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="width" class="ml-2 font-weight-bold">Width(CM)</label>
		   <input class="mb-2 form-control" name="width"value="{{$get_data->width}}" id="width" readonly> 
		  </div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
		   <label for="depth" class="font-weight-bold ml-2">Depth(CM)</label>
		   <input readonly="readonly" class="mb-2 form-control" name="depth" id="depth" value="{{$get_data->depth}}" > 
		  </div>
		</div> 
	   </div> <!--form-row-->
	   
	    <div class="form-row">
		 <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="capacity" class="font-weight-bold ml-2">Capacity(Pcs)</label>
		    <input readonly="readonly" class="mb-2 form-control" name="capacity" id="capacity" value="{{$get_data->capacity}}"> 
		  </div>
	     </div>
		 
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="region" class="font-weight-bold ml-2">Region</label>
		   <input readonly="readonly" class="mb-2 form-control" name="region" id="region" value="{{$get_data->region_code}} - {{$get_data->region_name}} "> 
		 </div>
	    </div>
		
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="sub_region" class="font-weight-bold ml-2">Sub Region</label>
		   <input readonly="readonly" class="mb-2 form-control" name="sub_region" id="sub_region" value="{{$get_data->sub_region_code}} - {{$get_data->sub_region_name}}"> 
		 </div>
	    </div>
	   </div> <!--form-row-->
	   
	    <div class="form-row">
	  <div class="col-md-4">
			  <div class="position-relative form-group"><label for="" class="ml-2 font-weight-bold">Customer</label>
			  <input maxlength="15" name="customer" id="customer" placeholder="" type="text" value="{{$customer_code}} - {{$customer_name}}"  readonly="readonly" class="form-control" ></div>
		    </div>
		   
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="font-weight-bold ml-2">Status</label>
		   <input readonly="readonly" class="mb-2 form-control" name="status" id="status" value="{{ucfirst($get_data->status)}}">
		 </div>
	    </div>
	   </div> <!--form-row-->
      </form>
     </div> <!--card-body-->
    </div> <!--main-card mb-3 card-->                           
   </div> <!--tab-pane tabs-animation fade show active-->                        
  </div> <!--tab-content-->
  </div> <!--tab-content-->
 @include('theme_layout/footer')