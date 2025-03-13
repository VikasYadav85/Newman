@include('theme_layout/header')
@include('theme_layout/nav')	
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	 
        <div>  
         {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
		  Sales Area 
        </div> 
    </div> <!--page-title-heading-->

	    <div class="page-title-actions"> 
	     <div class="d-inline-block dropdown">
		  <a href="{{route('sales_area_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
		 </div>
	    </div>
	</div> <!--page-title-wrapper-->
	</div>  <!--app-page-title-->           
					 
        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
           <div class="card-body">
            <form id="" class="" onsubmit="return checkForm(this);" action="{{ route('sales_area_store') }}" method="post">
             {{ csrf_field() }}
              <div class="form-row"> 
               <div class="col-md-4">
                <div class="position-relative form-group">
                 <label class="font-weight-bold mb-2" for="sales_area_code" class="">Sales Area Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				  <input  maxlength="25" class="mb-2 form-control" name="sales_area_code"   id="sales_area_code" value="{{$last_code}}" autocomplete="off" readonly required> 
               </div> 
             </div>
	 
        <div class="col-md-4">
	     <div class="position-relative form-group">
	      <label class="font-weight-bold mb-2" for="sales_area_name" class="">Sales Area Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input maxlength="125" name="sales_area_name" id="sales_area_name"  type="text" value="{{ request()->route('id') ? $get_data->sales_area_name : '' }}"  class="form-control" autocomplete="off" required>
	       <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
	      </div>
         </div>
		 
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="warehouse" class="">Warehouse/Depo<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select name="warehouse" id="warehouse"  type="text"   class="form-control" required> 
		    @if(request()->route('id'))  
		     @foreach($warehouse as $warehousename)
		      <option {{$get_data->warehouse_id == $warehousename->id ? 'selected' : '' }} value ="{{$warehousename->id}}">{{$warehousename->warehouse_code}} - {{$warehousename->warehouse_name}}</option>
		     @endforeach 
		    @else 
			  <option value=""> </option>
			  @foreach($warehouse as $warehousename)
			   <option value ="{{$warehousename->id}}">{{$warehousename->warehouse_code}} - {{$warehousename->warehouse_name}}</option>
			  @endforeach
			@endif  
		   </select>
		  </div>
	     </div> <!--col-md-4-->
		 
        
		@if(request()->route('id')) 
		 <input name="salesarea_id" id="salesarea_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
		@endif
		 
		<div id="region_div" class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold ml-2" for="region" class="">Region</label> 
		@if(request()->route('id')) 
		<select class="mb-2 form-control" name="region_visible" id="w_region1" > 
    	</select> 
		<input name="w_region" id="w_region" value="{{ request()->route('id') ? $get_data->region_id : '' }}" type="hidden">
		@else
		<select class="mb-2 form-control" name="region_visible" id="region_visible" > 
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
	    </div>  <!--col-md-4-->
       </div> <!--form-row--> 
								
	    <div class="full-width-box text-center">
	      @if(request()->route('id'))
	       <button name="btnsubmit"  class="mt-3 btn btn-primary btn-lg">Update</button>
	      @else   
	       <button name="btnsubmit"  id="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
	      @endif
	       <a href="{{route('sales_area_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
	      </div>
         </form>
        </div> <!--card-body-->
       </div> <!--main-card mb-3 card-->
      </div> <!--tab-pane tabs-animation fade show active-->
     </div> <!--tab-content-->
    </div> <!--app-main__inner-->
   @include('theme_layout/footer') 
<script>
   var jq = $.noConflict();
   
 function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
  }
   jq(document).ready(function(){
	  
	   $('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#w_sub_region1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#w_region1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#region_visible').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#subregionadd_visible').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		 	 
	  <?php if(request()->route('id')!='') 
	  {
		  ?>
	   salesarea_id='';
	   var salesarea_id =  jq('#salesarea_id').val();
	   
	   get_region(salesarea_id);
	   get_sub_region(salesarea_id);
	   var warehouse =  jq('#warehouse').val();
		   var w_region =  jq('#w_region').val(); 
		   var w_sub_region =  jq('#w_sub_region').val(); 
		  
		   get_region_edit( w_region,warehouse);
		   get_sub_region_edit(w_sub_region,w_region);
	
	  <?php
	   }
	   ?> 
  
       $("#w_region1").change(function(){
		     var w_regions =  jq('#w_region1').val(); 
			 var w_sub_region = 0; 
		   get_sub_region_edit(w_sub_region,w_regions);
		});
           
	   var warehouse = '';
	   $("#warehouse").change(function(){
		  var warehouse =  jq('#warehouse').val(); 
		   get_region(warehouse);
		 
		});
		 

	 $("#region_visible").change(function(){ 
		   var region_visibles =  jq('#region_visible').val(); 
		  // alert(region_visibles);
		  get_sub_region(region_visibles);
 
     });
		
	 function get_region(warehouse){ 
			jq.ajax({
			url: "{{ URL('get_warehouse_region/') }}"+"/" +warehouse,       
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

	 function get_sub_region(region_visibles){ 
			jq.ajax({
			url: "{{ URL('get_warehouse_sub_region/') }}"+"/" +region_visibles,       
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
			 

			function get_region_edit( w_region, warehouse){ 
			jq.ajax({
			url: "{{ URL('get_warehouse_region_edit/') }}"+"/" +w_region+"/"+warehouse,       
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
			url: "{{ URL('get_warehouse_sub_region_edit/') }}"+"/" +w_sub_region+"/"+w_region,       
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
	 
	/* function get_region(warehouse)
     {
		
		 jq.ajax({
		      url: "{{ URL('get_warehouse_region') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
               var data = respons.split("-");
				jq('#region').val(data[0]);
				jq('#vregion').val(data[1]+' - '+data[2]);
			  
         
          }
       });
     }

function get_sub_region(warehouse)
     {
		 
		 jq.ajax({
		      url: "{{ URL('get_warehouse_sub_region') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
                var data = respons.split("-");
				jq('#sub_region').val(data[0]);
				jq('#vsub_region').val(data[1]+' - '+data[2]);
			
         
          }
       });
     } */


	 jq("#submit").click(function(){ 
		var warehouse_ids=jq('#warehouse').val();
		//alert(warehouse_ids);
		if(warehouse_ids == ''){
			Swal.fire({
				icon: 'error',
				title: 'Please Create Warehouse!',
				timer: 2000
			})   
			document.getElementById("submit").disabled = true;
		 }
		 else
		 {
		  document.getElementById("submit").disabled = false;
	     }
	 
	}); 
	 
});
		
</script>