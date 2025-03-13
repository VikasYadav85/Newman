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
			Warehouse 
		   </div> 
           </div>
		 <div class="page-title-actions"> 
          <div class="d-inline-block dropdown">
		<a href="{{route('warehouse_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
      </div>
    </div>  
  </div>
</div>    
        
		<div class="tab-content">
          <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
             <div class="main-card mb-3 card">
               <div class="card-body">
                 <form id="" class="" action="{{ route('warehouse_store') }}" method="post">
				  {{ csrf_field() }}
                   <div class="form-row">
					<div class="col-md-4">
                     <div class="position-relative form-group">
                       <label class="font-weight-bold ml-2" for="warehouse_code" class="">Warehouse Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                       <input  maxlength="10" name="warehouse_code" id="warehouse_code" type="text" autocomplete="off" class="form-control" value="{{$last_code}}" readonly required>
					 </div>
                    </div> 
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="warehouse_name" class="">Warehouse Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <input autocomplete="off" maxlength="120" name="warehouse_name" id="warehouse_name"  placeholder=" " type="text" class="form-control" value="{{ request()->route('id') ? $get_data->warehouse_name : '' }}" required > 
						  <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
						  
					   </div>
					   
                    </div>
			@if(request()->route('id')) 		
				@if($get_data->id!='1')	
					<div class="col-md-4">
                     <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Warehouse Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					   <select class="mb-2 form-control" name="warehouse_type" id="warehouse_type" {{request()->route('id') ?  'disabled':''}} required > 
					   
							<option> </option>
							<option {{ $get_data->warehouse_type == '4' ? 'selected' : '' }} value ="4">Sub Warehouse</option>
							<option {{ $get_data->warehouse_type == '1' ? 'selected' : '' }} value ="1">Distibutor Warehouse</option>
							<option {{ $get_data->warehouse_type == '2' ? 'selected' : '' }} value="2">Route Warehouse</option> 
							<option {{ $get_data->warehouse_type == '3' ? 'selected' : '' }} value="3">Branch/Outlet Warehouse</option> 
					   
					 </select> 
					 <input readonly type="hidden" name="warehouse_type" id="hidden_warehouse_type" value="{{request()->route('id') ? $get_data->warehouse_type :''}}" class="form-control" />
					</div>
                    </div>
				  @else
					
					 <input readonly type="hidden" name="warehouse_type" id="hidden_warehouse_type" value="{{request()->route('id') ? $get_data->warehouse_type :''}}" class="form-control" />
					
			    @endif
				@else
					<div class="col-md-4">
                     <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Warehouse Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					   <select class="mb-2 form-control" name="warehouse_type" id="warehouse_type" {{request()->route('id') ?  'disabled':''}} required > 
					   
							<option> </option>
							<option  value ="4">Sub Warehouse</option>
							<option  value ="1">Distributor  Warehouse</option>
							<option  value="2">Route Warehouse</option> 
							<option  value="3">Branch/Outlet Warehouse</option> 
					   
					  </select> 
					 <input readonly type="hidden" name="warehouse_type" id="hidden_warehouse_type" value="{{request()->route('id') ? $get_data->warehouse_type :''}}" class="form-control" />
					</div>
                    </div>
					
				
           @endif			
				<!-- for edit time company warehouse-->		
				    @if(request()->route('id')) 
					<!-- for company warehouse-->	
					@if($get_data->id!='1')		
					<!-- for all distibutor warehouse warehouse-->	
				
                  <!-- when it is route warehouse-->
                     @if($get_data->warehouse_type=='2' || $get_data->warehouse_type=='3')
					
	     
		 
	<!-- show and hide based on warehouse type -->	
     @if($get_data->warehouse_type=='2' || $get_data->warehouse_type=='3')	
	 
       <div  id="distibutor_warehouse_div"  class="col-md-4">
        <div  class="position-relative form-group"><label  class="font-weight-bold ml-2" for="customer_type" class=""> Warehouse
			</label>
			<select  disabled class="mb-2 form-control" name="" id="distibutor_warehouse"> 
				@if($get_data->warehouse_type=='2')
				 	@foreach($distibutor_warehouse as $distibutor_warehouse)
					 <option {{$get_data->route_warehouse == $distibutor_warehouse->id ? 'selected' : '' }} value   ="{{$distibutor_warehouse->id}}">{{$distibutor_warehouse->warehouse_code}} - {{$distibutor_warehouse->warehouse_name}}</option>
					@endforeach 
				 @else
				    @foreach($distibutor_warehouse as $distibutor_warehouse)

					 <option {{$get_data->outlet_warehouse == $distibutor_warehouse->id ? 'selected' : '' }} value   ="{{$distibutor_warehouse->id}}">{{$distibutor_warehouse->warehouse_code}} - {{$distibutor_warehouse->warehouse_name}}</option>
					 
					@endforeach 
				 
				 @endif
			 </select>
  			<input name="distibutor_warehouse_route" id=" " value="{{ request()->route('id') ? $get_data->route_warehouse : '' }}" type="hidden"> 
 		 	<input name="distibutor_warehouse_outlet" id=" " value="{{ request()->route('id') ? $get_data->outlet_warehouse : '' }}" type="hidden"> 
   
		   </div>		  
		</div>
		 
      @else
	 
		<div  id="distibutor_warehouse_div"  class="col-md-4">
        <div  class="position-relative form-group"><label  class="font-weight-bold ml-2" for="customer_type" class=""> Warehouse
			</label>
			<select  disabled class="mb-2 form-control" name="distibutor_warehouse" id="distibutor_warehouse"> 
				 	@foreach($distibutor_warehouse as $distibutor_warehouse)
					 <option {{$get_data->outlet_warehouse == $distibutor_warehouse->id ? 'selected' : '' }} value   ="{{$distibutor_warehouse->id}}">{{$distibutor_warehouse->warehouse_code}} - {{$distibutor_warehouse->warehouse_name}}</option>
					@endforeach 
			 </select>
			  </div>		  
		 </div>
		 
      @endif 
	   
	  <div id="region_div" class="col-md-4">
           <div class="position-relative form-group">
             <label class="font-weight-bold ml-2" for="region" class="">Region</label>
			 @if(request()->route('id')) 
		    <select class="mb-2 form-control" name="region_route" id="w_region_route" > 
    	   </select> 
		  <input name="" id="hidden_region_route" value="{{ request()->route('id') ? $get_data->region : '' }}" type="hidden"> 
		    <input readonly type="hidden" name="" id="hidden_route" value="{{ request()->route('id') ? $get_data->route : '' }}" class="form-control" /> 
		   <input readonly type="hidden" name="" id="hidden_outlet" value="{{ request()->route('id') ? $get_data->outlet : '' }}" class="form-control" />  
		  @endif
		  </div>
         </div> 

	     <div id="suberegion_div" class="col-md-4">
          <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="sub_region" class="">Sub Region</label>
		    @if(request()->route('id')) 
		    <select class="mb-2 form-control" name="sub_region_route" id="w_sub_region_route" >  
		    </select> 
		   <input name="" id="hidden_sub_region_route" value="{{ request()->route('id') ? $get_data->sub_region : '' }}" type="hidden"> 
		  @endif 
	  </div>
     </div>	   
	  <!--   	
   <div  id="distibutor_edit_div" class="col-md-4">
          <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="contact_no" class="">Distributor4</label>
		    <input readonly type="text" name="route_sub_region" id="route_sub_region" value="{{ $get_data1[0]->customer_code}} - {{ $get_data1[0]->customer_name}}" class="form-control" />
	   	</div>
   </div>
   <div  id="routeregion_div" class="col-md-4">
          <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="contact_no" class="">Region4</label>
		    <input readonly type="text" name="contact_no" id="route_region" value="{{ $get_data1[0]->region_code}} - {{ $get_data1[0]->region_name}}" class="form-control" />
			
			<input readonly type="hidden" name="hidden_region_id" id="hidden_region_id" value="{{ request()->route('id') ? $get_data->region :''}}" class="form-control" />
			
			<input readonly type="hidden" name="hidden_route_id" id="hidden_route_id" value="{{request()->route('id') ? $get_data->route:''}}" class="form-control" />
			
			<input readonly type="hidden" name="hidden_distibutor_id" id="hidden_distibutor_id" value="{{request()->route('id') ? $get_data->distributor:''}}" class="form-control" />
			
			<input readonly type="hidden" name="hidden_sub_region_id" id="hidden_sub_region_id" value="{{request()->route('id') ? $get_data->sub_region:''}}" class="form-control" />
			
			<input readonly type="hidden" name="hidden_route" id="hidden_route_id" value="{{$get_data->route}}" class="form-control" />
			<input readonly type="hidden" name="hidden_outlet" id="hidden_outlet_id" value="{{$get_data->outlet}}" class="form-control" />
			
			<input readonly type="hidden" name="hidden_warehouse_id" id="hidden_warehouse_id" value="{{$get_data->route_warehouse}}" class="form-control" />
			<input readonly type="hidden" name="hidden_outlet_warehouse_id" id="hidden_outlet_warehouse_id" value="{{$get_data->outlet_warehouse}}" class="form-control" />
			
			
	   	</div>
       </div>
	-->
  
  <!-- 	 
   <div  id="routsuberegion_div" class="col-md-4">
          <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="contact_no" class="">Sub Region4</label>
		    <input readonly type="text" name="route_sub_region" id="route_sub_region" value="{{ $get_data1[0]->sub_region_code}} - {{ $get_data1[0]->sub_region_name}}" class="form-control" />
	   	</div>
   </div>
   -->
   <!-- checking route warehouse or outlet warehouse -->
     @if($get_data->warehouse_type=='2') 
	   <div id="rout_div" class="col-md-4">
			  <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="contact_no" class="">Route </label>
			  @if(request()->route('id')) 
		    <select class="mb-2 form-control" name="route" id="w_route" >  
		    </select> 
			@else
				<select class="mb-2 form-control" name="route" id="route"  > 
				</select>
				@endif
			</div>
			<div id="check_route_exist_alert" style="display:none" class="alert alert-danger" role="alert">This Rout Is Allready Exist! </div>
	   </div>   
     @else
		 
	    <div id="outlet_div" class="col-md-4">
			  <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="contact_no" class="">Outlet </label>
			  @if(request()->route('id')) 
		    <select class="mb-2 form-control" name="outlet" id="w_outlet" >  
		    </select> 
			@else
				<select class="mb-2 form-control" name="outlet" id="outlet"  > 
				</select>
				@endif
			</div>
			 <div id="check_outlet_exist_alert" style="display:none" class="alert alert-danger" role="alert">This Outlet Is Allready Exist! </div>
	    </div>  
		 
	 @endif
   <!-- end outlet and route edit-->
   @else 
  <!-- start distibutor-->

      @if($get_data->warehouse_type=='1')
        <div id="distibutor_div" class="col-md-4">
			<div  class="position-relative form-group"><label  class="font-weight-bold ml-2" for="customer_type" class="">Distributor
			</label>
			   <select  class="mb-2 form-control" name="distributor" id="distributor"  {{request()->route('id') ?  'disabled':''}} >
			         @foreach($customer_type as $customer_typename)
					  <option {{$get_data->distributor == $customer_typename->id ? 'selected' : '' }} value   ="{{$customer_typename->id}}">{{$customer_typename->customer_code}} - {{$customer_typename->customer_name}}</option>
				  	 @endforeach 
			    </select> 
					<input readonly type="hidden" name="distributor" id="hidden_warehouse_type" value="{{request()->route('id') ? $get_data->distributor :''}}" class="form-control" />
			 </div>
		 </div>	   
       @endif
	
	   @if($get_data->warehouse_type=='4')
	    <div  class="col-md-4">
           <div class="position-relative form-group">
             <label class="font-weight-bold ml-2" for="region" class="">Region</label>

			 @if(request()->route('id')) 
		    <select class="mb-2 form-control" name="region_visible[]" id="w_region1" multiple> 
			
    	   </select> 
		  <input name="w_region" id="w_region" value="{{ request()->route('id') ? $get_data->region : '' }}" type="hidden"> 
		  @endif
		  </div>
         </div>

	     <div  class="col-md-4">
          <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="sub_region" class="">Sub Region</label>
		    @if(request()->route('id')) 
		    <select class="mb-2 form-control" name="sub_region_visible[]" id="w_sub_region1" multiple>  
		    </select> 
		   <input name="w_subregion" id="w_sub_region" value="{{ request()->route('id') ? $get_data->sub_region : '' }}" type="hidden"> 
		  @endif 
	  </div>
     </div>	   
    @else
	
	<div id="region_div" class="col-md-4">
           <div class="position-relative form-group">
             <label class="font-weight-bold ml-2" for="region" class="">Region</label>
			 @if(request()->route('id')) 
		    <select class="mb-2 form-control" name="region_visible[]" id="w_region1" multiple> 
    	   </select> 
		  <input name="w_region" id="w_region" value="{{ request()->route('id') ? $get_data->region : '' }}" type="hidden"> 
		  @endif
		  </div>
         </div>

	     <div id="suberegion_div" class="col-md-4">
          <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="sub_region" class="">Sub Region</label>
		    @if(request()->route('id')) 
		    <select class="mb-2 form-control" name="sub_region_visible[]" id="w_sub_region1" multiple>  
		    </select> 
		   <input name="w_subregion" id="w_sub_region" value="{{ request()->route('id') ? $get_data->sub_region : '' }}" type="hidden"> 
		  @endif 
	  </div>
     </div>	  



	@endif
  @endif<!-- end   distibutor warehouse-->		
	   
  @endif<!-- end for edit time warehouse-->	
		<!-- end for company warehouse-->									  
