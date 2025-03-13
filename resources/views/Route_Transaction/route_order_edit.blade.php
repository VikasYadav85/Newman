@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
      
	 <div>  
      
	   Edit	Route Order
	 </div>    
    </div>     <!--page-title-heading-->
	                       
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white">
	   </i> Back</a>
     </div>
    </div>      <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>       <!--app-page-title-->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
<div class="loadering" style="display: none;"></div>
	
	 
	  <form class="" data-toggle="validator" id="invoiceForm" method="POST" onsubmit="return checkForm(this);">
	  {{ csrf_field() }}

	 <!--  action="{{url('route_order_store')}}" -->
	  <div class="form-group row">
	  <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Order Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input autocomplete="off"  type="text" id="order_number" name="order_number" class="form-control" value="{{$get_data->order_number}}" readonly>
		 <span id="order_numbers" style="color:red;font-weight: bold;"></span>

		 <input  type="hidden" id="updated_id" name="updated_id" class="form-control" value="{{$get_data->id}}" >
		   </div>     <!--position-relative form-group--> 
	   </div>   

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Order Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		     <input autocomplete="off" type="date" id="invoice_date" name="invoice_date" value="{{$get_data->order_date}}" class="form-control" required>  
			 <span id="invoice_dates" style="color:red;font-weight: bold;"></span>

		</div>     <!--position-relative form-group--> 
	   </div>   
	  <input  maxlength="120" name="discount_applied_on" id="discount_applied_on"  type="hidden" class="form-control" value="{{Session::get('discount_applied_on')}}" autocomplete="off" required>
	  @if(isset($get_data->route_id))  
	  <div class="col-md-4">
		<div class="position-relative form-group">
		  <label for="city" class="ml-2 font-weight-bold">Route <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <select class="mb-2 form-control" name="routename" id="routename" required >
			@foreach($route as $route_data)
			<option {{$get_data->route_id==$route_data->id ? 'selected':''}} value="{{$route_data->id}}">
			{{$route_data->route_code}}-{{$route_data->route_name}}   
			</option>

			@endforeach
			<span id="discount_applied_ons" style="color:red;font-weight: bold;"></span>

		   </select>	
		 </div>     <!--position-relative form-group-->
	   </div>  
	
	  @endif
	  @if(count($route)>0)
       <div class="col-md-4">
		<div class="position-relative form-group">
		  <label for="city" class="ml-2 font-weight-bold">Salesman <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <select class="mb-2 form-control" name="salesman_id" id="salesman_order_sales" required >
			@foreach($get_data_salesman as $get_data_salesman_data)
				<option {{$get_data->salesman_id==$get_data_salesman_data->id ? 'selected':''}} value="{{$get_data_salesman_data->id}}">
				{{$get_data_salesman_data->salesman_code}}-{{$get_data_salesman_data->salesman_name}}   
				</option>  
			 @endforeach
	        <span id="salesman_order_saless" style="color:red;font-weight: bold;"></span>

		   </select>	
		 </div>     <!--position-relative form-group-->
	   </div>  
	   @endif
	   <div class="col-md-4">
        <div class="position-relative form-group">
		   <label for="city" class="ml-2 font-weight-bold">Trading Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
		   
            @if(isset($get_data->trading_center_id))  
		   <input name="route_id" id="route_id" value="{{$get_data->route_id}}" type="hidden" autocomplete="off"> 
		   <input name="trading_center_id" id="trading_center_id" value="{{ request()->route('id') ? $get_data->trading_center_id : '' }}" autocomplete="off" type="hidden">
		   <select class="mb-2 form-control" name="trading_center" id="trading_add" required > 
		   @foreach($get_data_tranding as $get_data_tranding_data)
		   <option {{$get_data->trading_center_id==$get_data_tranding_data->id ? 'selected':''}} value="{{$get_data_tranding_data->id}}">
			{{$get_data_tranding_data->trading_center_code}}-{{$get_data_tranding_data->trading_name}}  
			</option>  
			@endforeach
		   </select>   
		   <span id="trading_add1" style="color:red;font-weight: bold;"></span>
				
			@endif     
		</div>     <!--position-relative form-group-->    
	   </div>       
	    
	   <div class="col-md-4"> 
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Outlet Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
		   @if(isset($get_data->customer_id)) 
		   <select class="mb-2 form-control" name="customer_type" id="customer_add" required >  
		   @foreach($get_data_customer as $get_data_customer_data)
		   <option {{$get_data->trading_center_id==$get_data_customer_data->id ? 'selected':''}} value="{{$get_data_customer_data->id}}">
			{{$get_data_customer_data->customer_code}}-{{$get_data_customer_data->customer_name}}  
			</option>  
			@endforeach
			<span id="customer_add2" style="color:red;font-weight: bold;"></span>

		   </select>
            @endif

		      <input autocomplete="off"  type="hidden" id="region" name="region" class="form-control" value="{{$get_data->region_id}}">
		      <input autocomplete="off"  type="hidden" id="customer_segment" name="customer_segment" class="form-control" value="{{$get_data->customer_category}}"> 
	     
		</div>      <!--position-relative form-group--> 
	   </div> 
         
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Delivery Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		      <input autocomplete="off" type="date" id="route_delivery_date" name="route_delivery_date" class="form-control" 
			  value="{{$get_data->route_delivery_date}}" required>
			  <span id="route_delivery_date2" style="color:red;font-weight: bold;"></span>
		</div>     <!--position-relative form-group--> 
	   </div>  

	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold"> Vat Calculation<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		  </label>
		   <input maxlength="20" name="" id="" value="{{$get_data->vat_flag == 1 ? 'With VAT' : 'Without VAT'}}"  type="text" class="form-control"  readonly>
		     <input  name="vat_flag" id="vat_flag"  type="hidden" class="form-control" value="{{$get_data->vat_flag}}"  required></div>
		  </div>  
	  
	   <div class="col-md-4">
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2"  for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>		 
		   <input  autocomplete="off" maxlength="200" name="comment" id="comment"  type="text" class="form-control" value="{{$get_data->remark}}"  >
		   <span id="comments" style="color:red;font-weight: bold;"></span>
		   <input autocomplete="off" value="{{$get_data->warehouse_id}}" id="warehouse_id" type="hidden" name="warehaouse_id" class="form-control ">
		   <input autocomplete="off" value="{{$get_data->route_id}}" id="route_id1" type="hidden" name="route_id1" class="form-control ">
		   <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required>		  
		</div>     <!--position-relative form-group--> 
	   </div>    
      </div>
	   
