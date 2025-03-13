@include('theme_layout/header')
@include('theme_layout/nav')
<style>
			#img
		{
			
			left: 965px !important;
            top: 302px !important;
            
		}
	 .loadering
      {
          position: absolute;
          top:0px;
          right:0px;
          width:100%;
          height:100%;
          background-color:#978e8e8c;
          background-size:115px;
          background-repeat:no-repeat;
          background-position:center;
          z-index:10000000;
          background-image: url(http://174.138.3.35/sfa_distributor/public/images/logos/load.png.gif);
      }
</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Stock Request
	 </div>
	</div>      <!--page-title-heading-->
	    @php 
	         $role=login_role_info();
			 $route1=explode(",",$role->route_id);
		@endphp        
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
	 <div class="card-body">
	   @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
		 @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif
		<h5 class="card-title"></h5> 

	 <div class="loadering" style="display: none;"></div>
	 
	 <form id="material_form" method="post">
			{{ csrf_field() }}
			
	  <div class="form-group row"> 	
	  <input  maxlength="120"  name="pricing_plan_applied" id="pricing_plan_applied"  type="hidden" class="form-control" value="" autocomplete="off" required>

	  <div class="col-md-4">
		 <div class="position-relative form-group">
		   <label  class="font-weight-bold" for="customer_type" class="">Stock Request No:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input  type="text" readonly id="invoice_number" name="invoice_number" class="form-control" value="{{$last_code}}" autocomplete="off"> 
		  </div>      <!--position-relative form-group-->
	    </div>  

	  <div class="col-md-4">
		 <div class="position-relative form-group">
		 
		   <label  class="font-weight-bold" for="customer_type" class="">Stock Request Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input  type="date" id="load_date" name="load_date" class="form-control" autocomplete="off" required> 
			 
			<input autocomplete="off"  type="hidden" id="created_by_salesman" name="created_by_salesman" class="form-control" value="0">  			
		
		 </div>      <!--position-relative form-group-->
	    </div>  

	     @include('Common_dropdown.commonDropdown', ['type' => 'route', 'routedata' => $route])
	         
		<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">				   
		<div class="col-md-4">
		 <div class="position-relative form-group ">
		 
			<label class="font-weight-bold ml-2" for="salesman" class="">Salesman<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  
			<input value="" id="warehouse_id" type="hidden" name="warehaouse_id" class="form-control " autocomplete="off"> 
			<input value="" id="route_id1" type="hidden" name="route_id1" class="form-control " autocomplete="off"> 
			@if(request()->route('id')) 
			<input name="route_id" id="route_id" value="{{ request()->route('id') ? $get_data->route_id : '' }}" type="hidden" autocomplete="off"> 
			<input name="salesman_id" id="salesman_id" value="{{ request()->route('id') ? $get_data->salesman_id : '' }}" autocomplete="off" type="hidden"> 
			<select class="mb-2 form-control" name="salesman" id="salesman_add" required > 
			</select> 
			@else 
			<select class="mb-2 form-control" name="salesman" id="salesman_add" required >
			</select>	
			@endif 
		     
		 </div>      <!--position-relative form-group-->
	    </div> 
        <div class="col-md-4">
		 <div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="salesman" class="">Route Warehouse<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	
			<select class="mb-2 form-control" name="route_warehouse" id="route_warehouse" required >
			</select>
		 </div>      <!--position-relative form-group-->
	    </div>	
		 
	   </div>      <!--form-group row-->
						
	   <!-- <div class="mb-5" > 
		  <h5><p class="font-weight-bold float-right">Stock Request No:#{{$last_code}}</bold></p></h5>
	   </div>   -->
<!--  add row -->
		<section> 
		<div class="panel panel-footer"  >
		<img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab"  width="120" height="50">
       <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr> 
		   <th style="min-width:510px; text-align: center;">Material</th>
		   <th style="min-width: 140px; text-align: center;">UOM</th>
		   <th style="min-width: 80px; text-align: center;">Available Stock (Pcs)</th>
           <th style="width:8%; text-align: center;">Qty</th>
		   <th style="min-width: 120px; text-align: center;">Unit Price</th> 
		   <th style="min-width: 120px; text-align: center;">Total Amount</th>     
		   <th  style="min-width: 100px;"></th>      
		 </tr>
	    </thead> 
	   		  
		 <tbody id="dynmic_row">
		  <tr id="row_0">
			<td style="width: 30%;" id="mitem_0" > 
			 <select type="text" id="get_material_0" name="material_name[]" class="form-control get_material" required>
			 <option value=""></option>
			 @foreach($material as $material_name)
			 <option value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			 @endforeach
			 </select> 
			</td>
			<td id="uitem_0" style="width: 15%;">
			 <select  id="uom_0" name="uom[]" class="form-control get_uom"> 
			 <option value=""></option> </select> 
			</td> 
			<td id="avtem_0">
		        <label  style="text-align:center;"  class=" font-weight-bold ml-2 " id="avuom_0" for="comment"> 
		        </label>
	       </td> 
			<td id="qitem_0" style="width: 15%;">
			 <input autocomplete="off"  value=""  id="qty_0" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
			 <input autocomplete="off" id="rowm_0" type="hidden" name="rowm[]" value="1" class="form-control rowm" required>
		     <input autocomplete="off" id="is_greatter_qty_0" type="hidden" name="is_greatter_qty[]" value="1" class="form-control is_greatter_qty">
			</td> 
			<td id="pitem_0">
			 <label   class="lprice font-weight-bold ml-5 " id="lprice_0" for="comment">     </label>
			 <input autocomplete="off" value=""  id="price_0" type="hidden" name="price[]" class="form-control price">
			 <input autocomplete="off" value=""  id="packing_size_0" type="hidden" name="packing_size[]" class="form-control packing_size">
			
			 <input autocomplete="off" value=""  id="begpacking_size_0" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">

			 <input autocomplete="off" value="0"  id="pricing_plan1" type="hidden" name="pricing_plan[]" class="form-control pricing_plan">
			</td> 
			<td id="titem_0">
			 <label    class="ltotal font-weight-bold ml-5 " id="ltotal_0" for="comment">     </label>
			 <input autocomplete="off" value=""  id="total_0" type="hidden" name="total[]" class="form-control total"> 
			</td> 
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
			  <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		   </tr>
	      </tbody> 
        </table>
					 
		    <td>
			   <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			   <i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		    </td> 
			
       </div>      <!--panel panel-footer-->
        </section>

		<input  autocomplete="off" value="" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control ">


<!--  End add row -->	
		<div class="full-width-box">	
		<table class="table  table-bordered float-right auto-width-table">

			@php
			$space=" ";
			@endphp
		  <tr>
			<td  class="bg-faded ">
			  <strong class="float-left">Load Total:{{$space}}({{$login_user->currency_notation}})</strong></td>
			<td id="" class="font-weight-bold ">   
			  <span  class="font-weight-bold ml-1 float-righ" id="invoice_amount_total">0.00</span></td> 
		  </tr> 
        </table>
		</div>

	   <div class="full-width-box text-center">		
			@if(request()->route('id'))
			<button class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Update</button> 
			@else 
			<button id="submit" class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Save</button> 
			@endif
			<a href="{{route('salesman_load_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	 </form>
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->

@include('theme_layout/footer')
				
<script>

// function checkForm(form)
// 			{ 
// 				var finalqty=0;
// 	               jq('.is_greatter_qty').each(function() {
//                       var count_greatter_qty=jq(this).val()-0;
// 			          finalqty+=count_greatter_qty;
			 
//                      });

// 					 if(parseInt(finalqty)<=0)
//                      {
// 						form.btnsubmit.disabled = true;
// 				        return true;
// 					 }else{
// 						Swal.fire({
// 							icon: 'error',
// 							title: 'Material Is Out Of Stock!',
// 							})
						 
// 						return false;

// 					 }
// 					 form.btnsubmit.disabled = false;


// 			}

		var jq = $.noConflict();

		jq(document).ready(function(){
			 jq("#back").click(function(){
				   window.history.back();
			   }) 
			   <!--Trading Center-->
		$('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		@if(count($route1)<=1)
				var routename = jq('#routename').val();
				var res = routename.split("-");
		        document.getElementById("warehouse_id").value = res[1];
				document.getElementById("route_id1").value = res[0];
				get_salesman(res[0]);
				get_route_warehouse(res[0]);

				jq('#dynmic_row').empty();
		
				$(".addRow").removeAttr('disabled');
				$(".get_material_1").removeAttr('disabled');

				$("#invoice_amount_total").html("0.00");

				i = 0;
				$(".addRow").click();
		   @endif

		var routename = '';
		$("#routename").change(function(){
			
		var routename = jq('#routename').val();
		var res = routename.split("-");
			//alert(res);
				document.getElementById("warehouse_id").value = res[1];
				document.getElementById("route_id1").value = res[0];
				get_salesman(res[0]);
				get_route_warehouse(res[0]);

				jq('#dynmic_row').empty();
		
				$(".addRow").removeAttr('disabled');
				$(".get_material_1").removeAttr('disabled');

				$("#invoice_amount_total").html("0.00");

				i = 0;
				$(".addRow").click();

		//get_salesman(routename);
		});
		function get_salesman(route_id){
			
		jq.ajax({
		url: "{{ URL('/saleman_load/get_salesman/') }}" +"/" + route_id,
		type:"GET",

			success:function(respons){
			
				if(respons){
				
					jq('#salesman_add').html(respons);
					$('#salesman_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
					$('#salesman_add')[0].sumo.reload();   
				}
			}
		});
		}
		 
		 
		function get_route_warehouse(warehouse_id){
			
			jq.ajax({
			url: "{{ URL('get_route_warehouse_for_salesman_load') }}" +"/" + warehouse_id,
			type:"GET",

				success:function(respons){
				
					if(respons){
					
						jq('#route_warehouse').html(respons);
						$('#route_warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#route_warehouse')[0].sumo.reload();   
					}
				}
			});
		}
		 
		 
		 
		 
		});
		<!--row calculation-->
		jq('tbody').delegate('.quantity,.price','keyup',function(){
			


		jq('#img').show();
		$('.loadering').show();

		var gst=18;
		var per=100;
		var tr=jq(this).parent().parent();
		var quantity=tr.find('.quantity').val();
		var begpacking_size1=tr.find('.begpacking_size').val();
		var uom_id=tr.find('.get_uom').val();
        var material_id=tr.find('.get_material').val();
        var value=tr.find('.rowm').val();

		if(quantity==''){
		
		reset_value();
		function reset_value(){

				tr.find('.total').val('');
				tr.find('.gross').val('');
				tr.find('.vat').val('');
				tr.find('.net_amount').val('');
				tr.find('.ltotal').text('');
				tr.find('.lprice').text('');
				tr.find('.packing_size').val(0);
				 var routename = jq('#routename').val();
	         	 var res = routename.split("-");
				 var warehouse1_id =  res[1];	
				 var packing_size=tr.find('.packing_size').val();	   
		    	check_availbl_stock(warehouse1_id,uom_id,material_id,value,packing_size);
		}
		}
		
		else{
		var price=tr.find('.price').val();
		const options = { 
			  minimumFractionDigits: 2,
			  maximumFractionDigits: 2 
			};
		   const formatted = Number(price).toLocaleString('en', options);
		      tr.find('.lprice').text(formatted);
		var actual_alt_packing_size=(quantity*begpacking_size1);

		

		<!--calculate vat for setting in input-->
		var vat=(price*gst/per);
		//var vat1=Math.trunc(vat);
		var total=(quantity*price);
		var gross=(quantity*price);
		tr.find('.total').val(total);
		tr.find('.gross').val(total);
		tr.find('.vat').val(vat);
		tr.find('.packing_size').val(actual_alt_packing_size);

		setTimeout(function(){
			tr.find('.quantity').prop('readonly', false);
		    calculate();  
			jq('#img').hide();
		$('.loadering').hide();
		}, 500);
          var gross_value1 = gross.toLocaleString(
			  undefined, 
			  { minimumFractionDigits: 2 }
			  );
			  var vat_value1 = vat.toLocaleString(
			  undefined, 
			  { minimumFractionDigits: 2 }
			  );
			  var total_value1 = total.toLocaleString(
			  undefined, 
			  { minimumFractionDigits: 2 }
			  );
     tr.find('.ltotal').text(total_value1);

<!--getting stored vat-->
		var get_vat=tr.find('.vat').val();
		var net_amount=(price-get_vat);
		tr.find('.net_amount').val(net_amount);

		         var routename = jq('#routename').val();
	         	 var res = routename.split("-");
				 
				 var warehouse1_id =  res[1];	
				 var packing_size=tr.find('.packing_size').val();	   
		    	check_availbl_stock(warehouse1_id,uom_id,material_id,value,packing_size);
		}

		calculate();
		});

		function check_pricing_plan(){
            var pricing_id_total=0;
            var is_pricing_applied=0;
           setTimeout(function(){
                        jq('.pricing_plan').each(function() {
								var total=jq(this).val()-0;
								pricing_id_total=total;
								is_pricing_applied+=total;
								if(pricing_id_total>0){
						        document.getElementById("pricing_plan_applied").value = pricing_id_total;
						      }
				           });

						     if(is_pricing_applied==0){
						        document.getElementById("pricing_plan_applied").value ='0';
						      }
					 }, 200);

	    	}

		 function calculate(){
			 var ftotal=0;
			 var fnet_total=0;
	
<!-- total calculation-->
        setTimeout(function(){
			setTimeout(function(){	 			 
					  $('.loadering').hide();
					  jq('#img').hide();
				 }, 500);
                  jq('.total').each(function() {
                  var total=jq(this).val()-0;
			      ftotal+=total;
			 
                     });
                  var total_value = ftotal.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    );
                   document.getElementById("invoice_amount_total").innerHTML  = total_value;
				   document.getElementById("invoice_amount_totali").value = ftotal;
                   
               }, 200);
			   
    } 

<!-- reset value-->
<!--total calculation-->
<!--end calculation -->
<!--add row -->
		var i=0;

		$(".addRow").prop("disabled", true);
		$("#get_material_0").prop("disabled", true);


		jq('.addRow').on('click',function(){
		i++;
		addRow(i);
		});

		$('#get_material_0').change(function(){
			var material_id1 = jq('#get_material_0').val();
			var routename = jq('#routename').val();
			var res = routename.split("-");
			var warehouse1_id =  res[1];
			var row=0;
			reset_value1(row);
							
			calculate(); 
			get_material_details(material_id1,row);

		  setTimeout(function(){
			var uom_id = jq('#uom_0').val();
			get_material_price(uom_id,material_id1,row);
			get_material_alt_packing_size(uom_id,material_id1,row);
			get_available_stock_material_salesman(material_id,warehouse1_id,value)

		  }, 1000);
		 });
		
		jq('#uom_0').change(function(){
		var row=0;
		var uom_id = jq('#uom_0').val();

		var material_id = jq('#get_material_0').val();
						 reset_value1(row);
						 calculate(); 
		
		get_material_price(uom_id,material_id,row);
		get_material_alt_packing_size(uom_id,material_id,row);
		});
		function addRow(value){
		
		var tr='<tr id="row_'+value+'">'+
		'<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'" name="material_name[]" class="form-control get_material" required=""></td>'+

		'<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control get_uom"><option value=""></option></select> </td>'+'<td id="avtem_'+value+'"><label  style="text-align:center;"  class=" font-weight-bold ml-2 " id="avuom_'+value+'" for="comment"></label></td>'+

		'<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"><input autocomplete="off" id="rowm_'+value+'" type="hidden" name="rowm[]" value="'+value+'" class="form-control rowm" required=""> <input autocomplete="off" id="is_greatter_qty_'+value+'" type="hidden" name="is_greatter_qty[]" value="0" class="form-control is_greatter_qty"></td>'+

		'<td id="pitem_'+value+'"><label    class="lprice font-weight-bold ml-5 " id="lprice_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"> <input autocomplete="off" value="0"  id="pricing_plan'+value+'" type="hidden" name="pricing_plan[]" class="form-control pricing_plan"></td>'+


		' <td id="titem_'+value+'"><label   class="ltotal font-weight-bold ml-5 " id="ltotal_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total"><input autocomplete="off" value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross"></td>'+


		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row').append(tr);


		get_material(value);

		$('#get_material_'+value+'').change(function(){
			
		var route12 = jq('#route_id1').val();
		var material_id = jq('#get_material_'+value+'').val();
		get_material_details(material_id,value);
		var routename = jq('#routename').val();
			var res = routename.split("-");
			var warehouse1_id =  res[1];
		setTimeout(function(){
		var uom_id = jq('#uom_'+value+'').val();

		reset_value1(value);
		calculate();
		get_material_price(uom_id,material_id,value,route12);
		get_material_alt_packing_size(uom_id,material_id,value);
		get_available_stock_material_salesman(material_id,warehouse1_id,value)

		}, 1000);
		});

		jq('#uom_'+value+'').change(function(){

		var route12 = jq('#route_id1').val();	
		var uom_id = jq('#uom_'+value+'').val();
		var material_id = jq('#get_material_'+value+'').val();

		 reset_value1(value);
		 calculate();
		get_material_price(uom_id,material_id,value,route12);
		get_material_alt_packing_size(uom_id,material_id,value);

		});
		};
<!--end add row -->
<!--get_material_uom-->
	function get_material_details(material_id1,row){
		
		jq.ajax({
		url: "{{ URL('get_material_detailsUom11/') }}"+"/" +material_id1+'/'+row,
		type:"GET",

		success:function(respons)
		{
		if(respons)
		{
		jq('#uom_'+row+'').html(respons);
		}
		 }
		  });
		}

 <!-- reseting Value-->
    	 function reset_value1(row){
			document.getElementById('price_'+row+'').value ='';
		
			document.getElementById('total_'+row+'').value ='';
		 
			document.getElementById('qty_'+row+'').value ='';
		   
		 
			<!--for lebel-->
			document.getElementById('lprice_'+row+'').innerHTML='';
		   
			document.getElementById('ltotal_'+row+'').innerHTML='';
				
		     }
<!--get_material_price-->
		function get_material_price(uom_id1,material_id1,row,route12){
			
		jq.ajax({
		url: "{{ URL('get_material_price11') }}"+"/" +uom_id1+'/'+material_id1+'/'+route12,
		type:"GET",

		success:function(respons){
		
		if(respons)
		{
		     /* document.getElementById('price_'+row+'').value =respons; */
		      var price_result=respons.split("-");
			  
		      document.getElementById('price_'+row+'').value =price_result[0];
		      document.getElementById('pricing_plan'+row+'').value =price_result[1];

			  check_pricing_plan();
		 // document.getElementById('lprice_'+row+'').innerHTML  = new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(respons);
		}
		}
		});
		}
		function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('get_load_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons){
          
            if(respons)
			{	
		         
				 document.getElementById('packing_size_'+row+'').value =respons;
				 document.getElementById('begpacking_size_'+row+'').value =respons;
			}
          }
       });
     }