@else
	<!-- for Add -->
       <!-- Distibutor add start -->	 
	   
		<div id="distibutor_div" class="col-md-4" style="display:none">
			<div  class="position-relative form-group"><label  class="font-weight-bold ml-2" for="customer_type" class="">Distributor 
			</label>
			<select  class="mb-2 form-control" name="distributor" id="distributor" > 
				 <option> </option>
					 @foreach($customer_type as $customer_typename)
                      <option value ="{{$customer_typename->id}}">{{$customer_typename->customer_code}} - {{$customer_typename->customer_name}}</option>
					@endforeach
                     
			</select>
					
		  </div>
		 </div>
		 

		  <div style="display:none" id="region_div" class="col-md-4">
           <div class="position-relative form-group">
             <label class="font-weight-bold ml-2" for="region" class="">Region</label>
			 <select class="mb-2 form-control" name="region_visible[]" id="region_visible" multiple></select> 
			 
			 	<input readonly type="hidden" name="region" id="region" value="" class="form-control" />
			</div>
       </div>
	   
   <div style="display:none" id="suberegion_div" class="col-md-4">
      <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="sub_region" class="">Sub Region</label>
	  <select class="mb-2 form-control" name="sub_region_visible[]" id="subregionadd_visible" multiple></select> 
     </div>
  </div> 
	<!-- Distibutor add End -->	 
	<!--outlet and route Warehouse  add --> 
       <div style="display:none" id="distibutor_warehouse_div"  class="col-md-4">
        <div  class="position-relative form-group"><label  class="font-weight-bold ml-2" for="customer_type" class=""> Warehouse
			</label>
			     <select  class="mb-2 form-control" name="distibutor_warehouse" id="distibutor_warehouse"> 
				  <option value=""> </option>
					 @foreach($distibutor_warehouse as $distibutor_warehouse)
                      <option value ="{{$distibutor_warehouse->id}}">{{$distibutor_warehouse->warehouse_code}} - {{$distibutor_warehouse->warehouse_name}}</option>
					@endforeach 
			     </select>
				
			<div id="check_distibutor_distibutor_exist_alert" style="display:none" class="alert alert-danger" role="alert">Distributor Warehouse is not Exist! </div>
		  </div> 
		</div>  
		<!-- 
	   <div style="display:none" id="routdistibutor_div" class="col-md-4">
          <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="contact_no" class="">Distributor3</label>
		  <input readonly type="text" name="route_distibutor" id="route_distibutor" value="" class="form-control" />
	   	</div>
       </div>
 
	   <div style="display:none" id="routeregion_div" class="col-md-4">
          <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="contact_no" class="">Region3</label>
		    <input readonly type="text" name="contact_no" id="route_region" value="" class="form-control" /> 
			<input readonly type="hidden" name="hidden_region_id" id="hidden_region_id" value="" class="form-control" /> 
			<input readonly type="hidden" name="hidden_route_id" id="hidden_route_id" value="" class="form-control" />
			<input readonly type="hidden" name="hidden_distibutor_id" id="hidden_distibutor_id" value="" class="form-control" /> 
			<input readonly type="hidden" name="hidden_sub_region_id" id="hidden_sub_region_id" value="" class="form-control" /> 
			<input readonly type="text" name="route_distibutor" id="route_distibutor" value="" class="form-control" />
	      </div>
        </div> 
    
         <div style="display:none" id="routsuberegion_div" class="col-md-4">
            <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="contact_no" class="">Sub Region3</label>
		     <input readonly type="text" name="route_sub_region" id="route_sub_region" value="" class="form-control" />
	    	</div>
         </div>
         -->
		 
         <div style="display:none" id="routeregion_div" class="col-md-4">
           <div class="position-relative form-group">
             <label class="font-weight-bold ml-2" for="region" class="">Region</label>
			 <select class="mb-2 form-control" name="region_route" id="region_route" > 
			 </select>  
			   
			</div>
         </div>
	   
		 <div style="display:none" id="routsuberegion_div" class="col-md-4">
		   <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="sub_region" class="">Sub Region</label>
		     <select class="mb-2 form-control" name="sub_region_route" id="subregionadd_route" > 
		     </select> 
		  </div>
		 </div>
   
   <!-- show and hide based on warehouse type -->	 
     <div style="display:none" id="rout_div" class="col-md-4">
          <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="contact_no" class="">Route </label>
		    <select class="mb-2 form-control" name="route" id="route"  > 
			<option volue=""> </option>
		    </select>
	   	</div>
		<div id="check_route_exist_alert" style="display:none" class="alert alert-danger" role="alert">This Route Is Allready Exist! </div>
     </div>
   
     <div style="display:none" id="outlet_div" class="col-md-4">
          <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="contact_no" class="">Outlet </label>
		    <select class="mb-2 form-control" name="outlet" id="outlet"  > 
		    </select>
	   	</div>
		<div id="check_outlet_exist_alert" style="display:none" class="alert alert-danger" role="alert">This Outlet Is Allready Exist! </div>
     </div>
   
	<!--outlet and route Warehouse  End -->	
  @endif 	
    <div class="col-md-4">
     <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="address_customer" class=""> Address<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	    <input  maxlength="120" name="address_customer" id="address_customer" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->address : '' }}" autocomplete="off" required>
		<input readonly type="hidden" name="route_distibutor" id="customers"  value="{{ request()->route('id') ? $get_data->distributor : '' }}" class="form-control" />
	</div>
   </div> 
	
	  <div class="col-md-4">
         <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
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
		</div>
     </div>
  </div>   
		<div class="text-center full-width-box">
			@if(request()->route('id'))
			<button class="mt-3 btn btn-primary btn-lg">Update</button>
			@else 
				<button id="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
			@endif			
			<a href="{{route('warehouse_list')}}" class="mt-3 btn btn-danger btn-secondary ml-2  btn-lg">Cancel</a>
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
   jq(document).ready(function(){ 
  $('#warehouse_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
  $('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
  $('#distibutor_warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
  $('#region_visible').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
  $('#subregionadd_visible').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
  $('#w_region1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
  $('#w_sub_region1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
  $('#subregionadd_route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
  $('#region_route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
   
  
	   var updated_id =  jq('#updated_id').val();
		  if(updated_id!='')
		  {
		    var hidden_outlet_warehouse_id =  jq('#hidden_outlet_warehouse_id').val();
		    var hidden_warehouse_id =  jq('#hidden_warehouse_id').val();
            var hidden_outlet_id =  jq('#hidden_outlet_id').val();
            var hidden_route_id =  jq('#hidden_route_id').val();
              
              getwarehouse_route(hidden_warehouse_id,hidden_route_id);			  
              get_distibutor_outlet(hidden_outlet_warehouse_id,hidden_outlet_id);			  
		  }

		  <?php if(request()->route('id')!='') 
	  {
		  ?> 
		 <?php if($get_data->warehouse_type=='4'){
			?> 
	      var distributor =  0;
          <?php }
		   else
		   { ?>
		  var distributor =  jq('#distributor').val();
		  <?php } ?>
		   var w_region =  jq('#w_region').val(); 
		   var w_sub_region =  jq('#w_sub_region').val(); 
		 
		   get_region_edit( w_region,distributor);
		   get_sub_region_edit(w_sub_region,w_region);

		   var distibutor_warehouse =  jq('#distibutor_warehouse').val();
		   var hidden_outlet =  jq('#hidden_outlet').val(); 
		   var hidden_route =  jq('#hidden_route').val(); 
		   var hidden_sub_region_route =  jq('#hidden_sub_region_route').val(); 
		   var hidden_region_route =  jq('#hidden_region_route').val(); 
 
		   get_region_subregion_route_edit(distibutor_warehouse,hidden_region_route);
		   get_subregion_route_edit(hidden_region_route,hidden_sub_region_route);
		   getwarehouse_route_edit(distibutor_warehouse,hidden_route);
		   get_distibutor_outlet_edit(distibutor_warehouse,hidden_outlet); 
	  <?php
	   }
	   ?> 
	    $("#w_region_route").change(function(){
		     var w_region_route =  jq('#w_region_route').val();  
			 var w_sub_region_route = 0;
			 get_subregion_route_edit(w_region_route,w_sub_region_route);
		});
      
       $("#w_region1").change(function(){
		     var w_region =  jq('#w_region1').val();  
			 var w_sub_region = 0;
		   get_sub_region_edit(w_sub_region,w_region);
		});
	   
		var region = '';
	   $("#region").change(function(){
		 var region =  jq('#region').val();
		 var subregion ='0';
		//alert(region);
        get_sub_region(region, subregion); 
     });
	  
	   $("#distributor").change(function(){ 
		   var distributor =  jq('#distributor').val(); 
		   get_region_subregion(distributor); 
     });

	 $("#region_visible").change(function(){ 
		   var region_visibles =  jq('#region_visible').val(); 
		   get_subregion( region_visibles); 
     });
	 
	 $("#route").change(function(){ 
		   var route =  jq('#route').val();
		   check_route_exist(route); 
      });
	 
	 $("#outlet").change(function(){ 
		   var outlet =  jq('#outlet').val();
		   check_outlet_exist(outlet); 
     });
	 //outlet warehouse change dropdown 

	 
	  
	   $("#distibutor_warehouse").change(function(){ 
		   var distibutor_warehouse =  jq('#distibutor_warehouse').val(); 
		     
		   getwarehouse_custmer_route(distibutor_warehouse);
		   get_region_subregion_route(distibutor_warehouse);
		   getwarehouse_route(distibutor_warehouse);
		   get_distibutor_outlet(distibutor_warehouse);
     });

	 $("#region_route").change(function(){ 
		   var region_routes =  jq('#region_route').val(); 
		   get_subregion_route(region_routes); 
     });
	//  
	// 
	 $("#warehouse_type").change(function(){ 
		 var warehouse_type =  jq('#warehouse_type').val();
		 jq("#hidden_warehouse_type").val(warehouse_type);
		 jq("#warehouse_type").attr('disabled', 'disabled');
	     if(warehouse_type=='4')
		 {
			
			get_sub_warehouse_region();
			 jq("#outlet_div").hide();  
			 jq("#rout_div").hide();
			 jq("#routeregion_div").hide();
			 jq("#routsuberegion_div").hide();
             jq("#distibutor_div").hide();
			 jq("#region_div").show();
			 jq("#suberegion_div").show();
			 jq("#distibutor_warehouse_div").hide();
		 }
		 else if(warehouse_type=='1')
		 {
			 jq("#outlet_div").hide(); 
             jq("#distibutor_div").show();
			 jq("#region_div").show();
			 jq("#suberegion_div").show();
			 jq("#distibutor_warehouse_div").hide();
			 jq("#rout_div").hide();
			 jq("#routeregion_div").hide();
			 jq("#routsuberegion_div").hide();
		 }
		 else if(warehouse_type=='2')
		 {
			jq("#outlet_div").hide();  
			 jq("#rout_div").show();
			 jq("#routeregion_div").show();
			 jq("#routsuberegion_div").show();
             jq("#distibutor_div").hide();
			 jq("#region_div").hide();
			 jq("#suberegion_div").hide();
			 jq("#distibutor_warehouse_div").show();
		 }

		 
		else if(warehouse_type=='3')
		 {
			jq("#outlet_div").show();  
			 jq("#rout_div").hide();
			 jq("#routeregion_div").show();
			 jq("#routsuberegion_div").show();
             jq("#distibutor_div").hide();
			 jq("#region_div").hide();
			 jq("#suberegion_div").hide();
			 jq("#distibutor_warehouse_div").show();
		 }			
         else{
	
			jq("#outlet_div").hide(); 
             jq("#distibutor_div").show();
			 jq("#region_div").show();
			 jq("#suberegion_div").show();
			 jq("#distibutor_warehouse_div").show();
			 jq("#rout_div").hide();
			 jq("#routeregion_div").hide();
			 jq("#routsuberegion_div").hide();
			}	 
        });
	  
	   function check_route_exist(route)
     {
		 //alert(region);
		 jq.ajax({
		      url: "{{ URL('check_route_exist') }}" +"/" + route,
              type:"GET",
          success:function(respons)
          {
            if(respons)
			{
			   if(parseInt(respons)>0)
			   {
				    jq('#check_route_exist_alert').show();
					document.getElementById("submit").disabled = true;
			   }
			   else
			   {
				   jq('#check_route_exist_alert').hide();
					document.getElementById("submit").disabled = false;
			   }   
			}
         
          }
       });
     }
	 
	 function check_outlet_exist(outlet)
     {
		 
		 jq.ajax({
		      url: "{{ URL('check_outlet_exist') }}" +"/" + outlet,
              type:"GET",
          success:function(respons)
          {
            if(respons)
			{
			   if(parseInt(respons)>0)
			   {
				    jq('#check_outlet_exist_alert').show();
					document.getElementById("submit").disabled = true;
			   }
			   else
			   {
				   jq('#check_outlet_exist_alert').hide();
					document.getElementById("submit").disabled = false;
			   }   
			}
         
          }
       });
     }
	 
	
	function getwarehouse_route(distibutor_warehouse)
    	 {
		 //alert(distibutor_warehouse);
		 jq.ajax({
		      url: "{{ URL('getwarehouse_route') }}" +"/" + distibutor_warehouse,
              type:"GET",
          success:function(respons)
          {
            if(respons)
			{
			   jq('#route').html(respons);
			    $('#route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#route')[0].sumo.reload(); 
			}
         
          }
       });
     }  

	 function getwarehouse_custmer_route(distibutor_warehouse)
     {
		// alert(distibutor_warehouse);
		 jq.ajax({
		      url: "{{ URL('getwarehouse_custmer_route') }}" +"/" + distibutor_warehouse,
              type:"GET",
          success:function(respons)
          {
            if(respons)
			{
				jq('#customers').val(respons);
				//alert(respons);
			  // jq('#customers').html(respons); 
			}
         
          }
       });
     }  

	 function get_region_subregion_route(distibutor_warehouse){ 
			jq.ajax({
			url: "{{ URL('get_region_subregion_route/') }}"+"/" +distibutor_warehouse,       
			type:"GET",
			success:function(respons){ 
					if(respons){
					
						jq('#region_route').html(respons);
						$('#region_route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#region_route')[0].sumo.reload(); 
					}
				}
			});
			} 

	 function get_subregion_route(region_routes){ 
			jq.ajax({
			url: "{{ URL('get_distibutor_subregion_route/') }}"+"/" +region_routes,       
			type:"GET",
			success:function(respons){
			
					if(respons){
					
						jq('#subregionadd_route').html(respons);
						$('#subregionadd_route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#subregionadd_route')[0].sumo.reload(); 
					}
				}
			});
			} 
	 
	 function get_region_subregion(distibutor){ 
			jq.ajax({
			url: "{{ URL('get_distibutor_region_subregion/') }}"+"/" +distibutor,       
			type:"GET",
			success:function(respons){ 
					if(respons){
					
						jq('#region_visible').html(respons);
						$('#region_visible').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#region_visible')[0].sumo.reload(); 
					}
				}
			});
			} 
	function get_sub_warehouse_region(){ 
		
		jq.ajax({
		url: "{{ URL('/get_region_sub_warehouse') }}",       
		type:"GET",
		success:function(respons){ 
				if(respons){
				
					jq('#region_visible').html(respons);
					$('#region_visible').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
					$('#region_visible')[0].sumo.reload(); 
				}
			}
		});
		} 
			
	 function get_subregion(region_visibles){ 
			jq.ajax({
			url: "{{ URL('get_distibutor_subregion/') }}"+"/" +region_visibles,       
			type:"GET",
			success:function(respons){
			
					if(respons){
					
						jq('#subregionadd_visible').html(respons);
						$('#subregionadd_visible').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#subregionadd_visible')[0].sumo.reload(); 
					}
				}
			});
			} 
	 
	 function get_region_edit( w_region, distibutor){ 
			jq.ajax({
			url: "{{ URL('get_distibuoters_region_edit/') }}"+"/" +w_region+"/"+distibutor,       
			type:"GET",
			success:function(respons){
			
					if(respons){
					
						jq('#w_region1').html(respons);
						$('#w_region1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#w_region1')[0].sumo.reload(); 
					}
				}
			});
			} 

	 function get_sub_region_edit(w_sub_region,w_region){ 
			jq.ajax({
			url: "{{ URL('get_distibuoters_sub_region_edit/') }}"+"/" +w_sub_region+"/"+w_region,       
			type:"GET",
			success:function(respons){
			
					if(respons){
					
						jq('#w_sub_region1').html(respons);
						$('#w_sub_region1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#w_sub_region1')[0].sumo.reload(); 
					}
				}
			});
			} 

	 function get_distibutor_outlet(distibutor_warehouse)
     {
		 //alert(region);
		 jq.ajax({
		      url: "{{ URL('getwarehouse_outlet') }}" +"/" + distibutor_warehouse,
              type:"GET",
          success:function(respons)
          {
            if(respons)
			{
			    jq('#outlet').html(respons);  
                 $('#outlet').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#outlet')[0].sumo.reload();			  
			}
         
          }
       });
     } 
	 	//edit in route and outlet      
		 
	 function getwarehouse_route_edit(distibutor_warehouse , hidden_route)
    	 {
		 //alert(distibutor_warehouse);
		 jq.ajax({
		      url: "{{ URL('getwarehouse_route_edit') }}" +"/" + distibutor_warehouse+"/"+hidden_route,
              type:"GET",
          success:function(respons)
          {
            if(respons)
			{
			   jq('#w_route').html(respons);
			    $('#w_route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#w_route')[0].sumo.reload(); 
			}
         
          }
       });
     }  

	 function get_region_subregion_route_edit(distibutor_warehouse,hidden_region_route){ 
			jq.ajax({
			url: "{{ URL('get_region_subregion_route_edit/') }}"+"/" +distibutor_warehouse+"/"+hidden_region_route,       
			type:"GET",
			success:function(respons){ 
					if(respons){
					
						jq('#w_region_route').html(respons);
						$('#w_region_route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#w_region_route')[0].sumo.reload(); 
					}
				}
			});
			} 

	 function get_subregion_route_edit(w_region_route,hidden_sub_region_route){ 
			jq.ajax({
			url: "{{ URL('get_distibutor_subregion_route_edit/') }}"+"/" +w_region_route+"/"+hidden_sub_region_route,      
			type:"GET",
			success:function(respons){
			
					if(respons){
					
						jq('#w_sub_region_route').html(respons);
						$('#w_sub_region_route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#w_sub_region_route')[0].sumo.reload(); 
					}
				}
			});
			} 

		 function get_distibutor_outlet_edit(distibutor_warehouse,hidden_outlet)
    		 {
				//alert(region);
				jq.ajax({
					url: "{{ URL('getwarehouse_outlet_edit') }}" +"/" + distibutor_warehouse+"/"+hidden_outlet,
					type:"GET",
				success:function(respons)
				{
					if(respons)
					{
						jq('#w_outlet').html(respons);  
						$('#w_outlet').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#w_outlet')[0].sumo.reload();			  
					}
				
				}
			});
			} 
			//end for route and outlet
	   
   });
    
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.sumoselect/3.1.6/jquery.sumoselect.min.js"></script>
<script type="text/javascript">
	  jq(document).ready(function(){
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

});
	</script>

   
                