<!--  add row -->

         <section>  
		 
		<div class="panel panel-footer" >

		<img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab"  width="120" height="50">
	
       <table class="table table-bordered users" id="myTable" >
        <thead>
         <tr> 
		   <th  id="mt"style="min-width:400px; text-align: center;">Material</th>
		   <th id="um"style="min-width: 120px; text-align: center!important;">UOM</th>
		   <th  id="qt"style="min-width: 100px; text-align: center!important;">Qty</th>
		   <th style="min-width: 100px; text-align: center!important;">Unit Price</th> 
		   <!-- <th style="min-width: 100px; text-align: left;">Vat</th> -->
		   <th style="min-width: 100px; text-align: center!important;">Net Amount</th>
		   <th style="text-align: center!important;">Discount</th>
		   <th style="min-width: 100px; text-align: center!important;">Basic Amount</th>
		   <th style="min-width: 120px; text-align: center!important;">Total</th>     
		   <th id="del"></th>      
		 </tr>
	    </thead>
		 
		<tbody id="dynmic_row">

		@foreach($get_data_details as $key=> $details)
		    @php
				$altpacksize1=$details->base_qty;
				$altpacksize12=$details->base_qty/$details->quantity;
			 @endphp
		 <tr id="row_{{$key}}">
			<?php 
					$discount_item=0; 
					$now = date('Y-m-d');
					$get_data_details =DB::table('tbl_discount as dheader')
					->select('dheader.*')
					->whereDate('dheader.from_date', '<=', $now ) 
					->whereDate('dheader.to_date', '>=', $now ) 
					->whereRaw("find_in_set($details->material_id,dheader.material_id)")
					->where('dheader.status','=','active') 
					->orderBy('dheader.id', 'DESC')
					->get();


					if(count($get_data_details)>0){
					$discount_item=1;

					}
			?>
		  <td style="width: 15%;" id="mitem_{{$key}}"> 
		   <select type="text" id="get_material_{{$key}}" name="material_name[]" class="form-control mat_sumo get_material" required="" placeholder="{{$key}}">
		   <option value="" ></option>
			@foreach($material as $material_name)
		   <option {{$details->material_id==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			@endforeach
		   </select> 
		    <input autocomplete="off" value="{{$details->brand}}"  id="get_brand_{{$key}}" type="hidden" name="brand[]" class="form-control brand" >
			<input autocomplete="off" value="{{$details->total}}"  id="get_material_category_{{$key}}" type="hidden" name="material_category[]" class="form-control material_category" data-id="{{$details->material_category_id}}">
			<input autocomplete="off" id="discount_item_{{$key}}" type="hidden" name="discount_item[]" value="{{$discount_item}}" class="form-control discount_item">
		  </td>

		  <?php 
             
			 $material_master2 = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation  FROM tbl_material_master as t1 LEFT JOIN tbl_unit_of_measurement as t2 ON find_in_set(t2.id, t1.alt_uom) WHERE t1.`id`='.$details->material_id.'');
			 
			 ?>

		  <td id="uitem_{{$key}}" style="width: 10%;">
		   <select  id="uom_{{$key}}" name="uom[]" class="form-control get_uom uoms" placeholder="{{$key}}"> 
		     @foreach($material_master2 as $uom_name)
									
			   <option {{$details->uom_id==$uom_name->id ? 'selected' : ''}}  value="{{$uom_name->id}}">
				{{$uom_name->unit_notation}}
			   </option> 			
			  @endforeach 
		  </td> 
		  <td id="qitem_{{$key}}"> 
		   <input autocomplete="off" value="{{$details->quantity}}"  id="qty_{{$key}}" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   <input autocomplete="off" id="rowm_{{$key}}" type="hidden" name="rowm[]" value="0" class="form-control rowm" required>
		   <input autocomplete="off" id="is_greatter_qty_{{$key}}" type="hidden" name="is_greatter_qty[]" value="0" class="form-control is_greatter_qty">
		  </td>
		  <td id="pitem_{{$key}}" style="text-align: right;">
		   <label  class="lprice font-weight-bold  " id="lprice_{{$key}}" for="comment">{{number_format($details->unite_price,2)}}</label>
		   <input autocomplete="off" value="{{$details->unite_price}}"  id="price_{{$key}}" type="hidden" name="price[]" class="form-control price" required=""> 
		   <input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
		   <input autocomplete="off" value="{{$altpacksize12}}"  id="begpacking_size_{{$key}}" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
		   <input autocomplete="off" value="{{$details->pricing_plan}}"  id="pricing_plan{{$key}}" type="hidden" name="pricing_plan[]" class="form-control pricing_plan">
		  </td>
		 
		   
		  <td id="naitem_{{$key}}" style="text-align: right;">
		   <label class="lnet_amount font-weight-bold " id="lnet_amount_{{$key}}" for="comment">0.00</label>
		   <input autocomplete="off" value="{{$details->net_amount}}"  id="net_amount_{{$key}}" type="hidden" name="net_amount[]" class="form-control net_amount">
		   <input autocomplete="off" value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" required=""> 
		   <input autocomplete="off" value="{{ Session::get('company_vat') }}"  id="isvat_{{$key}}" type="hidden" name="isvat[]" class="form-control isvat" required=""> 
		  </td>

		  <td id="ditem_{{$key}}" style="text-align: right;">
			<label   class="ldiscount font-weight-bold " id="ldiscount_{{$key}}" for="comment">{{number_format($details->discount,2)}}</label>
			<input autocomplete="off" value="{{$details->discount}}"  id="discount_{{$key}}" type="hidden" name="discount[]" class="form-control discount"> 
		   
			  <input value="{{$details->discount_id}}" id="discount_id{{$key}}" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off" data-id="{{$details->material_category_id}}">
			  <input value="" id="discount_type{{$key}}" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off">
		   </td> 

		  <td id="basam_{{$key}}" style="text-align: right;">
		   <label class="lbasic_amount font-weight-bold " id="lbasic_amount_{{$key}}" for="comment">{{number_format($details->gross_total,2)}}</label>
		     <input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross[]" class="form-control gross">
		  </td>
		  <td id="titem_{{$key}}" style="text-align: right;">
		   <label     class="ltotal font-weight-bold  " id="ltotal_{{$key}}" for="comment">{{number_format($details->total,2)}}</label>
		   <input autocomplete="off" value="{{$details->total}}"  id="total_{{$key}}" type="hidden" name="total[]" class="form-control total">
		   </td>
									
		  <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
		 </tr> 
		 @php
				$k=$key;
				@endphp
		 @endforeach  
		 <input value="{{$k}}" id="inc1" type="hidden" name="" class="form-control" autocomplete="off">

		</tbody> 
       </table>
		<td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			<i class="fa fa-plus text-white " aria-hidden="true" ></i> ADD</button>
		</td>
      </div>
        </section>
		</div>     <!--app-main__inner--> 

	   @php
		 $rr1= $get_data ;
	   @endphp
		<input autocomplete="off" value="{{$rr1->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control">  
		<input autocomplete="off" value="" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control ">
		<input autocomplete="off" value="{{$rr1->total_vat ?? ''}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control ">
		<input autocomplete="off" value="{{$rr1->net_total_amount ?? ''}}" id="net_amount_totali" type="hidden" name="net_amount_totali" class="form-control ">
		<input autocomplete="off" value="{{$rr1->total_invoice_value ?? ''}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control ">
		<input autocomplete="off" value="{{$rr1->total_discount ?? ''}}" id="discount_amount_totali" type="hidden" name="discount_amount_totali" class="form-control ">
		<input autocomplete="off" value="{{$rr1->footer_total ?? ''}}" id="footer_totali" type="hidden" name="footer_totali" class="form-control ">
 
		<input autocomplete="off" value="0" id="check_stock_availbility" type="hidden" name="check_stock_availbility" class="form-control ">
         <!--  End add row -->	

	  <div class="full-width-box">
    
	   <table class="table  table-bordered float-right auto-width-table">
		  
		@php
		$space=" ";
		$rr= $get_data ;
		 
		@endphp
	   
		<tr>
			 
            <td  class="bg-faded">
			 <strong class="float-left">Total Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="font-weight-bold">  
			 <span  class="font-weight-bold ml-1 float-right" id="footer_total">{{number_format($rr->footer_total,2)}}</span>
			</td> 
        </tr>

        <tr>
            <td  class="bg-faded">
			 <strong class="float-left">Basic Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="font-weight-bold">  
			 <span  class="font-weight-bold ml-1 float-right" id="gross_amount_total">{{number_format($rr->total_gross,2)}}</span>
			</td> 
        </tr>

		<tr>
            <td class="bg-faded">
			 <strong class="float-left">Discount Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td class="bg-white font-weight-bold">  
			 <span class="font-weight-bold ml-1 float-right" id="discount_amount_total">{{number_format($rr->total_discount,2)}}</span>
			</td>
        </tr>

        <tr>
            <td class="bg-faded">
			 <strong class="float-left">VAT Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="bg-white font-weight-bold">     
 			 <span class="font-weight-bold ml-1 float-right"  id="vat_amount_total">{{number_format($rr->total_vat,2)}}</span>
			</td>
        </tr>
		
      
		
        <tr>
            <td class="bg-faded">
			 <strong class="float-left">Net Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="bg-white font-weight-bold"> 
			 <span class="font-weight-bold ml-1 float-right" id="net_amount_total">{{number_format($rr->net_total_amount,2)}}</span>
			</td>
        </tr>
		
        <tr>
            <td class="bg-faded">
			 <strong class="float-left">Gross Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="bg-white font-weight-bold"> 
			 <span class="font-weight-bold ml-1 float-right" name="invoice_amount_total" id="invoice_amount_total">{{number_format($rr->total_invoice_value,2)}}</span>
			</td>  
        </tr>
		 
       </table>
					
					
	  </div>   
	  <div class="row ">
		<div class="col-md-5 ml-5">
		
	      <!--container--> 
	 </form>
	 </div>
			<button id="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button>
			<a href="{{route('route_order_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
		
	  </div> 
	      <!--row--> 
	    <!--card-body--> 
	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 

@include('theme_layout/footer')
<style>
	@media only screen and (max-width:480px) {

.bbtt
{
	margin-left:30%;
}

	}
	</style>
	
<script>
    var companyVat = {{ Session::get('company_vat') }};
</script>
<script>
 
   var jq = $.noConflict();

   jq(document).ready(function(){
	document.getElementById("customer_add").style.pointerEvents = "none";

	@if(count($route)<=1)

	$(".addRow").removeAttr('disabled');
    var routename =  jq('#routename').val();
	 
    var res = routename.split("-");
    document.getElementById("warehouse_id").value = res[1];
	document.getElementById("route_id1").value = res[0];
    get_trading(res[0]);
    salesman_order(res[0]);

	@endif

	   jq("#back").click(function(){
		   window.history.back();
	   });
<!--Trading Center-->
    $('.mat_sumo').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#salesman_order_sales').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#trading_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		var vat_flag = $('#vat_flag').val();
		 
		if(vat_flag == '1') {
			$('#session_vat').val(companyVat);
		} else {
			$('#session_vat').val(0);
		}
			$("#vat_flag").prop('disabled', true);  
	  
   	var routename = '';
	$("#routename").change(function(){

	$(".addRow").removeAttr('disabled');
    var routename =  jq('#routename').val();
	// alert(routename);
   // document.getElementById("order_typehidden").value = routename;
	var res = routename.split("-");
	 
    document.getElementById("warehouse_id").value = res[1];
	document.getElementById("route_id1").value = res[0];
    get_trading(res[0]);
    salesman_order(res[0]);
   });
	
  function get_trading(route_id){
     		 jq.ajax({
		      url: "{{ URL('route_order/route_order_trading/') }}" +"/" + route_id,
              type:"GET",
         success:function(respons){
          
            if(respons){
			
				jq('#trading_add').html(respons);
				$('#trading_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#trading_add')[0].sumo.reload(); 
			}
          }
       }); 
     }
	 
	 function salesman_order(route_id){
				 
		 jq.ajax({
		      url: "{{ URL('route_order/salesman_order/') }}" +"/" + route_id,
              type:"GET",
         success:function(respons){
          
            if(respons){
			
				jq('#salesman_order_sales').html(respons);
				$('#salesman_order_sales').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#salesman_order_sales')[0].sumo.reload(); 
			}
          }
       });
     }
	 
	 
	 <!-- get customer -->
	
	 $("#trading_add").change(function(){
		
        var trading_id =  jq('#trading_add').val();
	        
           get_getcustomer(trading_id);
     });
	 
	
	 function get_getcustomer(trading_id) {
				 
		 jq.ajax({
		      url: "{{ URL('route_order/route_order_customer/') }}" +"/" + trading_id,
              type:"GET",
              
          success:function(respons) {
         
            if(respons){
			
				jq('#customer_add').html(respons);
				$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#customer_add')[0].sumo.reload()
			}
          }
       });
     }

	 $("#customer_add").change(function(){
		
        var customer_add =  jq('#customer_add').val();
	        
           get_getcustor_region_category(customer_add);
     });
   
	 function get_getcustor_region_category(customer_add) {
		
		jq.ajax({
			 url: "{{ URL('saleman_invoice/get_getcustor_region_category/') }}" +"/" + customer_add,
			 type:"GET",
			 
		 success:function(respons) {
		
		   if(respons){
			   var res=respons.split("-");
			   jq('#customer_segment').val(res[0]);
			   jq('#region').val(res[1]);
			   
		   }
		 }
	  });
	}

 });
<!--row calculation-->
jq('tbody').delegate('.quantity,.price','keyup',function(){
    $('#submit').prop('disabled', true);
})
	jq('tbody').delegate('.quantity,.price','focusout',function(){
  $('.loadering').show();
		jq('#img').show();
	 var gst=0;
	 var per=118;
        var tr=jq(this).parent().parent();
        var quantity=tr.find('.quantity').val();
        var uom_id=tr.find('.get_uom').val();
        var material_id=tr.find('.get_material').val();
        var value=tr.find('.rowm').val();
        var begpacking_size1=tr.find('.begpacking_size').val();
		var discount_flag=0;
		var dtotal=0;
		tr.find('.quantity').prop('readonly', true);
		/* This section for discount */
		var dmaterial_id=tr.find('.get_material').val();
			var dbrand_id=tr.find('.brand').val();
			var dcategory_id=tr.find('.material_category').data('id');
			var customer_type=$('#distribution_type').val();

			var customer_segment=$('#customer_segment').val();
			var customer_region=$('#region').val();

			var value=tr.find('.rowm').val();
				
			discount_for=2;
			
			
			/* End discount section */ 
		
		if(quantity==''){
		
			
			reset_value();
			function reset_value(){
		      tr.find('.total').val('');
              tr.find('.gross').val('');
		      tr.find('.vat').val('');
		      tr.find('.net_amount').val(''); 
		      tr.find('.basic_amount').val('');  
			  tr.find('.ltotal').text('');
			  tr.find('.lprice').text('');
              tr.find('.lvat').text('');
			  tr.find('.lnet_amount').text('');
			  tr.find('.lbasic_amount').text('');
			  tr.find('.ldiscount').text('');
			  tr.find('.discount').val('');
		      tr.find('.discount_id').val('');
		      tr.find('.discount_type').val(''); 
			  tr.find('.packing_size').text(begpacking_size1);
		      //tr.find('.price').val('');
		     }
	    }
		
			//checking stock availble or not
			
			var isvat=tr.find('.isvat').val();
		var isexcise=tr.find('.isexcise').val();
		
		if(isvat==1){
		
			gst = jq('#session_vat').val();
		}
		 
    	var price=tr.find('.price').val();

		const options = { 
			  minimumFractionDigits: 2,
			  maximumFractionDigits: 2 
			};
		   const formatted = Number(price).toLocaleString('en', options);
			tr.find('.lprice').text(formatted);

			/* Getting total */ 

    	   var total=(quantity*price);
		   var total_value1 = total.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);

            tr.find('.ltotal').text(total_value1);
            tr.find('.total').val(total);

			var gross=(quantity*price);
					var gross_value1=0;
						if(Number.isInteger(gross)){
					        gross_value1 = gross;
						}else{
							 gross_value1 = tFixed(gross,2);
							 
						}
                    
                    var gross_val = parseFloat(gross_value1).toLocaleString(
						undefined, 
						{ minimumFractionDigits: 2 }
						);

			tr.find('.gross').val(gross_value1);
            tr.find('.lbasic_amount').text(gross_val);

		 
          var discount_applied_on = jq('#discount_applied_on').val();
		  if(quantity==''){
			quantity=0; 
		  }

		  const mat_array = [];

		  var cat_wise_total = 0;

			jq('.total').each(function() {

				var total_value=parseInt(jq(this).val());
					cat_wise_total+=total_value;

			}).promise().done( function(){ 

				getting_item();

			});

			function getting_item(){
			const mat_array = [];
				var i=0;
					jq('.get_material').each(function() {
						mat_array[i] = jq(this).val();
						i++;
					}).promise().done( function(){ 
					get_discount(mat_array,dcategory_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value);
				});
			}
   
		async  function  get_discount(mat_array,dbrand_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value){
           await jq.ajax({
				url: "{{ URL('route_invoice_get_discount/') }}"+'/' +mat_array+'/'+dbrand_id+'/' +cat_wise_total+'/' +dcategory_id+'/'+discount_for+'/'+quantity+'/'+customer_segment+'/'+customer_region,
				type:"GET",
				success:function(respons){
					 
						var result=respons.split("-");
						 
						tr.find('.discount').val(result[2]);
						tr.find('.discount_id').val(result[0]);
						tr.find('.discount_type').val(result[1]);
							if(result[1]>0){
								discount_flag=1;
								
							}
					}
				}).promise().done( function(){ 

					   discount_row_calculation();

					});
		}

	function discount_row_calculation(){
		setTimeout(function(){
        var final_total=0;
          var discount_value=tr.find('.discount').val();
		  
		  var discount_type=tr.find('.discount_type').val();
	      
          if(discount_applied_on==2)
		    {
				
				if(discount_flag==1){

					if(discount_type==1){

						       

								 get_discount_reverse_calculation(discount_type,discount_value,1);
						}else if(discount_type==2){
							    
							
								 get_discount_reverse_calculation(discount_type,discount_value,1);
						}

					}

                    if(final_total){
						var ldiscount = final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");
					}else{
						ldiscount=0;
					}
                     /*   tr.find('.ldiscount').text(ldiscount);
					   tr.find('.discount').val(final_total); */
			}
			else if(discount_applied_on==1)
			{
             
				     
				if(discount_flag==1){

					if(discount_type==1){

						     

								 get_discount_reverse_calculation(discount_type,discount_value,1);
						}else if(discount_type==2){


							    get_discount_reverse_calculation(discount_type,discount_value,1);
						}

				  }
					
			     if(final_total>0){
						var ldiscount = final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");

					}else{
						ldiscount=0;
					}
                
					    tr.find('.ldiscount').text(ldiscount);
					    tr.find('.discount').val(final_total);
			}else{

					 tr.find('.ldiscount').text('');
					 tr.find('.discount').val(0);

			}
         				
					if(discount_flag==0){

						get_discount_reverse_calculation(1,0,0);

					}	

			}, 1000);
       
		/* End discount section */ 

          /* Calculation of alt pack size */ 
		 
		       var actual_alt_packing_size=(quantity*begpacking_size1);
				tr.find('.packing_size').val(actual_alt_packing_size);
				tr.find('.quantity').prop('readonly', false);
		}
		
    });
	
	function tFixed(num, fixed) {
						/* var re = new RegExp('^-?\\d+(?:\.\\d{0,' + (fixed || -1) + '})?'); */
						return n = num.toFixed(fixed);
				
					}
<!-- reset value-->
	
function check_pricing_plan(){
            var pricing_id_total=0;
            var is_pricing_applied=0;
           setTimeout(function(){
                        jq('.pricing_plan').each(function() {
								var total=jq(this).val()-0;
								pricing_id_total=total;
								is_pricing_applied+=total;
								if(pricing_id_total>0){
						        /* document.getElementById("pricing_plan_applied").value = pricing_id_total; */
						      }
				           });

						     if(is_pricing_applied==0){
						        /* document.getElementById("pricing_plan_applied").value ='0'; */
						      }
					 }, 200);

	    	}


	function get_discount_reverse_calculation(discount_type,discount_value,flag){
                
					$('.quantity').each(function () {
					var vat_gst = 0;
                    var isvat = $(this).closest("tr").find(".isvat").val();
					var total = $(this).closest("tr").find(".total").val();
					var gross = $(this).closest("tr").find(".gross").val();
					var discount_item = $(this).closest("tr").find(".discount_item").val();
				 
				/* CALCUALTING CURRENT DISCOUNT */	
					if(parseInt(flag)==0){
						if(discount_type==1){

								var   d_amt=  discount_value*total/100;
								if(Number.isInteger(d_amt)){
									final_total = d_amt;
									}else{
										final_total = tFixed(d_amt,2);
									}


								}else if(discount_type==2){

								var   d_amt=  discount_value;
									if(Number.isInteger(d_amt)){
										final_total = d_amt;
										}else{
											final_total = tFixed(d_amt,2);
										}
								}

								var total_discount = parseFloat(final_total).toLocaleString(
								undefined, 
								{ minimumFractionDigits: 2 }
								);

							
							if(parseInt(discount_item)>0){
								$(this).closest("tr").find('.discount').val(final_total);
								$(this).closest("tr").find('.ldiscount').text(total_discount);
						      }else{
								$(this).closest("tr").find('.discount').val(0);
								$(this).closest("tr").find('.ldiscount').text(0);
								final_total=0;
							  }
								/* END DISCOUNT */	

								/* CALCUALTING CURRENT NET */	

								var net_amount=total-final_total;

								var net_amt = 0;
								if(Number.isInteger(net_amount)){

									net_amt = net_amount;
								}else{
									
									net_amt = tFixed(net_amount,2);
									
								}

								var lnet = parseFloat(net_amt).toLocaleString(
								undefined, 
								{ minimumFractionDigits: 2 }
								);
								$(this).closest("tr").find('.net_amount').val(net_amt);
								$(this).closest("tr").find('.lnet_amount').text(lnet);

								/* END CURRENT NET */	

								/* CALCUALTING CURRENT VAT */	

								var vat_gst= $('#session_vat').val();
								 
								var vat=(total*vat_gst/118);
								if(Number.isInteger(vat)){
									vat_amt = vat;
								}else{
									vat_amt = tFixed(vat,2);
								}

								var vat_value1 = parseFloat(vat_amt).toLocaleString(
								undefined, 
								{ minimumFractionDigits: 2 }
								);

								$(this).closest("tr").find('.vat').val(vat_amt);
							//	$(this).closest("tr").find('.lvat').text(vat_value1);

								/* END  VAT */	


					}
					else{

						

							if(discount_type==1){

								var   d_amt=  discount_value*gross/100;
								if(Number.isInteger(d_amt)){
									final_total = d_amt;
									}else{
										final_total = tFixed(d_amt,2);
									}

								}else if(discount_type==2){

								var   d_amt=  discount_value;
									if(Number.isInteger(d_amt)){
										final_total = d_amt;
										}else{
											final_total = tFixed(d_amt,2);
										}
								}

							var total_discount = parseFloat(final_total).toLocaleString(
								undefined, 
								{ minimumFractionDigits: 2 }
								);

						  if(parseInt(discount_item)>0){
								$(this).closest("tr").find('.discount').val(final_total);
								$(this).closest("tr").find('.ldiscount').text(total_discount);
						      }else{
								$(this).closest("tr").find('.discount').val(0);
								$(this).closest("tr").find('.ldiscount').text(0);
								final_total=0;
							  }
							/* END DISCOUNT */	

							/* CALCUALTING CURRENT NET */	

							var net_amount=total-final_total;

							var net_amt = 0;
							if(Number.isInteger(net_amount)){
								
									net_amt = net_amount;
								}else{
									
									net_amt = tFixed(net_amount,2);
									
								}

							var lnet = parseFloat(net_amt).toLocaleString(
								undefined, 
								{ minimumFractionDigits: 2 }
								);
							$(this).closest("tr").find('.net_amount').val(net_amt);
							$(this).closest("tr").find('.lnet_amount').text(lnet);

							/* END CURRENT NET */	

							/* CALCUALTING CURRENT VAT */	

						    var vat_gst= $('#session_vat').val();
							var vat=(total*vat_gst/118);
							if(Number.isInteger(vat)){
									vat_amt = vat;
								}else{
									vat_amt = tFixed(vat,2);
								}

							var vat_value1 = parseFloat(vat_amt).toLocaleString(
								undefined, 
								{ minimumFractionDigits: 2 }
								);

								$(this).closest("tr").find('.vat').val(vat_amt);
							//	$(this).closest("tr").find('.lvat').text(vat_value1);

							/* END  VAT */	
							
		
					}				
				}).promise().done( function(){ 

                             setTimeout(function(){
								
								jq('#img').hide();
								

								calculate();  
							}, 1000);

                       });
	  }		
			
<!--total calculation-->
   function calculate(){
	 var ftotal=0;
	 var fin_total=0;
	 var fnet_total=0;
	 var fnet_total1=0;
	 
	 var fvat=0;
	 var fgross=0;
	 var ldisc=0;
	 var footer_total=0;
	 //var fprice=0;
	 jq('#img').show();
	 $('.loadering').show();
	 <!-- total calculation-->
        setTimeout(function(){
                        
                  jq('.total').each(function() {
                  var total=jq(this).val()-0;
			      footer_total+=total;
			 
                     });
					 
                   var footer_total_value = footer_total.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    );
                   document.getElementById("footer_total").innerHTML  = footer_total_value;
				   document.getElementById("footer_totali").value = footer_total;
               }, 200);

	 <!-- gross total-->
		   setTimeout(function(){
                        
                   jq('.gross').each(function() {
                   var gross_total=jq(this).val()-0;
			       fgross+=gross_total;
			 
                     });
              var gross_value = fgross.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      );
					  
                    document.getElementById("gross_amount_total").innerHTML  = gross_value;
				    document.getElementById("gross_amount_totali").value = fgross;
					     
                }, 200);   
 
	 <!-- total discount-->
	 
				setTimeout(function(){
				jq('.discount').each(function() {
				var discount=jq(this).val()-0;
				ldisc+= discount;
				});
				var  total_disc = parseFloat(ldisc).toLocaleString(
				undefined, 
					{ minimumFractionDigits: 2 }
					);
				    document.getElementById("discount_amount_total").innerHTML  = total_disc;
				    document.getElementById("discount_amount_totali").value = ldisc;

				}, 200); 

						
