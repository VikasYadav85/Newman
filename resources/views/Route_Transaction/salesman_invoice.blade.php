@include('theme_layout/header')
@include('theme_layout/nav')
	<style>
		.loadering{
    position: absolute;
    top:0px;
    right:0px;
    width:100%;
    height:100%;
    background-color:#978e8e63;
    background-size:115px;
    background-repeat:no-repeat;
    background-position:center;
    z-index:10000000;
	}
		</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
	 <div>  
      {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
	   	Route Invoice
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
	  <form class="" data-toggle="validator" name="btnsubmit" id="btnsubmit" method="post">
	  {{ csrf_field() }}
	  

	  <input  maxlength="120"  name="pricing_plan_applied" id="pricing_plan_applied"  type="hidden" class="form-control" value="" autocomplete="off" required>

	  <input  maxlength="120" name="discount_applied_on" id="discount_applied_on"  type="hidden" class="form-control" value="{{Session::get('discount_applied_on')}}" autocomplete="off" required>
	  <input  name="vat_flag_store" id="vat_flag_store"  type="hidden" class="form-control" value=""  required>
	  
	   <div class="form-group row"> 
		  
		<div class="col-md-4">
			<div class="position-relative form-group">
			   <label for="city" class="ml-2 font-weight-bold">Invoice Type <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
			   
			   <select class="mb-2 form-control" name="invoie_type" id="invoie_type" required >
				    
					@if(request()->route('delivery_id'))
						<option  {{request()->route('type')=='1' ? 'selected' : ''}} value="1" >Route Invoice </option>	
						<option  {{request()->route('type')=='2' ? 'selected' : ''}} value="2" >Against Delivery</option>
					@else
					    <option  value="1" >Route Invoice </option>	
						<option  value="2" >Against Delivery</option>

	                @endif	
			   </select>	
			  
			</div>     <!--position-relative form-group-->    
		   </div> 

		   @if(request()->route('delivery_id'))
		   <div id="deliverydiv"  style="{{request()->route('delivery_id') ? '' : 'display:none'}}" class="col-md-4">
			<div class="position-relative form-group">
			   <label for="city" class="ml-2 font-weight-bold">Delivery <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
			      <select class="mb-2 form-control" name="delivery_id" id="delivery_id"  > 
					@foreach($delivery_number as $order_name)
					<option  {{request()->route('delivery_id')==$order_name->id ? 'selected':''}} value="{{$order_name->id}}"> {{ $order_name->route_delivery_number}} ({{ $order_name->customer_code }} - {{$order_name->customer_name }} )</option>
					@endforeach 
				</select>
			</div>     <!--position-relative form-group-->    
		   </div> 
		   @else
		   <div id="deliverydiv"  style="display:none" class="col-md-4">
			<div class="position-relative form-group">
			   <label for="city" class="ml-2 font-weight-bold">Delivery <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
			   
				<select class="mb-2 form-control" name="delivery_id" id="delivery_id"  >
				</select>
		      
			</div>     <!--position-relative form-group-->    
		   </div> 
		   @endif

	@if(request()->route('delivery_id'))

	<div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Invoice Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <input readonly autocomplete="off"  type="type" id="invoice_number" name="invoice_number" class="form-control" value="{{$last_code}}">
		</div>     <!--position-relative form-group--> 
	   </div>  

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Invoice Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		     <input autocomplete="off" type="date" id="invoice_date" name="invoice_date" class="form-control" value="{{$get_order_header->order_date}}" required>
		 	<input autocomplete="off"  type="hidden" id="is_counter" name="is_counter" class="form-control" value="0">
			<input autocomplete="off"  type="hidden" id="created_by_salesman" name="created_by_salesman" class="form-control" value="0">     
		  </div>     <!--position-relative form-group--> 
	   </div>  

	<div class="col-md-4">
	  <div class="position-relative form-group ">
	   <label class="font-weight-bold" for="route" class="">Route<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	   <input  maxlength="120"  name="" id=""  type="text" class="form-control" value="{{$get_order_header->route_code}} - {{$get_order_header->route_name}}" autocomplete="off" disabled>
	   <input  maxlength="120"  name="route" id="route"  type="hidden" class="form-control" value="{{$get_order_header->route_id}}" autocomplete="off">
	  </div>       <!--position-relative form-group-->
	 </div> 
	
	<div class="col-md-4">
	  <div class="position-relative form-group ">
	   <label class="font-weight-bold" for="route" class="">Salesman<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	   <input  maxlength="120"  name="" id="salesman_invoice1"  type="text" class="form-control" value="{{$get_order_header->salesman_code}} - {{$get_order_header->salesman_name}}" autocomplete="off" disabled>
	   <input  maxlength="120"  name="salesman_id" id="salesman_invoice"  type="hidden" class="form-control" value="{{$get_order_header->salesman_id}}" autocomplete="off">
	  </div>       <!--position-relative form-group-->
	 </div> 

	 <div class="col-md-4">
        <div class="position-relative form-group">
		   <label for="city" class="ml-2 font-weight-bold">Trading Center <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
		   
            @if(request()->route('id')) 
			 			
		   <input name="route_id" id="route_id" value="{{ request()->route('id') ? $get_data->route_id : '' }}" type="hidden" autocomplete="off"> 
		   <input name="trading_center_id" id="trading_center_id" value="{{ request()->route('id') ? $get_data->trading_center_id : '' }}" autocomplete="off" type="hidden">
			@else 
		   <input  maxlength="120"  name="" id=""  type="text" class="form-control" value="{{$get_order_header->trading_center_code}} - {{$get_order_header->trading_name}}" autocomplete="off" disabled>
		   <input  maxlength="120"  name="trip_id" id="trip_id"  type="hidden" class="form-control" value="{{$deliver_header->trip_id}}" autocomplete="off" >
	        <input  maxlength="120"  name="trading_center" id="trading_center"  type="hidden" class="form-control" value="{{$get_order_header->trading_center_id}}" autocomplete="off">

			@endif     
		</div>     <!--position-relative form-group-->    
	   </div> 

	   <div class="col-md-4"> 
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Outlet Name <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input  maxlength="120"  name="" id=""  type="text" class="form-control" value="{{$get_order_header->customer_code}} - {{$get_order_header->customer_name}}" autocomplete="off" disabled>
	        <input  maxlength="120"  name="customer_type" id="customer_type"  type="hidden" class="form-control" value="{{$get_order_header->customer_id}}" autocomplete="off">
              <input autocomplete="off"  type="hidden" id="region" name="region" class="form-control" value="0">
		      <input autocomplete="off"  type="hidden" id="customer_segment" name="customer_segment" class="form-control" value="0"> 
	     </div>   
		</div> 

		<div class="col-md-4"> 
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Created By <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input autocomplete="off"  type="text" id="" name="" class="form-control" value="{{isset($login_user->first_name) ? $login_user->first_name : ''}}" readonly>
		        <input autocomplete="off"  type="hidden" id="created_by" name="created_by" class="form-control" value="{{isset($login_user->id) ? $login_user->id : ''}}">
		 </div>      <!--position-relative form-group--> 
	   </div> 
		 
	   <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold">Vat Calculation<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		     <select class="mb-2 form-control" name="vat_flagllllll" id="vat_flag" required disabled>  
				<option value=""></option>
			  <option value="0" {{ isset($deliver_header->vat_flag) && $deliver_header->vat_flag == '0' ? 'selected' : '' }}>Without VAT</option>
			  <option value="1" {{ isset($deliver_header->vat_flag) && $deliver_header->vat_flag == '1' ? 'selected' : '' }}>With VAT</option> 
		    </select>
		 </div>
	    </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2"  for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 
		   <input  autocomplete="off" maxlength="200" name="comment" id="comment"  type="text" class="form-control" value="{{$get_order_header->remark}}"  >
		   <input autocomplete="off" value="{{$deliver_header->warehouse_id}}" id="warehouse_id" type="hidden" name="warehaouse_id" class="form-control ">
		   <input autocomplete="off" value="{{$get_order_header->route_id}}" id="route_id1" type="hidden" name="route_id1" class="form-control ">
			<input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" >
 
		</div>     <!--position-relative form-group--> 
	   </div> 
	

	@else

	<div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Invoice Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <input readonly autocomplete="off"  type="type" id="" name="" class="form-control" value="{{$last_code}}">
		</div>     <!--position-relative form-group--> 
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Invoice Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  
		    <input autocomplete="off" type="date" id="invoice_date" name="invoice_date" class="form-control" required>
			<input autocomplete="off"  type="hidden" id="invoice_number" name="invoice_number" class="form-control" value="{{$last_code}}">
			<input autocomplete="off"  type="hidden" id="is_counter" name="is_counter" class="form-control" value="0">
			<input autocomplete="off"  type="hidden" id="created_by_salesman" name="created_by_salesman" class="form-control" value="0">     
		  
		</div>     <!--position-relative form-group--> 
	   </div>     

	   @include('Common_dropdown.commonDropdown', ['type' => 'route', 'routedata' => $route])
	    
	   @if(count($route)>0) 
	   <div class="col-md-4">
	  <div class="position-relative form-group ">
	   <label class="font-weight-bold" for="route" class="">Salesman<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	   <select class="mb-2 form-control route" name="salesman_id" id="salesman_invoice">  
	   </select>
	  </div>       <!--position-relative form-group-->
	 </div>       <!--col-md-6-->
	   @endif
 
	   <div class="col-md-4">
        <div class="position-relative form-group">
		   <label for="city" class="ml-2 font-weight-bold">Trading Center <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
		   
            @if(request()->route('id')) 
			 			
		   <input name="route_id" id="route_id" value="{{ request()->route('id') ? $get_data->route_id : '' }}" type="hidden" autocomplete="off"> 
		   <input name="trading_center_id" id="trading_center_id" value="{{ request()->route('id') ? $get_data->trading_center_id : '' }}" autocomplete="off" type="hidden">
		   <select class="mb-2 form-control" name="trading_center" id="trading_add" required > 
		   </select> 
			@else 
		   <input  maxlength="120"  name="trip_id" id="trip_id"  type="hidden" class="form-control" value="" autocomplete="off" >
		   <select class="mb-2 form-control" name="trading_center" id="trading_add" required >
		   </select>	
			@endif     
		</div>     <!--position-relative form-group-->    
	   </div>       
	    
	   <div class="col-md-4"> 
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Outlet Name <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  
		   <select class="mb-2 form-control" name="customer_type" id="customer_add" required >  
		   </select>
              <input autocomplete="off"  type="hidden" id="region" name="region" class="form-control" value="0">
		      <input autocomplete="off"  type="hidden" id="customer_segment" name="customer_segment" class="form-control" value="0"> 
	     
		</div>      <!--position-relative form-group--> 
	   </div> 

	   <div class="col-md-4"> 
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Created By <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input autocomplete="off"  type="text" id="" name="" class="form-control" value="{{$login_user->first_name}}" readonly>
		        <input autocomplete="off"  type="hidden" id="created_by" name="created_by" class="form-control" value="{{$login_user->id}}">
		 </div>      <!--position-relative form-group--> 
	   </div> 
 		
	   <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold">Vat Calculation<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		     <select class="mb-2 form-control" name="vat_flagllllll" id="vat_flag" required>  
				<option value=""></option>
			  <option value="0">Without VAT</option>
			  <option value="1">With VAT</option> 
		    </select>
		 </div>
	    </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2"  for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 
		   <input  autocomplete="off" maxlength="200" name="comment" id="comment"  type="text" class="form-control" value=""  >
		   <input autocomplete="off" value="" id="warehouse_id" type="hidden" name="warehaouse_id" class="form-control ">
		   <input autocomplete="off" value="" id="route_id1" type="hidden" name="route_id1" class="form-control ">
			<input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" >
 
		</div>     <!--position-relative form-group--> 
	   </div>    
	  @endif   
		 </div>     <!--form-group row--> 

	     
	 
<!--  add row -->
         <section> 
      <div class="panel panel-footer" >

	    <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab width="120" height="50">

	@if(request()->route('delivery_id'))
	
	<table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr> 
		   <th style="min-width:100px; text-align: left;">Material Code</th>
		   <th style="min-width:360px; text-align: left;">Material Name</th>
		   <th style="min-width: 80px; text-align: center;">UOM</th>
		   <th style="min-width: 80px; text-align: center;">Qty</th>
		   <th style="min-width: 100px; text-align: right;">Unit Price</th> 
		   <th style="min-width: 100px; text-align: right;">Discount</th>
		   <!-- <th style="min-width: 120px; text-align: right;">Vat Amount</th> -->
		   <th style="min-width: 129px; text-align: right;">Net Amount</th>
		   <th style="min-width: 129px; text-align: right;">Basic Amount</th>
		   <th style="min-width: 140px; text-align: right;">Total (Vat Incl)</th>   
		 </tr>
	    </thead>
	   
	
		<tbody id="dynmic_row">
		@foreach($get_data_details as $key=> $details)	
		 <tr id="row_1">
		    <input autocomplete="off" value=""  id="get_brand_1" type="hidden" name="brand[]" class="form-control brand">
			<input autocomplete="off" value=""  id="get_material_category_1" type="hidden" name="material_category[]" class="form-control material_category">
			<td style="width: 15%; text-align: left;">
					<label  class="lprice font-weight-bold ml-2"  for="comment"> {{$details->mate_code}} 
					</label>
				
				<input type="hidden" id="get_material_{{$key}}" name="material_name[]" value ="{{$details->material_id}}" class="get_material">
			</td>
            <td  id="mitem_0" style="width: 15%; text-align: left;">
					<label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" for="comment">{{$details->material_name}}
					</label> 
			</td>
		    <td id="uitem_{{$key}}" style="width: 10%;">
			     <label   class="lprice font-weight-bold ml-2"  for="comment">{{$details->unit_notation }} 
				 </label>
			     <input type="hidden" name="uom[]" class="form-control uom"
	            value="{{$details->uom_id}}">
			  
			</td>	


		  <td id="qitem_{{$key}}">
			    <label   class="lprice font-weight-bold ml-2"  for="comment"> {{$details->quantity}}  
				 </label>
				<input  value="{{$details->quantity}}" id="qty_{{$key}}" type="hidden" name="quantity[]" class="form-control quantity" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
				<input autocomplete="off" id="rowm_1" type="hidden" name="rowm[]" value="1" class="form-control rowm" >
				<input autocomplete="off" value="0"  id="pricing_plan1" type="hidden" name="pricing_plan[]" class="form-control pricing_plan">
		       <input autocomplete="off" id="is_greatter_qty_1" type="hidden" name="is_greatter_qty[]" value="1" class="form-control is_greatter_qty">
			   <input value="" id="discount_id1" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off">
		 </td>

		  <td id="pitem_{{$key}}" style="width: 15%; text-align: right;">
			   <label   class="lprice font-weight-bold" id="lprice_{{$key}}" for="comment">    {{number_format($details->unite_price,2)}}  
			   </label>
			   <input  value="{{$details->unite_price}}"  id="price_{{$key}}" type="hidden" name="price[]" class="form-control price" autocomplete="off">
			   
			   <input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
			  
		  </td>
		 
		 <td id="ditem_{{$key}}" style="width: 15%; text-align: right;">
			  <label  class="ldiscount font-weight-bold" id="ldiscount_{{$key}}" for="comment">{{number_format($details->discount,2)}}</label>
			   <input value="{{$details->discount}}"  id="discount_{{$key}}" type="hidden" name="discount[]" class="form-control discount" autocomplete="off">
		</td>

		
		  <!-- <td id="vitem_{{$key}}" style="width: 15%; text-align: right;">
			   <label  class="lvat font-weight-bold" id="lvat_{{$key}}" for="comment"> {{number_format($details->vat,2)}}</label>
			   <input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
		</td> -->

		<td id="eitem_{{$key}}" style="width: 15%; text-align: right;">
				<label   class="lexcise font-weight-bold" id="lexcise_{{$key}}" for="comment">  {{number_format($details->net_amount,2)}}  
				</label>
				<input value="{{$details->net_amount}}" readonly id="excise_{{$key}}" type="hidden" name="excise[]" class="form-control excise" autocomplete="off">
				<input value="{{$details->net_amount}}" id="net_amount_{{$key}}" type="hidden" name="net_amount[]" class="form-control net_amount" autocomplete="off">
				<input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
				<input autocomplete="off" value="{{ Session::get('company_vat') }}"  id="isvat_{{$key}}" name="isvat[]" type="hidden"  class="form-control isvat" required=""> 

		</td>
		<td id="basic_{{$key}}" style="width: 15%; text-align: right;">
			   <label   class="ltotal font-weight-bold" id="ltotal_{{$key}}" for="comment"> 
				 {{number_format($details->gross_total,2)}} 
			   </label> 
			   <input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross[]" class="form-control gross" autocomplete="off">
		</td>
		 
		<td id="titem_{{$key}}" style="width: 15%; text-align: right;">
			   <label   class="ltotal font-weight-bold " id="ltotal_{{$key}}" for="comment"> 
				 {{number_format($details->total,2)}} 
			   </label>
			   <input value="{{$details->total}}"  id="total_{{$key}}" type="hidden" name="total[]" class="form-control total" autocomplete="off">
			  
		</td>
									
		 </tr> 
		 @endforeach	
		 	
		</tbody> 
       </table>
	
	@else
       <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr>
		 
		   <th style="min-width:500px; text-align: left;">Material </th>
		   <th style="min-width: 120px; text-align: left;">UOM</th>
		   <th style="min-width: 86px; text-align: center;">Qty</th>
		   <th style="min-width: 167px; text-align: center;">Unit Price</th> 
		   <!-- <th style="min-width: 75px; text-align: left;">Vat</th> -->
		   <th style="min-width: 132px; text-align: center;">Net Amount</th>
		   <th style="min-width: 144px; text-align: center;">Basic Amount</th>
		   <th style="min-width: 139px; text-align: center;">Total</th>     
		   <th  style="min-width: 30px;"></th>      
		 </tr>
	    </thead>
	   
	
		<tbody id="dynmic_row">
		 <tr id="row_1">
		  <td style="width: 15%;" id="mitem_1" > 
		   <select type="text" id="get_material_1" name="material_name[]" class="form-control get_material" required="" disabled>
		   <option value=""></option>
			@foreach($material as $material_name)
		   <option value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			@endforeach
		   </select> 

		    <input autocomplete="off" value=""  id="get_brand_1" type="hidden" name="brand[]" class="form-control brand">
			<input autocomplete="off" value=""  id="get_material_category_1" type="hidden" name="material_category[]" class="form-control material_category" data-id="0">
			<input autocomplete="off" id="discount_item_0" type="hidden" name="discount_item[]" value="0" class="form-control discount_item">
		  </td>
		  <td id="uitem_1" style="width: 10%;">
		   <select  id="uom_1" name="uom[]" class="form-control get_uom"> 
		    <option value=""></option> </select> 
		  </td> 
		  <td id="qitem_1"> 
		   <input autocomplete="off" value=""  id="qty_1" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   <input autocomplete="off" id="rowm_1" type="hidden" name="rowm[]" value="1" class="form-control rowm" required>
		   <input autocomplete="off" id="is_greatter_qty_1" type="hidden" name="is_greatter_qty[]" value="1" class="form-control is_greatter_qty">
		  </td>
		  <td id="pitem_1" style="text-align:right;">
		  @if($login_user->id==1 || $login_user->id==2)

		  <!--  <label   class="lprice font-weight-bold " id="lprice_1" for="comment">     </label> -->
		   <input autocomplete="off" value=""  id="price_1" type="text" name="price[]" class="form-control price" required=""> 

		  @else
		  
		   <label   class="lprice font-weight-bold " id="lprice_1" for="comment">     </label>
		   <input autocomplete="off" value=""  id="price_1" type="hidden" name="price[]" class="form-control price" required=""> 

		  @endif
		   <input autocomplete="off" value=""  id="packing_size_1" type="hidden" name="packing_size[]" class="form-control packing_size">
		   <input autocomplete="off" value=""  id="begpacking_size_1" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
		   <input autocomplete="off" value="0"  id="pricing_plan1" type="hidden" name="pricing_plan[]" class="form-control pricing_plan">
		  </td>
		  
		  <td id="naitem_1" style="text-align:right;">
		   <label  class="lnet_amount font-weight-bold " id="lnet_amount_1" for="comment">     </label>
		   <input autocomplete="off" value=""  id="net_amount_1" type="hidden" name="net_amount[]" class="form-control net_amount"> 
		   <input autocomplete="off" value="" id="vat_1" type="hidden" name="vat[]" class="form-control vat" required=""> 
		   <input autocomplete="off" value="{{ Session::get('company_vat') }}"  id="isvat_1" type="hidden" name="isvat[]" class="form-control isvat" required=""> 
		  </td>

		  <td id="basam_0" style="text-align:right;">
		   <label class="lbasic_amount font-weight-bold " id="lbasic_amount_0" for="comment">     </label>
		     <input value="" id="gross_0" type="hidden" name="gross[]" class="form-control gross">
		  </td>

		  <td id="titem_1" style="text-align:right;"> 
		   <label   class="ltotal font-weight-bold " id="ltotal_1" for="comment">     </label>
		   <input autocomplete="off" value=""  id="total_1" type="hidden" name="total[]" class="form-control total">
		    </td>
									
		  <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,1)">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
		 </tr> 
		</tbody> 
       </table>
		<td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		</td>
