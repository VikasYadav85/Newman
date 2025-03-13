@include('theme_layout/header')
@include('theme_layout/nav') 
<div class="app-main__outer"> 
<div class="app-main__inner">
 <div class="app-page-title">
  <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 
		<div>  
		 {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
		 Route
	    </div> 
	</div>
		
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a href="{{route('route_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
	 </div>
	</div> 
  </div>
 </div> <!--app-page-title-->            

    <div class="tab-content">
     <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	  <div class="main-card mb-3 card">
		<div class="card-body">
		 <form id="" class="" onsubmit="return checkForm(this);" action="{{ route('route_store') }}" method="post">
		  {{ csrf_field() }}
	       <div class="form-row">
	       <div class="col-md-4">
	       <div class="position-relative form-group">
	       <label class="font-weight-bold mb-2" for="route_code" class="">Route Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input  maxlength="20" class="mb-2 form-control" name="route_code" id="route_code"  value="{{$last_code}}" autocomplete="off"readonly required > 
	     </div>
	  </div> 

	<div class="col-md-4">
	  <div class="position-relative form-group">
	   <label class="font-weight-bold mb-2" for="route_name" class="">Route Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input  maxlength="120" name="route_name" id="route_name" value="{{ request()->route('id') ? $get_data->route_name : '' }}"  type="text" class="form-control" autocomplete="off" required > 
	   <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" autocomplete="off" type="hidden"> 
	  </div>
	</div>
	
	<div class="col-md-4">
	  <div class="position-relative form-group">
	  <label class="font-weight-bold mb-2" for="route_description" class="">Route Description<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label><input  maxlength="120" name="route_description" id="route_description" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->route_description : '' }}" autocomplete="off" required></div>
	  </div>
    </div> <!--form-row-->

	<div class="form-row"> 
	
	<!-- @if(count($distibutor)>1)
	<div class="col-md-4">
	  <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="sales_area_name" class="">Distributor<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><select name="distibutor" id="distibutor" type="text" class="form-control" required >
	   <option> </option>
	   @if(request()->route('id'))  
		 @foreach($distibutor as $distibutor)
		  <option {{$get_data->distibutor_id == $distibutor->id ? 'selected' : '' }} value ="{{$distibutor->id}}">{{$distibutor->customer_code}} - {{$distibutor->customer_name}}</option>
		 @endforeach 
		@else 
		 @foreach($distibutor as $distibutor)
            <option value="{{$distibutor->id}}">
             {{$distibutor->customer_code}} - {{$distibutor->customer_name}}
            </option>
             @endforeach     
          @endif 
	   </select>
	  </div>
	</div>
	@else  
          <input  maxlength="120" readonly name="distibutor" id="distibutor"  type="hidden" class="form-control" value="{{isset($distibutor[0]->id) ? $distibutor[0]->id : ''}}" autocomplete="off" required>
       @endif  -->

	@if(request()->route('id')) 
	
	 <input name="" id="distibutor_id" value="{{ request()->route('id') ? $get_data-> distibutor_id:'' }}" type="hidden" autocomplete="off">									 
	 <input name=" " id="warehouse_id" value="{{ request()->route('id') ?   $get_data->warehouse_id : '' }}" type="hidden" autocomplete="off">
	  @endif

	 <div class="col-md-4">
	  <div class="position-relative form-group"><label class="font-weight-bold mb-2" for="warehouse_name" class="">Warehouse
		<!-- <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> -->
	 </label>	 

	    
		 @if(request()->route('id')) 
		 <select name="warehouse_name" id="warehouse_name"  type="text" class="form-control" >   
		 <option></option>
			@foreach($warehouse as $warehouses)
			<option {{$get_data->warehouse_id == $warehouses->id ? 'selected' : '' }} value ="{{$warehouses->id}}">{{$warehouses->warehouse_code}} - {{$warehouses->warehouse_name}}</option>
            @endforeach
		</select> 
	 	@else
		 <select name="warehouse_name" id="warehouse_name"  type="text" class="form-control" >  
		 <option></option>
			@foreach($warehouse as $warehouses)
			<option value="{{$warehouses->id}}"> {{$warehouses->warehouse_code}} - {{$warehouses->warehouse_name}} </option>
            @endforeach
	   </select>	
	   @endif	
	  </div> 
	</div> 

  <div id="region_div" class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold ml-2" for="region" class="">Region</label> 
		@if(request()->route('id')) 
		<select class="mb-2 form-control" name="region_visible" id="w_region1" > 
    	</select> 
		<input name="w_region" id="w_region" value="{{ request()->route('id') ? $get_data->region_id : '' }}" type="hidden">
		@else
		<select class="mb-2 form-control" name="region_visible" id="region_visible" > 
		<option value="">  </option>
		</select> 
		@endif
	  </div>
	</div>
	   
    <div id="suberegion_div" class="col-md-4">
      <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="sub_region" class="">Sub Region</label> 
	  @if(request()->route('id')) 
		<select class="mb-2 form-control" name="sub_region_visible" id="w_sub_region1" >  
		</select> 
		<input name="w_subregion" id="w_sub_region" value="{{ request()->route('id') ? $get_data->sub_region_id : '' }}" type="hidden">	
		@else
	    <select class="mb-2 form-control" name="sub_region_visible" id="subregionadd_visible" >
	     <option value="">  </option>
	      </select> 
		  @endif
     </div>
    </div>

	@if(request()->route('id'))
	 
      		
	  <input name=" " id="sales_area_id" value="{{ request()->route('id') ?   $get_data->sales_area_id : '' }}" type="hidden" autocomplete="off">
	 @endif
	 <div class="col-md-4">
	  <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="sales_area_name" class="">Sales Area<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
	   @if(request()->route('id'))
       
	   <select name="sales_area_name" id="sales_area_name1" type="text" class="form-control" value="" required>
	   @foreach($salesarea as $distibutor)
	  
		  <option {{$get_data->sales_area_id == $distibutor->id ? 'selected' : '' }} value ="{{$distibutor->id}}">{{$distibutor->sales_area_code}} - {{$distibutor->sales_area_name}}</option>
		 @endforeach 
		 </select>  

	   @else
	   <select name="sales_area_name" id="sales_area_name" type="text" class="form-control" required> </select>
	   @endif
	  </div>
	 </div> <!--col-md-4-->
   
	<div class="col-md-4"> 
	  <div class="position-relative form-group">  
      <label class="font-weight-bold mb-2" for="vehicle_number" class="">Vehicle </label> 
	  @if(request()->route('id')) 
	   <input name=" " id="warehouse_id_editt" value="{{ request()->route('id') ?   $get_data->warehouse_id : '' }}" type="hidden" autocomplete="off">
      <input name="vehicle_id_name" id="vehicle_id" value="{{ request()->route('id') ?   $get_data->vehicle_id : '' }}"  type="hidden" autocomplete="off">
       <select required name="vehicle_number" id="vehicle_number"  type="text" class="form-control">	 
	</select>
	@else
	  <select required name="vehicle_number" id="vehicle_number"   class="form-control">
	  </select> 
	  @endif
	 </div>
    </div> <!--col-md-4-->
	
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
   </div>  <!--form-row-->
										
	<div class="full-width-box text-center">
	  @if(request()->route('id'))
	   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
	  @else 
	   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit">Save</button>
	  @endif
	   <a href="{{route('route_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
      </div>
     </form>
    </div> <!--card-body-->
   </div> <!--main-card mb-3 card-->
  </div> <!--tab-pane tabs-animation fade show active-->
 </div> <!--tab-content-->
 </div> <!--tab-content-->