<!-- vat total-->
		   setTimeout(function(){
                        
                   jq('.vat').each(function() {
                   var vat_total=jq(this).val()-0;
			       fvat+=vat_total;
			 
                     });
				
                 var vat_value = parseFloat(fvat).toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      ); 
                   document.getElementById("vat_amount_total").innerHTML  = vat_value;
				   document.getElementById("vat_amount_totali").value = fvat;
				   
                }, 200);
				 
			   
<!-- net total-->
		   setTimeout(function(){
                   jq('.net_amount').each(function() {
                   var net_total=jq(this).val()-0;
			      fnet_total1+=net_total;			 
                     });
					 fnet_total=(fnet_total1)-(fvat);
                   var net_total_value = parseFloat(fnet_total).toLocaleString( 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      ); 
                  document.getElementById("net_amount_total").innerHTML  = net_total_value;
				  document.getElementById("net_amount_totali").value = fnet_total;
           
                }, 200);
		
				<!-- total calculation-->
        setTimeout(function(){
                        
                  jq('.total').each(function() {
                  var total=jq(this).val()-0;
			      fin_total+=total;
			 
                     });
					// fin_total=fvat+fnet_total;
                   var total_value = fin_total.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    );
					 
                   document.getElementById("invoice_amount_total").innerHTML  = total_value;
				   document.getElementById("invoice_amount_totali").value = fin_total;
               }, 200);



			
			   setTimeout(function(){	
						  
				jq('#img').hide();
				$('.loadering').hide();
				var cust_limit    = jq('#credit_limit').val();
				var cust_balance  = jq('#credit_balance').val();
				var payment_term  = jq('#payment_term').val();

				var fin_total     = jq('#invoice_amount_totali').val();

				var final_balance = parseFloat(cust_balance)+parseFloat(fin_total);
				var due_amount=parseFloat(cust_limit)-parseFloat(cust_balance);

				if(payment_term!='3'){

				if(parseFloat(final_balance) > parseFloat(cust_limit)){
					
						$(".addRow").prop("disabled", true);
						$(".get_material").prop("disabled", true);
						$("#submit").prop("disabled", true);

						Swal.fire({
									icon: 'error',
									title: 'Customer Cannot Place an Order for More than  his due amount  He has only '+due_amount+' amount limit left',
								})


						}else{
						$(".addRow").prop("disabled", false);
						$(".get_material").prop("disabled", false);
						$("#submit").prop("disabled", false);

				}
				}else{
					$("#submit").prop("disabled", false);
				}
				
	        }, 1000);
 
    } 
