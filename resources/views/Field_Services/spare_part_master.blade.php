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
            <div>  
		   {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			 Spare Part Master    
		   </div> 
           </div>
		 <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>  
    </div>  
  </div>
</div>    
        
		<div class="tab-content">
          <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
             <div class="main-card mb-3 card">
               <div class="card-body">
                 <form id="" class="" action="{{ route('spare_part_master_store') }}" method="post" enctype="multipart/form-data">  
				  {{ csrf_field() }}
	 <div class="mb-3 card">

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
                          <label class="font-weight-bold ml-2" for="spare_code" class="">Spare Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <input autocomplete="off" required name="spare_code" id="spare_code" type="text" class="form-control check_req" value="{{request()->route('id') ? $get_data->spare_code : $last_code}}"  readonly> 
						 <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
					   </div>   
                    </div>
				   
				   <div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="spare_name" class="">Description<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <input autocomplete="off" required name="spare_name" id="spare_name" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->spare_name : '' }}"  > 
						 
					   </div>  
                    </div>
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="serial_number" class="">Serial Number</label>
                          <input autocomplete="off"  name="serial_number" id="serial_number" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->serial_number : '' }}"  > 
						 
					   </div>  
                    </div>
					
					<div class="col-md-4">
                     <div class="position-relative form-group">
                      <label class="font-weight-bold ml-2" for="uom_id" class="">UOM<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					   <select class="mb-2 form-control check_req" name="uom_id" id="uom_id" required >
					   @if(request()->route('id')) 
						    <option> </option> 
						 @foreach($uom_edit as $uom_edit)
						 <option {{$get_data->uom_id==$uom_edit->id ? 'selected': ''}} value="{{$uom_edit->id}}"> {{$uom_edit->unit_notation}}</option> 
						 @endforeach
					   @else
						 <option> </option> 
						 @foreach($uom as $uom)
						 <option value="{{$uom->id}}"> {{$uom->unit_notation}}</option> 
						 @endforeach
						 @endif
					   </select>
                         <!-- <input autocomplete="off" required name="uom_id" id="uom_id" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->uom_id : '' }}"  > -->
						 
					   </div>  
                    </div>
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="unit_price" class="">Unit Price</label>
                          <input autocomplete="off"  name="unit_price" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" id="unit_price" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->unit_price : '' }}"  > 
						 
					   </div>  
                    </div>
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="manufacturer_code" class="">Manufacturer Code</label>
                          <input autocomplete="off"  name="manufacturer_code" id="manufacturer_code" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->manufacturer_code : '' }}"  > 
						 
					   </div>  
                    </div>
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="manufacturer" class="">Manufacturer</label>
                          <input autocomplete="off"  name="manufacturer" id="manufacturer" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->manufacturer : '' }}"  > 
						 
					   </div>  
                    </div> 

					<div class="col-md-4">
					<div class="position-relative form-group">
						<label class="font-weight-bold ml-2" for="asset_description" class="">Link to Asset</label>
						<select class="mb-2 form-control" name="link_to_asset" id="link_to_asset"  >
							@if(request()->route('id')) 
								<option> </option> 
							@foreach($asset_links_edit as $asset_links_edit)
							<option {{$get_data->link_to_asset==$asset_links_edit->id ? 'selected': ''}} value="{{$asset_links_edit->id}}"> {{$asset_links_edit->asset_description}}</option> 
							@endforeach
						@else
							<option> </option> 
							@foreach($asset_links as $asset_links)
							<option value="{{$asset_links->id}}"> {{$asset_links->asset_code}} - {{$asset_links->asset_description}}</option> 
							@endforeach
							@endif
						</select> 
					</div>  
					</div>

		 @php
		 $img= request()->route('id');
		@endphp													
		 @if($img!='')
		 @if($get_data->upload_pic!='')
		  <div class="col-md-4">
		   <div class="position-relative form-group">
		    <label for="upload_pic" class="font-weight-bold ml-2">Before</label>
			 <a class="image-link" href="{{asset('storage/app/'.$get_data->upload_pic)}}" data-lightbox="mygallery">Show image</a>			
			  <input name="upload_pic" value="{{$get_data->upload_pic}}" id="upload_pic" placeholder="" type="file" class="form-control" autocomplete="off">
		    </div>
          </div>
		 @else
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
	      
	       <label class="font-weight-bold ml-2" for="upload_pic" class="">Before image is not uploaded</label>
	        <input  maxlength="250"  name="upload_pic" id="upload_pic" placeholder="" type="file" class="form-control" autocomplete="off">
		  </div>  
		 </div>
		 @endif
					@else
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="upload_pic" class="">Upload Pic</label>
                          <input autocomplete="off"  name="upload_pic" id="upload_pic" type="file" class="form-control" value="{{ request()->route('id') ? $get_data->upload_pic : '' }}"  > 
						 
					   </div>  
                    </div>
					@endif 
					<input autocomplete="off" maxlength="120" name="asset_class_id_edit" id="asset_class_id_edit"  type="hidden" class="form-control" value="{{ request()->route('id') ? $get_data->id : '' }}"  > 
				   
					 
	  <div class="col-md-4">
         <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<select class="mb-2 form-control check_req" name="status" id="status" required > 
			 @if(request()->route('id'))  
               <option> </option>
               <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
               <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option> 
			@else 
			 <option> </option>
             <option value ="active">Active</option>
             <option value="inactive">Inactive</option>
			@endif 
			</select>    
		</div>
     </div>
  </div>   
  </div>   
  
  
  <div class="tab-pane" id="tab-eg115-1" role="tabpanel"> 
   <div class="form-row">
	<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="location" class="">Location</label>
		   <select class="mb-2 form-control" name="location" id="location"  >
		    @if(request()->route('id')) 
				<option> </option> 
			 @foreach($location_edit as $location_edit)
			 <option {{$get_data->location==$location_edit->id ? 'selected': ''}} value="{{$location_edit->id}}"> {{$location_edit->location_name}}</option> 
			 @endforeach
		   @else
			 <option> </option> 
			 @foreach($location as $location)
			 <option value="{{$location->id}}"> {{$location->location_name}}</option> 
			 @endforeach
			 @endif
		   </select>
		<!--  <input autocomplete="off" required name="location" id="location" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->location : '' }}"  >   -->
	   </div>  
	</div>

	 

	  <div class="col-md-4">
		<div class="position-relative form-group">
		 <label for="bin_number" class="ml-2 font-weight-bold">Bin/Rack Number</label>
		 @if(request()->route('id')) 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
			  <input  name="bin_number" id="bin_number_edit" value="{{ request()->route('id') ? $get_data->bin_number: '' }}" type="hidden">			 
			<select class="mb-2 form-control check_req" name="bin_number" id="bin_number" > 
			</select>		                                                 
		  @else 
		<select class="mb-2 form-control check_req" name="bin_number" id="bin_number" > 
		</select>	
		@endif
		</div>
	  </div>

	 
		<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="mininum_order_qty" class="">Minimum Order Qty.</label>
		  <input autocomplete="off"  name="mininum_order_qty" id="mininum_order_qty" type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control" value="{{ request()->route('id') ? $get_data->mininum_order_qty : '' }}"  >  
	   </div>  
	</div>
		<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="safety_stock_qty" class="">Safety Stock Qty.</label>
		  <input autocomplete="off"  name="safety_stock_qty" id="safety_stock_qty" type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control" value="{{ request()->route('id') ? $get_data->safety_stock_qty : '' }}"  >  
	   </div>  
	</div>
	<div class="col-md-4">
	   <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="available_stock" class="">Available Stock</label>
		  <input autocomplete="off"  name="available_stock" id="available_stock" type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control" value="{{ request()->route('id') ? $get_data->available_stock : '' }}"  >  
	   </div>  
	</div>
  </div>
  </div> 
 
  </div>  
  </div>  
  </div>  
  
  
		<div class="full-width-box text-center">
			
				 @if(request()->route('id'))
				<button class="mt-3 btn btn-primary btn-lg submit2">Update</button>
				 @else
				 <button id="submit" class="mt-3 btn btn-primary btn-lg submit2">Save</button>
				 @endif				
				<a href="" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
		</div>
    </form>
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
			
			$(".submit2").click(function(){
	 var flag='';
	   jq('.check_req').each(function(){
		   var check=jq(this).val();
		   
        if(!check){
			flag=1;
           
		  
        } 
	  
    });
	
	if(flag==1){
		
		Swal.fire({
	   
	  icon: 'error',
	  title: 'Please Fill All Mandatory Fields',
	  showConfirmButton: false,
	
	  timer: 2000
		})
	}
	
  });
	 
	    jq(document).ready(function(){
			 jq("#back").click(function(){
		   window.history.back();
	   }) 
	$('#asset_class_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#uom_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#location').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#bin_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#link_to_asset').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

	 @if(request()->route('id')) 
        var location  = jq('#location').val(); 
        var bin_no_select  = jq('#bin_number_edit').val(); 
       // alert(location);
        get_bin_number(location,bin_no_select);
     
	 @endif 
	 
	 $("#location").change(function(){ 
        var location  = jq('#location').val(); 
        var bin_no_select  = 0; 
       // alert(location);
        get_bin_number(location,bin_no_select);
     });
	 
	 function get_bin_number(location,bin_no_select)
     {
		 // alert(locationv);
		 jq.ajax({
		      url: "{{ URL('get_bin_number/') }}" +"/" + location+"/"+bin_no_select,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#bin_number').html(respons);
				 $('#bin_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#bin_number')[0].sumo.reload();
			}
         
          }
       });

     }

	 
   });
 
 </script>
   
                