@endif		
      </div>
        </section>
		@if(request()->route('delivery_id'))
		    <input autocomplete="off" value="{{$deliver_header->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control ">
			<input autocomplete="off" value="{{$deliver_header->total_gross}}" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control ">
			<input autocomplete="off" value="{{$deliver_header->total_vat}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control ">
			<input autocomplete="off" value="{{$deliver_header->net_total_amount}}" id="net_amount_totali" type="hidden" name="net_amount_totali" class="form-control ">
			<input autocomplete="off" value="{{$deliver_header->total_order_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control ">
			<input autocomplete="off" value="{{$deliver_header->total_discount}}" id="discount_amount_totali" type="hidden" name="discount_amount_totali" class="form-control ">
			<input value="{{$deliver_header ->footer_total}}" id="footer_amount_totali" type="hidden" name="footer_amount_totali" class="form-control" autocomplete="off">
			<input autocomplete="off" value="0" id="check_stock_availbility" type="hidden" name="check_stock_availbility" class="form-control ">
			<input autocomplete="off" value="" id="discount_exits" type="hidden" name="discount_exits" class="form-control">

		@else 
		    <input autocomplete="off" value="" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="net_amount_totali" type="hidden" name="net_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="discount_amount_totali" type="hidden" name="discount_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="discount_exits" type="hidden" name="discount_exits" class="form-control">
			<input autocomplete="off" value="0" id="check_stock_availbility" type="hidden" name="check_stock_availbility" class="form-control ">
			<input autocomplete="off" value="" id="footer_totali" type="hidden" name="footer_amount_totali" class="form-control ">
		@endif
