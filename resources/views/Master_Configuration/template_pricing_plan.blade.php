 
@include('theme_layout/header')
@include('theme_layout/nav')
 
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	   
		<div>  
		 {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
		 Pricing Plan 
	    </div> 
	</div>
		
	<div class="page-title-actions">
	  <div class="d-inline-block dropdown">
	   <a href="{{route('pricing_plan_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a></div>
	   </div>
    </div>   <!--page-title-wrapper-->
   </div>     <!--app-page-title-->
						 
        <div class="tab-content">
	     
           <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	       <div class="main-card mb-3 card">
		   <div class="card-body">
		   <form id="checked_date"  class="" onsubmit="return checkForm(this);" action="{{ route('pricing_plan_template_save') }}" method="post" enctype='multipart/form-data' >
	        {{ csrf_field() }}

			<div class="page-title-heading text-white"><h4 style="background:#5bb6e6;"> Pricing Plan Details</h4></div>	
	       <div class="form-row">
		   <div class="col-md-4">
		  <div class="position-relative form-group">
	     <label for="plan_name" class="ml-2 font-weight-bold">Plan Name</label><input maxlength="125" class="mb-2 form-control" name="plan_name" id="plan_name" value="{{ request()->route('id') ? $get_data->plan_name : '' }}" autocomplete="off" required> 
	    </div>
	   </div>

	   <div class="col-md-4" id="valid_from1">
		   <div class="position-relative form-group">
			<label for="valid_from" class="ml-2 font-weight-bold">Valid From</label><input maxlength="25" name="valid_from" id="valid_from" placeholder="" type="Date" value="<?php if(isset($_GET['valid_from'])) echo $_GET['valid_from']; else echo date("Y-m-d"); ?>" class="form-control" autocomplete="off" required>
			 
		  </div>
		</div>
		
		<div class="col-md-4" id="valid_to1" >
		   <div class="position-relative form-group">
			<label for="valid_to" class="ml-2 font-weight-bold">Valid To</label><input maxlength="25" name="valid_to" id="valid_to" placeholder="" type="Date" value="<?php if(isset($_GET['valid_to'])) echo $_GET['valid_to']; else echo date("Y-m-d"); ?>" class="form-control" autocomplete="off" required>
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
		  </div>
		</div>
	 
	     <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="status" class="ml-2 font-weight-bold">Status</label>
			<select class="mb-2 form-control" name="status" id="status" required >  
			 @if(request()->route('id'))  
			  <option> </option>
			  <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
			  <option {{ $get_data->status == 'inactive' ? 'selected' : '' }}  value="inactive">Inactive</option> 
			 @else 
			  <option> </option>
			  <option value ="active">Active</option>
			  <option value="inactive">Inactive</option>
			 @endif 
		   </select> 
		  </div>    <!--position-relative form-group-->
		 </div> 
		 </div> 

		 <div class="page-title-heading text-white"><h4 style="background:#5bb6e6;"> Pricing Applied On</h4></div>
		 <div class="form-row">
           <div class="col-md-4">
				<div class="position-relative form-group">
				<label for="price_applied_on" class="ml-2 font-weight-bold">Pricing Applied On</label>
				<select class="mb-2 form-control" name="price_applied_on" id="price_applied_on" >  
				@if(request()->route('id')) 
				<option> </option>
				<option {{ $get_data->cat_distribution == '1' ? 'selected' : '' }} value ="1">Distributor</option>
				<option {{ $get_data->cat_distribution == '2' ? 'selected' : '' }} value="2">Route</option> 
				<option {{ $get_data->cat_distribution == '3' ? 'selected' : '' }} value="3">Outlet</option> 
				<option {{ $get_data->cat_distribution == '4' ? 'selected' : '' }} value="4">Key Account</option> 
				@else 

				<option> </option>
				<option value ="1">  Distributor </option>
				<option value ="2">  Route</option>
				<option value ="3">  Outlet</option>
				<option value ="4">  Key Account</option>
				@endif 
			</select> 
				</div>
			</div> 

			<div class="col-md-4" style="display:none" id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Distributor</label>
				<select class="mb-2 form-control" name="distributor[]" id="distributor" multiple> 
				
				@foreach($distributor as $distributor)
					
					<option value ="{{$distributor->id}}"> {{$distributor->customer_code}}
					- {{$distributor->customer_name}}</option>
					@endforeach
				
				</select> 
			  </div>
            </div>
			
			<div class="col-md-4" style="display:none" id="region_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Region</label>
				<select class="mb-2 form-control" name="region[]" id="region" multiple> 
				
				@if(request()->route('id'))
					@php $cat_reg= explode(",",$get_data->cat_region); @endphp
					@foreach($region as $reg)
				<option @if(in_array($reg->id, $cat_reg)) @php echo "selected"; @endphp @endif  value ="{{$reg->id}}">{{$reg->region_code}} {{$reg->region_name}}</option>
						@endforeach					
					@else 
				@foreach($region as $reg)
					
					<option value ="{{$reg->id}}"> {{$reg->region_code}}
					- {{$reg->region_name}}</option>
					@endforeach
					@endif
				</select> 
			  </div>
            </div>

			<div class="col-md-4" style="display:none" id="keyaccount_div">
			  <div class="position-relative form-group">
				<label for="" class="ml-2 font-weight-bold">Key Account</label>
				<select class="mb-2 form-control" name="keyaccount[]" id="keyaccount" multiple> 
				  @foreach($keyaccount as $keyaccount)
					<option value ="{{$keyaccount->id}}"> {{$keyaccount->customer_code}}
					- {{$keyaccount->customer_name}}</option>
					@endforeach
				</select> 
			  </div>
            </div>

			<div class="col-md-4 sub_region_div" style="display:none;">
                            <div class="position-relative form-group">
				                <label for="" class="ml-2 font-weight-bold">Sub Region</label>
                                   <select class="form-control"  title="Choose Region" name="sub_region_id[]" id="sub_region_id" multiple>
                                            <option value=""> Choose SubRegion</option>
                                           
                                   </select> 
						 </div>     
                                
           </div>

		   <div class="col-md-4 route_div" style="display:none;">
                           <div class="position-relative form-group">
				                <label for="" class="ml-2 font-weight-bold">Route</label>
                                 <select class="form-control"  title="Choose Route" name="route_id[]" id="route_id" multiple>

								
                                           
                                </select> 
                               </div>
                                
           </div>
		        <!--col-md-4-->
		</div>  

		<div class="page-title-heading text-white"><h4 style="background:#5bb6e6;"> Manage Plan</h4></div>

		<div class="form-row">
			
		<div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="salesman_picture" class=""> Choose Template</label>
	         <input  maxlength="250"  name="file" id="file" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
          </div>

		</div> 

	   <!-- CODE Material -->
		
	   <!--  add row -->
		
<!--  End add row -->	 
	   
        <div class="full-width-box text-center">
        @if(request()->route('id'))
         <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
		@else 
	     <button name="btnsubmit" id="save_button"   class="mt-3 btn btn-primary btn-lg submit">Save</button>
		@endif
	     <a href="{{route('pricing_plan_list')}}"  class="mt-3 btn btn-secondary ml-2 btn-lg">Cancel</a>
        </div>
       </form>
     <span>
     </span>
      </div> 
     </div>
    </div> <!--tab-pane tabs-animation fade show active-->
   </div> <!--tab-content-->
  </div> <!--app-main__inner-->
 @include('theme_layout/footer') 
     
    <script>



	function get_material_plan_price(material){
		  var edit_id=0;
		 jq.ajax({
					url: "{{ URL('pricing_get_price_plan/') }}"+"/" +material+"/"+edit_id,
					type:"GET",

                    success:function(respons)
					{
						if(respons){
							$('#save_button').prop("disabled", false);
								
							jq('#dynmic_row').html(respons);
						}
						else{
                            $('#save_button').prop("disabled", true);
						 }
					}
			   });
		}
 
    var jq = $.noConflict();
	function checkForm(form)
  {
     
          

	       var valid_from = $("#valid_from").val();		
           var valid_to = $("#valid_to").val();

		    if(valid_to > valid_from)	
			     { 
					  form.btnsubmit.disabled = true;
					  return true;
			     }
               else{ 
				      
                      Swal.fire({
	                   icon: 'error',
					   title: 'Valid From should Always be Smaller Than Valid To ',
					   showConfirmButton: false,
					   timer: 2000
						})

						return false;
					}  
    
  }
	 
    jq(document).ready(function(){
		
		  $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  $('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#customer_category_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#material_category_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		  $('#keyaccount').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

          $('#price_applied_on').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
 
	   $("#price_applied_on").change(function(){
		 
		   var price_applied_on = jq('#price_applied_on').val();
	       if(price_applied_on == 2){
			jq('#region_div').show();  
			jq('#distributor_div').hide();  
			jq('#keyaccount_div').hide();  
			
			 
	       }
			else if(price_applied_on==1){
				jq('.route_div').hide();  
			jq('#region_div').hide();  
			$(".sub_region_div").hide();
			jq('#distributor_div').show();  
			jq('#keyaccount_div').hide();  
			 
			}
			else if(price_applied_on==4){
			jq('.route_div').hide();  
            jq('#region_div').hide();  
			$(".sub_region_div").hide();
			jq('#distributor_div').hide();  
			jq('#keyaccount_div').show();  

			}
			else {
				jq('.route_div').hide();  
            jq('#region_div').hide();  
			$(".sub_region_div").hide();
			jq('#distributor_div').hide();  
			jq('#keyaccount_div').hide();  
			 
			}
		});

		$("#region").change(function(){
			var region=$("#region").val();
            get_subregion(region);
		});

	
		
		
		$("#sub_region_id").change(function(){
			var sub_region=$("#sub_region_id").val();
            get_route(sub_region);
		});

		function get_subregion(region){
			var edit_id=0;
		   jq.ajax({
					url: "{{ URL('pricing_get_sub_region/') }}"+"/" +region+"/" +edit_id,
					type:"GET",

					success:function(respons)
					{
					
						jq('#sub_region_id').html(respons);
						$('#sub_region_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		                $('#sub_region_id')[0].sumo.reload(); 
						$(".sub_region_div").show();
					}
			});
		}



		
		function get_route(sub_region){
			var edit_id=0;
		   jq.ajax({
					url: "{{ URL('pricing_get_route/') }}"+"/" +sub_region+"/" +edit_id,
					type:"GET",

					success:function(respons)
					{
				
						jq('#route_id').html(respons);
						$('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		                $('#route_id')[0].sumo.reload(); 
						$(".route_div").show();
					
		    	}
			});
		}
		
		 
	});



		


   
  </script>   