<!--end calculation	-->	
<!--add row	-->	
var inc1='';
    var inc1=$('#inc1').val();
	var i=inc1;
  if(inc1>0){

	jq('.get_uom').change(function(){
				var inc11= jq(this).attr('placeholder');
				var route12 = jq('#route_id1').val();	
		        
		        var uom_id =  jq('#uom_'+inc11+'').val();
			    var material_id =  jq('#get_material_'+inc11+'').val();
				reset_value1(inc11);
				   calculate();   
				  get_material_price(uom_id,material_id,inc11,route12);
			       get_material_alt_packing_size(uom_id,material_id,inc11);
			   
				   
			});

			$('.get_material').change(function(){
				var inc11= jq(this).attr('placeholder');
				var route12 = jq('#route_id1').val();	
		        
		        var uom_id =  jq('#uom_'+inc11+'').val();
			    var material_id =  jq('#get_material_'+inc11+'').val();
				reset_value1(inc11);
				   calculate();   
				  get_material_price(uom_id,material_id,inc11,route12);
			       get_material_alt_packing_size(uom_id,material_id,inc11);
			   
				   
			});
		}
	// $(".addRow").prop("disabled", true);

	var add_flag=0;
		  jq('.addRow').on('click',function(){
			$('.get_material').each(function() {									
										var material_id =$(this).val();
										if(material_id==''){
											add_flag=1;
											

										}					
										
			    });
				if(add_flag==1){

				         	Swal.fire({
										icon: 'error',
										title: 'Please Select The Item For Previous Row',
									})
							 add_flag=0;

				}else{
					i++;
		          addRow(i);

				}
		 
		 });
	
