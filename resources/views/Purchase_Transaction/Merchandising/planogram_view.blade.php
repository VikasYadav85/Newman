@php
 $shelf_display1='';
@endphp  
@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">               
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	    
		<div>View Planogram		   
		</div>
	</div>
	
		<div class="page-title-actions">                                
		 <div class="d-inline-block dropdown">
		  <a href="{{route('planogram_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>                                  
		 </div>
		</div>
   </div>
 </div> 
 
		<div class="tab-content">
		 @if(request()->route('id'))
		  @php
			$shelf_display1=explode(",",$get_data->shelf_display_name);
		  @endphp	
		@endif
		  <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		   <div class="main-card mb-3 card">
		    <div class="card-body">
            <form class="">

	        <div class="form-row">

			<div class="col-md-4">
			<div class="position-relative form-group">
			<label for="planogram_code" class="font-weight-bold ml-2">Planogram </label>
			<input readonly="readonly" name="planogram_code" id="planogram_code" placeholder="" value="{{$get_data->planogram_code}} - {{$get_data->planogram_name}}" type="text" class="form-control">
			</div>
		    </div>
			  
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="valid_from" class="font-weight-bold ml-2">Valid From</label>
		   <input readonly="readonly" name="valid_from" id="valid_from" placeholder="" value="{{$get_data->valid_from}}" type="text" class="form-control"></div>
		</div> 

		<div class="col-md-4">
		<div class="position-relative form-group">
		  	<label for="valid_to" class="font-weight-bold ml-2">Valid To</label>
		   	<input readonly="readonly" name="valid_to" id="valid_to" placeholder="" value="{{$get_data->valid_to}}" type="text" class="form-control">
		</div>
		</div>

		</div> <!--form-row-->

		<div class="form-row">
		 
		 
		<div class="col-md-4">
		  <div class="position-relative form-group">
		  <label for="shelf_display" class="font-weight-bold ml-2">Shelf Display</label>
		   <input readonly="readonly" class="mb-2 form-control" name="shelf_display" id="shelf_display" value="{{$shelf_display}}"> 
	      </div>
         </div>

		
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		   	<label for="customer" class="font-weight-bold ml-2">Customer</label></br>
		    <!-- <input readonly="readonly" class="mb-2 form-control" name="customer" id="customer" value="">  -->
			<!-- Button trigger modal -->
			<button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#exampleModal">
			View Customer
			</button>
		  </div>
	    </div>
	
		<!-- Modal -->
		<div class="modal modal-centered fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top:130px;" ;>
		<div class="modal-dialog">
			<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Customer</h5>
				<button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
			</div>
			<div class="modal-body">
				<table style="width: 100%;" id="example" class="table table-hover table-striped table-bordered">
				<thead>
				<tr>                                    
				<th class="text-left">Customer</th>
				<th class="text-left">Contact No.</th>
				<th class="text-left">Email</th>                           
				</tr>
				</thead>
				<tbody>
				@foreach($customers as $customer) 
				
					<tr>
					<td class="font-weight-bold  text-dark text-left">{{($customer->customer_code)}} - {{ucfirst($customer->customer_name)}}</td>
					<td class="font-weight-bold  text-dark text-left">{{ucfirst($customer->contact_no)}}</td>
					<td class="font-weight-bold  text-dark text-left">{{ucfirst($customer->email)}}</td>  			
					</tr>   

				@endforeach                               
				</tbody>
				</table>
			</div>
			</div>
		</div>
		</div>
		


		<div class="col-md-4">
		<div class="position-relative form-group">
		<label for="user_profile_pic" class="ml-2 font-weight-bold">Before </label>
		<a href="{{asset('storage/app/'.$get_data->planogram_image1)}}" data-lightbox="mygallery">
		<img src="{{asset('storage/app/'.$get_data->planogram_image1)}}" alt="" height="80px" width="70px" class="ml-5"></a>
		</div>
		</div>

		</div> <!--form-row-->

		<div class="form-row">



		<div class="col-md-4">
		<div class="position-relative form-group">
		<label for="user_profile_pic" class="ml-2 font-weight-bold">After </label>
		<a href="{{asset('storage/app/'.$get_data->planogram_image2)}}" data-lightbox="mygallery">
		<img src="{{asset('storage/app/'.$get_data->planogram_image2)}}" alt="" height="80px" width="70px" class="ml-5"></a> 
		</div>
		</div>
		 
		<div class="col-md-4">
		 	<div class="position-relative form-group">
		  	<label for="status" class="font-weight-bold ml-2">Status</label>
		   	<input readonly="readonly" class="mb-2 form-control" name="status" id="status" value="{{$get_data->status}}">
		  	</div>
		</div>

	    </div> <!--form-row-->  
       
		</form>

      </div> <!--card-body-->
      </div> <!--card-body-->
     </div>  <!--main-card mb-3 card-->                          
    </div> <!--tab-pane tabs-animation fade show active-->                        
   </div> <!--tab-content-->
@include('theme_layout/footer')