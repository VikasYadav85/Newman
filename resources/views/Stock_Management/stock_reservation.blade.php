@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer"> 
 <div class="app-main__inner"> 
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Stock Reservation
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white">
	  </i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
			 		 
  	<div class="tab-content">
   	<div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	<div class="card-body"><h5 class="card-title"></h5> 
	 
	<form id="material_form" class="" action="{{ route('stock_reservation_store') }}" method="post" onsubmit="return checkForm(this);">
		{{ csrf_field() }}

		<div class="form-group row"> 

		  @include('Common_dropdown.commonDropdown', ['type' => 'warehouse', 'warehousedata' => $get_data])
          

		<!-- <div class="col-md-4" >
	    <div class="position-relative form-group">
		  
			<label for="material_type" class="font-weight-bold">Material Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
		
			<select class="mb-2 form-control" name="material_type" id="material_type" required>

				<option > </option>
				@foreach($material_type as $material_type)
					<option value="{{$material_type->id}}">{{$material_type->type_code}} - {{$material_type->type}}</option>
				@endforeach

	    	</select> 
	 
		</div>
		</div> -->


		<input name="material_type" id="material_type" value="3" type="hidden" autocomplete="off">

			

	   <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_no" class="">Reservation No<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		
			<input class="mb-2 form-control country1" type="text" name="reservation_no" id="reservation_no" value="{{$last_code}}" required readonly>  
			 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
		 
		 </div>       <!--position-relative form-group-->
		</div>  
		
		 <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_date" class="">Reservation Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 	<input class="mb-2 form-control country1" type="date" name="reservation_date" id="reservation_date" min="<?php echo date("Y-m-d"); ?>" required  >   
		 </div>       <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="requested_by" class="">Requested By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 	<input class="mb-2 form-control country1" maxlength="25" type="text" name="requested_by" id="requested_by" required  >   
		 </div>       <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reserve_for" class="">Reserve For<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		
			<select class="mb-2 form-control country1" type="text" name="reserve_for" id="reserve_for"  value=" "> 
		    @if(request()->route('id')) 												
	        <option>   </option>
	         <option {{ $get_data->reserve_for == '1' ? 'selected' : '' }} value ="1">Department</option>
	       <option {{ $get_data->reserve_for == '2' ? 'selected' : '' }}   value="2">Production</option>
	       <option {{ $get_data->reserve_for == '3' ? 'selected' : '' }}   value="3">Service Ticket Number</option>
	       <option {{ $get_data->reserve_for == '4' ? 'selected' : '' }}   value="4">Sampling</option>
	       <option {{ $get_data->reserve_for == '5' ? 'selected' : '' }}   value="5">Charity</option>
	       <option {{ $get_data->reserve_for == '6' ? 'selected' : '' }}   value="6">Others</option>
		   @else 
	            <option>   </option>
	            <option value ="1">Department</option>
	            <option value="2">Production</option>
	            <option value="3">Service Ticket Number</option>
	            <option value="4">Sampling</option>
	            <option value="5">Charity</option>
	            <option value="6">Others</option>
	         @endif	
	       </select>
		 </div>       <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4" style="display:none" id="1"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Reference Field</label>
		 	<select class="mb-2 form-control country1"  name="department" id="department"  > 
			<option> </option>
			@foreach($departments as $depart)
			  <option value ="{{$depart->id}}"> {{$depart->department_code}} - {{$depart->name}}</option>
			@endforeach	
				</select>
		 </div>       <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4" style="display:none" id="2"> 
		<div class="position-relative form-group " >
		 	<label class="font-weight-bold ml-2" for="production" class="">Reference Field</label> 
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="production" id="production"  value=" " >   
		 </div>       <!--position-relative form-group-->
		</div> 

		<div class="col-md-4" style="display:none" id="production_data"> 
		<div class="position-relative form-group " >
		 	<label class="font-weight-bold ml-2" for="production" class="">Production</label>
			 <select class="mb-2 form-control"  name="production_data_id" id="production_data_id"  > 
			 </select> 
		 </div>       <!--position-relative form-group-->
		</div> 


			<div class="col-md-4" style="display:none" id="3"> 
		<div class="position-relative form-group " >
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Reference Field</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="service_ticket_no" id="service_ticket_no"  value=" ">   
		 </div>       <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4" style="display:none" id="4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Reference Field</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="sampling" id="sampling"  value=" ">   
		 </div>       <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4" style="display:none" id="5"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Reference Field</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="charity" id="charity"  value=" ">   
		 </div>       <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4" style="display:none" id="6"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Reference Field</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="others" id="others"  value=" ">   
		 </div>       <!--position-relative form-group-->
		</div>  
		<!--
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Reference Field</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="reference_field" id="reference_field"  value=" ">   
		 </div>      
		</div>   -->
		
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="cost_center" class="">Cost Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		
			<select class="mb-2 form-control country1" type="text" name="cost_center" id="cost_center" required value=" " required> 
			<option> </option>
			 @foreach($cost_centers as $c_center)
			  <option value ="{{$c_center->id}}"> {{$c_center->cost_center_code}} - {{$c_center->cost_center_name}}</option>
			@endforeach
			
			
				</select>
		 </div>       <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="entered_by" class="">Entered By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		
			<input class="mb-2 form-control country1" type="text" value="{{$login_user->first_name}}" name="" id="" required readonly> 
			<input class="mb-2 form-control country1" type="hidden" value="{{$login_user->id}}" name="entered_by" id="entered_by" required readonly>   
		 </div>       <!--position-relative form-group-->
		</div>
		
		<div class="col-md-12"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_remark" class="">Remark</label>
		
			<input class="mb-2 form-control country1" maxlength="250" type="text" name="reservation_remark" id="reservation_remark"  value=" " required>   
		 </div>       <!--position-relative form-group-->
		</div>  
	   </div>      <!--form-group row-->
		 
	   <section> 
		<div class="panel panel-footer col-md-12 col-sm-12 col-xs-12 mb-5" style="" id="new_table12" style="display:none;">
		  
        </div>
       </section> 