<!--getting material of first row-->		
	$('#get_material_0').change(function(){
		document.getElementById('row_0').style.border = "1px solid #e9ecef";
		 var material_id1 =  jq('#get_material_0').val();
		 var route12 = jq('#route_id1').val();	
		   var row=0;
		   
		   reset_value1(row);
				 calculate(); 
		   get_material_details(material_id1,row);
		   is_vat(material_id1,row);
		  var warehouse1_id =  jq('#warehouse_id').val();	
		
           if(warehouse1_id!=''){
		   			   
				   setTimeout(function(){
						   var uom_id =  jq('#uom_0').val();  
						   var warehouse1_id =  jq('#warehouse_id').val();	
										   
						   get_material_price(uom_id,material_id1,row,route12);
						   get_material_alt_packing_size(uom_id,material_id1,row);
				   
						}, 1000);
		   }
          else
		   {
			   Swal.fire({
				  icon: 'error',
				  title: 'Please Select Route First!',
				})
				   
		   }	
     });
<!--getting material of first row-->		 
	 jq('#uom_0').change(function(){
		var route12 = jq('#route_id1').val();	
		 var row=0;
		 document.getElementById('row_0').style.border = "1px solid #e9ecef";
		       var uom_id =  jq('#uom_0').val();
			  
			   var material_id =  jq('#get_material_0').val();
			     reset_value1(row);
				 calculate(); 
			   var warehouse1_id =  jq('#warehouse_id').val();	
             			   
				   get_material_price(uom_id,material_id,row,route12);
			       get_material_alt_packing_size(uom_id,material_id,row);
			   
             });
    function addRow(value){
    
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""><input autocomplete="off" value=""  id="get_brand_'+value+'" type="hidden" name="brand[]" class="form-control brand"><input autocomplete="off" value=""  id="get_material_category_'+value+'" type="hidden" name="material_category[]" class="form-control material_category" data-id="0"><input autocomplete="off" id="discount_item_'+value+'" type="hidden" name="discount_item[]" value="0" class="form-control discount_item"></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control get_uom"><option value=""></option></select> </td>'+
		
        '<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> <input autocomplete="off" id="rowm_'+value+'" type="hidden" name="rowm[]" value="'+value+'" class="form-control rowm" required=""> <input autocomplete="off" id="is_greatter_qty_'+value+'" type="hidden" name="is_greatter_qty[]" value="0" class="form-control is_greatter_qty"> </td>'+
		
        '<td id="pitem_'+value+'" style="text-align: right;"><label style="word-break: break-all;" class="lprice font-weight-bold " id="lprice_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price">  <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"><input autocomplete="off" value="0"  id="pricing_plan'+value+'" type="hidden" name="pricing_plan[]" class="form-control pricing_plan"></td>'+
		 
        '<td id="naitem_'+value+'" style="text-align: right;"><label  style="word-break: break-all;"  class="lnet_amount font-weight-bold  " id="lnet_amount_'+value+'" for="comment">0.00</label><input autocomplete="off" readonly type="hidden" value="" id="net_amount_'+value+'" name="net_amount[]" class="form-control net_amount"><input autocomplete="off" readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required=""><input autocomplete="off" readonly type="hidden" value="'+companyVat+'" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+

		' <td id="ditem_'+value+'" style="text-align: right;"><label  style="word-break: break-all;"  class="ldiscount font-weight-bold " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount" autocomplete="off" data-id="0"><input value="" id="discount_id'+value+'" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off"><input value="" id="discount_type'+value+'" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off"></td>'+
		
		'<td id="basam_'+value+'" style="text-align: right;"><label  style="word-break: break-all;"  class="lbasic_amount font-weight-bold " id="lbasic_amount_'+value+'" for="comment">  </label><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross"></td>'+
		
        ' <td id="titem_'+value+'" style="text-align: right;"><label  style="word-break: break-all;"  class="ltotal font-weight-bold" id="ltotal_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total"></td>'+
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);
		
		<!--getting material name-->
		    get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				 document.getElementById('row_'+value+'').style.border = "1px solid #e9ecef";
		       var material_id =  jq('#get_material_'+value+'').val();
			   var route12 = jq('#route_id1').val();	
			   reset_value1(value);
			   calculate();
			   
			   get_material_details(material_id,value);
			   is_vat(material_id,value);
			   
			   var warehouse1_id =  jq('#warehouse_id').val();	
		
                if(warehouse1_id!=''){ 
		           
							setTimeout(function(){
							   var uom_id =  jq('#uom_'+value+'').val();  
								var warehouse1_id =  jq('#warehouse_id').val();		
							   get_material_price(uom_id,material_id,value,route12);
							   get_material_alt_packing_size(uom_id,material_id,value);
							}, 1000);
				   }
                 else
				   {
					   Swal.fire({
				  icon: 'error',
				  title: 'Select Route First!',
				})
					    
				   }		
             });
			 
			 <!--getting material price-->	
			 jq('#uom_'+value+'').change(function(){
		       var uom_id =  jq('#uom_'+value+'').val();
			   var material_id =  jq('#get_material_'+value+'').val();
			   var route12 = jq('#route_id1').val();	
			     reset_value1(value);
				 calculate(); 
			   document.getElementById('row_'+value+'').style.border = "1px solid #e9ecef";
			   var warehouse1_id =  jq('#warehouse_id').val();		   
				   		   
				   get_material_price(uom_id,material_id,value,route12);
			   get_material_alt_packing_size(uom_id,material_id,value);
			   
             });
		
    };	
