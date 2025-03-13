@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
                
     <div> Add Delivery Note</div>
	  
    </div>  <!-- end page title heading -->
	        @php 
	         $role=login_role_info();
		    @endphp                 
	<div class="page-title-actions">
     <div class="d-inline-block dropdown">
      <a  id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	 </div>  
    </div> <!-- end page title action -->
   </div> <!-- end page title wrapper -->
  </div>  <!-- end app page title -->            
 					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
    <div class="main-card mb-3 card">
     <div class="card-body"><h5 class="card-title"></h5>
	  <form id="material_form" onsubmit="return checkForm(this);" class="" action="{{ route('sales_delivery_store') }}" method="post">
	  {{ csrf_field() }}

	  <input  maxlength="120"  name="pricing_plan_applied" id="pricing_plan_applied"  type="hidden" class="form-control" value="" autocomplete="off" required>    

      <div class="form-group row">
	   
		  <!-- Start Admin PORTAL -->
	
	   <div class="col-md-4">
                <div class="position-relative form-group">
                <label  class="font-weight-bold" for="customer_type" class="">Delivery Number</label>
                  <input readonly  type="text" id="delivery_number" name="delivery_number" class="form-control" value="{{$last_code}}" autocomplete="off" >
                  <input  name="vat_flag_store" id="vat_flag_store"  type="hidden" class="form-control" value=""  required>

                </div>     <!--position-relative form-group-->
        </div>

       <div class="col-md-4">
	    <div class="position-relative form-group">
		   <label  class="font-weight-bold mb-2" for="customer_type" class="">Order Type:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    
		   <select  class="mb-2 form-control" name="order_type"  id="order_type" required > 
            <option  value=""></option>
		    <option {{request()->route('return')=='1' ? 'selected' : ''}} value="1" >Direct - Order</option>	
		    <option {{request()->route('return')=='2' ? 'selected' : ''}} value="2" >Return - Order</option>	
		   </select>
		   
		    <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required> 
		    <input maxlength="120" name="order_typehidden" id="order_typehidden" type="hidden" class="form-control" value="{{request()->route('return')!='' ? request()->route('return'): ''}}" autocomplete="off" required>

			<input  maxlength="120" name="discount_applied_on" id="discount_applied_on"  type="hidden" class="form-control" value="{{Session::get('discount_applied_on')}}" autocomplete="off" required>

		    <input type="hidden" id="company_delivery_number" name="company_delivery_number" class="form-control" value="{{$last_code}}" autocomplete="off">
		
		</div>     <!--position-relative form-group-->
	   </div>
	 
	   
		  <div class="col-md-4" id="distribution_typ" >
		 <div class="position-relative form-group">
		  <label  class="font-weight-bold mb-2" for="distribution_type" class="">Customer Type:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select required type="hidden" class="mb-2 form-control" name="customer_type1" id="distribution_type"   {{request()->route('cust_type') ? 'disabled' : ''}} > 
			   @if(request()->route('cust_type'))
			   @foreach($distribution_type as $c_type)
			   <option value=""></option> 
				 <option  {{request()->route('cust_type')==$c_type->id ? 'selected' : ''}}  value="{{$c_type->id}}">{{$c_type->customer_type_name}}</option>  
				@endforeach 
		 
			   @else
			   @foreach($distribution_type as $c_type)
			   <option value=""></option> 
				<option  value="{{$c_type->id}}">{{$c_type->customer_type_name}}</option>  
				@endforeach 
				@endif
            </select>
		   </div>  
		   <input type="hidden" id="customer_type" name="customer_type" class="form-control" value="{{request()->route('cust_type') ? request()->route('cust_type') : ''}}" autocomplete="off">
		  </div>
		 


 
	    <!--direct customer warehouse start-->


	    