@include('theme_layout/footer') 



<script>
   var jq = $.noConflict();
   function checkForm(form)
  {
     form.btnsubmit.disabled = true;
     return true;
  }
   jq(document).ready(function(){
	     $('#sales_area_name1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	     $('#sales_area_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	     $('#distibutor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#currency').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#vehicle_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	     $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#w_sub_region1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#w_region1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#region_visible').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#subregionadd_visible').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#warehouse_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#warehouse_name')[0].sumo.reload(); 

	   @if(request()->route('id'))
			  var distibutor =  jq('#distibutor_id').val();
			  var wah =  jq('#warehouse_id').val();
			  get_warehouse_1(distibutor,wah);
			  
			  var warehouse_name =  jq('#warehouse_id').val();
			  
			  var sal =  jq('#sales_area_id').val();
			  get_salesarea_1(warehouse_name,sal);
			  var www =  jq('#warehouse_id_editt').val();
			  var veh = jq('#vehicle_id').val();
              get_vehicle_1_edit(www,veh); 

		   var warehouse =  jq('#warehouse_id_editt').val();
		   var w_region =  jq('#w_region').val(); 
		   var w_sub_region =  jq('#w_sub_region').val(); 
		  
		   get_region_edit( w_region,warehouse);
		   get_sub_region_edit(w_sub_region,w_region);
			 
	   @endif   

	        @if(is_countable($distibutor)<=1)
		      var distibutor =  jq('#distibutor').val();
			   var edit_id=0;
              get_warehouse_1(distibutor,edit_id);
		     // get_salesarea_1(distibutor,edit_id);
		    //  get_vehicle_1_edit(distibutor,edit_id);
			 
			  
		   @endif  

		   $("#w_region1").change(function(){
		       var w_regions =  jq('#w_region1').val();  
			   var w_sub_region = 0;
		       get_sub_region_edit(w_sub_region,w_regions);
		    });
            
	   $("#distibutor").change(function(){ 
		    var distibutor =  jq('#distibutor').val();
		    var edit_id=0;
			 
            // get_warehouse_1(distibutor,edit_id);
		    get_salesarea_1(distibutor,edit_id);
		    get_vehicle_1(distibutor,edit_id); 
	   });
	   $("#warehouse_name").change(function(){
		  var warehouse_name =  jq('#warehouse_name').val();
		  var edit_id=0;
	      get_salesarea_1(warehouse_name,edit_id);
		  
	   });

	   $("#warehouse_name").change(function(){ 
		   var warehouse_na =  jq('#warehouse_name').val(); 
		   get_region_subregion(warehouse_na);
 
     });

	 $("#region_visible").change(function(){ 
		   var region_visibles =  jq('#region_visible').val(); 
		   get_subregion( region_visibles);
 
     });
	 
	   
	   $("#warehouse_name").change(function(){
		   var warehouse_name =  jq('#warehouse_name').val(); 
	       var warehouse_id_editt =  jq('#warehouse_id_editt').val(); 
		   var vehicle_id = jq('#vehicle_id').val();
		   var edit_id_sales =  jq('#sales_area_id').val();
		   var edit_id=0;
		   
		if(warehouse_name == warehouse_id_editt)
		 {
		      get_vehicle_1_edit(warehouse_name,vehicle_id); 
			  get_salesarea_1(warehouse_name,edit_id_sales); 
		 }
		else{ 
	          get_vehicle_1(warehouse_name,edit_id); 
	      }
	   });

	   function get_region_edit( w_region, warehouse){ 
			jq.ajax({
			url: "{{ URL('route_warehouse_region_edit/') }}"+"/" +w_region+"/"+warehouse,       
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
			url: "{{ URL('route_warehouse_sub_region_edit/') }}"+"/" +w_sub_region+"/"+w_region,       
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
	    
	   function get_warehouse_1(distibutor,edit_id)
		{ 
		 
		 jq.ajax({
		      url: "{{ URL('get_warehouse_1') }}" +"/" + distibutor+"/"+edit_id,
              type:"GET",
              
          success:function(respons)
          {
             	jq('#warehouse_names').html(respons);
				 $('#warehouse_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#warehouse_name')[0].sumo.reload();
		  }
       });
     }
	 function get_salesarea_1(warehouse_name,edit_id)
		{ 
		 
		 jq.ajax({
		      url: "{{ URL('get_salesarea_1') }}" +"/" + warehouse_name+"/"+edit_id,
              type:"GET",
              
          success:function(respons)
          {
             	jq('#sales_area_name').html(respons);
				 $('#sales_area_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#sales_area_name')[0].sumo.reload();
		  }
       });
     }
	  
	 	function get_vehicle_1_edit(warehouse_name,vehicle_id)  
		{ 
		 
		 jq.ajax({
		      url: "{{ URL('get_vehicle_1_edit') }}" +"/" + warehouse_name+"/"+vehicle_id,
              type:"GET",
              
          success:function(respons) 
          { 
				jq('#vehicle_number').html(respons);
				 $('#vehicle_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#vehicle_number')[0].sumo.reload();
		  }
       });
     }
	   
    function get_vehicle_1(warehouse_name,edit_id)
		{ 
		 
		 jq.ajax({
		      url: "{{ URL('get_vehicle_1') }}" +"/" + warehouse_name+"/"+edit_id,
              type:"GET",
              
          success:function(respons)
          { 
			 
				jq('#vehicle_number').html(respons);
				 $('#vehicle_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#vehicle_number')[0].sumo.reload();
		  }
       });
     }

	 
     function get_region_subregion_edit(warehouse_na ,edit_id){ 
			jq.ajax({
			url: "{{ URL('get_warehouse_region_subregion_edit/') }}"+"/" +warehouse_na+"/"+edit_id,       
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

	 function get_subregion_edit(region_visibles ,edit_id){ 
			jq.ajax({
			url: "{{ URL('get_warehouse_subregion_edit/') }}"+"/" +region_visibles+"/"+edit_id,       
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

			function get_region_subregion(warehouse_na){ 
			jq.ajax({
			url: "{{ URL('get_warehouse_region_subregion/') }}"+"/" +warehouse_na,       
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
			url: "{{ URL('get_warehouse_subregion/') }}"+"/" +region_visibles,       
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
	 
	  
     });   
   </script>
                