<!--  End add row -->	

	  <div class="full-width-box">
	  @if(request()->route('delivery_id'))

		@php
		$space=" ";
		@endphp 	 
   <table class="table auto-width-table table-bordered float-right">

           <tr>
			<td  class="bg-faded ">
				<strong class="float-left">Total Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="font-weight-bold ">  
				<span  class="font-weight-bold ml-1 float-right" id="gross_amount_total">{{number_format($deliver_header->footer_total,2)}}</span>
			</td> 
		 </tr>

		<tr>
			<td  class="bg-faded ">
				<strong class="float-left">Basic Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="font-weight-bold ">  
				<span  class="font-weight-bold ml-1 float-right" id="gross_amount_total">{{number_format($deliver_header->total_gross,2)}}</span>
			</td> 
		</tr>
		<tr>
			<td class="bg-faded ">
				<strong class="float-left">VAT Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="bg-white font-weight-bold ">     
				<span class="font-weight-bold ml-1 float-right"  id="vat_amount_total">{{number_format($deliver_header->total_vat,2)}} </span>
			</td>
		</tr>
		
		<tr>
			<td class="bg-faded ">
				<strong class="float-left" >Discount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td class="bg-white font-weight-bold ">  
				<span class="font-weight-bold ml-1 float-right" id="discount_amount_total">{{number_format($deliver_header->total_discount,2)}}</span>
			</td>
		</tr>
		
		<tr>
			<td class="bg-faded ">
				<strong class="float-left">Net Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="bg-white font-weight-bold  "> 
				<span class="font-weight-bold ml-1 float-right" id="net_amount_total">{{number_format($deliver_header->net_total_amount,2)}}</span>
			</td>
		</tr>
		
		<tr>
			<td class="bg-faded">
				<strong class="float-left">Gross Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="bg-white font-weight-bold"> 
				<span class="font-weight-bold ml-1 float-right" id="invoice_amount_total">{{number_format($deliver_header->total_order_value,2)}}</span>
			</td>
		</tr>
		</table>

	  @else 
	  
   
   @php
   $space=" ";
   @endphp
   <table class="table auto-width-table table-bordered float-right">

         <tr>
			<td  class="bg-faded ">
				<strong class="float-left">Total Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="font-weight-bold ">  
				<span  class="font-weight-bold ml-1 float-right" id="footer_total">0.00</span>
			</td> 
		 </tr>

		<tr>
			<td  class="bg-faded ">
				<strong class="float-left">Basic Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="font-weight-bold ">  
				<span  class="font-weight-bold ml-1 float-right" id="gross_amount_total">0.00</span>
			</td> 
		</tr>
		<tr>
			<td class="bg-faded ">
				<strong class="float-left">VAT Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="bg-white font-weight-bold ">     
				<span class="font-weight-bold ml-1 float-right"  id="vat_amount_total">0.00 </span>
			</td>
		</tr>
		
		<tr>
			<td class="bg-faded ">
				<strong class="float-left" >Discount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td class="bg-white font-weight-bold ">  
				<span class="font-weight-bold ml-1 float-right" id="discount_amount_total">0.00</span>
			</td>
		</tr>
		
		<tr>
			<td class="bg-faded ">
				<strong class="float-left">Net Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="bg-white font-weight-bold  "> 
				<span class="font-weight-bold ml-1 float-right" id="net_amount_total">0.00</span>
			</td>
		</tr>
		
		<tr>
			<td class="bg-faded">
				<strong class="float-left">Gross Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="bg-white font-weight-bold"> 
				<span class="font-weight-bold ml-1 float-right" id="invoice_amount_total">0.00 </span>
			</td>
		</tr>
		</table>

	  @endif
	   
					
					
	  </div>         <!--container--> 
	  <div class="full-width-box text-center">
		<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		<a href="{{route('salesman_invoice_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>  
	  </div>
	 </form>
	  
	      
	  <!-- Modal -->
	  <div class="modal fade" id="yourModalId" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content" style="margin-top: 50%;">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Details</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
			 <div class="row">
			  <div class="col-md-12">
				<div class="position-relative form-group ">
				  <label class="font-weight-bold">Discount Amount </label>
				  <input name="discount_amount" id="discount_amount"  type="text" class="form-control" value="" autocomplete="off">
			    </div>       <!--position-relative form-group-->
			   </div>   
			  </div> 
			</div> 
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="button" class="btn btn-primary" id="saveDiscountButton">Save</button>
			</div>
			</div>
		</div>
		</div>
	 <!-- Modal End-->

	 </div>     <!--card-body--> 

	 

	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 