<!--get_material_name-->
		function get_material(value){
			
		jq.ajax({
		url: "{{ URL('get_material1/') }}",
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

			function check_availbl_stock(warehouse1_id,uom_id1,material_id1,row,quantity){
				   
				jq.ajax({
				url: "{{ URL('check_availbl_stocks123/') }}"+"/" +warehouse1_id+'/'+uom_id1+'/'+material_id1,       
				type:"GET",
				
			success:function(respons){
			
				if(respons)
				{
					if(parseInt(quantity)>parseInt(respons)){
					
						jq('#is_greatter_qty_'+row+'').val(1);
						document.getElementById('row_'+row+'').style.border = "solid red";
					}
					else
					{
						document.getElementById('row_'+row+'').style.border = "1px solid #e9ecef";
						/* get_material_price(warehouse1_id,uom_id1,material_id1,row); */
						jq('#is_greatter_qty_'+row+'').val(0);
					}	
				}
			  }
	    	});
		}
 
		function get_available_stock_material_salesman(material_id,warehouse1_id,value){
			jq.ajax({
			url: "{{ URL('get_available_stock_material_salesman_stock/') }}"+"/"+material_id+"/"+warehouse1_id,
			type:"GET",
			success:function(respons){
				 
				jq('#avuom_'+value+'').html(respons);
	 		   
			}  
			});
		}  

		<!-- Deleting row-->
		function deleteRow(r,row) {
			$('.loadering').show();

		if(row==1){
			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
				$('.loadering').hide();
		
		  }
		else{
			setTimeout(function(){	 			 
					  $('.loadering').hide();
				 }, 500);

		var i = r.parentNode.parentNode.rowIndex;
		document.getElementById("myTable").deleteRow(i);
		}
		  calculate();
		  check_pricing_plan();
		}
 
		  // inserting data here
		  $(".btnsubmit").click(function(){ 
             
				var finalqty=0;
				jq('.is_greatter_qty').each(function() {
					var count_greatter_qty=jq(this).val()-0;
					finalqty+=count_greatter_qty;
			    });
				 $('.loadering').show();
  
			  if(finalqty > 0)
			   {

				  Swal.fire({
					  icon: 'error',
					  title: 'Material Is Out Of Stock!',
				  });
				 $('.loadering').hide();

				  return false;

			   }
			  else{  
 
				  const get_uom=[];
				  const quantity=[]; 
				  const price=[];
				  const get_material =[];
				  const packing_size=[];
				  const pricing_plan=[];
				  const total=[];
				  
                  var invoice_number=$('#invoice_number').val();
				  var load_date=$('#load_date').val();
				  var created_by_salesman=$('#created_by_salesman').val();
				  var routename=$('#routename').val();
				  var salesman_add=$('#salesman_add').val();
				  var route_warehouse=$('#route_warehouse').val();
				  var route_id1=$('#route_id1').val();   
				  var warehaouse_id=$('#warehouse_id').val();
				  var pricing_plan_applied=$('#pricing_plan_applied').val();
				  var invoice_amount_totali=$('#invoice_amount_totali').val();
					
				  $.each($(".get_uom"), function() {
					get_uom.push($(this).val()); 
				  });
 
				  $.each($(".quantity"), function() {
					  quantity.push($(this).val()); 
				  });
 
				  $.each($(".price"), function() {
					  price.push($(this).val()); 
				  });
 
				  $.each($(".get_material"), function() {
					  get_material .push($(this).val()); 
				  });
 
				  $.each($(".total"), function() {
					  total.push($(this).val()); 
				  });
 
				  $.each($(".packing_size"), function() {
					  packing_size.push($(this).val()); 
				  });
				  $.each($(".pricing_plan"), function() {
					  pricing_plan.push($(this).val()); 
				  });
				   
				  $('#btnsubmit').attr('disabled',true);  
 
				  let formData = new FormData();
				  formData.append("invoice_number", invoice_number);  
				  formData.append("load_date", load_date);  
				  formData.append("created_by_salesman", created_by_salesman);  
				  formData.append("route", routename);  
				  formData.append("salesman", salesman_add);  
				  formData.append("route_warehouse", route_warehouse);  
				  formData.append("route_id1", route_id1);  
				  formData.append("warehaouse_id", warehaouse_id);  
				  formData.append("pricing_plan_applied", pricing_plan_applied);  
				  formData.append("invoice_amount_totali", invoice_amount_totali); 
				  formData.append("uom", get_uom);
				  formData.append("quantity", quantity);
				  formData.append("price", price);
				  formData.append("total", total); 
				  formData.append("material_name", get_material); 
				  formData.append("packing_size", packing_size); 
				  formData.append("pricing_plan", pricing_plan); 
				      
				  $.ajaxSetup({
					  headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					  }
				   });
  
				  $.ajax({
					  url:"{{route('salesman_load_store')}}",    
					  data: formData,
					  processData: false,
					  contentType: false,
					  type: 'POST',
					  success: function (responce) 
					   {
						   $('#btnsubmit').prop('disabled', true);
						  
						  if(responce.status==true)
						   {
			                  $('.loadering').hide();

								  Swal.fire({
								  icon: 'success',
								  title: ''+responce.message,
								  showConfirmButton: false,
								  timer: 1000
								  }); 
								  setTimeout(function(){
									  location.replace("{{ URL('salesman_load_list/') }}");
								  }, 1000);
						   }
						  else
						   {
			                  $('.loadering').show();

								  Swal.fire({
								  icon: 'error',
								  title: ''+responce.message,
								  showCancelButton: false,
								  confirmButtonText: 'Ok'
								  });
						   }
 
					   }
				   });
					return false;
				}
			});


 
		@if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
			if(toster!=''){
			Swal.fire({
			 
			icon: 'success',
			title: ''+toster,
			showConfirmButton: false,
			timer: 2000
			})
			}
			
			{{ Session::forget('successMessage') }}
			
			@elseif(Session::has('alertMessage'))
			var toster=jq('#toster_id').val();
			if(toster != ''){
			Swal.fire({
			 
			icon: 'warning',
			title: ''+toster,
			showConfirmButton: false,
			timer: 4000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif 

</script>
       




                

