@include('theme_layout/header')
@include('theme_layout/nav')
 
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	 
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
		   <form id="checked_date" class="" onsubmit="return checkForm(this);" action="{{ route('pricing_plan_store') }}" method="post">
	        

			<div class="page-title-heading text-white"><h4 style="background:#5bb6e6;"> Pricing Plan Details</h4></div>	
	       <div class="form-row">
		   <div class="col-md-4">
		  <div class="position-relative form-group">
	     <label for="plan_name" class="ml-2 font-weight-bold">Plan Name</label><input maxlength="125" class="mb-2 form-control" name="plan_name" id="plan_name" value="{{ request()->route('id') ? $get_data->plan_name : '' }}" autocomplete="off" required> 
	    </div>
	   </div>

	   <div class="col-md-4" id="valid_from1">
		   <div class="position-relative form-group">
			<label for="valid_from" class="ml-2 font-weight-bold">Valid From</label><input maxlength="25" name="valid_from" id="valid_from" placeholder="" type="Date" value="<?php if(isset($get_data->valid_from)) echo $get_data->valid_from; else echo date("Y-m-d"); ?>" class="form-control" autocomplete="off" required>
			 
		  </div>
		</div>
		
		<div class="col-md-4" id="valid_to1" >
		   <div class="position-relative form-group">
			<label for="valid_to" class="ml-2 font-weight-bold">Valid To</label><input maxlength="25" name="valid_to" id="valid_to" placeholder="" type="Date" value="<?php if(isset($get_data->valid_to)) echo $get_data->valid_to; else echo date("Y-m-d"); ?>" class="form-control" autocomplete="off" required>
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
		  </div>
		</div>
	 
	     <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="status" class="ml-2 font-weight-bold">Status</label>
			<select class="mb-2 form-control statuss" name="status" id="status" required >  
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
				<select class="mb-2 form-control price_applied_ons" name="price_applied_on" id="price_applied_on" >  
				@if(request()->route('id')) 
				<option> </option>
				<option {{ $get_data->price_applied_on == '1' ? 'selected' : '' }} value ="1">Distributor</option>
				<option {{ $get_data->price_applied_on == '2' ? 'selected' : '' }} value="2">Route</option> 
				<option {{ $get_data->price_applied_on == '3' ? 'selected' : '' }} value="3">Outlet</option> 
				<option {{ $get_data->price_applied_on == '4' ? 'selected' : '' }} value="4">Key Account</option> 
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
				<select class="mb-2 form-control distributors" name="distributor[]" id="distributor" multiple> 
				

				@if(request()->route('id'))
					@php $distributor_id= explode(",",$get_data->distributor_id); @endphp

					@foreach($distributor as $distributor)

						<option @if(in_array($distributor->id, $distributor_id)) @php echo "selected"; @endphp @endif  value ="{{$distributor->id}}">{{$distributor->customer_code}}
							- {{$distributor->customer_name}}</option>
					@endforeach	

					@else 

				    @foreach($distributor as $distributor)
						<option value ="{{$distributor->id}}"> {{$distributor->customer_code}}
						- {{$distributor->customer_name}}</option>
					@endforeach

					@endif
				</select> 
			  </div>
            </div>
			
			<div class="col-md-4" style="display:none" id="region_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Region</label>
				<select class="mb-2 form-control regions" name="region[]" id="region" multiple> 
				
				@if(request()->route('id'))
					@php $cat_reg= explode(",",$get_data->region_id); @endphp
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
				<select class="mb-2 form-control keyaccounts" name="keyaccount[]" id="keyaccount" multiple> 

				@if(request()->route('id'))
				
					@php $key_account= explode(",",$get_data->key_account); @endphp
					
					@foreach($keyaccount as $keyaccount)

						<option @if(in_array($keyaccount->id, $key_account)) @php echo "selected"; @endphp @endif  value ="{{$keyaccount->id}}">{{$keyaccount->customer_code}} - {{$keyaccount->customer_name}}</option>
					@endforeach	

					@else 

					@foreach($keyaccount as $keyaccount)
						<option value ="{{$keyaccount->id}}"> {{$keyaccount->customer_code}}
						- {{$keyaccount->customer_name}}</option>
						@endforeach

					@endif
				</select> 
			  </div>
            </div>

			<div class="col-md-4 sub_region_div" style="display:none;">
                            <div class="position-relative form-group">
				                <label for="" class="ml-2 font-weight-bold">Sub Region</label>
                                   <select class="form-control sub_regions_id"  title="Choose Region" name="sub_region_id[]" id="sub_region_id" multiple>
                                            <option value=""> Choose SubRegion</option>
                                           
                                   </select> 
						 </div>     
                                
           </div>

		   <div class="col-md-4 route_div" style="display:none;">
                           <div class="position-relative form-group">
				                <label for="" class="ml-2 font-weight-bold">Route</label>
                                 <select class="form-control routes_id"  title="Choose Route" name="route_id[]" id="route_id" multiple>

								
                                           
                                </select> 
                               </div>
                                
           </div>
		        <!--col-md-4-->
		</div>  

		<div class="page-title-heading text-white"><h4 style="background:#5bb6e6;"> Manage Plan</h4></div>

		<div class="form-row">
		   <div class="col-md-4 ">
                           <div class="position-relative form-group">
				                <label for="" class="ml-2 font-weight-bold">Material </label>

								@php $material_edit= explode(",",$get_data->material_id); @endphp

                                 <select class="form-control materials_id"  title="Choose Route" name="material_id1[]" id="material_id" multiple>
                                    @foreach($material_master as $material)
									<option @if(in_array($material->id, $material_edit)) @php echo "selected"; @endphp @endif value ="{{$material->id}}"> {{$material->material_name}}
									- {{$material->material_code}}</option>
									@endforeach
                                 </select> 
                    </div>
              </div>

		</div> 

	   <!-- CODE Material -->
		
			<!--  add row -->
		<section> 

		  <div class="d-inline-block dropdown">

		   <a href="javascript:;" style="margin: 27px 9px 22px 471px; border-radius: 5px;" class="btn btn-primary"  onclick="return fun_change_item_plan();"> View Material Plan Price</a>

		  </div>
	     <div class="panel panel-footer" >

		<table class="table table-bordered" id="myTable">
		@php
			$space=" ";
			@endphp
		 <thead>
		  <tr>
		    <th style="width:15%; text-align: center;">Material Code </th> 
			<th style="width:20%; text-align: center;">Material Description </th>
			
			<th style="width:20%; text-align: center;">Material Price</th>
			<th style="width:20%; text-align: center;">New Price</th>
			 
          </tr>
		 </thead>
							  
		  <tbody id="dynmic_row"> 
		  
	      </tbody> 
        </table> 	 
		</div>      <!--panel panel-footer-->
        </section>