<!--  add row -->
	<section> 
		<div class="panel panel-footer col-md-12 col-sm-12 col-xs-12 mb-5" style="" id="new_table">
       	<table class="table table-bordered table-sm myTable1" id="myTable" style="table-layout: fixed;">
        <thead>
         	<tr> 

			<th style="width: 6%; text-align: center;">S.No.</th>
			<th style="width: 46%; text-align: left;">Material</th>
			<th style="width: 10%; text-align: center;">UOM</th>
			<th style="width: 14%; text-align: right;">Available Qty</th>
			<th style="width: 15%; text-align: center;">Requested Qty</th>
		   	<th style="width: 4%; text-align: center;"></th>      

		 	</tr>
	    </thead> 
	   		  
		 	<tbody id="dynmic_row">
		  
	      	</tbody> 

        </table>
					 
		    <td>
			   <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			   <i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		    </td> 
			
       </div>      <!--panel panel-footer-->
    </section>
 
<!--  End add row -->	
		 
	   <div class="full-width-box text-center">		
			@if(request()->route('id'))
			<button class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Update</button> 
			@else
			<button id="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button> 
			@endif
			<a href="{{route('stock_reservation_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	 </form>
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->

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


		$('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#material_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		$('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#reserve_for').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#cost_center').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
		$('#department').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#uom_1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});


		
		
		// Comparing request quantity with available quantity of material

       	jq('tbody').delegate('.quantity','keyup',function(){
	  
        var tr=jq(this).parent().parent();

        var available_qty = tr.find('.aquantity').val();
        var request_qty = tr.find('.quantity').val();

		if(parseInt(request_qty) <= parseInt(available_qty)){
			 
			jq("#submit").prop('disabled', false);
		}
		else
		{ 
			Swal.fire({
			
			icon: 'error',
			title: 'quantity should be lesser than stock',
			showConfirmButton: false,
			timer: 2000

			}) 

			jq("#submit").prop('disabled', true);

		}
		   
		 
    	}); 



		@if(count($distibutor)<=1)
			   
		    var distibutor_id= jq('#distributor').val();

			get_stock_reservation_warehouse(distibutor_id);

		@endif

		$("#distributor").change(function(){
				 
			var distibutor_id= jq('#distributor').val();

			get_stock_reservation_warehouse(distibutor_id);
			  
		});

 
		$("#reserve_for").change(function(){
		 
		   var reserve_for = jq('#reserve_for').val();
	       if(reserve_for == 1){
			jq('#1').show();  
			jq('#production_data').hide();  

			jq('#2').hide();  
			jq('#3').hide();  
			jq('#4').hide();  
			jq('#5').hide();  
			jq('#6').hide();  
			
			 
	       }
			else if(reserve_for==2){
			jq('#2').show();  
			jq('#production_data').show();  
			jq('#1').hide();  
			jq('#3').hide();  
			jq('#4').hide();  
			jq('#5').hide();  
			jq('#6').hide();  
			 
			}
			else if(reserve_for==3){
			jq('#3').show();  
			jq('#production_data').hide();  

			jq('#2').hide();  
			jq('#1').hide();  
			jq('#4').hide();  
			jq('#5').hide();  
			jq('#6').hide();   

			}else if(reserve_for==4){
			jq('#4').show();
			jq('#production_data').hide();  

			jq('#2').hide();  
			jq('#1').hide();  
			jq('#3').hide();  
			jq('#5').hide();  
			jq('#6').hide();   

			}else if(reserve_for==5){
			jq('#5').show();  
			jq('#production_data').hide();  

			jq('#2').hide();  
			jq('#1').hide();  
			jq('#3').hide();  
			jq('#4').hide();  
			jq('#6').hide();   

			}
			else {
		    jq('#6').show();  
			jq('#production_data').hide();  

			jq('#2').hide();  
			jq('#1').hide();  
			jq('#3').hide();  
			jq('#4').hide();  
			jq('#5').hide();   
			 
			}
		});
  
	 
		
		jq('#dynmic_row').empty();

		$(".addRow").removeAttr('disabled');
		$(".addRow").click();
		
		

		$("#material_type").change(function(){

			var material_type = jq("#material_type").val();

			if(material_type == 0){

			var element = $(this).find('option:selected'); 
			var material_type = element.attr("data-value");

			}
			get_material_name(1, material_type);

		});



		$("#reserve_for").change(function(){

             var production=$("#reserve_for").val();

			     if(production=='2'){
					 get_production_data();
				 }else{

                    $("#div1").remove();

				 }
               
		});

		$("#production_data_id").change(function(){

			var production_data_id=$("#production_data_id").val();
			var warehouse=$("#warehouse_id").val();
			get_bills_of_material_data(production_data_id,warehouse)
			
			});


		function get_production_data()
		 {
			 jq.ajax({
				url:"{{URL('get_production_data')}}",
				type:"GET",

				success:function(response)
				{
					jq('#production_data_id').html(response);
					$('#production_data_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
					$('#production_data_id')[0].sumo.reload(); 
				}
			 })
		 }

		 function get_bills_of_material_data(production_data_id,warehouse)
		 {
			 jq.ajax({
				url:"{{URL('get_bills_of_material_data/')}}"+"/"+production_data_id+"/"+warehouse,
				type:"GET",

				success:function(response)
				{
					$('#new_table').hide();
					$('#new_table12').show();
					var data = jQuery.parseJSON(response);
				    $('#new_table12').html(data.html);
			  
				}
			 })
		 }
   
			   $(document).on('click', '.delete_row', function () {
				 
					$(this).closest('tr').remove();
					 
				});

		get_material_name(1, 3);
 
		<!--Trading Center-->
		jq("#get_material_1").change(function(){
			alert('hello');
			var get_material_1 = jq('#get_material_1').val();
			get_material_name(1, get_material_1);

		});
           
  
});
	 