<!--direct customer warehouse end-->
     
	   
	     
	   <div class="col-md-4 hidden_customer" style="display:none;">
		<div class="position-relative form-group" id="customer_div">
		 <label  class="font-weight-bold mb-2" for="customer_type" class="">Customer:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 
		 @if(request()->route('custommer_id'))
			 <select required class="mb-2 form-control" name="customer_id" id="customer_add"> 
			 @foreach($customer as $distibutor)
            <option {{ $distibutor->id==request()->route('custommer_id')? 'selected':''}} value="{{$distibutor->id}}">
             {{$distibutor->customer_code}} - {{$distibutor->customer_name}}
            </option>
             @endforeach 
			 </select>
		 @else
		  <select required class="mb-2 form-control" name="customer_id" id="customer_add"> 
			</select>
		 @endif	
		 </div>     <!--position-relative form-group-->
	   </div>
	   
	    <!-- End ADMIN PORTAL -->
       
	   <div class="col-md-4">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold mb-2" for="customer_type" class="">Order: </label>
		     @if(request()->route('return')=='1')
		   <select class="mb-2 form-control" name="order_number" id="order_number"> 
			 @if(request()->route('return'))  
			 @foreach($order_name as  $details1)
			 <option {{request()->route('id')==$details1->id ? 'selected':''}} value="{{$details1->id}}">
			{{$details1->company_order_number}}  ({{$details1->customer_code}} - {{$details1->customer_name}})
			</option>	
			@endforeach
            @endif													
		 </select>
		     @else
			  <select class="mb-2 form-control" name="return_number" id="order_number" > 
              @if(request()->route('return'))
			 @foreach($order_name as  $details1)
			 <option {{request()->route('id')==$details1->id ? 'selected':''}} value="{{$details1->id}}">
			{{$details1->return_order_number}}  ({{$details1->customer_code}} - {{$details1->customer_name}})
			</option>
			@endforeach
			@endif
          </select>
		  @endif
		  
		</div>     <!--position-relative form-group-->
	   </div>

	   <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold">Vat Calculation<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  @if(request()->route('return')=='1')
		     <select class="mb-2 form-control" name="vat_flagllllll" id="vat_flag" required>  
				<option value=""></option>
			  <option value="0" {{ isset($get_data->vat_flag) && $get_data->vat_flag == '0' ? 'selected' : '' }}>Without VAT</option>
			  <option value="1" {{ isset($get_data->vat_flag) && $get_data->vat_flag == '1' ? 'selected' : '' }}>With VAT</option> 
		    </select>
		  @else 
		     <select class="mb-2 form-control" name="vat_flagllllll" id="vat_flag" required>  
				<option value=""></option>
			  <option value="0" {{ isset($get_data->vat_flag) && $get_data->vat_flag == '0' ? 'selected' : '' }}>Without VAT</option>
			  <option value="1" {{ isset($get_data->vat_flag) && $get_data->vat_flag == '1' ? 'selected' : '' }}>With VAT</option> 
		    </select>
          @endif
		 </div>
	    </div>

	  </div>      <!--form-group row-->

	  <!-- <div class="mb-5" >
	   <h5>
		<p id="code" class="font-weight-bold float-right">
		 {{request()->route('return') ? 'Delivery Number:  #'.$last_code:''}}
		</p>
	   </h5>
	  </div>  -->
      <!--  add row -->
       
	  <!--for distributor-->
		@php
		 $j='';
		 @endphp
					
		 @if(request()->route('id'))
		 @if(request()->route('return')=='1')
			 
       <div class="panel panel-footer" >

	   <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab width="120" height="50">

       <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr>
		   <th style="min-width:450px; text-align: center;">Material</th>
		   <th style="min-width: 140px; text-align: center;">UOM</th>
		   <th style="min-width: 100px; text-align: center;">Qty</th>
		   <th style="text-align: center;">Unit Price</th> 
		   <th style="text-align: center;">Discount</th>
		   <!-- <th style="min-width: 120px; text-align: left;">Vat</th> -->
		   <th style="text-align: center;">Excise</th>
		   <th style="min-width: 120px; text-align: center;">Total</th>      
			<th></th>
			</tr>
		   </thead>
							
		   <tbody id="dynmic_row">
			   <input type="hidden" value="{{$get_data->warehouse_id}}" id="warehouse_stock_id" >
			@php
			 $material_wise_total = array();
	    	@endphp	

			@foreach($get_data_details as $key=> $details)
			@php
		
			 $altpacksize1=$details->base_qty;
			 $altpacksize12=$details->base_qty/$details->quantity;
			 
			@endphp	

				<?php 
					// checking availble stock
                    if(isset($material_wise_total[$details->material_id])) {
						$material_wise_total[$details->material_id] += $altpacksize1 ;
					   }  else {
						$material_wise_total[$details->material_id] = $altpacksize1 ;
					   }
						
					   $stock_check = DB::table('tbl_warehouse_stock') ->select('tbl_warehouse_stock.qty')->where('warehouse_id','=',$get_data->warehouse_id)->where('material_id','=',$details->material_id)
					   ->get()->first();
   
					   $avalblestock=0;
						$style= '';
						 if(is_object($stock_check)){
						   if($stock_check->qty >= $material_wise_total[$details->material_id]){
							   $avalblestock=0;
								 $style= '';
							  }  else{
							   $avalblestock=1;
							   $style= $avalblestock? 'solid red':'1px solid #e9ecef';
							  }   
   
						 }
					
				?>
			<tr id="row_{{$key}}"   style="border:{{$style}}" class="stock_itm_{{$details->material_id}}" >
								
			<td  id="mitem_0" >
							  
			 <select disabled placeholder="{{$key}}" type="text" id="get_material_{{$key}}"  class="form-control mat material_sumo mat_sumo">
			 <option value=""></option>
								       
			@foreach($material as $material_name)
								       
			 <option {{$details->material_id==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}
			 </option>
						         
			@endforeach
								
			 </select>
			  <input value="{{$key}}" id="increment" type="hidden" name="" class="form-control">

			  <input value="{{$details->material_id}}"  type="hidden" name="material_name[]" class="form-control get_material">
				
			   <input autocomplete="off" value="{{$details->brand_id}}"  id="get_brand_{{$key}}" type="hidden" name="brand[]" class="form-control brand">
			   <input autocomplete="off" value="{{$details->material_category_id}}"  id="get_material_category_{{$key}}" type="hidden" name="material_category[]" class="form-control material_category">
			</td>
			 						
			 <?php 
             
			 $material_master2 = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation  FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, t1.alt_uom) WHERE t1.`id`='.$details->material_id.'');
			 
			 ?>
								
			<td id="uitem_{{$key}}" >

			 <select placeholder="{{$key}}" id="uom_{{$key}}" name="uom[]" class="form-control uoms">
              @foreach($material_master2 as $uom_name)
									
			   <option {{$details->uom_id==$uom_name->id ? 'selected' : ''}}  value="{{$uom_name->id}}">
				{{$uom_name->unit_notation}}
			   </option> 			
			  @endforeach
			  				
			 </select>
			</td>
									
			<td id="qitem_{{$key}}">
			 <input required  value="{{$details->quantity}}" id="orderqty_{{$key}}" type="text" name="quantity[]" class="form-control quantity get_qty" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">

			 <input autocomplete="off" id="orow_{{$key}}" type="hidden" name="rowm[]" value="{{$key}}" class="form-control orow" required>
			 <input autocomplete="off" id="is_greatter_qty{{$key}}" type="hidden" name="is_greatter_qty[]" value="{{$avalblestock? '1':'0'}}" class="form-control is_greatter_qty">
			</td>
				
			<td id="pitem_{{$key}}">
			 <label  style="text-align:center;"  class="lprice font-weight-bold ml-2 " id="lprice_{{$key}}" for="comment">   {{number_format($details->unite_price,2)}} 
			 </label>
				
			 <input  value="{{$details->unite_price}}"  id="price_{{$key}}" type="hidden" name="price[]" class="form-control price" autocomplete="off">
				
			 <input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
			 <input autocomplete="off" value="{{$altpacksize12}}"  id="begpacking_size_{{$key}}" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
				
			</td>
				
			<td id="ditem_{{$key}}">

			  <label   class="ldiscount font-weight-bold ml-2 " id="ldiscount_{{$key}}" for="comment">{{number_format($details->discount,2)}}</label>
			  <input value="{{$details->discount}}"  id="discount_{{$key}}" type="hidden" name="discount[]" class="form-control discount" autocomplete="off">
			  <input value="{{$details->discount_id}}" id="discount_id{{$key}}" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off">
			  <input value="" id="discount_type{{$key}}" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off">
			
			</td>
				 
			<td id="eitem_{{$key}}">
			 <label  class="lexcise font-weight-bold ml-2 " id="lexcise_{{$key}}" for="comment">  {{number_format($details->excise,2)}} 
			 </label>
			 <input value="{{$details->excise}}" readonly id="excise_{{$key}}" type="hidden" name="excise[]" class="form-control excise" autocomplete="off">
			 <input value="{{$details->material_excise}}" readonly id="isexcise_{{$key}}" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off">
			  
			 <input value="{{$details->net_amount}}"  id="net_amount_{{$key}}" type="hidden" name="net_amount[]" class="form-control net_amount" autocomplete="off">
			 <input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
			 <input autocomplete="off" value="{{ Session::get('company_vat') }}"  id="isvat_{{$key}}" type="hidden" name="isvat[]" class="form-control isvat" required="">
			</td>
				 
			<td id="titem_{{$key}}">
			 <label   class="ltotal font-weight-bold ml-2 " id="ltotal_{{$key}}" for="comment">  {{number_format($details->total,2)}}   </label>
			 <input value="{{$details->total}}"  id="total_{{$key}}" type="hidden" name="total[]" class="form-control total" autocomplete="off">
			 <input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross[]" class="form-control gross" autocomplete="off">
			</td>
				
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold" onclick="deleteRow(this,{{$key}})">
			  <i class="fa fa-trash" aria-hidden="true" ></i>
			 </button>
			</td>
		    </tr>
		    </tr>
								
			@php
			$j=$key;
			@endphp
								
			@endforeach		
			 <input value="{{$j}}" id="inc" type="hidden" name="" class="form-control">				 
		   		
		   </tbody>
				   
		  </table>
			<td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
             
         </div>     <!--distributor_table-->
		 
		      @else
	         
	         <!--for return order-->		
             
              @php
			  $k='';
			 @endphp	
			 
	  <div class="panel panel-footer" >
      <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr>
		   <th style="min-width:450px; text-align: center;">Material</th>
		   <th style="min-width: 140px; text-align: center;">UOM</th>
		   <th style="min-width: 100px; text-align: center;">Qty</th>
		   <th style="text-align: center;">Unit Price</th> 
		   <th style="text-align: center;">Discount</th>
		   <!-- <th style="min-width: 120px; text-align: left;">Vat</th> -->
		   <th style="text-align: center;">Excise</th>
		   <th style="min-width: 120px; text-align: center;">Total</th>      
			<th></th>
			</tr>
		   </thead>
							
		   <tbody id="dynmic_row">
			   <input type="hidden" value="{{$get_data->warehouse_id}}" id="warehouse_stock_id" >
			  

				@php
			 $material_wise_total = array();
	    	@endphp	

			@foreach($get_data_details as $key=> $details)
			@php
		
			 $altpacksize1=$details->base_qty;
			 $altpacksize12=$details->base_qty/$details->quantity;
			 
			@endphp	

				<?php 
					// checking availble stock
                    if(isset($material_wise_total[$details->material_id])) {
						$material_wise_total[$details->material_id] += $altpacksize1 ;
					   }  else {
						$material_wise_total[$details->material_id] = $altpacksize1 ;
					   }
						
					   $stock_check = DB::table('tbl_warehouse_stock') ->select('tbl_warehouse_stock.qty')->where('warehouse_id','=',$get_data->warehouse_id)->where('material_id','=',$details->material_id)
					   ->get()->first();
   
					   $avalblestock=0;
						$style= '';
						 if(is_object($stock_check)){
						   if($stock_check->qty >= $material_wise_total[$details->material_id]){
							   $avalblestock=0;
								 $style= '';
							  }  else{
							   $avalblestock=1;
							   $style= $avalblestock? 'solid red':'1px solid #e9ecef';
							  }   
   
						 }
					
				?>

			<tr id="row_{{$key}}"   style="border:{{$style}}">
								
			<td  id="mitem_0" >
							  
			 <select disabled placeholder="{{$key}}" type="text" id="get_material_{{$key}}"  class="form-control mat material_sumo mat_sumo">
			 <option value=""></option>
								       
			   @foreach($material as $material_name)
							     
				 <option {{$details->material_id==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}
				 </option>
						
				@endforeach
								
			 </select>
			  <input value="{{$key}}" id="increment" type="hidden" name="" class="form-control">

			  <input value="{{$details->material_id}}"  type="hidden" name="material_name[]" class="form-control">
				
			   <input autocomplete="off" value="{{$details->brand_id}}"  id="get_brand_{{$key}}" type="hidden" name="brand[]" class="form-control brand">
			   <input autocomplete="off" value="{{$details->material_category_id}}"  id="get_material_category_{{$key}}" type="hidden" name="material_category[]" class="form-control material_category">
			</td>
			 						
			             <?php 
	                        
							$material_master2 = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN tbl_unit_of_measurement as t2 ON find_in_set(t2.id,t1.alt_uom) WHERE t1.`id`='.$details->material_id.'');
									   
						   ?>
								
			<td id="uitem_{{$key}}" >

			 <select placeholder="{{$key}}" id="uom_{{$key}}" name="uom[]" class="form-control uoms">
                @foreach($material_master2 as $uom_name)
				  <option {{$details->uom_id==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">
					{{$uom_name->unit_notation}}
				  </option> 
				  @endforeach
			  				
			 </select>
			</td>
									
			<td id="qitem_{{$key}}">
			 <input required  value="{{$details->quantity}}" id="orderqty_{{$key}}" type="text" name="quantity[]" class="form-control quantity get_qty" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">

			 <input autocomplete="off" id="orow_{{$key}}" type="hidden" name="rowm[]" value="{{$key}}" class="form-control orow" required>
			 
			</td>
				
			<td id="pitem_{{$key}}">
			 <label  style="text-align:center;"  class="lprice font-weight-bold ml-2 " id="lprice_{{$key}}" for="comment">   {{number_format($details->unite_price,2)}} 
			 </label>
				
			 <input  value="{{$details->unite_price}}"  id="price_{{$key}}" type="hidden" name="price[]" class="form-control price" autocomplete="off">
				
			 <input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
			 <input autocomplete="off" value="{{$altpacksize12}}"  id="begpacking_size_{{$key}}" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
			 
				
			</td>
				
			<td id="ditem_{{$key}}">

			  <label   class="ldiscount font-weight-bold ml-2 " id="ldiscount_{{$key}}" for="comment">{{number_format($details->discount,2)}}</label>
			  <input value="{{$details->discount}}"  id="discount_{{$key}}" type="hidden" name="discount[]" class="form-control discount" autocomplete="off">
			  <input value="{{$details->discount_id}}" id="discount_id{{$key}}" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off">
			  <input value="" id="discount_type{{$key}}" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off">
			
			</td>
			 
			<td id="eitem_{{$key}}">
			 <label  class="lexcise font-weight-bold ml-2 " id="lexcise_{{$key}}" for="comment">  {{number_format($details->excise,2)}} 
			 </label>
			 <input value="{{$details->excise}}" readonly id="excise_{{$key}}" type="hidden" name="excise[]" class="form-control excise" autocomplete="off">
			 <input value="{{$details->material_excise}}" readonly id="isexcise_{{$key}}" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off">
			  
			 <input value="{{$details->net_amount}}"  id="net_amount_{{$key}}" type="hidden" name="net_amount[]" class="form-control net_amount" autocomplete="off">
			 <input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
			 <input autocomplete="off" value="{{ Session::get('company_vat') }}"  id="isvat_{{$key}}" type="hidden" name="isvat[]" class="form-control isvat" required="">
			</td>
				 
			<td id="titem_{{$key}}">
			 <label   class="ltotal font-weight-bold ml-2 " id="ltotal_{{$key}}" for="comment">  {{number_format($details->total,2)}}   </label>
			 <input value="{{$details->total}}"  id="total_{{$key}}" type="hidden" name="total[]" class="form-control total" autocomplete="off">
			 <input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross[]" class="form-control gross" autocomplete="off">
			</td>
				
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold" onclick="deleteRow(this,{{$key}})">
			  <i class="fa fa-trash" aria-hidden="true" ></i>
			 </button>
			</td>
		    </tr>
		    </tr>
								
			@php
			$j=$key;
			@endphp
								
			@endforeach		
			 <input value="{{$j}}" id="inc" type="hidden" name="" class="form-control">				 
		   		
		   </tbody>
				   
		  </table>
				 
				<td>
				 <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
				  <i class="fa fa-plus  text-white " aria-hidden="true" ></i> 
				   ADD
				 </button>
				</td>
            </div>      <!---return_table-->
			
			 <!-- hidden fielde-->
		   
        
            @endif
			
            <input value="{{$get_data->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control" autocomplete="off">
			 <input value="{{$get_data->total_order_value}}" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control" autocomplete="off">
			
			 <input value="{{$get_data->total_vat}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control" autocomplete="off">
			
			<input value="{{$get_data->net_total_amount}}" id="net_amount_totali" type="hidden" name="net_amount_totali" class="form-control" autocomplete="off">
			
			<input value="{{$get_data->total_excise}}" id="excise_amount_totali" type="hidden" name="excise_amount_totali" class="form-control" autocomplete="off">
			 <input value="{{$get_data->total_discount}}" id="discount_amount_totali" type="hidden" name="discount_amount_totali" class="form-control" autocomplete="off">
			
			
			<!--  @if($return==1)
			<input value="{{$get_data->total_vat}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control" autocomplete="off">
			
			<input value="{{$get_data->net_total_amount}}" id="net_amount_totali" type="hidden" name="net_amount_totali" class="form-control" autocomplete="off">
			
			<input value="{{$get_data->total_excise}}" id="excise_amount_totali" type="hidden" name="excise_amount_totali" class="form-control" autocomplete="off">
									
			<input value="{{$get_data->total_order_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control" autocomplete="off">

			<input value="{{$get_data->total_discount}}" id="discount_amount_totali" type="hidden" name="discount_amount_totali" class="form-control" autocomplete="off">
			
			@endif -->
									


			<!--  End add row -->	
			<div class="full-width-box">
			<table class="table  table-bordered float-right auto-width-table">
			   
				@php
				$space=" ";
				@endphp
			       
			 <tr>
			  <td  class="bg-faded text-left"><strong>Gross Amount:{{$space}}({{$login_user->currency_notation}})</strong></td>
			  <td id=""class="bg-white font-weight-bold text-right">   
			   <span class="font-weight-bold" id="gross_amount_total">{{number_format($get_data->total_gross,2)}}</span>
			  </td>
			 </tr>
			       
			 <tr id="tr_vat">
			  <td  class="bg-faded text-left">
			   	<strong>VAT Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			  </td>
			  <td id="" class="bg-white font-weight-bold text-right">   
			    <span class="font-weight-bold"  id="vat_amount_total">{{number_format($get_data->total_vat,2)}} </span>
			   </td>
			  </tr>
					
			  <tr id="tr_excise">
			            
			   <td class="bg-faded text-left">
			    <strong>Excise:{{$space}} ({{$login_user->currency_notation}} )</strong>
			   </td>
			           
			   <td id="" class="bg-white font-weight-bold text-right">
			    <span class="font-weight-bold"  id="excise_amount_total">{{number_format($get_data->total_excise,2)}}</span>
			   </td>
			        
			  </tr>
					
			  <tr id="tr_discount">
			         
			   <td class="bg-faded text-left">
			    <strong>Discount:{{$space}}({{$login_user->currency_notation}})</strong>
				
			   </td>
			   
			    <td class="bg-white font-weight-bold text-right"> 
			      <span class="font-weight-bold" id="discount_amount_total">{{number_format($get_data->total_discount,2)}}</span>
			    </td>
			        
			   </tr>

			   <tr id="tr_discount">
			         
					 <td class="bg-faded text-left">
					  <strong>Net Amount:{{$space}}({{$login_user->currency_notation}})</strong>
					  
					 </td>
					 
					  <td class="bg-white font-weight-bold text-right"> 
						<span class="font-weight-bold" id="net_amount_total">{{number_format($get_data->net_total_amount,2)}}</span>
					  </td>
						  
					 </tr>
			  
			   <tr>
			    <td class="bg-faded text-left">
			       	<strong>Delivery Value:{{$space}}({{$login_user->currency_notation}})</strong>
			    </td>
			            
			    <td id="" class="bg-white font-weight-bold text-right">  
			      <span class="font-weight-bold" id="invoice_amount_total">{{number_format($get_data->total_order_value,2)}}</span>
			    </td>
			   </tr>
			   
		     </table>
			 </div>                      
            @endif	

			<div class="text-center full-width-box">
	          <div class="col-md-5 ml-0"></div>
		       <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
				<a href="{{route('delivery_list')}}" class="mt-3 btn btn-danger btn-secondary ml-2  btn-lg">Cancel</a>
				</div> 
           </form>
          </div>   <!--card-body-->
         </div>    <!--main-card mb-3 card-->
       </div>   <!--tab-pane tabs-animation fade show active-->
    </div>   <!--tab-content-->
</div>     <!--app-main__inner-->

 @include('theme_layout/footer')
       
 <script>
    var companyVat = {{ Session::get('company_vat') }};
</script>
<script>

   var jq = $.noConflict();
    function checkForm(form)
			{ 
				var finalqty=0;
	               jq('.is_greatter_qty').each(function() {
                      var count_greatter_qty=jq(this).val()-0;
			          finalqty+=count_greatter_qty;
			 
                     });

					 if(parseInt(finalqty)<=0)
                     {
						form.btnsubmit.disabled = true;
				        return true;
					 }else{
						Swal.fire({
							icon: 'error',
							title: 'Material Is Out Of Stock!',
							})
						 
						return false;

					 }
			}
			
   jq(document).ready(function(){
	    jq("#back").click(function(){
		   window.history.back();
	   })
	$('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#distribution_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouses_hidden_store').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#order_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('.mat_sumo').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		var vat_flag = $('#vat_flag').val();
		 $('#vat_flag_store').val(vat_flag);
		 
		if(vat_flag == '1') {
			$('#session_vat').val(companyVat);
		} else {
			$('#session_vat').val(0);
		}
			$("#vat_flag").prop('disabled', true);  
          
	@if(request()->route('cust_type'))
	    var customer_type= jq('#customer_type').val();
		 
		if(customer_type==3)
		 {
			 jq('#warehouses_hidden').show(); 
			   jq('.hidden_customer').show();
		  }
		 else{
			 
            document.getElementById("distribution_type").value = customer_type;
	    	document.getElementById("distribution_type").disabled = true;
		     jq('.hidden_customer').show();
			 jq('.distributer_add').show();	
		 }
	   @endif   

	    //  @if($role->is_route_access==1 && request()->route('cust_type')=='' )
              //  var customer_type = jq('#distribution_type').val();
			  //  var distributer_customer = $('#distributor').val();
			 //   $('#customer_type').val(customer_type);  
			 //   if(customer_type =='2' ){
			 //   get_distributer_customer(customer_type); 
			//	get_warehouse(distributer_customer);
			//	jq('#distribution_type2').hide(); 
			 //   jq('.distributer_add').show();
			//	document.getElementById("distribution_type").value = customer_type;
	    	 //   document.getElementById("distribution_type").disabled = true;
			//	   }
		 //  @endif
		   
	 
	$("#distribution_type").change(function(){
	     var customer_type = $('#distribution_type').val();
		  $('#customer_type').val(customer_type);
       
				 
		 jq('#hide_tin').hide(); 
	  	 jq('#hide_tin').empty();	
		 get_seles_direct_customer_return_list(customer_type);
		 document.getElementById("distribution_type").value = customer_type;
	    document.getElementById("distribution_type").disabled = true;
	  
   });

   

     function get_seles_direct_customer_return_list(customer_type){
	    jq.ajax({
         url: "{{ URL('get_seles_direct_customer_return_list/') }}" +"/" +customer_type,
         type:"GET",
         success:function(respons){			 
            jq('#customer_add').html(respons);
			jq('.hidden_customer').show(); 
			$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#customer_add')[0].sumo.reload();          
         }
        });
       }


  
   //@if(is_countable($distibutor)<=1 && request()->route('distibutor_id')=='')
     //  var distributer_customer = $('#distributor').val();
	 //  get_warehouse(distributer_customer);
   //@endif
   
   $("#distributor").change(function(){
	   var distributer_customer = $('#distributor').val();
	   get_warehouse(distributer_customer);
      
	  });

      function get_warehouse(distributer_id){
  
		jq.ajax({
		url: "{{ URL('order_get_warehouse_delivery/') }}"+"/" +distributer_id,       
		type:"GET",
		success:function(respons){
		 
				jq('#warehouse_id').html(respons);
				$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#warehouse_id')[0].sumo.reload(); 
			 
          }
       });
     }

	 $("#warehouse_id").change(function(){
       var warehouse = $('#warehouse_id').val();
	   get_distributer_base_customer(warehouse);
     });
 

	function get_distributer_base_customer(warehouse)
	 {
	  jq.ajax({
      url: "{{ URL('order_distributer_base_customer_delivery/') }}"+"/" +warehouse,       
      type:"GET",
      success:function(respons)
       {
	    if(respons)
		{	
			jq('#customer_add').html(respons);
			jq('.hidden_customer').show();
			$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#customer_add')[0].sumo.reload();  
			
		  }
       }
     });
    }

   function get_customer(distribution_type)
    {
		jq.ajax({
		url: "{{ URL('sales_order_get_customer_delivery/') }}"+"/" +distribution_type,       
		type:"GET",
		success:function(respons)
		{
			if(respons)
			{	
				jq('#customer_add').html(respons);
				jq('.hidden_customer').show();
				$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#customer_add')[0].sumo.reload();  
				
			}
		}
		});
    }

   function get_distributer_customer(distribution_type)
   {
	 
	  jq.ajax({
      url: "{{ URL('get_all_distributer_customer_delivery/') }}"+"/" +distribution_type,       
      type:"GET",
      success:function(respons)
      {
	    if(respons)
		{	
			
		jq('#distributor').html(respons);
		jq('.distributer_add').show();
		$('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#distributor')[0].sumo.reload();
        }
      }
    });
  }

        var order_type = jq('#order_type').val();
	  
		if(order_type=='1')
		 {
		   document.getElementById("order_typehidden").value = order_type;
	       document.getElementById("order_type").disabled = true;
         }
		if(order_type=='2')
		 {
	       document.getElementById("order_typehidden").value = order_type;
	       document.getElementById("order_type").disabled = true;
	     }
    $("#order_number").change(function(){
		var customer_type = jq('#customer_type').val();
		var distributer_add = jq('#distributor').val();
		var customer_add = jq('#customer_add').val();
		 
		var order_number = jq('#order_number').val();
		var order_type = jq('#order_type').val();
   
		if(customer_type== 3)
		{
			distributer_add=0;
		    warehouse_add=0;
			location.replace("{{ URL('delivery_order/') }}"+"/"+order_number+'/'+order_type+'/'+customer_type+'/'+distributer_add+'/'+customer_add); 
		
		}
		else
		{
			
			location.replace("{{ URL('delivery_order/') }}"+"/"+order_number+'/'+order_type+'/'+customer_type+'/'+distributer_add+'/'+customer_add);

		}
	   
    });

	//    var warehouse = $('#warehouse_id').val();
	//    get_distributer_base_customer(warehouse);
	
	 $("#customer_add").change(function(){
		  var order_type = jq('#order_type').val();
		  var customer_add=$("#customer_add").val();
		   get_order_number(order_type,customer_add);
		 
	 })
    
    $("#order_type").change(function(){
     var order_type = jq('#order_type').val();
	 $('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 $('#order_type')[0].sumo.reload();   
	 document.getElementById("order_typehidden").value = order_type;
	 document.getElementById("order_type").disabled = true;
	  get_return_code(order_type);
     
		
	if(order_type=='2')
	{
		jq('#distributor_table').hide();
		jq('#return_table').show();
		jq('#tr_vat').show();
		jq('#tr_discount').show();
		jq('#tr_net').show();
		jq('#tr_excise').show();
		
		jq('.order_material').attr("required","required");
		jq('.order_get_qty').attr("required","required");
		
		jq('.mat').removeAttr('required'); 
		jq('.get_qty').removeAttr('required');
		
	}
    
    if(order_type=='1')
	{
		jq('#distributor_table').show();
		jq('#return_table').hide();
		jq('#tr_vat').show();
		jq('#tr_discount').show();
		jq('#tr_net').show();
		jq('#tr_excise').show();
		
		jq('.mat').attr("required","required");
		jq('.get_qty').attr("required","required");
		
		jq('.order_material').removeAttr('required'); 
		jq('.order_get_qty').removeAttr('required'); 
	}

    });
		 
	function get_order_number(order_type,cust_id)
	{
		
	    jq.ajax({
		url: "{{ URL('get_order_number/') }}"+"/" +order_type+"/" +cust_id,       
        type:"GET",
        
        success:function(respons)
        {
            if(respons)
			{
				
				
				jq('#order_number').html(respons);
				$('#order_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#order_number')[0].sumo.reload();  
			}
         }
       });
     }
  });
	
	function get_return_code(order_type)
   {
	
	  jq.ajax({
      url: "{{ URL('get_return_code_delevery/') }}"+"/" +order_type,       
      type:"GET",
      success:function(respons)
      {
	    if(respons)
		{
         		
		   jq('#code').text("Delivery Number:  #"+respons);
		   jq('#company_delivery_number').val(respons);
		}
     }
  });
}
	
	
         <!--row calculation-->
    jq('tbody').delegate('.quantity','focusout',function(){
		 jq('#img').show();
	     var gst=0;
	     var exc=0;
	     var per=100;
         var tr=jq(this).parent().parent();
         var quantity=tr.find('.quantity').val();
		 
         var uom_id=tr.find('.uoms').val();
         var material_id=tr.find('.mat_sumo').val();
         
		 tr.find('.quantity').prop('readonly', true);

		 
			/* This section for discount */
			var dmaterial_id=tr.find('.get_material').val();
			var dbrand_id=tr.find('.brand').val();
			var dcategory_id=tr.find('.material_category').val();
			var customer_type=$('#distribution_type').val();
			var value=tr.find('.orow').val();
				
			if(customer_type==3)
			{
				discount_for=4;
			}else{
				discount_for=1;
			}
			/* End discount section */
			var begpacking_size1=tr.find('.begpacking_size').val();
			 
			
		if(quantity=='')
		{
			
			reset_value();
			function reset_value(){

		
		      tr.find('.total').val('');
              tr.find('.gross').val('');
              tr.find('.excise').val('');
		      tr.find('.vat').val('');

			  tr.find('.discount').val('');
		      tr.find('.discount_id').val('');
		      tr.find('.discount_type').val('');

			  tr.find('.packing_size').val(begpacking_size1);
		      tr.find('.net_amount').val('');
			  tr.find('.ltotal').text('');
			  tr.find('.ldiscount').text('');
              tr.find('.lvat').text('');
			  tr.find('.lexcise').text('');
			  tr.find('.quantity').val('');
			  tr.find('.lprice').text('');
			}
	    }
		else
		{

			 var isvat=tr.find('.isvat').val();
		     var isexcise=tr.find('.isexcise').val();
		   
				if(isvat==1){
				
					gst = jq('#session_vat').val();
				}
				
				if(isexcise!=0){
				
					exc=isexcise;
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
                var discount_applied_on = jq('#discount_applied_on').val();

				var actual_alt_packing_size=(quantity*begpacking_size1);
				var order_type = jq('#order_type').val();
				if(order_type=='1')
				{
					tr.find('.packing_size').val(actual_alt_packing_size);
					
				}
				else{
					tr.find('.packing_size').val(actual_alt_packing_size);
				}
				// total stock check 
				  const indexOfAll = (arr, val) => arr.reduce((acc, el, i) => (el === val ? [...acc, i] : acc), []);
				var baseqty = 0;
				var i=0;
				var item_array = [];
				var qty_array = [];
				var packing_size_array = [];

				$('.mat_sumo').each(function() {									
								item_array[i] =$(this).val();						
								i++;
							});
					     
						    var i=0;
							$('.quantity').each(function() {
								qty_array[i] = $(this).val();
								i++;
							});
							
							var i=0;
							$('.packing_size').each(function() {
								packing_size_array[i] = $(this).val();
								i++;
							});
							//if(order_type=='2')
							//	{
							//alert(item_array);
							//alert(qty_array);
							//  alert(packing_size_array);
							//	}
				var index=indexOfAll(item_array , dmaterial_id);	
				   
				const iterator = index.values();				
							var i=0;
							for (const letter of iterator) {
								   if(qty_array[letter]!==''){
									baseqty=baseqty+parseInt(packing_size_array[letter]);
								   }
									
								}
		
								var warehouse1_id =  jq('#warehouse_stock_id').val();	
				               	
								// alert(baseqty);
				  check_availbl_stock(warehouse1_id,uom_id,material_id,value,baseqty);
 

		  /* This section for discount */
	    /* get_discount(dmaterial_id,dbrand_id,dcategory_id,discount_for,quantity,value); */

		async  function  get_discount(dmaterial_id,dbrand_id,dcategory_id,discount_for,quantity,value){
           await jq.ajax({
				url: "{{ URL('company_get_discount/') }}"+"/" +dmaterial_id+'/'+dbrand_id+"/" +dcategory_id+'/'+discount_for+'/'+quantity,
				type:"GET",
				success:function(respons){
                     var result=respons.split("-");
					 tr.find('.discount').val(result[2]);
					 tr.find('.discount_id').val(result[0]);
					 tr.find('.discount_type').val(result[1]);
                    }
				});
		}


		setTimeout(function(){
            
          var discount_value=tr.find('.discount').val();
		  var discount_type=tr.find('.discount_type').val();
		//  console.log(discount_type);
          if(discount_applied_on==2)
		    {
				
				if(discount_type==1){
					//console.log(total);
                     var final_total=  discount_value*total/100;
                     total=total-final_total;
                   }else if(discount_type==2){
                         var final_total=  discount_value;
                         total=total-final_total;
                     }

                    if(final_total){
						var ldiscount = final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");

					}else{
						ldiscount=0;
					}
                      
					var total_value1 = total.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);

                     tr.find('.ltotal').text(total_value1);
                     tr.find('.ldiscount').text(ldiscount+'.00');
					 tr.find('.total').val(total);
					 tr.find('.discount').val(final_total);
			}
			/* else if(discount_applied_on==1)
			{
               if(discount_type==1){
						var final_total=  discount_value*total/100;
				    	var dtotal=total-final_total;
				  }else if(discount_type==2){
                      var final_total=  discount_value;
					  var dtotal=total-final_total;

			     }

			     if(final_total){
						var ldiscount = final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ","); 

					}else{
						ldiscount=0;
					}
                     
                  var total_value1 = dtotal.toLocaleString(
					   undefined, 
					   { minimumFractionDigits: 2 }
					   );

					tr.find('.ltotal').text(total_value1);
					tr.find('.ldiscount').text(ldiscount+'.00');
					tr.find('.total').val(dtotal);
					tr.find('.discount').val(final_total);

			} */else{

                var total_value1 = total.toLocaleString(
						undefined, 
						{ minimumFractionDigits: 2 }
						);
                     tr.find('.ltotal').text(total_value1);
					 tr.find('.total').val(total);
					 tr.find('.ldiscount').text('0.00');

			}
				    var vat_gst = 0;
					var vat_gst= $('#session_vat').val();
         
					var vat=(total*vat_gst/per);
					var excise=(total*exc/per);
					var net_amount=total-(vat+excise);
                 
					tr.find('.net_amount').val(net_amount);
					tr.find('.excise').val(excise);
					tr.find('.total').val(total);
					tr.find('.vat').val(vat);
				 console.log(vat,total,gst,per,isvat); 
					var gross=(quantity*price);

					var gross_value1 = gross.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 });
					
					var vat_value1 = vat.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);
					
					tr.find('.gross').val(gross);
					
					<!--for lebel --> 
					// tr.find('.lvat').text(vat_value1);

					var excise_value1 = excise.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);
					
		           tr.find('.lexcise').text(excise_value1);
   
			}, 1000);

		
		}
		
			setTimeout(function(){
				tr.find('.quantity').prop('readonly', false);
			    jq('#img').hide();
				calculate();  
			}, 1000);
			$('#submit').prop('disabled', false);
    });
	
       <!-- reset value-->
	  <!--total calculation-->
		function calculate(){
		 var ftotal=0;
		 var fnet_total=0;
		 var fvat=0;
		 var fgross=0;
		 var fexcise=0;
		 var fprice=0;

		 var ldisc=0;

		<!-- total calculation-->
        setTimeout(function(){
        jq('.total').each(function() {
	    var total=jq(this).val()-0;
	    ftotal+=total;
	});
					
     var total_value = ftotal.toLocaleString(
     undefined, 
     { minimumFractionDigits: 2 }
    );
   document.getElementById("invoice_amount_total").innerHTML  = total_value;
//    document.getElementById("invoice_amount_totali").value = ftotal;
   
    }, 200);

	<!-- total discount-->
   setTimeout(function(){
   jq('.discount').each(function() {
   let discount=jq(this).val()-0;
   ldisc+=discount;
   });
   let  total_disc = ldisc.toLocaleString(
   undefined, 
     { minimumFractionDigits: 2 }
    );
	
   document.getElementById("discount_amount_total").innerHTML  = total_disc;
   document.getElementById("discount_amount_totali").value = ldisc;
   }, 200);
			   
    <!-- total Excise-->
    setTimeout(function(){
    jq('.excise').each(function() {
    var excise1=jq(this).val()-0;
    fexcise+=excise1;
	});
	var excise_value =fexcise.toLocaleString(
    undefined, 
     { minimumFractionDigits: 2 }
      );
    document.getElementById("excise_amount_total").innerHTML  = excise_value;
    document.getElementById("excise_amount_totali").value = fexcise;
   }, 200);
			   
  <!-- net total-->
  setTimeout(function(){
       jq('.net_amount').each(function() {
       var net_total=jq(this).val()-0;
       fnet_total+=net_total;
		});
	   var net_total_value = fnet_total.toLocaleString(
       undefined, 
       { minimumFractionDigits: 2 });
       document.getElementById("net_amount_total").innerHTML  = net_total_value;
       document.getElementById("net_amount_totali").value = fnet_total;
       }, 200);

    <!-- vat total-->
    setTimeout(function(){
    jq('.vat').each(function() {
    var vat_total=jq(this).val()-0;
	fvat+=vat_total;
	});
    var vat_value = fvat.toLocaleString(
    undefined, 
    { minimumFractionDigits: 2 });
	   document.getElementById("vat_amount_total").innerHTML  = vat_value;
	   document.getElementById("vat_amount_totali").value = fvat;
    }, 200);
				
    <!-- gross total-->
    setTimeout(function(){
    jq('.gross').each(function() {
    var gross_total=jq(this).val()-0;
    fgross+=gross_total;
	});
	var gross_value = fgross.toLocaleString(
    undefined, 
    { minimumFractionDigits: 2 });
	   document.getElementById("gross_amount_total").innerHTML  = gross_value;
	   document.getElementById("gross_amount_totali").value = fgross;
   
    }, 200);     

   <!-- price total-->
    setTimeout(function(){
    jq('.price').each(function() {
    var price_total=jq(this).val()-0;
    fprice+=price_total;
	});
	var _value = fgross.toLocaleString(
    undefined, 
    { minimumFractionDigits: 2 });
	 /* document.getElementById("price_amount_total").innerHTML  = fprice; */
     document.getElementById("price_amount_totali").value = fprice;
     }, 200);  				
    } 

		   <!--end calculation	-->	
		   <!--add row	-->	
		      var inc1='';
		     var order_type = jq('#order_type').val();
			  if(order_type=='')
				 { }
			 if(order_type=='1')	 
			    inc1 =  jq('#inc').val();
			 if(order_type=='2')
		    //    inc1 =  jq('#inc1').val();
			    inc1 =  jq('#inc').val();	
              		   
			 if(inc1>0)
			 {
		     $('.mat').change(function(){
				var inc11= jq(this).attr('placeholder');
			    var material_id =  jq('#get_material_'+inc11+'').val();
				var pricing_for='';
		    	var keyaccount_cust='';
				var route_wise_cust='';
				var customer_type=$('#distribution_type').val();
				if(customer_type==3)
				{
					pricing_for=4;
					keyaccount_cust=$('#customer_add').val();
						
						
				}else{
					pricing_for=2;
					 route_wise_cust=$('#customer_add').val();
					
				}

			 get_material_details(material_id,inc11);
			  is_vat(material_id,inc11);
	          is_excise(material_id,inc11);
			 setTimeout(function(){
             var uom_id =  jq('#uom_'+inc11+'').val(); 

			 if(pricing_for==4){ 
                 get_material_price1(uom_id,material_id,inc11,pricing_for,keyaccount_cust);
			 }else{
				get_material_price1(uom_id,material_id,inc11,pricing_for,route_wise_cust);
			 }

			 get_material_alt_packing_size(uom_id,material_id,inc11);
		     //alert(uom_id+' '+inc1+' '+material_id);
             }, 1000);
			 reset_value1(inc11);
			calculate();
		   });
			 
		     jq('.uoms').change(function(){
				var inc11= jq(this).attr('placeholder');
	         var uom_id =  jq('#uom_'+inc11+'').val();
		     var material_id =  jq('#get_material_'+inc11+'').val();

			 var pricing_for='';
		    	var keyaccount_cust='';
				var route_wise_cust='';
				var customer_type=$('#distribution_type').val();
				if(customer_type==3)
				{
					pricing_for=4;
					keyaccount_cust=$('#customer_add').val();
						
						
				}else{
					pricing_for=2;
					 route_wise_cust=$('#customer_add').val();
					
				}

				if(pricing_for==4){
		            get_material_price1(uom_id,material_id,inc11,pricing_for,keyaccount_cust);
				}else{
					get_material_price1(uom_id,material_id,inc11,pricing_for,route_wise_cust);
				}
					get_material_alt_packing_size(uom_id,material_id,inc11);
					reset_value1(inc11);
					calculate(); 
			});
			<!--getting order material of first row-->	
			$('.mat1').change(function(){
				var inc11= jq(this).attr('placeholder');
			var material_id1 =  jq('#get_material_'+inc11+'').val();
	        var row=0;
		    get_material_details(material_id1,inc11);
		    setTimeout(function(){
            var uom_id =jq('#orderuom_'+inc11+'').val();  
            get_material_price(uom_id,material_id1,inc11);
			get_material_alt_packing_size(uom_id,material_id1,inc11);
            }, 1000);
		    reset_value1(inc11);
		    calculate(); 
          });
	 
	      <!--getting order uom of first row-->		 
	      jq('#orderuom_'+inc1+'').change(function(){
		  var row=0;
		  var uom_id =  jq('#orderuom_'+inc1+'').val();
		  var material_id =  jq('#get_material_'+inc1+'').val();
		  get_material_price(uom_id,material_id,inc1);
		  get_material_alt_packing_size(uom_id,material_id,inc1);
		  reset_value1(inc1);
		  calculate(); 
		   });
		  }
		  var i=inc1;
		  jq('.addRow').on('click',function(){
		  i++;
		  addRow(i);
		 });
	
		<!--getting material of first row-->		
			$('#get_material_0').change(function(){
		    var material_id1 =  jq('#get_material_0').val();
	        var row=0;
		    get_material_details(material_id1,row);
			is_vat(material_id1,inc1);
	          is_excise(material_id1,inc1);
		    setTimeout(function(){
            var uom_id =  jq('#uom_0').val();     
			get_material_price(uom_id,material_id1,row);
			get_material_alt_packing_size(uom_id,material_id1,row);
            }, 1000);
		    
		    reset_value1(row);
		    calculate(); 
         });
	 
	 
         <!--getting for order material of first row-->		
	     $('#get_material_0').change(function(){
		 var material_id1 =  jq('#get_material_0').val();
	     var row=0;
		 get_material_details(material_id1,row);
		 setTimeout(function(){
         var uom_id =  jq('#orderuom_0').val();  
         get_material_price(uom_id,material_id1,row);
		 get_material_alt_packing_size(uom_id,material_id1,row);
         }, 1000);
		 reset_value1(row);
		 calculate(); 
        });
	 
	 
       <!--getting material of first row-->		 
	     jq('#uom_0').change(function(){
		 var row=0;
		 var uom_id = jq('#uom_0').val();
	     var material_id =  jq('#get_material_0').val();
	     get_material_price(uom_id,material_id,row);
		 get_material_alt_packing_size(uom_id,material_id,row);
		 reset_value1(row);
		 calculate(); 
		 });
			 
         <!--getting order material of first row-->		 
	     jq('#orderuom_0').change(function(){
		 var row=0;
         var uom_id = jq('#orderuom_0').val();
	     var material_id =  jq('#get_material_0').val();
	     get_material_price(uom_id,material_id,row);
		 get_material_alt_packing_size(uom_id,material_id,row);
	     reset_value1(row);
		 calculate(); 
		 });
	
	    <!--getting return type-->
        jq('#return_type_0').change(function(){
		var return_type =  jq('#return_type_0').val();
	    var row=0;
		// alert(return_type);
		get_resion(return_type,row);
	    });		 
	
	    function addRow(value)
	    {
		var order_type = jq('#order_type').val();
		 if(order_type=='')
		 {
			 Swal.fire({
				  icon: 'error',
				  title: 'Select Order Type First!',
				})
			  }
		 
		if(order_type=='1'){
			
	        var trm='<tr id="row_'+value+'">'+
	        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material mat_sumo" required=""><input autocomplete="off" value=""  id="get_brand_'+value+'" type="hidden" name="brand[]" class="form-control brand"><input autocomplete="off" value=""  id="get_material_category_'+value+'" type="hidden" name="material_category[]" class="form-control material_category"></td>'+
			
	        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control uoms"><option value=""></option></select> </td>'+
			
	        '<td id="qitem_'+value+'"><input  type="text" value="" id="orderqty_'+value+'" name="quantity[]" class="form-control quantity" required="" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"><input autocomplete="off" id="orow_'+value+'" type="hidden" name="rowm[]" value="'+value+'" class="form-control orow" required><input autocomplete="off" id="is_greatter_qty'+value+'" type="hidden" name="is_greatter_qty[]" value="0" class="form-control is_greatter_qty"></td>'+
			
	        '<td id="pitem_'+value+'"><label   class="lprice font-weight-bold ml-2 " id="lprice_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price" autocomplete="off"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"></td>'+
			
	         ' <td id="ditem_'+value+'"><label   class="ldiscount font-weight-bold ml-2 " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount" autocomplete="off"><input value="" id="discount_id'+value+'" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off"><input value="" id="discount_type'+value+'" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off"></td>'+
			 
			'<td id="eitem_'+value+'"><label   class="lexcise font-weight-bold ml-2 " id="lexcise_'+value+'" for="comment">     </label><input value="" readonly id="excise_'+value+'" type="hidden" name="excise[]" class="form-control excise" required="" autocomplete="off"> <input value="" readonly id="isexcise_'+value+'" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off" required=""><input readonly type="hidden" value="" id="net_amount_'+value+'" name="net_amount[]" class="form-control net_amount" autocomplete="off"><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required="" autocomplete="off"><input autocomplete="off" readonly type="hidden" value="'+companyVat+'" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""> </td>'+
			
			
	        ' <td id="titem_'+value+'"><label   class="ltotal font-weight-bold ml-2 " id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total" autocomplete="off"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross" autocomplete="off"></td>'+
			
	        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
	        '</tr>';
	        jq('#dynmic_row').append(trm);
		 }
		

		if(order_type=='2'){
			
			var trm='<tr id="row_'+value+'">'+
	        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material mat_sumo" required=""><input autocomplete="off" value=""  id="get_brand_'+value+'" type="hidden" name="brand[]" class="form-control brand"><input autocomplete="off" value=""  id="get_material_category_'+value+'" type="hidden" name="material_category[]" class="form-control material_category"></td>'+
			
	        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control uoms"><option value=""></option></select> </td>'+
			
	        '<td id="qitem_'+value+'"><input  type="text" value="" id="orderqty_'+value+'" name="quantity[]" class="form-control quantity" required="" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"><input autocomplete="off" id="orow_'+value+'" type="hidden" name="rowm[]" value="'+value+'" class="form-control orow" required><input autocomplete="off" id="is_greatter_qty'+value+'" type="hidden" name="is_greatter_qty[]" value="0" class="form-control is_greatter_qty"></td>'+
			
	        '<td id="pitem_'+value+'"><label   class="lprice font-weight-bold ml-2 " id="lprice_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price" autocomplete="off"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"></td>'+
			
	         ' <td id="ditem_'+value+'"><label   class="ldiscount font-weight-bold ml-2 " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount" autocomplete="off"><input value="" id="discount_id'+value+'" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off"><input value="" id="discount_type'+value+'" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off"></td>'+
			 
			'<td id="eitem_'+value+'"><label   class="lexcise font-weight-bold ml-2 " id="lexcise_'+value+'" for="comment">     </label><input value="" readonly id="excise_'+value+'" type="hidden" name="excise[]" class="form-control excise" required="" autocomplete="off"> <input value="" readonly id="isexcise_'+value+'" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off" required=""><input readonly type="hidden" value="" id="net_amount_'+value+'" name="net_amount[]" class="form-control net_amount" autocomplete="off"><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required="" autocomplete="off"><input autocomplete="off" readonly type="hidden" value="'+companyVat+'" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""> </td>'+
			
			
	        ' <td id="titem_'+value+'"><label   class="ltotal font-weight-bold ml-2 " id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total" autocomplete="off"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross" autocomplete="off"></td>'+
			
	        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
	        '</tr>';
	        jq('#dynmic_row').append(trm);
		} 	  
			
		<!--getting material name-->
		    get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				
				var pricing_for='';
		    	var keyaccount_cust='';
				var route_wise_cust='';
				var customer_type=$('#distribution_type').val();
				if(customer_type==3)
				{
					pricing_for=4;
					keyaccount_cust=$('#customer_add').val();
						
						
				}else{
					pricing_for=2;
					 route_wise_cust=$('#customer_add').val();
					
				}
				
		     var material_id =  jq('#get_material_'+value+'').val();
			 jq('#row_'+value+'').addClass("stock_itm_"+material_id);
			 //alert(material_id+' '+value);
			 get_material_details(material_id,value);
			 is_vat(material_id,value);
			 is_excise(material_id,value);
			
			 setTimeout(function(){
             var uom_id =  jq('#uom_'+value+'').val(); 

			 if(pricing_for==4){
                get_material_price1(uom_id,material_id,value,pricing_for,keyaccount_cust);
			 }else{
				get_material_price1(uom_id,material_id,value,pricing_for,route_wise_cust);
			 }

			 get_material_alt_packing_size(uom_id,material_id,value);
             }, 1500);
			 reset_value1(value);
			 calculate();
		   });
			 
			 <!--getting for order material uom-->	
		     $('#get_material_'+value+'').change(function(){
			 var material_id =  jq('#get_material_'+value+'').val();
			 //alert(material_id+' '+value);
			 get_material_details(material_id,value);
			 setTimeout(function(){
             var uom_id =  jq('#orderuom_'+value+'').val();  
             get_material_price(uom_id,material_id,value);
			 get_material_alt_packing_size(uom_id,material_id,value);
             }, 1000);
			 reset_value1(value);
			 calculate();
		    });
			 
			 <!--getting material price-->	
			 jq('#uom_'+value+'').change(function(){
		     var uom_id =  jq('#uom_'+value+'').val();
			 var material_id =  jq('#get_material_'+value+'').val();

			 var pricing_for='';
		    	var keyaccount_cust='';
				var route_wise_cust='';
				var customer_type=$('#distribution_type').val();
				if(customer_type==3)
				{
					pricing_for=4;
					keyaccount_cust=$('#customer_add').val();
						
						
				}else{
					pricing_for=2;
					 route_wise_cust=$('#customer_add').val();
					
				}
				if(pricing_for==4){
					get_material_price1(uom_id,material_id,value,pricing_for,keyaccount_cust);
				}else{
					get_material_price1(uom_id,material_id,value,pricing_for,route_wise_cust);
				}
					get_material_alt_packing_size(uom_id,material_id,value);
					reset_value1(value);
					calculate(); 
			 });
			 
			 <!--getting material price for order-->	
			 jq('#orderuom_'+value+'').change(function(){
		     var uom_id =  jq('#orderuom_'+value+'').val();
			 var material_id =  jq('#get_material_'+value+'').val();
			 get_material_price(uom_id,material_id,value);
			 get_material_alt_packing_size(uom_id,material_id,value);
			 reset_value1(value);
		     calculate(); 
			  });
			 
			 <!--getting return type-->
			 jq('#return_type_'+value+'').change(function(){
		     var return_type =  jq('#return_type_'+value+'').val();
			  
	         get_resion(return_type,value);
	          });
	        };	
        
        <!--end add row	-->
       <!--get_material_uom-->
	   function get_material_details(material_id1,row){
		  jq.ajax({
	      url: "{{ URL('deliver_get_material_detailsUom/') }}"+"/" +material_id1+'/'+row,
	      type:"GET",
          success:function(respons)
          {
            if(respons){
				var order_type = jq('#order_type').val();
				if(order_type==''){
					}
	                if(order_type=='1')	
				    jq('#uom_'+row+'').html(respons);
					if(order_type=='2')	
				    jq('#uom_'+row+'').html(respons);
			}
         
          }
       });
     }      <!--end of get_material_details function-->
	 
	  function is_vat(material_id1,row){
				 
		 jq.ajax({
		      url: "{{ URL('delevery_get_material_vat/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons){
				 document.getElementById('isvat_'+row+'').value =respons;
			
          }
       });
     }
	 
	function is_excise(material_id1,row){
				 
		 jq.ajax({
		      url: "{{ URL('delevery_get_material_excise/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons)
          {
				 document.getElementById('isexcise_'+row+'').value =respons;
          }
       });
     }
	/*  <!--get_material_price--> */

	function get_material_price1(uom_id1,material_id1,row,pricing_for,based_on){

			jq.ajax({
			url: "{{ URL('company_get_material_price/') }}"+"/" +uom_id1+'/'+material_id1+'/'+pricing_for+'/'+based_on,       
			type:"GET",
			success:function(respons){
			
			if(respons){
			        var price_result=respons.split("-");
					//console.log(price_result);
					document.getElementById('price_'+row+'').value =price_result[0];
				    document.getElementById('pricing_plan_applied').value =price_result[1];
				}
			}
			});
 } 
	   
	   function get_material_price(uom_id1,material_id1,row){
		jq.ajax({
		url: "{{ URL('delivery_get_material_price/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons){
            if(respons){
				    var order_type = jq('#order_type').val();
					
				     if(order_type=='')
		            { }
	                if(order_type=='1')	{
						
				        document.getElementById('price_'+row+'').value =respons;
				  
					}
					if(order_type=='2')	{
						document.getElementById('price_'+row+'').value =respons;
				  
					}
			    }
         
             }
         });
       } 
	 
	 
	   /*   <!--end of get_material_price function--> */

		function check_availbl_stock(warehouse1_id,uom_id1,material_id1,row,quantity){
				// alert(warehouse1_id+','+uom_id1+','+material_id1+','+row+','+quantity);
			
				jq.ajax({
				url: "{{ URL('check_availbl_stock/') }}"+"/" +warehouse1_id+'/'+uom_id1+'/'+material_id1,       
				type:"GET",
				
			success:function(respons){
			
				
					if(parseInt(quantity)>parseInt(respons)){
					
						jq('#is_greatter_qty'+row+'').val(1);
						document.getElementById('row_'+row+'').style.border = "solid red";
					}
					else
					{
						$('.stock_itm_'+material_id1+'').each(function() {
                                 var row_id= $(this).attr('id');
								 document.getElementById(''+row_id+'').style.border = "1px solid #e9ecef";
								 $(this).closest("tr").find(".is_greatter_qty").val(0)
					            
							});
					}	
				
			}
		 });
		}
	   
	   function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('get_delevery_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
    success:function(respons)
    {
    if(respons)
	{
		
		    var order_type = jq('#order_type').val();
		     if(order_type=='')
            { }
            if(order_type=='1')	{

		       var	result=respons.split("-");
		      document.getElementById('begpacking_size_'+row+'').value =result[0];
			  document.getElementById('packing_size_'+row+'').value =result[0];
			  document.getElementById('get_material_category_'+row+'').value =result[1];
			  document.getElementById('get_brand_'+row+'').value =result[2];
		  
			}
			if(order_type=='2')	{
				var	result=respons.split("-");
		      document.getElementById('begpacking_size_'+row+'').value =result[0];
			  document.getElementById('packing_size_'+row+'').value =result[0];
			  document.getElementById('get_material_category_'+row+'').value =result[1];
			  document.getElementById('get_brand_'+row+'').value =result[2];
		      
			}
	    }
         
       }
    });
 }
		<!--get_material_name-->
		function get_material(value){
			jq.ajax({
			url: "{{ URL('delivery_get_material/') }}",
	        type:"GET",
	          success:function(respons)
	          {
	            if(respons)
				{
					      var order_type = jq('#order_type').val();
					      if(order_type=='')
			               { }
		            if(order_type=='1'){	
					  
						  jq('#get_material_'+value+'').html(respons);
						  
						  $('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						  $('#get_material_'+value+'')[0].sumo.reload();
				       }
				    if(order_type=='2')
				    {					  
						jq('#get_material_'+value+'').html(respons);
						  
						  $('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						  $('#get_material_'+value+'')[0].sumo.reload();
				    }
				}
	         
	          }
	       });
	     }
	 
	 <!-- reseting Value-->
    	 function reset_value1(row){
		        
		        document.getElementById('gross_'+row+'').value ='';
		        <!--for lebel-->
				var order_type = jq('#order_type').val();
				if(order_type=='')
		        { }
	            if(order_type=='1')
			    {
				   document.getElementById('vat_'+row+'').value ='';
				//    document.getElementById('lvat_'+row+'').innerHTML='';	
				   document.getElementById('orderqty_'+row+'').value ='';
				   document.getElementById('price_'+row+'').value ='';
				   document.getElementById('lprice_'+row+'').innerHTML='';
				   document.getElementById('total_'+row+'').value ='';
				   document.getElementById('ltotal_'+row+'').innerHTML='';
				   document.getElementById('net_amount_'+row+'').value ='';
				   document.getElementById('ldiscount_'+row+'').innerHTML=''
				   document.getElementById('discount_'+row+'').value ='';
				   document.getElementById('excise_'+row+'').value ='';
				   document.getElementById('lexcise_'+row+'').innerHTML='';
	            }
				if(order_type=='2')
				 {
					document.getElementById('vat_'+row+'').value ='';
				//    document.getElementById('lvat_'+row+'').innerHTML='';	
				   document.getElementById('orderqty_'+row+'').value ='';
				   document.getElementById('price_'+row+'').value ='';
				   document.getElementById('lprice_'+row+'').innerHTML='';
				   document.getElementById('total_'+row+'').value ='';
				   document.getElementById('ltotal_'+row+'').innerHTML='';
				   document.getElementById('net_amount_'+row+'').value ='';
				   document.getElementById('ldiscount_'+row+'').innerHTML=''
				   document.getElementById('discount_'+row+'').value ='';
				   document.getElementById('excise_'+row+'').value ='';
				   document.getElementById('lexcise_'+row+'').innerHTML='';
				  }
		       }
			 
				<!--get_resion-->
			    function get_resion(get_resion,row)
				{		 
					 jq.ajax({
					 url: "{{ URL('order_get_resion/') }}"+"/" +get_resion,
			         type:"GET",
			         success:function(respons)
			         {
			            if(respons)
						{
							jq('#resion_type_'+row+'').html(respons);
						}
			         
			          }
			       });
			     }		 
	 
			<!-- Deleting row-->
			  function deleteRow(r,row) {
				 
			        if(row==0){
						Swal.fire({
				  icon: 'error', 
				  title: 'You Can Not Remove First Row!',
				})
			             
			        }
					else{
		 
	   
         var i = r.parentNode.parentNode.rowIndex;
	     var order_type = jq('#order_type').val();
	     
		 if(order_type=='')
		 { }
	      if(order_type=='1')
	      {	
			var quantity=$('#qty_'+row+'').val();
					var uom_id=0;
                    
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

						/* STOCK CHECK START */

						const indexOfAll = (arr, val) => arr.reduce((acc, el, i) => (el === val ? [...acc, i] : acc), []);
						var baseqty = 0;
						var i=0;
						var item_array = [];
						var qty_array = [];
						var packing_size_array = [];

						$('.mat_sumo').each(function() {									
										item_array[i] =$(this).val();						
										i++;
									});
								
									var i=0;
									$('.quantity').each(function() {
										qty_array[i] = $(this).val();
										i++;
									});

									var i=0;
									$('.packing_size').each(function() {
										packing_size_array[i] = $(this).val();
										i++;
									});
				
					var index=indexOfAll(item_array , dmaterial_id);	
					//	alert(index);	 
					const iterator = index.values();				
								var i=0;
								for (const letter of iterator) {
										baseqty=baseqty+parseInt(packing_size_array[letter]);
									}
				
				 var warehouse1_id =  jq('#warehouse_stock_id').val();	
				               	
			
				  check_availbl_stock(warehouse1_id,uom_id,dmaterial_id,row,baseqty);

				
					calculate();
	      }
	      if(order_type=='2')
		  {
			document.getElementById("myTable").deleteRow(i);
	       calculate();
		  }
	}
} 
		
</script>	