<!--  End add row -->	 
	   
       
       </form>
	   <div class="full-width-box text-center">
        @if(request()->route('id'))
         <button name="btnsubmit" id="pricing_plan_update" class="mt-3 btn btn-primary btn-lg submit pricing_plan_update">Update</button>
		@else 
	     <button name="btnsubmit" id="save_button"   class="mt-3 btn btn-primary btn-lg submit" disabled>Save</button>
		@endif
	     <a href="{{route('pricing_plan_list')}}"  class="mt-3 btn btn-secondary ml-2 btn-lg">Cancel</a>
        </div>
     <span>
     </span>
      </div> 
     </div>
    </div> <!--tab-pane tabs-animation fade show active-->
   </div> <!--tab-content-->
  </div> <!--app-main__inner-->
 @include('theme_layout/footer') 
     
    <script>



function fun_change_item_plan(){
	   var material =$("#material_id").val();
	    if(material=='')
		 	   {
					Swal.fire({
					icon: 'error',
					title: 'Please Select Material',
					})
              }
            else{
				var edit_id= "@php echo $get_data->id ; @endphp" 
				  get_material_plan_price(material,edit_id);
                }
    }

	function get_material_plan_price(material,edit_id){
		 jq.ajax({
					url: "{{ URL('pricing_get_price_plan/') }}"+"/" +material+"/" +edit_id,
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
					 
					  form.btnsubmit.disabled = false;
					  return false;
			     }
               else  { 
				 
                      Swal.fire({
	                   icon: 'error',
					   title: 'Valid From should Always be Smaller Than Valid To ',
					   showConfirmButton: false,
					   timer: 2000
						})

						return false;
					}  
					return false;
  }
  
  $("#pricing_plan_update").click(function(){
	$('#pricing_plan_update').attr('disabled',true); 
	      submit1();
		});
    function submit1(){
		var token =  $('input[name="csrfToken"]').attr('value'); 
		
	            var uoms_id='';
				var unit_prices='';
				var new_prices='';
				const select_itemArray=[];
				const row_item=[];
				const item_array = [];
				const unit_array = [];
				const new_array = [];
                const uom_array = [];
				 
                var price_applied_on=$("#price_applied_on").val();	
				var plan_name = $('#plan_name').val();
				var pricing_id = $('#price_applied_on').val();
				var valid_to = $('#valid_to').val();
				var status = $('#status').val();
				var valid_from = $('#valid_from').val();

				$.each($(".materials_id option:selected"), function(){            
					select_itemArray.push($(this).val());
				});

				$.each($(".unit_price"), function(){            
					unit_array.push($(this).val());
				});

				$.each($(".new_price"), function(){            
					new_array.push($(this).val());
				});

				$.each($(".mat_id"), function(){            
					row_item.push($(this).val());
				});

				$.each($(".uom_id"), function(){            
					uom_array.push($(this).val());
				});
	
				var regionsIDs = $(".regions option:selected").map(function() { 
					return this.value; 
				}).get().join(',');
			
				var sub_regions_idIDs = $(".sub_regions_id option:selected").map(function() { 
					return this.value; 
				}).get().join(',');

				var routeIDs = $(".routes_id option:selected").map(function() { 
					return this.value; 
				}).get().join(',');

				var keyaccountsIDs = $(".keyaccounts option:selected").map(function() { 
					return this.value; 
				}).get().join(',');

				var distributorsIDs = $(".distributors option:selected").map(function() { 
					return this.value; 
				}).get().join(',');
				
				//consol.log(unit_array);
			/* 	  $.each(row_item, function(index, value){

					    var ite_price1=$('.unit_'+value+'_3').val();
						var ite_price2=$('.unit_'+value+'_1').val();
						var ite_price3=$('.unit_'+value+'_2').val();

						var new_price1=$('.new_'+value+'_3').val();
						var new_price2=$('.new_'+value+'_1').val();
						var new_price3=$('.new_'+value+'_2').val();

		
					    unit_array[value]=[''+ite_price1+','+ite_price2+','+ite_price3+''];
					
                        console.log(unit_array);

						new_array[value]=[''+new_price1+','+new_price2+','+new_price3+''];
						
			
                });  */  
			
				var updated_id=$('#updated_id').val(); 
				var valid_to=$('#valid_to').val(); 
				$('#pricing_plan_update').attr('disabled',true); 
				let formData = new FormData();

				formData.append("material_id", row_item);
				formData.append("route_id", routeIDs);
				formData.append("region_id", regionsIDs);
				formData.append("sub_region_id", sub_regions_idIDs);
				formData.append("distributor_id", distributorsIDs);
				formData.append("key_account", keyaccountsIDs);
				formData.append("unit_price", unit_array);
				formData.append("new_price", new_array);
				formData.append("uom_array", uom_array);
				formData.append("valid_from", valid_from);
				formData.append("valid_to", valid_to);
				formData.append("price_applied_on", pricing_id);
				formData.append("status", status);
				formData.append("plan_name", plan_name);
				formData.append("updated_id", updated_id);
		
				$.ajaxSetup({
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						}
					});

          $.ajax({
              
				url:"{{route('pricing_plan_store')}}",
				data: formData,
				processData: false,
				contentType: false,
				type: 'POST',
						
                success: function (responce) {
					if(responce.status==true){
							 Swal.fire({
								
								icon: 'success',
								title: ''+responce.message,
								showConfirmButton: false,
								timer: 2000
								}); 
								location.replace("{{ URL('pricing_plan_list/') }}");  
							}else{
								Swal.fire({
								icon: 'error',
								title: 'Something Went Wrong',
								showCancelButton: false,
								confirmButtonText: 'Ok'
								}) 
								
							}                   
                }
				 
          });
				return false;


  } 
		jq(document).ready(function(){
 
		  $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  $('#material_id').SumoSelect({  selectAll:true,search: true, okCancelInMulti : true });
          $('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#customer_category_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#material_category_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  $('#region').SumoSelect({okCancelInMulti:true, selectAll:true });
          $('#sub_region_id').SumoSelect({okCancelInMulti:true, selectAll:true });
          $('#route_id').SumoSelect({okCancelInMulti:true, selectAll:true });

          $('#price_applied_on').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		  var material_id= "@php echo $get_data->material_id ; @endphp" 
		  var edit_id= "@php echo $get_data->id ; @endphp" 

		     get_material_plan_price(material_id,edit_id);

		  @if($get_data->price_applied_on==1)

		     jq('#distributor_div').show(); 

			 var distributor_id= "@php echo $get_data->distributor_id ; @endphp"
			

		  @elseif($get_data->price_applied_on==2)
		      jq('#region_div').show(); 
			  var region_id= "@php echo $get_data->region_id ; @endphp" 
			  var sub_region_id= "@php echo $get_data->sub_region_id ; @endphp" 
			  var route_id= "@php echo $get_data->route_id ; @endphp" 
			  
			  get_subregion(region_id,sub_region_id);

			  get_route(sub_region_id,route_id);

		  @elseif($get_data->price_applied_on==4)
            jq('#keyaccount_div').show();  

		  @else


		  @endif
  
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
            get_subregion(region,0);
		});

	
		
		
		$("#sub_region_id").change(function(){
			var sub_region=$("#sub_region_id").val();
            get_route(sub_region,0);
		});

		function get_subregion(region,edit_id){
		   jq.ajax({
					url: "{{ URL('pricing_get_sub_region/') }}"+"/"+region+"/"+edit_id,
					type:"GET",

					success:function(respons)
					{
					
						jq('#sub_region_id').html(respons);
					    $('#sub_region_id').SumoSelect({okCancelInMulti:true, selectAll:true });
		                $('#sub_region_id')[0].sumo.reload(); 
						$(".sub_region_div").show();
					}
			});
		}

     function get_route(sub_region,edit_id){

		   jq.ajax({
					url: "{{ URL('pricing_get_route/') }}"+"/"+sub_region+"/"+edit_id,
					type:"GET",

					success:function(respons)
					{
				
						jq('#route_id').html(respons);
						$('#route_id').SumoSelect({okCancelInMulti:true, selectAll:true });
		                $('#route_id')[0].sumo.reload(); 
						$(".route_div").show();
					
		    	}
			});
		}
		
		 
	});



		


   
  </script>   