<!--add row	-->	
	var i=0;

	//var brand_id = jq('#brand_id').val();
	$(".addRow").prop("disabled", true);

    jq('.addRow').on('click',function(){
		i++;
		var material_type = jq("#material_type").val();

		if(material_type == 0){

		var element = $(this).find('option:selected'); 
		var material_type = element.attr("data-value");

		}

        addRow(i,material_type);
    });
	
<!--getting material of first row-->		
	$('#get_material_0').change(function(){
	
	   var row=0;
	   
	   alert('oolll');
	   
	   get_material_details_stock_re(material_id,row);
	    var material_id =  jq('#get_material_0').val();
	  
	   
     });
		 
/* <!--add row -->
		var i=0; 
		jq('.addRow').on('click',function(){
		i++;
		addRow(i);
		}); 
		
		  */

	 var row=0;
	 
		function addRow(value, material_type){

		var tr='<tr id="row_'+value+'">'+
		   
		' <td style="width: 15%;" id="s_no_"> '+value+'</td>'+
		
		'<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'" name="material_name[]" class="form-control get_material" ></td>'+

		'<td id="uitem" style="width: 10%;" class="text-center"><label class=" font-weight-bold " id="luom_'+value+'"></label> <input type="hidden" id="uom_'+value+'" name="uom[]" class="form-control get_uom"></input> </td>'+
			 
		'<td id="aqty" class="text-right"> <label class=" font-weight-bold ml-4 " id="laqty_'+value+'"></label> <input autocomplete="off" type="hidden" value="" id="aqty_'+value+'" name="aquantity[]" class="form-control aquantity text-center"></td>'+

		'<td id="qitem"><input autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity"  onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+
 
		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		  
		jq('#dynmic_row').append(tr);
  
		get_material_name(value, material_type);

		$('#get_material_'+value+'').change(function(){
			
		//var route12 = jq('#route_id1').val();
		var material_id = jq('#get_material_'+value+'').val();
		var warehouse_id = jq('#warehouse_id').val();
		get_material_details_stock_re(material_id,value);
		get_material_available_qty(warehouse_id, material_id, value)
		
		});

		 
		};
		
		 
		  