<!--end add row	-->
  <!--get_material_uom-->
	function get_material_details(material_id1,row){
				 
		 jq.ajax({
		      url: "{{ URL('route_order_material_detailsUom/') }}"+"/" +material_id1+'/'+row,
              type:"GET",
              
          success:function(respons){
          
            if(respons)
			{
				jq('#uom_'+row+'').html(respons);
			}
         
          }
       });
     }
	 
	 function is_vat(material_id1,row){
		 
		 jq.ajax({
		      url: "{{ URL('route_order_material_vat/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons){
				document.getElementById('isvat_'+row+'').value =respons;
		 
          }
       });
     }
	
	    <!--get_material_price-->
	 function get_material_price(uom_id1,material_id1,row,route12){
	     
			
		 jq.ajax({
		       url: "{{ URL('get_material_price11') }}"+"/" +uom_id1+'/'+material_id1+'/'+route12,    
              type:"GET",
              
          success:function(respons){
          
            if(respons)
			{	
				var price_result=respons.split("-");
				document.getElementById('price_'+row+'').value =price_result[0];
				document.getElementById('pricing_plan'+row+'').value =price_result[1];

				check_pricing_plan();
			}
         
          }
       });
     }
	 
	 
	 /*  function check_availbl_stock(warehouse1_id,uom_id1,material_id1,row,quantity){
	     
			 jq.ajax({
		      url: "{{ URL('route_order_check_availbl_stock/') }}"+"/" +warehouse1_id+'/'+uom_id1+'/'+material_id1,       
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
					
					jq('#is_greatter_qty_'+row+'').val(0);
				}	
			}
          }
       });
     } */

	     <!--get_material_alt_packing_size-->
	 function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('route_order_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons) {
         
            if(respons)
			{	
				 document.getElementById('packing_size_'+row+'').value =respons;
				 document.getElementById('begpacking_size_'+row+'').value =respons;

				 var	result=respons.split("-");
				document.getElementById('begpacking_size_'+row+'').value =result[0];
				document.getElementById('packing_size_'+row+'').value =result[0];
				jq('#get_material_category_'+row+'').attr('data-id',result[1]);
				jq('#discount_'+row+'').attr('data-id',result[1]);
				document.getElementById('get_brand_'+row+'').value =result[2];
				document.getElementById('discount_item_'+row+'').value =result[3];
			}
         
          }
       });
     }
	
	<!--get_material_name-->
	function get_material(value){
		 jq.ajax({
		      url: "{{ URL('route_order_material/') }}",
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
	 
	 <!-- reseting Value-->
    	 function reset_value1(row){
		        document.getElementById('price_'+row+'').value ='';
		        document.getElementById('vat_'+row+'').value ='';
		        document.getElementById('total_'+row+'').value ='';
		        document.getElementById('net_amount_'+row+'').value ='';
		        document.getElementById('qty_'+row+'').value ='';
		        document.getElementById('discount_'+row+'').value ='';
		        document.getElementById('gross_'+row+'').value ='';
		        <!--for lebel-->
				document.getElementById('lprice_'+row+'').innerHTML='';
		        document.getElementById('ldiscount_'+row+'').innerHTML=''
		        document.getElementById('ltotal_'+row+'').innerHTML='';
				document.getElementById('lnet_amount_'+row+'').innerHTML='';
		        // document.getElementById('lvat_'+row+'').innerHTML='';
		     }
		// inserting data here
		
   
<!-- Deleting row-->
  function deleteRow(r,row) {
  $('.loadering').show();

        if(row==0){
				Swal.fire({
					icon: 'error',
					title: 'You Can Not Remove First Row!',
					})
  $('.loadering').hide();
				
        }

		else{
			    


					var quantity=$('#qty_'+row+'').val();
					var uom_id=$('#get_uom').val();

					var discount_flag=0;
					var dtotal=0;
					/* This section for discount */
					var dmaterial_id=$('#get_material_'+row+'').val();
						var dbrand_id=$('#get_brand_'+row+'').val();
						var dcategory_id=$('#get_material_category_'+row+'').data('id');
						var customer_type=$('#distribution_type').val();

						var customer_segment=$('#customer_segment').val();
						var customer_region=$('#region').val();

						var value=$('#rowm_'+row+'').val();
							
						discount_for=2;

				var i = r.parentNode.parentNode.rowIndex;
				document.getElementById("myTable").deleteRow(i);
                       
						var cat_wise_total = 0;	 
						var discount_applied_on = jq('#discount_applied_on').val();

						if(quantity==''){
							quantity=0; 
						}

						var cat_wise_total = 0;

						jq('.total').each(function() {

							var total_value=parseInt(jq(this).val());
								cat_wise_total+=total_value;

						}).promise().done( function(){ 

							getting_item();

						});

						function getting_item(){
						const mat_array = [];
							var i=0;
								jq('.get_material').each(function() {
									mat_array[i] = jq(this).val();
									i++;
								}).promise().done( function(){ 

								get_discount(mat_array,dcategory_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value);
								
							});
						}


					async  function  get_discount(mat_array,dbrand_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value){
					await jq.ajax({
							url: "{{ URL('route_invoice_get_discount/') }}"+"/" +mat_array+'/'+dbrand_id+"/" +cat_wise_total+"/" +dcategory_id+'/'+discount_for+'/'+quantity+'/'+customer_segment+'/'+customer_region,
							type:"GET",
							success:function(respons){
								var result=respons.split("-");
										if(result[1]>0){
											discount_flag=1;
											get_discount_reverse_calculation(result[1],result[2],1);
										} else{

											get_discount_reverse_calculation(1,0,0);
										}
                                 
								}
							}).promise().done( function(){ 
								$('#submit').prop('disabled', true);
								$('.loadering').show();
								              calculate();  
											
							  
							  });

					}

				
			
			
		}
}
		
</script>	
<script type="text/javascript" src="{{ url('../public/js/route_order_edit.js')}}"></script> 

    <style>
	.users {
  table-layout: fixed;
  width: 100%;
 
}
.ml-4, .mx-4 {
    margin-left: -9px !important;
}
	#qt
	{
		width:100px !important;
	}
	#mt
	{
	width:400px !important;

	}
	#del 
	{
	width:40px !important;
	}
	#um
	{
		width:110px !important;
	}
    
	.loadering{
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
    }
	</style>

	

