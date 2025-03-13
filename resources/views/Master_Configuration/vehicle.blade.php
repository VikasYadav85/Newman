@include('theme_layout/header')
@include('theme_layout/nav')
	     
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
      
        <div>  
		 {{ request()->route('id') ? 'Edit ' : 'Add ' }}
		 Vehicle
        </div>
    </div> <!--page-title-heading-->

	    <div class="page-title-actions">
	     <div class="d-inline-block dropdown">
	      <a href="{{route('vehicle_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
	     </div>
	    </div> 
   </div> <!--page-title-wrapper-->
  </div>  <!--app-page-title-->           
					 
        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
	       <div class="card-body">
		    <form id="" class="" onsubmit="return checkForm(this);" action="{{ route('vehicle_store') }}" method="post">
		     {{ csrf_field() }}
		      <div class="form-row">
		       <div class="col-md-4">
		        <div class="position-relative form-group">
	             <label class="font-weight-bold mb-2" for="vehicle" class="">Vehicle Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input  maxlength="10" class="mb-2 form-control" name="vehicle" id="vehicle" value="{{$last_code}}" autocomplete="off" readonly required > 
	            </div>
	           </div>
				
	    <div class="col-md-4">
	     <div class="position-relative form-group">
	      <label class="font-weight-bold mb-2" for="vehicle_number" class="">Vehicle Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input  maxlength="120"  name="vehicle_number" id="vehicle_number"  type="text" class="form-control" value="{{ request()->route('id') ? ucfirst($get_data->vehicle_number) : '' }}" autocomplete="off" required >
	     </div>
	    </div>
			
			 <div class="col-md-4">
	      <div class="position-relative form-group">
	       <label class="font-weight-bold mb-2" for="brand" class="">Vehicle Brand<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><select class="mb-2 form-control" name="brand" id="brand" required> 
		    @if(request()->route('id')) 
		      @foreach($brand as $vehicletypename)
		       <option {{$get_data->brand == $vehicletypename->id ? 'selected' : '' }} value ="{{$vehicletypename->id}}">{{$vehicletypename->vehicle_brand_code}} - {{$vehicletypename->vehicle_brand_name}}</option>
			  @endforeach 
			@else 
				<option value=""> </option>
			  @foreach($brand as $vehicletypename)
				<option value ="{{$vehicletypename->id}}">{{$vehicletypename->vehicle_brand_code}} - {{$vehicletypename->vehicle_brand_name}}</option>
			  @endforeach
			@endif 
		   </select>
		  </div> <!--position-relative form-group-->
		 </div> <!--col-md-4-->
				
	    
       </div> <!--form-row-->
	  
										
        <div class="form-row">
         <div class="col-md-4">
	      <div class="position-relative form-group">
	       <label class="font-weight-bold mb-2" for="type" class="">Vehicle Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><select class="mb-2 form-control" name="type" id="type" required> 
		    @if(request()->route('id')) 
		      @foreach($vehicletype as $vehicletypename)
		       <option {{$get_data->type == $vehicletypename->id ? 'selected' : '' }} value ="{{$vehicletypename->id}}">{{$vehicletypename->vehicle_type_code}} - {{ucfirst($vehicletypename->vehicle_type_name)}}</option>
			  @endforeach 
			@else 
				<option value=""> </option>
			  @foreach($vehicletype as $vehicletypename)
				<option value ="{{$vehicletypename->id}}">{{$vehicletypename->vehicle_type_code}} - {{ucfirst($vehicletypename->vehicle_type_name)}}</option>
			  @endforeach
			@endif 
		   </select>
		  </div> <!--position-relative form-group-->
		 </div> <!--col-md-4-->
	
	    <div class="col-md-4">
	     <div class="position-relative form-group">
	      <label class="font-weight-bold mb-2" for="capacity" class="">Vehicle Capacity (Kgs)<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input  maxlength="120" name="capacity" id="capacity"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->capacity : '' }}" autocomplete="off" required onkeypress="return isNumber(event);">
		 </div>
	   </div>
	   <input type="hidden" id="updated_id" value="{{ request()->route('id') ? $get_data->id : '' }}" >
        <div class="col-md-4">
	     <div class="position-relative form-group"><label class="font-weight-bold mb-2" for="vehicle_owner" class="">Vehicle Owner<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select class="mb-2 form-control" name="vehicle_owner" id="vehicle_owner" required > 
		   @if(request()->route('id')) 
			<option> </option>
			<option {{ $get_data->vehicle_owner == 'company' ? 'selected' : '' }} value ="company">Company</option>
			<option {{ $get_data->vehicle_owner == 'distributor' ? 'selected' : '' }} value="distributor">Distributor</option>
			<option {{ $get_data->vehicle_owner == 'company ' ? 'selected' : '' }} value="company ">Third Party </option>
		
		   @else 
			<option> </option>
			<option value ="company">Company</option>
			<option value="distributor">Distributor</option> 
			<option value="third">Third Party</option>
			
		   @endif	
		  </select> 
		 <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
	    </div>
       </div> <!--col-md-4-->
      </div> <!--form-row-->
	  
	  <div class="form-row">
	   <div class="col-md-4">
	    <div class="position-relative form-group">
	     <label class="font-weight-bold mb-2" for="vehicle_chechis_number" class="">Vehicle Chassis Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input  maxlength="120" name="vehicle_chechis_number" id="vehicle_chechis_number"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->vehicle_chechis_number : '' }}" autocomplete="off" required >
		</div>
	   </div>
	   
	   <div class="col-md-4">
	    <div class="position-relative form-group">
	     <label class="font-weight-bold mb-2" for="tank_capacity" class="">Tank Capacity (Ltr)<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input  maxlength="120" name="tank_capacity" id="tank_capacity"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->tank_capacity : '' }}" autocomplete="off" required >
		</div>
	  </div>
	   
	   <div class="col-md-4">
	    <div class="position-relative form-group">
	     <label class="font-weight-bold mb-2" for="vehicle_mileage" class="">Vehicle Mileage (L/Km)<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input  maxlength="120" name="vehicle_mileage" id="vehicle_mileage"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->vehicle_mileage : '' }}" autocomplete="off" required >
		</div>
	  </div>
	  </div> <!--form-row-->

        <div class="form-row">
		  <div class="col-md-4">
		<div class="position-relative form-group">
		 
		   <label  class="font-weight-bold mb-2" for="outlet" class=""> Warehouse<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		   </label>
		   
		   <select class="mb-2 form-control outlet" name="warehouse_id" id="warehouse_name" required >  
			
		   </select>  
		    @if(request()->route('id')) 
				<input  maxlength="20" type="hidden" class="mb-2 form-control" autocomplete="off" name="erp_asset_code" id="warehouse_edit" value="{{ $get_data->warehouse_id  }}"   > 
			@endif
		</div>       <!--position-relative form-group-->
	   </div>       <!--form-group row"-->
         
											
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label class="font-weight-bold mb-2" for="erp_asset_code" class="">Erp Asset Code</label><input  maxlength="20" class="mb-2 form-control" autocomplete="off" name="erp_asset_code" id="erp_asset_code" value="{{ request()->route('id') ? $get_data->erp_asset_code : '' }}"  readonly  > 
		 </div>
	    </div>
		
        <div class="col-md-4">
		 <div class="position-relative form-group"><label for="status" class="mb-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select class="mb-2 form-control" name="status" id="status" required > 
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
	     </div> <!--position-relative form-group-->
        </div> <!--col-md-4-->
       </div> <!--form-row-->
									
	    <div class="full-width-box text-center">
	      @if(request()->route('id'))
	       <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg"> Update</button>
	      @else 
	       <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
	      @endif
	        <a href="{{route('vehicle_list')}}" class="mt-3 btn btn-secondary ml-2 btn-lg">Cancel</a>
	    </div> <!--form-row-->
          </form> 
         </div> <!--card-body-->
        </div> <!--main-card mb-3 card-->
       </div> <!--tab-pane tabs-animation fade show active-->
      </div> <!--tab-content-->
     </div> <!--app-main__inner-->
   @include('theme_layout/footer') 
 </div> <!--app-main__outer-->