@include('theme_layout/footer')
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
       
<script>
    var companyVat = {{ Session::get('company_vat') }};
</script>
<script>
 
   var jq = $.noConflict();
	
   jq(document).ready(function(){
      
	   jq("#back").click(function(){
		   window.history.back();
	   });
      <!--Trading Center-->
		$('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#invoie_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#vat_flag').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		
		$("#vat_flag").change(function(){
			var vat_flag = $('#vat_flag').val();
			$('#vat_flag_store').val(vat_flag);
			
			if(vat_flag == '1') {
				$('#session_vat').val(companyVat);
			} else {
				$('#session_vat').val(0);
			}
				$("#vat_flag").prop('disabled', true);  
				$("#get_material_1").prop('disabled', false);  
				
		});   
			var vat_flag = $('#vat_flag').val();
			$('#vat_flag_store').val(vat_flag);

			@if(count($route)<=1)
				var routename = jq('#routename').val();
				var res = routename.split("-");
				document.getElementById("warehouse_id").value = res[1];
				document.getElementById("route_id1").value = res[0];
				get_trading(res[0]);
				salesman(res[0]);
			
				jq('#dynmic_row').empty();

				$(".addRow").removeAttr('disabled');
				$("#gross_amount_total").html("0.00");
				$("#vat_amount_total").html("0.00");
				$("#discount_amount_total").html("0.00");
				$("#net_amount_total").html("0.00");
				$("#invoice_amount_total").html("0.00");
				$("#footer_total").html("0.00"); 
				
				i = 0;  
				$(".addRow").click();
				$("#get_material_1").prop('disabled', true);  

			@endif

       var routename = '';
	   $("#routename").change(function(){
		
        var routename =  jq('#routename').val();
         var res = routename.split("-");
        document.getElementById("warehouse_id").value = res[1];
        document.getElementById("route_id1").value = res[0];
        get_trading(res[0]);
        salesman(res[0]);
		 
		jq('#dynmic_row').empty();
        $(".addRow").removeAttr('disabled');
        $("#gross_amount_total").html("0.00");
		$("#vat_amount_total").html("0.00");
		$("#discount_amount_total").html("0.00");
		$("#net_amount_total").html("0.00");
		$("#invoice_amount_total").html("0.00");
		$("#footer_total").html("0.00"); 
		i = 0;
		$(".addRow").click();
		$("#get_material_1").prop('disabled', true);  

     });
	
	 $("#invoie_type").change(function(){
		
        var invoie_type =  jq('#invoie_type').val();
	        if(invoie_type==2){
				jq('#deliverydiv').show(); 
				
			}
			if(invoie_type==1){
				jq('#deliverydiv').hide();
			}
     });
	
  function get_trading(route_id){
     			 
		 jq.ajax({
		      url: "{{ URL('saleman_invoice/get_trading/') }}" +"/" + route_id,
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
	 
	  function salesman(route_id){
     			
		 jq.ajax({
		      url: "{{ URL('saleman_invoice/salesman/') }}" +"/" + route_id,
              type:"GET",
             
          success:function(respons){
       
            if(respons){
			 
				jq('#salesman_invoice').html(respons);
				$('#salesman_invoice').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			    $('#salesman_invoice')[0].sumo.reload(); 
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
		      url: "{{ URL('saleman_invoice/get_customer/') }}" +"/" + trading_id,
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

	 $("#invoie_type").change(function(){
		
        var invoie_type =  jq('#invoie_type').val();
	        if(invoie_type==2){
				get_all_delivery(invoie_type);
			}
              
     });
	 
	 function get_all_delivery() {
		
		jq.ajax({
			 url: "{{ URL('saleman_invoice/get_all_delivery/') }}",
			 type:"GET",
			 
		 success:function(respons) {
		
		   if(respons){

			  
		    	jq('#delivery_id').html(respons);
				$('#delivery_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#delivery_id')[0].sumo.reload()
			
			   
		   }
		 }
	  });
	}

	$("#delivery_id").change(function(){
		
         var delivery_id =  jq('#delivery_id').val();
		 var invoie_type =  jq('#invoie_type').val();
	        
		 location.replace("{{ URL('salesman_invoice/') }}" +"/" + invoie_type+"/"+delivery_id);  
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
	jq('tbody').delegate('.quantity,.price,.discount','focusout',function(){

	    jq('#img').show();
	    $('.loadering').show();
	
	    var gst=0;
	    var per=118;
        var tr=jq(this).parent().parent();
        var quantity=tr.find('.quantity').val();
        var uom_id=tr.find('.get_uom').val();
        var material_id=tr.find('.get_material').val();
        var value=tr.find('.rowm').val();
		var discount_for="";
        var begpacking_size1=tr.find('.begpacking_size').val();

		tr.find('.quantity').prop('readonly', true);

		/* This section for discount */
		var dmaterial_id=tr.find('.get_material').val();
		var dbrand_id=tr.find('.brand').val();
		var dcategory_id=tr.find('.material_category').data('id');
		var customer_type=$('#distribution_type').val();
		var discount_flag=0;
		var customer_segment=$('#customer_segment').val();
		var customer_region=$('#region').val(); 
		var value=tr.find('.rowm').val(); 
		discount_for=2; 

	    /* End discount section */ 
		
		if(quantity=='')
		 {
			reset_value();
			function reset_value()
			 {
				tr.find('.total').val('');
				tr.find('.gross').val('');
				tr.find('.vat').val(''); 
			    tr.find('.ltotal').text('');

				@if($login_user->id==1 || $login_user->id==2)
	
				@else
					tr.find('.ldiscount').text('');
					tr.find('.lprice').text('');
				@endif

				tr.find('.lvat').text('');
				tr.find('.lnet_amount').text('');
				tr.find('.packing_size').text(begpacking_size1);
				//tr.find('.price').val('');
				var warehouse1_id =  jq('#warehouse_id').val();	
				var packing_size=tr.find('.packing_size').val();	   
		     }
         }

	    var actual_alt_packing_size=(quantity*begpacking_size1);
		tr.find('.packing_size').val(actual_alt_packing_size);
			// total stock check 
			const indexOfAll = (arr, val) => arr.reduce((acc, el, i) => (el === val ? [...acc, i] : acc), []);
			var baseqty = 0;
			var i=0;
			var item_array = [];
			var qty_array = [];
			var packing_size_array = [];

			$('.get_material').each(function() {									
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
			  
		    const iterator = index.values();				
			var i=0;
			for (const letter of iterator)
			 {
				baseqty=baseqty+parseInt(packing_size_array[letter]);
			 }
            var warehouse1_id =  jq('#warehouse_id').val();	
				
			check_availbl_stock(warehouse1_id,uom_id,material_id,value,baseqty);
 
			var isvat=tr.find('.isvat').val();
			var isexcise=tr.find('.isexcise').val(); 
			if(isvat==1)
			 {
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
			if(Number.isInteger(gross))
			 {
				gross_value1 = gross;
			 }
			else
			 { 
			    gross_value1 = tFixed(gross,2);
			 }
                    
            var gross_val = parseFloat(gross_value1).toLocaleString(
				  undefined, 
				  { minimumFractionDigits: 2 }
			   );

			tr.find('.gross').val(gross_value1);
            tr.find('.lbasic_amount').text(gross_val);
 
		    var cat_wise_total = 0;

			jq('.total').each(function() {
                var total_value=parseInt(jq(this).val());
				cat_wise_total+=total_value;
            });	 

			/* CALCUALTING CURRENT NET */	
			var final_total=0;

			var net_amount=gross-final_total;
			 
			var net_amt = 0;
			if(Number.isInteger(net_amount))
			 {
                 net_amt = net_amount;
			 }
			else
			 {
				net_amt = tFixed(net_amount,2);
			 }

			var lnet = parseFloat(net_amt).toLocaleString(
			   undefined, 
			   { minimumFractionDigits: 2 }
			);
			$(this).closest("tr").find('.net_amount').val(net_amt);
			$(this).closest("tr").find('.lnet_amount').text(lnet);

			/* END CURRENT NET */	

            var discount_applied_on = jq('#discount_applied_on').val();

		    if(quantity=='')
			 {
			   quantity=0; 
		     }

		    const mat_array = [];

			var i=0;
			jq('.get_material').each(function() {
				mat_array[i] = jq(this).val();
				i++;
			});
        
			//

			setTimeout(function(){
        var final_total=0;
          var discount_value=tr.find('.discount').val();
		  var discount_type=tr.find('.discount_type').val();
	      
          if(discount_applied_on==2)
		    {				
				if(discount_flag==1){
					if(discount_type==1){
						        var   d_amt=  discount_value*gross_value1/100;
								if(Number.isInteger(d_amt)){
									  final_total = d_amt;
									}else{
										final_total = tFixed(d_amt,2);
									}
								 get_discount_reverse_calculation(discount_type,discount_value,1);
						        }else if(discount_type==2){							    
								 var   d_amt=  discount_value;
								if(Number.isInteger(d_amt)){
									  final_total = d_amt;
									}else{
										final_total = tFixed(d_amt,2);
									}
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
						       var   d_amt=  discount_value*gross_value1/100;
								if(Number.isInteger(d_amt)){
									  final_total = d_amt;
									}else{
										final_total = tFixed(d_amt,2);
									}
								 get_discount_reverse_calculation(discount_type,discount_value,1);
						}else if(discount_type==2){
							   var   d_amt=  discount_value;
								if(Number.isInteger(d_amt)){
									  final_total = d_amt;
									}else{
										final_total = tFixed(d_amt,2);
									}
							    get_discount_reverse_calculation(discount_type,discount_value,1);
						}

				  }
					
			     if(final_total>0){
						var ldiscount = final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");
					}else{
						ldiscount=0;
					}
                
					   /*  tr.find('.ldiscount').text(ldiscount);
					    tr.find('.discount').val(final_total); */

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
		 
		  
			
	/* End Calculation of alt pack size */ 

		 var warehouse1_id =  jq('#warehouse_id').val();	
		 var packing_size=tr.find('.packing_size').val();	   
		 
		setTimeout(function(){
			 tr.find('.quantity').prop('readonly', false);
			 jq('#img').hide();
	         $('.loadering').hide();

		    calculate();  
		}, 1000);
    });
	
	function tFixed(num, fixed)
	 {
		 return n = num.toFixed(fixed);
	 }

<!-- reset value-->
	
    function check_pricing_plan()
	 {
          var pricing_id_total=0;
          var is_pricing_applied=0;
           setTimeout(function(){
			   jq('.pricing_plan').each(function() {
					var total=jq(this).val()-0;
					pricing_id_total=total;
					is_pricing_applied+=total;
					if(pricing_id_total>0){
					}
				});

				if(is_pricing_applied==0){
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

							var net_amount=gross-final_total;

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

							// var vat=(total-total/1.18);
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
							// $(this).closest("tr").find('.lvat').text(vat_value1);

							/* END  VAT */	
				}else{

					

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
						var net_amount=gross-final_total;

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
						// var vat=(total-total/1.18);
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
							// $(this).closest("tr").find('.lvat').text(vat_value1);

						/* END  VAT */	
								
				}				
			});
			
		
			 $('#submit').prop('disabled', false);

			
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
	 
	 <!-- total discount-->
	 
		// setTimeout(function(){
		// 	jq('.discount').each(function() {
		// 	   var discount=jq(this).val()-0;
		// 	   ldisc+= discount;
		// 	});
		// 	    var  total_disc = parseFloat(ldisc).toLocaleString(
		// 	       undefined, 
		// 		   { minimumFractionDigits: 2 }
		// 		);
		// 		document.getElementById("discount_amount_total").innerHTML  = total_disc;
		// 		document.getElementById("discount_amount_totali").value = ldisc;

		// }, 200); 
			   
   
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
 	   
    } 
<!--end calculation	-->	
<!--add row	-->	
	var i=0;
    var brand_id = jq('#brand_id').val();
    $(".addRow").prop("disabled", true);
    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	
<!--getting material of first row-->		
	$('#get_material_0').change(function(){
		  var material_id1 =  jq('#get_material_0').val();
		  jq('#row_0').addClass("stock_itm_"+material_id1);
		  document.getElementById('row_0').style.border = "1px solid #e9ecef";
		  var route12 = jq('#route_id1').val();
		  var row=0;
		   
		   reset_value1(row);
		   calculate(); 
		   get_material_details(material_id1,row);
		   is_vat(material_id1,row);

		   var warehouse1_id =  jq('#warehouse_id').val();	
		
           if(warehouse1_id!='')
		    {
		   			   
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
				});
				   
		    }	
     });

<!--getting material of first row-->		 
	 jq('#uom_0').change(function(){
		  var row=0;
		  document.getElementById('row_0').style.border = "1px solid #e9ecef";
		  var uom_id =  jq('#uom_0').val();
		  var route12 = jq('#route_id1').val();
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
		
        '<td id="pitem_'+value+'" style="text-align:right;">';
		
		@if($login_user->id==1 || $login_user->id==2)

		tr +='<input autocomplete="off"  type="text" value="" id="price_'+value+'" name="price[]" class="form-control price">';  

		@else

		tr +='<label class="lprice font-weight-bold " id="lprice_'+value+'" for="comment"> </label><input autocomplete="off" value=""  id="price_'+value+'" type="hidden" name="price[]" class="form-control price" required="">';

		@endif
		
		tr +='<input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"><input autocomplete="off" value="0"  id="pricing_plan'+value+'" type="hidden" name="pricing_plan[]" class="form-control pricing_plan"></td>'+
		 
        '<td id="naitem_'+value+'" style="text-align:right;"><label  class="lnet_amount font-weight-bold  " id="lnet_amount_'+value+'" for="comment">  </label><input autocomplete="off" readonly type="hidden" value="" id="net_amount_'+value+'" name="net_amount[]" class="form-control net_amount"><input autocomplete="off" readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required=""> <input autocomplete="off" readonly type="hidden" value="0" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+
		
		 
		'<td id="basam_'+value+'" style="text-align:right;"><label  style="word-break: break-all;"  class="lbasic_amount font-weight-bold  " id="lbasic_amount_'+value+'" for="comment">  </label><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross"></td>'+
		
        ' <td id="titem_'+value+'" style="text-align:right;"><label  class="ltotal font-weight-bold  " id="ltotal_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total">'+
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);
		
		<!--getting material name-->
		    get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				 var material_id =  jq('#get_material_'+value+'').val();
				 jq('#row_'+value+'').addClass("stock_itm_"+material_id);
				 document.getElementById('row_'+value+'').style.border = "1px solid #e9ecef";
		       
			     var route12 = jq('#route_id1').val();
			     reset_value1(value);
			     calculate();
			   
			     get_material_details(material_id,value);
			     is_vat(material_id,value);
			   
			     var warehouse1_id =  jq('#warehouse_id').val();	
		
                if(warehouse1_id!='')
				 { 
		           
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
					});
					    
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
	function get_material_details(material_id1,row)
	 {
		 jq.ajax({
		 url: "{{ URL('get_material_detailsUom/') }}"+"/" +material_id1+'/'+row,
         type:"GET",
         success:function(respons){
            if(respons)
			 {
				jq('#uom_'+row+'').html(respons);
			 }
         
           }
        });
     }
	 
	function is_vat(material_id1,row)
	 {
	    jq.ajax({
		url: "{{ URL('get_material_vat/') }}"+"/" +material_id1,
        type:"GET",
         success:function(respons)
		  {
			 document.getElementById('isvat_'+row+'').value =respons;
          }
        });
     }
	
	    <!--get_material_price-->
	 function get_material_price(uom_id1,material_id1,row,route12)
	  {
	      
			jq.ajax({
			url: "{{ URL('get_material_price11') }}"+"/" +uom_id1+'/'+material_id1+'/'+route12,   
			type:"GET",
			success:function(respons)
			 {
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
	 
	  function check_availbl_stock(warehouse1_id,uom_id1,material_id1,row,quantity)
	   {
			 jq.ajax({
		     url: "{{ URL('check_availbl_stock/') }}"+"/" +warehouse1_id+'/'+uom_id1+'/'+material_id1,       
             type:"GET",
              success:function(respons)
			   {
					if(parseInt(quantity)>parseInt(respons))
					 {
					    jq('#is_greatter_qty_'+row+'').val(1);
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
	     <!--get_material_alt_packing_size-->
	 function get_material_alt_packing_size(uom_id1,material_id1,row)
	  {
			
		    jq.ajax({
		    url: "{{ URL('get_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
            type:"GET",
            success:function(respons)
			 {
         
				if(respons)
				 {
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
	function get_material(value)
	 {
		  jq.ajax({
		  url: "{{ URL('get_material/') }}",
          type:"GET",
          success:function(respons)
		   {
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
    	 function reset_value1(row)
		  {
		        document.getElementById('price_'+row+'').value ='';
		        document.getElementById('vat_'+row+'').value ='';
		        document.getElementById('total_'+row+'').value ='';
		        document.getElementById('net_amount_'+row+'').value ='';
		        document.getElementById('qty_'+row+'').value ='';
		        document.getElementById('gross_'+row+'').value ='';
		        <!--for lebel-->

				@if($login_user->id==1 || $login_user->id==2)


				@else

				document.getElementById('lprice_'+row+'').innerHTML='';

				@endif
		        document.getElementById('ltotal_'+row+'').innerHTML='';
				document.getElementById('lnet_amount_'+row+'').innerHTML='';
		        // document.getElementById('lvat_'+row+'').innerHTML='';
		  }

       
let save = 0; 
		// inserting data here
     $("#submit").click(function(){ 
	      var invoie_typess=$('#invoie_type').val();
	      var finalqty = 0;  
		$('.is_greatter_qty').each(function() {
			var count_greatter_qty = $(this).val() - 0;
			finalqty += count_greatter_qty;
		});
         
		if(finalqty > 0 && invoie_typess==1)
		 {
			Swal.fire({
				icon: 'error',
				title: 'Material Is Out Of Stock!',
			});
			return false; // Prevent form submission
	     }
        
		if(invoie_typess==1 || invoie_typess==2)
		 {	
			var save_discount=jq('#discount_exits').val();
       
		if ((invoie_typess == 1 || invoie_typess == 2) && save_discount == '') { 
    Swal.fire({
        title: 'Are You Sure You Want to Add a Discount?',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        customClass: {
            cancelButton: 'btn btn-danger', // Dark red "No" button
            confirmButton: 'btn btn-primary' // Default confirm button style
        },
        buttonsStyling: false // Disable default styling to apply custom class
    }).then((result) => {
        if (result.isConfirmed) {
            // If "Yes" is clicked, show the discount modal
            jq('#yourModalId').modal('show');

            // When discount is saved via modal
            jq(document).off('click', '#saveDiscountButton').on('click', '#saveDiscountButton', function() {
                // Get and format the discount amount
                var discountAmount = jq('#discount_amount').val();
                var discountAmount1 = parseFloat(discountAmount);

                if (isNaN(discountAmount1)) {
                    discountAmount1 = 0; // Handle invalid values
                }

                // Format the discount amount to 2 decimal places
                var formattedAmount = discountAmount1.toLocaleString('en-US', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                });

                // Update the discount amount and totals
                jq('#discount_amount_totali').val(discountAmount);
                jq('#discount_amount_total').text(formattedAmount);

                var invoice_amount_totali = parseFloat(jq('#invoice_amount_totali').val());
                var invoice_total_header12 = invoice_amount_totali - discountAmount1;

                // Format the updated invoice total to 2 decimal places
                var formattedAmount11 = invoice_total_header12.toLocaleString('en-US', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                });

                // Update the invoice total
                jq('#invoice_amount_totali').val(invoice_total_header12);
                jq('#invoice_amount_total').text(formattedAmount11);

                // Set the discount exists flag and enable the submit button
                jq('#discount_exits').val(1);
                jq('#submit').prop('disabled', false);

                // Close the modal
                jq('#yourModalId').modal('hide');
            });
        } else {
            // If "No" is clicked, set discount to 0
            var discountAmount1 = 0;

            // Format the discount amount to 2 decimal places
            var formattedAmount = discountAmount1.toLocaleString('en-US', { 
                minimumFractionDigits: 2, 
                maximumFractionDigits: 2 
            });

            // Update the discount amount and totals
            jq('#discount_amount_totali').val(discountAmount1);
            jq('#discount_amount_total').text(formattedAmount);

            var invoice_amount_totali = parseFloat(jq('#invoice_amount_totali').val());
            var invoice_total_header12 = invoice_amount_totali - discountAmount1;

            // Format the updated invoice total to 2 decimal places
            var formattedAmount11 = invoice_total_header12.toLocaleString('en-US', { 
                minimumFractionDigits: 2, 
                maximumFractionDigits: 2 
            });

            // Update the invoice total
            jq('#invoice_amount_totali').val(invoice_total_header12);
            jq('#invoice_amount_total').text(formattedAmount11);

            // No discount exists, but enable the submit button
            jq('#discount_exits').val(0);
            jq('#submit').prop('disabled', false);
        }
    });

    return false; // Prevent form submission until discount is handled
}


            
			const get_uom=[];
			const uom=[];
			const quantity=[]; 
			const price=[];
			const discount=[];
			const vat=[];
			const net_amount=[];
			const gross=[];
			const get_material =[];
			const pricing_plan=[];
			const packing_size=[];
			const discount_id=[];
			const discount_type=[];
			const total=[];

			var invoie_type=$('#invoie_type').val();
			var invoice_number=$('#invoice_number').val();
			var invoice_date=$('#invoice_date').val();
			var vat_flag_store=$('#vat_flag_store').val();
			if(invoie_type==2)
			 {
			   var route=$('#route').val();
			   var trip_id=$('#trip_id').val();
			 }
			if(invoie_type==1)
			 {
			   var id=$('#routename').val();
			   var resultString = id.toString();
			   var routename = resultString.split('',1);
			   var trip_id=$('#trip_id').val();
             }
			var salesman_invoice=$('#salesman_invoice').val();
			var trading_center=$('#trading_center').val();
			var trading_add=$('#trading_add').val();
			var customer_type=$('#customer_type').val();
			var customer_add=$('#customer_add').val();
			var created_by=$('#created_by').val();
			var comment=$('#comment').val();
			var gross_amount_totali=$('#gross_amount_totali').val();
			var price_amount_totali=$('#price_amount_totali').val();
			var vat_amount_totali=$('#vat_amount_totali').val();
			var net_amount_totali=$('#net_amount_totali').val();
			var invoice_amount_totali=$('#invoice_amount_totali').val();
			var discount_amount_totali=$('#discount_amount_totali').val();
			var footer_amount_totali=$('#footer_amount_totali').val();
			var footer_totali=$('#footer_totali').val();
			var delivery_id=$('#delivery_id').val();
			var warehouse_id=$('#warehouse_id').val();
			var is_counter=$('#is_counter').val();
			var created_by_salesman=$('#created_by_salesman').val();
			var pricing_plan_applied=$('#pricing_plan_applied').val();
            
			$.each($(".get_uom"), function() {
				get_uom.push($(this).val()); 
			}); 

			$.each($(".uom"), function() {
				uom.push($(this).val()); 
			});

			$.each($(".quantity"), function() {
				quantity.push($(this).val()); 
			});

			$.each($(".price"), function() {
				price.push($(this).val()); 
			});


			$.each($(".vat"), function() {
				vat.push($(this).val()); 
			});
 
			$.each($(".gross"), function() {
				gross.push($(this).val()); 
			});

			$.each($(".get_material "), function() {
				get_material .push($(this).val()); 
			});


			$.each($(".net_amount"), function() {
				net_amount.push($(this).val()); 
			});

			$.each($(".discount"), function() {
				discount.push($(this).val()); 
			});

			$.each($(".discount_type"), function() {
				discount_type.push($(this).val()); 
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
			
			$.each($(".discount_id"), function() {
				discount_id.push($(this).val()); 
			});

			$('#submit').attr('disabled',true);  

			let formData = new FormData();
			
        if(invoie_type==1)
		 {
	   
			formData.append("trip_id", trip_id);  
			formData.append("invoie_type", invoie_type);  
			formData.append("invoice_number", invoice_number); 
			formData.append("invoice_date", invoice_date);
			formData.append("route", routename);
			formData.append("salesman_id", salesman_invoice);
			formData.append("trading_center", trading_add);
			formData.append("customer_type", customer_add);
			formData.append("created_by", created_by);
			formData.append("comment", comment);
			formData.append("uom", get_uom);
			formData.append("quantity", quantity);
			formData.append("price", price);
			formData.append("discount", discount);
			formData.append("vat", vat);
			formData.append("net_amount", net_amount); 
			formData.append("gross", gross); 
			formData.append("vat_flag_store", vat_flag_store); 
			formData.append("total", total); 
			formData.append("material_name", get_material); 
			formData.append("gross_amount_totali", gross_amount_totali); 
			formData.append("price_amount_totali", price_amount_totali); 
			formData.append("vat_amount_totali", vat_amount_totali); 
			formData.append("net_amount_totali", net_amount_totali); 
			formData.append("invoice_amount_totali", invoice_amount_totali); 
			formData.append("discount_amount_totali", discount_amount_totali); 
			formData.append("footer_totali", footer_totali); 
			formData.append("delivery_id", delivery_id); 
			formData.append("warehaouse_id", warehouse_id); 
			formData.append("is_counter", is_counter); 
			formData.append("created_by_salesman", created_by_salesman); 
			formData.append("pricing_plan_applied", pricing_plan_applied); 
			formData.append("packing_size", packing_size); 
			formData.append("discount_id", discount_id); 
			formData.append("pricing_plan", pricing_plan); 
         }
        else
		 {
			formData.append("trip_id", trip_id); 
			formData.append("invoie_type", invoie_type);  
			formData.append("invoice_number", invoice_number); 
			formData.append("invoice_date", invoice_date);
			formData.append("route", route);
			formData.append("salesman_id", salesman_invoice);
			formData.append("trading_center", trading_center);
			formData.append("customer_type", customer_type);
			formData.append("created_by", created_by);
			formData.append("comment", comment);
			formData.append("uom", uom);
			formData.append("quantity", quantity);
			formData.append("price", price);
			formData.append("discount", discount);
			formData.append("vat", vat);
			formData.append("vat_flag_store", vat_flag_store); 
			formData.append("net_amount", net_amount); 
			formData.append("gross", gross); 
			formData.append("total", total); 
			formData.append("material_name", get_material); 
			formData.append("gross_amount_totali", gross_amount_totali); 
			formData.append("price_amount_totali", price_amount_totali); 
			formData.append("vat_amount_totali", vat_amount_totali); 
			formData.append("net_amount_totali", net_amount_totali); 
			formData.append("invoice_amount_totali", invoice_amount_totali); 
			formData.append("discount_amount_totali", discount_amount_totali); 
			formData.append("footer_amount_totali", footer_amount_totali); 
			formData.append("delivery_id", delivery_id); 
			formData.append("warehaouse_id", warehouse_id); 
			formData.append("is_counter", is_counter); 
			formData.append("created_by_salesman", created_by_salesman); 
			formData.append("pricing_plan_applied", pricing_plan_applied); 
			formData.append("packing_size", packing_size); 
			formData.append("discount_id", discount_id); 
			formData.append("pricing_plan", pricing_plan); 
         }

		 
			$.ajaxSetup({
			 headers: {
			  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			 }
			});

			$.ajax({
			url:"{{route('salesman_invoice_store')}}",    
			data: formData,
			processData: false,
			contentType: false,
			type: 'POST',
            success: function (responce)
			 {

			    $('#submit').prop('disabled', true);

				   if(responce.status==true)
					{
						Swal.fire({
						icon: 'success',
						title: ''+responce.message,
						showConfirmButton: false,
						timer: 1000
						}); 
                        setTimeout(function(){
							location.replace("{{ URL('salesman_invoice_list/') }}");

					    }, 1000);
						
					}
				   else
					{
						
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

 
<!-- Deleting row-->
  
  function deleteRow(r,row)
   {
	  $('.loadering').show();
	 
		if(row==0)
		 {
			  Swal.fire({
				icon: 'error',
				title: 'You Can Not Remove First Row!',
				});
			 $('.loadering').hide();

		 }
		else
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
					
			const iterator = index.values();				
			var i=0;
			for (const letter of iterator) {
					baseqty=baseqty+parseInt(packing_size_array[letter]);
				}
		
			var warehouse1_id =  jq('#warehouse_id').val();	
				 
			check_availbl_stock(warehouse1_id,uom_id,dmaterial_id,row,baseqty);
                       
			/* STOCK CHECK END */
					
			var cat_wise_total = 0;

			jq('.total').each(function() {

				var total_value=parseInt(jq(this).val());
				cat_wise_total+=total_value;

			});	 
			var discount_applied_on = jq('#discount_applied_on').val();

			if(quantity==''){
				quantity=0; 
			}
      }
   }
		 
</script>	


    

	