<!--end add row -->
<!--get_material_uom-->
	function get_material_details_stock_re(material_id,row){
		
		jq.ajax({
		url: "{{ URL('get_material_details_stock_re/') }}"+"/" +material_id+'/'+row,
		type:"GET",

		success:function(respons)
		{
		if(respons)
		{

		const uom = respons.split("-");

		document.getElementById('luom_'+row+'').innerHTML  = uom[0];
		jq('#uom_'+row+'').val(uom[1]);


		}
		}
		});
		}


	<!--get_material_available_qty-->
	function get_material_available_qty(warehouse_id,material_id,row){

		jq.ajax({
		url: "{{ URL('stock_reservation_material_avilable_qty/') }}"+"/" +warehouse_id+'/'+material_id+"/"+row,     
		type:"GET",

			success:function(respons)
			{
				document.getElementById('aqty_'+row).value = respons;
				document.getElementById('laqty_'+row+'').innerHTML = respons;
			}
		});
	}




 <!-- reseting Value-->
    	 function reset_value1(row){
			//document.getElementById('price_'+row+'').value ='';
		
			//document.getElementById('total_'+row+'').value ='';
		 
			document.getElementById('qty_'+row+'').value ='';
		   
		 
			<!--for lebel-->
		//	document.getElementById('lprice_'+row+'').innerHTML='';
		   
			//document.getElementById('ltotal_'+row+'').innerHTML='';
				
		     }



		// Getting Material Name
		function get_material_name(value,material_type){
			
			jq.ajax({
			url: "{{ URL('get_material_name/') }}" +"/" +material_type,
			type:"GET",

			success:function(respons){
			
			if(respons)
			{
			jq('#get_material_'+value+'').html(respons);
			$('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#get_material_'+value+'')[0].sumo.reload(); 
			}
			}
			});
		}

		<!-- Deleting row-->
		function deleteRow(r,row) {

		if(row==1){
			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
		
		  }
		else{

		var i = r.parentNode.parentNode.rowIndex;
		document.getElementById("myTable").deleteRow(i);
		}
		 // calculate();
		 // check_pricing_plan();
		}


		// Getting Distributor Warehouse
 
		function get_stock_reservation_warehouse(distibutor){
	    jq.ajax({
         url: "{{ URL('get_stock_reservation_warehouse/') }}" +"/" +distibutor,
         type:"GET",
         success:function(respons){
			 
            jq('#warehouse').html(respons);
		  
			$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#warehouse')[0].sumo.reload();
          
         }
        });
       	}  


</script>
       




                