<script>
 var jq = $.noConflict();
 function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
  }
$(document).ready(function(){
	 $('#type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#vehicle_owner').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#warehouse_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#brand').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

$("#vehicle_owner").change(function(){
			var vehicle_owner= $('#vehicle_owner').val();
			var warehouse=0;
			get_owner_warehouse(vehicle_owner,warehouse);
	});
	@if(request()->route('id'))
		
	      var vehicle_owner= $('#vehicle_owner').val();
	      var warehouse= $('#warehouse_edit').val();
			
			get_owner_warehouse(vehicle_owner,warehouse);
	@endif
	
	  function get_owner_warehouse(vehicle_owner,warehouse){
	    jq.ajax({
         url: "{{ URL('get_owner_warehouse_list/') }}" +"/" +vehicle_owner+"/" +warehouse,
         type:"GET",
         success:function(respons){
			 
            jq('#warehouse_namea').html(respons);
		  
			$('#warehouse_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#warehouse_name')[0].sumo.reload();
          
         }
        });
       }


	//    
	   $("#vehicle_owner").change(function(){
		var  vehicle_owner=$('#vehicle_owner').val();
	 
		jq.ajax({
         url: "{{ URL('get_owner_warehouse_company/') }}" +"/" +vehicle_owner,
         type:"GET",
         success:function(respons){
            jq('#warehouse_name').html(respons);
			$('#warehouse_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#warehouse_name')[0].sumo.reload();
          
         }
        });
       });

// 

//update 

//    
	//    $("#vehicle_owner").change(function(){
		var  vehicle_owner=$('#vehicle_owner').val();
		var  updated_id=$('#updated_id').val();
	 
		jq.ajax({
         url: "{{ URL('get_owner_warehouse_updated_id/') }}" +"/" +vehicle_owner+"/"+updated_id,
         type:"GET",
         success:function(respons){
            jq('#warehouse_name').html(respons);
			$('#warehouse_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#warehouse_name')[0].sumo.reload();
          
         }
        });
    //    });

// 

// 


});
</script>  