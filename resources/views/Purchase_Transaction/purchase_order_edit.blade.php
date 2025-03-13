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
	   	Purchase Order
		 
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

	  <form class="" onsubmit="return checkForm(this);" data-toggle="validator" id="invoiceForm" method="post">
	  {{ csrf_field() }}
	  <div class="form-group row">
		   
	  <input  maxlength="120"  name="pricing_plan_applied" id="pricing_plan_applied"  type="hidden" class="form-control" value="" autocomplete="off" required>

	   <div class="col-md-4">
		<div class="position-relative form-group"  id="">
		  <label  class="font-weight-bold ml-2" for="" class="">Purchase Reference </label>
			<select class="mb-2 form-control" name="purchase_reference" id="purchase_reference" disabled> 
			     <option {{$result->purchase_reference== '1' ? 'selected' : ''}} value="1">With PR</option> 
				 <option {{$result->purchase_reference== '2' ? 'selected' : ''}} value="2">Without PR</option> 
				 <option {{$result->purchase_reference== '3' ? 'selected' : ''}} value="3">With RFQ</option> 
		    </select>
	    </div>     <!--position-relative form-group-->
	   </div>
	    
	   <div class="col-md-4" id="rfq_id" style="display: none">
		<div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="purchase_quatation_no">Purchase Quotation</label>
			<select class="mb-2 form-control" name="purchase_quatation_no" id="purchase_quatation_no">
				<option value=""></option>
				
				@foreach ($purchase_order as $purchase_orders)
				<option value="{{ $purchase_orders->id }}" {{ $purchase_orders->id == $result->purchase_quatation_no ? 'selected' : '' }}>
				{{$purchase_orders->purchase_quatation_no}} -  {{date("d-m-Y",strtotime($purchase_orders->purchase_quatation_date))}} - {{$purchase_orders->supplier_name}}
				</option>
			@endforeach
			
			</select>
		</div>
	</div>
	
	  
	   <div class="col-md-4" id="redate" style="display: none">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >Requisition Date</label>
		    <input type="text" name="requisition_date" id="requisition_date" class="form-control" required readonly>
		</div>   
	   </div> 
	   
	   <div class="col-md-4" id="redates" style="display: none">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >Purchase Quatation Date </label>
		    <input type="text" name="purchase_quatation_date" id="purchase_quatation_date" class="form-control" required readonly>
		</div>    
	   </div> 
	
	   @if($result->purchase_reference== '1')
		 <div class="col-md-4" style="" id="project_show">
		<div class="position-relative form-group"  id="">
		  <label  class="font-weight-bold ml-2" for="" class="">Project</label>
			<select class="mb-2 form-control" name="project_master" id="project_master" disabled readonly> 
			   
			 @foreach($get_project as $get_projects)
			   <option {{$result->project_master==$get_projects->id ? 'selected' : ''}}  value="{{$get_projects->id}}">{{$get_projects->project_no}} - {{$get_projects->project_description}}</option>  
             @endforeach
		    </select>
	    </div>     <!--position-relative form-group-->
	   </div>
	@endif

	@if($result->purchase_reference== '3')

	<div class="col-md-4">
		<div class="position-relative form-group"  id="distribution_type1">
		  <label  class="font-weight-bold ml-2" for="distribution_type" class="">Order Type</label>
			<input class="mb-2 form-control" name="order_type1" id="order_type1" value="" type="text" readonly> 
			<input class="mb-2 form-control" name="order_type" id="order_type" value="" type="hidden" readonly> 
			   
	    </div>     <!--position-relative form-group-->
	   </div> 
 
	   @else
       <div class="col-md-4">
		<div class="position-relative form-group"  id="distribution_type1">
		  <label  class="font-weight-bold ml-2" for="distribution_type" class="">Order Type</label>
			<select class="mb-2 form-control" name="order_type" id="order_type"  disabled readonly> 
			   
			 @foreach($supliertype as $supliertype_data)
			   <option {{$result->order_type==$supliertype_data->id ? 'selected' : ''}} value="{{$supliertype_data->id}}">{{$supliertype_data->supplier_type_name}}</option>  
             @endforeach
		    </select>
	    </div>     <!--position-relative form-group-->
	   </div>
	   @endif
	   @if($result->purchase_reference== '3')
      <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Cost Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="" id="cost_center_name" name="" class="form-control" autocomplete="off"  readonly>
		  <input required  type="hidden" id="cost_center_id" name="cost_center_id" class="form-control" autocomplete="off"  >
	    </div>     <!--position-relative form-group cost_center_id -->
	  </div>
	  @else
	   <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Cost Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="" id="" name="" class="form-control" autocomplete="off" value="{{$result->cost_center_code}} - {{$result->cost_center_name}}" readonly>
		  <input required  type="hidden" id="cost_center_id1" name="cost_center_id1" class="form-control" autocomplete="off" value="{{  $result->cost_center_id}}" >
	    </div>     <!--position-relative form-group cost_center_id -->
	  </div>		
     @endif
	   <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> PO Number:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="text" id="purchase_order_number" name="purchase_order_number" class="form-control" value="{{$result->purchase_order_number}}" autocomplete="off" readonly >
		  <input required  type="hidden" id="updated_id" name="updated_id" class="form-control" value="{{$result->id}}" autocomplete="off" readonly >
	    </div>     <!--position-relative form-group-->
	  </div>	

	  <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> PO Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="date" id="p_order_date" name="p_order_date" class="form-control" autocomplete="off" value="{{  $result->p_order_date}}" >
	    </div>     <!--position-relative form-group-->
	  </div>	

	  @if($result->purchase_reference== '3')

	  <div class="col-md-4" >
		<div class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" > Warehouse<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
		   <input class="mb-2 form-control" name="warehousess" id="warehousess" value="" type="hidden" readonly>
		   <input class="mb-2 form-control" name="warehouse_rfq" id="warehouse_rfq" value="" type="text" readonly>
              
		</div>       <!--position-relative form-group-->
	   </div> 
      @else
	  <div class="col-md-4">
		<div class="position-relative form-group">
		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Warehouse<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		   </label>
		   
		   <select class="mb-2 form-control outlet" name="warehouse" id="warehouse" required  disabled readonly>
             <!-- <option value=""> </option> -->
			 @foreach($warehouse as $warehouse_data) 
				<option {{$result->warehouse_id==$warehouse_data->id ? 'selected' : ''}} value="{{$warehouse_data->id}}">{{$warehouse_data->warehouse_code}} - {{$warehouse_data->warehouse_name}}</option>

			 @endforeach
			</select> 
		</div>       <!--position-relative form-group-->
	   </div> 
     @endif

	   @if($result->purchase_reference== '3')
      
	   <div class="col-md-4"  style="display:none" id="supplier1_rfq">
		<div class="position-relative form-group" >
		  <label  class="font-weight-bold ml-2">Supplier <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<input class="mb-2 form-control" type="text" name="supplier_namewe" id="supplier_add1" value="" readonly> 
			<input class="mb-2 form-control" type="hidden" name="supplier_names" id="supplier_adds" value="" readonly> 
	    </div>     <!--position-relative form-group-->
	   </div> 
	  @else
	  <div class="col-md-4" style="display:none" id="supplier1">
		<div class="position-relative form-group"  id="distribution_type1">
		  <label  class="font-weight-bold ml-2" for="distribution_type" class="">Supplier <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
            <select class="mb-2 form-control supplier" name="supplier_name" id="supplier_add" required disabled readonly> 
		 
		   </select>
	    </div>     <!--position-relative form-group-->
	   </div>
	  @endif
	  <div class="col-md-4"  style="display:none" id="supplier_payment">
		<div class="position-relative form-group">
		 <label class="font-weight-bold ml-2"  for="" class=""> Payment Term<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input  maxlength="120" readonly name="payment_term" id="payment_term"  type="text" class="form-control" value="{{$result->payment_code}}-{{$result->payment_term}}" autocomplete="off" required readonly>
		   
		   <input name="payment_term1" id="payment_term1"  type="hidden" class="form-control" value="{{$result->payment_term_id}}"  required onkeypress="return this.value.length < 15;" oninput="if(this.value.length>=15) { this.value = this.value.slice(0,15); }" autocomplete="off"/>
		   <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required>
		   <input  maxlength="120" name="discount_applied_on" id="discount_applied_on"  type="hidden" class="form-control" value="{{Session::get('discount_applied_on')}}" autocomplete="off" required>
		</div>    <!--position-relative form-group-->
	   </div>

	   <div class="col-md-4" id="hidden_manufuture" style="display:none" >
		<div class="position-relative form-group"> 
		<label  class="font-weight-bold" for="customer_type" class=""> Manufacturer </label> 
		<input type="text"  class="mb-2 form-control outlet" name="" id="" readonly value="{{isset($supplier_manufacturer->supplier_code) ? $supplier_manufacturer->supplier_code : ''}} - {{isset($supplier_manufacturer->supplier_name) ? $supplier_manufacturer->supplier_name : ''}}"  readonly>  
		 <input type="hidden" class="mb-2 form-control outlet" name="supplier_namea" id="" value=" {{isset($supplier_manufacturer->id) ? $supplier_manufacturer->id : ''}}"  >  
		</div>       <!--position-relative form-group-->
	   </div> 
      
      <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Delivery Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required type="date" id="delivery_date" name="delivery_date" class="form-control" autocomplete="off" value="{{$result->delivery_date}}"  >
	    </div>     <!--position-relative form-group-->
	  </div>	
	  
	   <div class="col-md-4 ">
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2"  for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 
		   <input  autocomplete="off" maxlength="200" name="comment" id="comment"  type="text" class="form-control" value="{{$result->remark}}"  readonly>
		  
		</div>     <!--position-relative form-group--> 
	   </div>  
    	   
	 

<!--  add row -->
        @if($result->purchase_reference!= '3')
         <section> 
      
	  <div class="panel panel-footer">
	  <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">	 
       <table class="table table-bordered users " id="myTable" style="width: 102%;">
        <thead>
         <tr>
		 
		   <th id="mt" style="min-width:500px; text-align: center;">Material</th>
		   <th  id="um" style="min-width: 110px; text-align: center;">UOM</th>
		   <th  id="qt" style="min-width:120px; text-align: center;">Qty</th>
		   <th style="width:130px; text-align: center;">Unit Price</th> 
		   <th style="text-align: center; width:90px;">Discount</th>  
		   <th style="min-width: 100px; text-align: left;">Vat</th>
		   <th style="text-align: center; width:90px;">Excise</th>
		   <th style="width: 140px; text-align: center;">Total</th>     
		   <th id="del"></th>       
		 </tr>
	    </thead>
							 
		<tbody id="dynmic_row">
		@foreach($detail as $key=> $details)
		        @php
				  $altpacksize1=$details->base_qty/$details->quantity;
				@endphp

		 <tr id="row_{{$key}}">
		  <td style="" id="mitem_{{$key}}" style="text-align: left;"> 
		   <select type="text" id="get_material_{{$key}}" name="material_name[]" class="form-control get_material" required=""  placeholder="{{$key}}">
		     @foreach($material as $material_name)
			  <option {{$details->material_id==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}
			 </option>
			 @endforeach
		    </select>

		     <input autocomplete="off" value=""  id="get_brand_{{$key}}" type="hidden" name="brand[]" class="form-control brand">
			 <input autocomplete="off" value=""  id="get_material_category_{{$key}}" type="hidden" name="material_category[]" class="form-control material_category"> 

		  </td>

		  <?php 
	            $material_master2 = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN tbl_unit_of_measurement as t2 ON find_in_set(t2.id,t1.alt_uom) WHERE t1.`id`='.$details->material_id.'');
			  ?>

		  <td id="uitem_{{$key}}" style="text-align: left;">
		   <select  id="uom_{{$key}}" name="uom[]" class="form-control get_uom" placeholder="{{$key}}"> 
		         @foreach($material_master2 as $uom_name)
				   <option {{$details->uom==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">{{$uom_name->unit_notation}}
				   </option>  
				  @endforeach
		 </select> 
		  </td> 
		  <td id="qitem_{{$key}}" style="text-align: right;"> 
		   <input autocomplete="off" style="text-align: right;" value="{{$details->quantity}}"  id="qty_{{$key}}" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   <input autocomplete="off" id="rowm_{{$key}}" type="hidden" name="rowm[]" value="0" class="form-control rowm" required>
		   
		   <input autocomplete="off" id="is_greatter_qty_{{$key}}" type="hidden" name="is_greatter_qty[]" value="0" class="form-control is_greatter_qty">
		  </td>
		  <td id="pitem_{{$key}}" style="text-align: right;">
		
		   <input autocomplete="off" style="text-align: right;" value="{{str_replace(',', '',number_format($details->unite_price,2))}}"  id="price_{{$key}}" type="text" name="price[]" class="form-control price" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> 
		   <input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
		   <input autocomplete="off" value="{{$altpacksize1}}"  id="begpacking_size_{{$key}}" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
		  </td>
		  <td id="ditem_{{$key}}" style="text-align: right;">
		   <label   class="ldiscount font-weight-bold ml-4 " id="ldiscount_{{$key}}" for="comment">{{number_format($details->discount,2)}}     </label>
		   <input autocomplete="off" value="{{$details->discount}}"  id="discount_{{$key}}" type="hidden" name="discount[]" class="form-control discount"> 
		   <input value="{{$details->discount_id}}" id="discount_id{{$key}}" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off">
			<input value="" id="discount_type{{$key}}" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off">
		  </td> 
		  <td id="vitem_{{$key}}" style="text-align: right;">
		   <label  class="lvat font-weight-bold" id="lvat_{{$key}}" for="comment">{{number_format($details->vat,2)}} </label>
		   <input autocomplete="off" value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" required=""> 
		   <input autocomplete="off" value="{{$details->vat}}"  id="isvat_{{$key}}" type="hidden" name="isvat[]" class="form-control isvat" required=""> 
		  </td>
		  <td id="naitem_{{$key}}" style="text-align: right;">
		   <label class="lexcise font-weight-bold" id="lexcise_{{$key}}" for="comment">{{number_format($details->excise_amount,2)}} </label>
		   <input autocomplete="off" value="{{$details->excise_amount}}"  id="excise_{{$key}}" type="hidden" name="excise[]" class="form-control excise"> 
		   <input value="{{$details->excise_amount}}" readonly id="isexcise_{{$key}}" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off">
		  </td>
		  <td id="titem_{{$key}}" style="text-align: right;">
		   <label   class="ltotal font-weight-bold" id="ltotal_{{$key}}" for="comment" >{{number_format($details->total,2)}} </label>
			<input autocomplete="off" value="{{$details->total}}"  id="total_{{$key}}" type="hidden" name="total[]" class="form-control total">
			<input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross[]" class="form-control gross">
			
		  </td>
									
		  <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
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
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		</td>
      </div>
        </section>
		<!--<input autocomplete="off" value="0" id="check_stock_availbility" type="hidden" name="check_stock_availbility" class="form-control ">-->
<!--  End add row -->	

            <input autocomplete="off" value="{{$result->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control ">
			<input autocomplete="off" value="{{$result->total_vat}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control ">
			<input autocomplete="off" value="{{$result->excise_total}}" id="excise_totali" type="hidden" name="excise_totali" class="form-control ">
			<input autocomplete="off" value="{{$result->total_invoice_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control ">
			<input autocomplete="off" value="{{$result->total_discount}}" id="discount_amount_totali" type="hidden" name="discount_amount_totali" class="form-control ">

	  <div class="container " style="width: 100%;">
    
	   <table class="table  table-bordered float-right " style="width: 30%;">
   
		@php
		$space=" ";
		@endphp
        <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Basic Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span class="font-weight-bold ml-1 float-right" id="gross_amount_total">{{number_format($result->total_gross,2)}}</span>
			</td> 
        </tr>
        <tr>
            <td class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">VAT Amount:{{$space}} ({{$login_user->currency_notation}} )</strong>
			</td>
            <td id="" class="bg-white font-weight-bold" style="width: 20%;">   
 			 <span class="font-weight-bold ml-1 float-right"  id="vat_amount_total">{{number_format($result->total_vat,2)}} </span>
			</td>
        </tr>
	 
        <tr>
            <td class="bg-faded " style=" background-color: #dfe2e8;">
			 <strong class="float-left">Excise:{{$space}}({{$login_user->currency_notation}} )</strong>
			</td>
            <td id="" class="bg-white font-weight-bold" style="width: 20%;">
			 <span class="font-weight-bold ml-1 float-right" id="excise_total">{{number_format($result->excise_total,2)}}</span>
			</td> 
        </tr>
		
        <tr>
            <td class="bg-faded" style="width:35%; background-color: #dfe2e8;">
			 <strong class="float-left">Order Value:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="bg-white font-weight-bold" style="width: 20%;"> 
			 <span class="font-weight-bold ml-1 float-right" id="invoice_amount_total">{{number_format($result->total_invoice_value,2)}} </span>
			</td>
        </tr>
       </table>
        @else
		<section> 
      
	  <div class="panel panel-footer flag_1">
	  <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">	 
       <table class="table table-bordered users " id="myTable" style="width: 102%;">
        <thead>
         <tr>
		 
			<th id="mt">Material Name</th>
			<th>UOM</th>
			<th>PR Qty</th>
			<th>Unit Price</th>
			<th>Lead Time</th>
			<th>Total</th>     
		 </tr>
	    </thead>
							 
		<tbody id="dynmic_row1">
		  @foreach($detail as $key => $details_data)
			    <tr>
					<td style="text-align: left;">
						<input class="form-control get_materials_ids" type="hidden" id="get_materials_{{$key}}" name="material_names_id[]" value="{{$details_data->material_id}}" >
						<select type="text" id="get_material_{{$key}}" name="material_name[]" class="form-control get_material" style="text-align: left;" disabled>
							@foreach($material as $material_name)
							<option {{$details_data->material_id==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}
							</option>
							@endforeach
						</select>
					</td>
					<td style="text-align: left;">
					<?php 
						$material_master2 = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN tbl_unit_of_measurement as t2 ON find_in_set(t2.id,t1.alt_uom) WHERE t1.`id`='.$details_data->material_id.'');
					?>
						<input class="form-control get_uoms_ids" type="hidden" id="uoms_{{$key}}" name="uoms[]" value="{{$details_data->uom}}" >
						<select  id="uom_{{$key}}" name="uom[]" class="form-control get_uom" style="text-align: left;" disabled> 
							@foreach($material_master2 as $uom_name)
							<option {{$details_data->uom==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">{{$uom_name->unit_notation}}
							</option>  
							@endforeach
					   </select> 
					</td> 
					<td style="text-align: right;">
					<input class="form-control pr_qty_id_ids" type="hidden" id="pr_qty_id_{{$key}}" name="pr_qty_name[]" value="{{$details_data->pr_qty}}" readonly>
					<input class="form-control base_qty_id_ids" type="hidden" id="base_qty_id_{{$key}}" name="base_qty_name[]" value="{{$details_data->base_qty}}" readonly>
					<label >{{$details_data->pr_qty}}</label></td>
					<td style="text-align: right;"><input class="form-control unite_price_id_ids" type="hidden" id="unite_price_id_{{$key}}" name="unite_price_name[]" value="{{$details_data->unite_price}}" readonly>
					<label >{{number_format($details_data->unite_price, 2)}}</label></td>
					<td ><input class="form-control lead_time_id_ids" type="hidden" id="lead_time_id_{{$key}}" name="lead_time_name[]" value=" {{$details_data->lead_time}}" readonly>
					<label >{{date("d-m-Y", strtotime($details_data->lead_time))}}</label></td>
					<td style="text-align: right;"><input class="form-control total_id_ids" type="hidden" id="total_id_{{$key}}" name="total_name[]" value="{{$details_data->total}}" readonly>
					<label>{{number_format($details_data->total, 2)}}</label>
						
					</td>
				</tr>
          @endforeach
		</tbody> 
       </table>
		 
      </div>
        </section>
	 
<!--  End add row -->	
 
	  <div class="container " style="width: 100%;">
    
	   <table class="table  table-bordered float-right flag_2" style="width: 30%;">
   
		@php
		$space=" ";
		@endphp
		<tr>
			<input value="{{$result->total_gross}}" id="gross_amount_totalis_id" type="hidden" name="gross_amount_totalis" class="form-control ">
			<input value="{{$result->total_vat}}" id="vat_amount_totalis_id" type="hidden" name="vat_amount_totalis" class="form-control ">
			<input value="{{$result->excise_total}}" id="excise_totalis_id" type="hidden" name="excise_totalis" class="form-control ">
			<input value="{{$result->total_invoice_value}}" id="invoice_amount_totalis_id" type="hidden" name="invoice_amount_totalis" class="form-control ">

			<th>Basic Amount: {{$space}}({{$login_user->currency_notation}})</th>
			<td>{{number_format($result->total_gross)}}</td>
		</tr>

		<tr>
			<th>VAT Amount: {{$space}}({{$login_user->currency_notation}})</th>
			<td>{{number_format($result->total_vat)}}</td>
		</tr>

		<tr>
			<th>Excise: {{$space}}({{$login_user->currency_notation}})</th>
			<td>{{number_format($result->excise_total)}}</td>
		</tr>

		<tr>
			<th>Order Value: {{$space}}({{$login_user->currency_notation}})</th>
			<td>{{number_format($result->total_invoice_value,2)}}</td>
		</tr>
       </table>
 
        @endif
		<div class="panel panel-footer rfq_show " id="rfq_data_get" style="display:none;"> 
        </div>
					<br><br><br><br><br><br>
					<br><br><br><br><br><br>
	 
	  <div class="row">
       <div class="col-md-5 ml-5">
	   </div>
		<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		<a href="{{route('purchase_order_list')}}" class="mt-3 btn btn-danger ml-2  btn-lg">Cancel</a> 
		
	   </div>     <!--row--> 
	  </div>         <!--container--> 
	 </form>
	 </div>     <!--card-body--> 
	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 

@include('theme_layout/footer')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
  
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
	   });

    $('.get_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#supplier_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#purchase_reference').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#project_master').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	
	  $("#purchase_reference").change(function(){
		 
	  var purchase_reference = jq('#purchase_reference').val();
	 
	    if(purchase_reference==1)
		{ 
			$("#project_show").show(); 
        }
		else{
		   $("#project_show").hide(); 
	    }
		  
	});
	

		 //RFQ

		 var purchase_reference = $('#purchase_reference').val();
		 if (purchase_reference == 3) {
		
			 $("#rfq_id").show();
		     $("#supplier1_rfq").show();

			 
		 } else {
			$("#rfq_id").hide();
			$("#redates").hide();
			 
		 }

	$("#purchase_reference").change(function() {
		var purchase_reference = $('#purchase_reference').val();
		if (purchase_reference == 3)
		 {
			$("#redates").show();
		 }
		else
		 {
			$("#redates").hide();
			
		 }
	});

		$('#purchase_quatation_no').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
	
		var purchase_quatation_no = $('#purchase_quatation_no').val();

		jq.ajax({
		url:"{{URL('/purchase_quatation_data')}}"+"/"+purchase_quatation_no,
		type:"GET",
		success:function(response) 
		 {
			var purchase_reference = $('#purchase_reference').val();
			
			if (purchase_reference == 3)
			 {
				
				var selectElements = document.getElementsByClassName("supplier");

				// Assuming there is only one element with that class
				if (selectElements.length > 0) {
					var mySelect = selectElements[0];
					mySelect.disabled = false;
					mySelect.readOnly = false;
				}


				$("#redates").show();
				$('#cost_center_id').val(response.cost_center);
				$('#cost_center_name').val(response.cost_center_code+' - '+response.cost_center_name);
			    $('#purchase_quatation_date').val(response.purchase_quatation_date);
				$('#requisition_date').val(response.requisition_date);
				$('#supplier_adds').val(response.suppier_id);
				$('#supplier_add1').val(response.supplier_code+'-'+response.supplier_name);
				$('#warehousess').val(response.ware_id);
				$('#warehouse_rfq').val(response.warehouse_code+'-'+response.warehouse_name);
				$('#order_type1').val(response.supplier_type_name);
				$('#order_type').val(response.order_type_id);
				var supplier_add1 = $('#supplier_add1').val(); 
				var supplier_add2 = $('#supplier_add').val();
				var supplier_add = response.suppier_id;
				get_supplier_tin(supplier_add);

	         }
			else
			 {
				$("#redates").hide();
             }
		 }
		})

		$("#purchase_quatation_no").change(function() {
			var purchase_quatation_no = $('#purchase_quatation_no').val();
 
			jq.ajax({
				url:"{{URL('/purchase_quatation_data')}}"+"/"+purchase_quatation_no,
				type:"GET",
				success:function(response) 
				 {
					var purchase_reference = $('#purchase_reference').val();
			        var rfq_get_id = $('#purchase_quatation_no').val();
                     
					if(purchase_reference === '3')
					 {
						$("#redates").show();
						$(".rfq_show").show();
						$(".flag_1").hide();
						$(".flag_2").hide();

						$('#cost_center_id').val(response.cost_center);
						$('#cost_center_name').val(response.cost_center_code+' - '+response.cost_center_name);

						var formattedEndDate1 = moment(response.purchase_quatation_date).format('DD-MM-YYYY');
					    $('#purchase_quatation_date').val(formattedEndDate1);
					    $('#requisition_date').val(response.requisition_date);
						get_rfq_details_basedon_rfq(rfq_get_id,purchase_reference);
						// get_supplier_type_rfq(rfq_get_id);
						$('#supplier_adds').val(response.suppier_id);
						$('#supplier_add1').val(response.supplier_code+'-'+response.supplier_name);
						$('#warehousess').val(response.ware_id);
						$('#warehouse_rfq').val(response.warehouse_code+'-'+response.warehouse_name);
						$('#order_type1').val(response.supplier_type_name);
						$('#order_type').val(response.order_type_id);
						var supplier_add1 = $('#supplier_add1').val(); 
						var supplier_add2 = $('#supplier_add').val();
						var supplier_add = response.suppier_id;
						get_supplier_tin(supplier_add);

					 }
					else
					 {
						$("#redates").hide();
						$(".rfq_show").hide();
						$(".flag_1").show();
						$(".flag_2").show();
				     }
				 },
				 error: function(jqXHR, textStatus, errorThrown) {
					console.error('Ajax request failed: ' + textStatus, errorThrown);
					 
				}
			 });
        });

		function get_rfq_details_basedon_rfq(rfq_get_id,purchase_reference)
		 {
			 jq.ajax({
               url:"{{url('get_rfq_details_basedon_rfq')}}"+"/"+rfq_get_id+"/"+purchase_reference,
			   type:'GET',
			   success:function(response)
			    {
					$('#rfq_data_get').html(response.html);
				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.error('Ajax request failed: ' + textStatus, errorThrown);
				}
			 });
		 }
	        
				  var order_type = jq('#order_type').val();
				//   if(order_type==1)
				// 	{
				// 		$("#supplier1").hide();
				// 		$("#hidden_manufuture").show();
				// 		$("#supplier_payment").hide();
				// 	}
				// 	else{
						$("#supplier1").show();
						$("#hidden_manufuture").hide();
						$("#supplier_payment").show();
						get_supplier_data_edit(order_type);
					// }

  $("#order_type").change(function(){
		 
	  var order_type = jq('#order_type').val();
	    // if(order_type==1)
		// {
		// 	$("#supplier1").hide();
		// 	$("#hidden_manufuture").show();
		// 	$("#supplier_payment").hide();
        // }
		// else{
			$("#supplier1").show();
			$("#hidden_manufuture").hide();
			$("#supplier_payment").show();
	    // }
		 
		get_supplier_data_edit(order_type);
	});

	$("#warehouse").change(function(){
		 
	var warehouse = jq('#warehouse').val();

	get_material(warehouse,0);
	 
	});

	function get_supplier_type_rfq(rfq_get_id){
       jq.ajax({
            url:"{{URL('get_supplier_type_rfq/')}}"+"/"+rfq_get_id,
			type:"GET",
			success:function(respons){
				jq('#supplier_add').html(respons);
		        $('#supplier_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		        $('#supplier_add')[0].sumo.reload();
			}
	   });
	}


	function get_supplier_data_edit(order_type){
       jq.ajax({
            url:"{{URL('get_supplier_data_edit/')}}"+"/"+order_type,
			type:"GET",
			success:function(respons){
				jq('#supplier_add').html(respons);
		        $('#supplier_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		        $('#supplier_add')[0].sumo.reload();
			}
	   });
	}
 
	function get_outlet_warehouse(distibutor){
	    jq.ajax({
         url: "{{ URL('get_counter_sells_outlet_warehouse_list/') }}" +"/" +distibutor,
         type:"GET",
         success:function(respons){
			 
            jq('#warehouse').html(respons);
		  
			$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#warehouse')[0].sumo.reload();
          
         }
        });
       }
	   
  $("#supplier_add").change(function(){
		 
	var supplier_add = jq('#supplier_add').val();
	$('#supplier_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#supplier_add')[0].sumo.reload();
	
	get_supplier_tin(supplier_add);
	});
  function get_supplier_tin(supplier_add){

	jq.ajax({
    url: "{{ URL('purchaseorder_get_tin_no/') }}"+"/" +supplier_add,       
    type:"GET",
    success:function(respons){
           
            if(respons){
				jq('#payment_term').val(" ");
			   var result=respons.split("-");
				jq('#tin_no').val(result[0]);
				jq('#tin_no1').val(result[0]);
				jq('#payment_term').val(result[3]+' - '+result[2]);
				jq('#payment_term1').val(result[1]);
				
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
		jq('#img').show();
		$('.loadering').show();
		var gst=18;
		var exc=0;
		var per=100;
		var discount_for="";
        var tr=jq(this).parent().parent();
        var quantity=tr.find('.quantity').val();
		var begpacking_size1=tr.find('.begpacking_size').val();
        
	    tr.find('.quantity').prop('readonly', true);
		/* This section for discount */
		var dmaterial_id=tr.find('.get_material').val();
		var dbrand_id=tr.find('.brand').val();
		var dcategory_id=tr.find('.material_category').val();
		var customer_type=$('#order_type').val();
		var value=tr.find('.rowm').val();
			
		if(customer_type==1)
		 {
			discount_for=4;
		 }
		else
		 {
			discount_for=1;
		 }
		 
		/* End discount section */
		
		if(quantity=='')
		 {
			 
			var order_value=0.00;
			var reset =order_value.toLocaleString(
			 undefined, 
			{ minimumFractionDigits: 2 }
		   );
			 
			reset_value();
				function reset_value(){
				tr.find('.total').val('');
			  
		       document.getElementById("invoice_amount_total").innerHTML=reset;
			    tr.find('.gross').val(''); 
				tr.find('.excise').val('');
				tr.find('.vat').val('');

				tr.find('.discount').val('');
				tr.find('.discount_id').val('');
				tr.find('.discount_type').val('');

				tr.find('.ltotal').text('');
				tr.find('.ldiscount').text('');
				tr.find('.lprice').text('');
				tr.find('.lvat').text('');
				tr.find('.lexcise').text('');
				tr.find('.lnet_amount').text('');
				tr.find('.packing_size').text('');
				 
			}
         }
  else
   {     

	    var isvat=tr.find('.isvat').val();
		var isexcise=tr.find('.isexcise').val();
		
		if(isvat==1)
		 {
		    gst = jq('#session_vat').val();
		 }
		
		if(isexcise!=0)
		 {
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
		  
		setTimeout(function(){
            
          var discount_value=tr.find('.discount').val();
		  var discount_type=tr.find('.discount_type').val();
	      
          if(discount_applied_on==2)
		    {
				if(discount_type==1)
				 {
					
                     var final_total=  discount_value*total/100;
                     total=total-final_total;
				 }
				else if(discount_type==2)
				 {
                         var final_total=  discount_value;
                         total=total-final_total;
                 }

                if(final_total)
				 {
						var ldiscount =  final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");

				 }
				else
				 {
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
	      else
		    {

                    var total_value1 = total.toLocaleString(
						undefined, 
						{ minimumFractionDigits: 2 }
						);
                     tr.find('.ltotal').text(total_value1);
					 tr.find('.total').val(total);
					 tr.find('.ldiscount').text('0.00');

			}
 
		  var excise=(total*exc/per);
		  var vat=((total+excise)*gst/per);
		  var net_amount=total-(vat+excise);
         
		  tr.find('.net_amount').val(net_amount);
		  tr.find('.excise').val(excise);
		  tr.find('.total').val(total);
		  tr.find('.vat').val(vat);
		  
		  var gross=(quantity*price);

		  var gross_value1 = gross.toLocaleString(
	        undefined, 
	        { minimumFractionDigits: 2 });
		 
		  var vat_value1 = vat.toFixed(2);
		  tr.find('.gross').val(gross);
		
		<!--for lebel -->
		 tr.find('.lvat').text(vat_value1); 

          var excise_value1 = excise.toLocaleString(
	        undefined, 
	        { minimumFractionDigits: 2 }
	      );
		  
		  tr.find('.lexcise').text(excise_value1);
		
		}, 1000);

		/* End discount section */ 

          /* Calculation of alt pack size */ 
		    var actual_alt_packing_size=(quantity*begpacking_size1);

	    	var order_type = jq('#order_type').val();
			 if(order_type=='1')
			  {
				
				 tr.find('.packing_size').val(actual_alt_packing_size);
			  }
			 else
			  {
				 tr.find('.packing_size').val(actual_alt_packing_size);
			  }
		
		/* End Calculation of alt pack size */ 
    }
		setTimeout(function(){
			tr.find('.quantity').prop('readonly', false);
			jq('#img').hide();
		   
		    calculate();  
		}, 1000);
		 
    });
	
<!-- reset value-->
<!--total calculation-->

   function calculate(){
	 var ftotal=0;
	 var fnet_total=0;
	 var fvat=0;
	 var fgross=0;
	 let ldisc=0;
	 let ovalue=0;
	 let ovat=0;
	 let oexcise=0;
	 var final_total=0;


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
	
//    document.getElementById("discount_amount_total").innerHTML  = total_disc;
   document.getElementById("discount_amount_totali").value = ldisc;
   }, 200);

 		   
<!-- net total-->
    setTimeout(function(){
				
		   jq('.excise').each(function() {
		     var net_total=jq(this).val()-0;
		     fnet_total+=net_total;
	        });

		     var net_total_value = fnet_total.toLocaleString(
                undefined, 
			    { minimumFractionDigits: 2 }
			  ); 
 
		    document.getElementById("excise_total").innerHTML  = net_total_value;
		    document.getElementById("excise_totali").value = fnet_total;
			 
		}, 200);
				
<!-- vat total-->
		setTimeout(function(){
                        
		   jq('.vat').each(function() {
		     var vat_total=jq(this).val()-0;
		     fvat+=vat_total;
	        });
 
		     var vat_value = fvat.toLocaleString(
                undefined, 
			    { minimumFractionDigits: 2 }
			  ); 
		   document.getElementById("vat_amount_total").innerHTML  = vat_value;
		   document.getElementById("vat_amount_totali").value = fvat;
		 
		}, 200);
				
<!-- gross total-->
   setTimeout(function(){
				
		   jq('.gross').each(function() {
		      var gross_total=jq(this).val()-0;
		      fgross+=gross_total;
	         });
			 var gross_value = fgross.toFixed(2);
	         var gross_value = fgross.toLocaleString(
                 undefined, 
			     { minimumFractionDigits: 2 }
			  ); 
		   document.getElementById("gross_amount_total").innerHTML  = gross_value;
		   document.getElementById("gross_amount_totali").value = fgross;
		  
		}, 200);  
		
		setTimeout(function(){ 
			    final_total=fnet_total+fvat+fgross;

			       var final_totalsss = final_total.toLocaleString(
                      undefined, 
					  { minimumFractionDigits: 2 }
					); 
				  
		       document.getElementById("invoice_amount_total").innerHTML = final_totalsss;
			   document.getElementById("invoice_amount_totali").value = final_total;
			 }, 800);  

			 setTimeout(function(){			  
				$('.loadering').hide();	
				$('#submit').prop('disabled', false);		  
	        }, 1000);
		
	    } 
<!--end calculation	-->	
<!--add row	-->	
    var inc1='';
    inc1 =  jq('#inc').val();
	var i=inc1;
    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });

	  
	 if(inc1>=0){ 
		 
			$('.get_material').change(function(){
				var inc11= jq(this).attr('placeholder');
				var dist_id=0;
					var material_id1 =  jq('#get_material_'+inc11+'').val(); 
				var row=0; 
				reset_value1(inc11);
						calculate(); 
				get_material_details(material_id1,inc11);
				is_vat(material_id1,inc11);
				is_excise(material_id1,inc11);
				
				setTimeout(function(){
						var uom_id =  jq('#uom_'+inc11+'').val();     
						get_material_price(uom_id,material_id1,inc11, );
						get_material_alt_packing_size(uom_id,material_id1,inc11);
				
						}, 1000);
				   
			});

				jq('.get_uom').change(function(){
				var inc11= jq(this).attr('placeholder');
				var dist_id=0;
				var row=0;
				var uom_id =  jq('#uom_'+inc11+'').val();
				var material_id =  jq('#get_material_'+inc11+'').val();
				//alert(uom_id);
				//alert(material_id);
				reset_value1(inc11);
				calculate(); 
				get_material_price(uom_id,material_id,inc11,dist_id);
				get_material_alt_packing_size(uom_id,material_id,inc11);
				   
			});
		} 
	
<!--getting material of first row-->		
 
	
    function addRow(value)
     {
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""><input autocomplete="off" value=""  id="get_brand_'+value+'" type="hidden" name="brand[]" class="form-control brand"><input autocomplete="off" value=""  id="get_material_category_'+value+'" type="hidden" name="material_category[]" class="form-control material_category"></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control get_uom"><option value=""></option></select> </td>'+
		
        '<td id="qitem_'+value+'" style="text-align: right;"><input style="text-align: right;" autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+
		
		
        '<td style="text-align: right;"> <input  style="text-align: right;" type="text" value="" id="price_'+value+'" name="price[]" class="form-control price" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"> </td>'+
		
        ' <td id="ditem_'+value+'" style="text-align: right;"><label    class="ldiscount font-weight-bold ml-4 " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount"><input value="" id="discount_id'+value+'" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off"><input value="" id="discount_type'+value+'" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off"></td>'+
		
		
		'<td id="vitem_'+value+'" style="text-align: right;"><label  class="lvat font-weight-bold" id="lvat_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required=""> <input autocomplete="off" readonly type="hidden" value="0" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+
		
        '<td id="naitem_'+value+'" style="text-align: right;"><label  class="lexcise font-weight-bold" id="lexcise_'+value+'" for="comment">     </label><input autocomplete="off" value=""  id="excise_'+value+'" type="hidden" name="excise[]" class="form-control excise"> <input value="0" readonly id="isexcise_'+value+'" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off"></td>'+
		
        ' <td id="titem_'+value+'" style="text-align: right;"><label    class="ltotal font-weight-bold" id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross"></td>'+
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);
		
		<!--getting material name-->   
	     
           get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				  var dist_id=0;
		          var material_id =  jq('#get_material_'+value+'').val();
			      var distributor_id =  0;

				if(!distributor_id=='')
				 {
					dist_id=0;
				 }
			   reset_value1(value);
			   calculate();
			   
			   get_material_details(material_id,value);
			   is_vat(material_id,value);
			   is_excise(material_id,value);
			   
			    setTimeout(function(){
                   var uom_id =  jq('#uom_'+value+'').val();  
                   get_material_price(uom_id,material_id,value,dist_id);
				   get_material_alt_packing_size(uom_id,material_id,value);
           
                }, 1000);
             });
			 
			 <!--getting material price-->	
			 jq('#uom_'+value+'').change(function(){
				var dist_id=0;
		        var uom_id =  jq('#uom_'+value+'').val();
			    var material_id =  jq('#get_material_'+value+'').val();
			    var distributor_id =  jq('#distributor').val();

				if(!distributor_id=='')
				 {
					dist_id=distributor_id;
				 }
			     reset_value1(value);
				 calculate(); 
			   
			   get_material_price(uom_id,material_id,value,dist_id);
			   get_material_alt_packing_size(uom_id,material_id,value);
			   
             });
		
    };	
<!--end add row	-->
  <!--get_material_uom-->
	function get_material_details(material_id1,row){
	 
		 jq.ajax({
		      url: "{{ URL('purchase_material_detailsUom/') }}"+"/" +material_id1+'/'+row,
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
	 
	  function is_vat(material_id1,row){
				 
		 jq.ajax({
		      url: "{{ URL('purchase_material_vat/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons)
           {
				 document.getElementById('isvat_'+row+'').value =respons;
           }
       });
     }
	 
	 function is_excise(material_id1,row){
				 
		 jq.ajax({
		      url: "{{ URL('purchase_material_excise/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons)
           {
			  document.getElementById('isexcise_'+row+'').value =respons;
			
           }
       });
     }
	    <!--get_material_price-->
	 function get_material_price(uom_id1,material_id1,row,dist_id){
			
		 jq.ajax({
		      url: "{{ URL('purchase_material_prices/') }}"+"/" +uom_id1+'/'+material_id1+'/'+dist_id,       
              type:"GET",
              
          success:function(respons)
           {
             if(respons)
			  {
				 
				 var price_result=respons.split("-");
				 document.getElementById('price_'+row+'').value =price_result[0];
			     document.getElementById('pricing_plan_applied').value =price_result[1];
              }
         
           }
        });
      }
	 
	 

	   function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('purchase_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				
				var	result=respons.split("-");
		        document.getElementById('begpacking_size_'+row+'').value =result[0];
			    document.getElementById('packing_size_'+row+'').value =result[0];
			    document.getElementById('get_material_category_'+row+'').value =result[1];
			    document.getElementById('get_brand_'+row+'').value =result[2];
			}
         
          }
       });
     }
	
	<!--get_material_name-->
	function get_material(value){
				 
		 jq.ajax({
		      url: "{{ URL('get_material_purchase_order/') }}",
              type:"GET",
              
         success:function(respons)
          {
            if(respons)
			{
				jq('#get_material_'+value+'').html(respons);
				$('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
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
		        document.getElementById('excise_'+row+'').value ='';
		        document.getElementById('qty_'+row+'').value ='';
		        document.getElementById('discount_'+row+'').value ='';
		        document.getElementById('gross_'+row+'').value ='';
		        <!--for lebel-->
				document.getElementById('ldiscount_'+row+'').innerHTML=''
		        document.getElementById('ltotal_'+row+'').innerHTML='';
				document.getElementById('lexcise_'+row+'').innerHTML='';
		        document.getElementById('lvat_'+row+'').innerHTML='';
 
		     }
	 

			 	  /*  Insert record */			 
	$("#submit").click(function(){
	 
	 var token =  $('input[name="csrfToken"]').attr('value'); 
	 
	 const get_material=[];
	 const uom=[];
	 const quantity=[]; 
	 const price=[];
	 const packing_size=[];
	 const discount=[];
	 const discount_id=[];
	 const vat=[]; 
	 const excise=[];
	 const total=[];
	 const gross=[];
	 const pr_qty_name=[];
	 const base_qty_name=[];
	 const unite_price_name=[];
	 const lead_time_name=[];
	 const total_name=[];
	 const get_materials=[];
	 const uoms=[];

	 const pr_qty_name_id=[];
	 const unite_price_name_id=[];
	 const lead_time_name_id=[];
	 const total_name_id=[];
	 const get_materials_id=[];
	 const uoms_id=[];

	 var cost_center_id1=$('#cost_center_id1').val();
	 var cost_center_id=$('#cost_center_id').val();
	 var purchase_reference=$('#purchase_reference').val();
	 var p_rquisition_no=$('#p_rquisition_no').val();
	 var updated_id=$('#updated_id').val();
	 var supplier_namea=$('#supplier_namea').val();
	 var requisition_date=$('#requisition_date').val();
	 var department=$('#department').val();
	 var required_date=$('#required_date').val();
	 var project_master=$('#project_master').val();
	 var purchase_no=$('#purchase_no').val();
	 var order_type=$('#order_type').val();
	 var p_order_date=$('#p_order_date').val();
	 var distributor=$('#distributor').val();
	 var pricing_plan_applied=$('#pricing_plan_applied').val();
	 var warehouse=$('#warehouse').val();
	 var delivery_date=$('#delivery_date').val();
	 var comment=$('#comment').val();
	 var supplier_add=$('#supplier_add').val();
	 var payment_term1=$('#payment_term1').val();
	 var warehousess=$('#warehousess').val();
	 var supplier_names=$('#supplier_adds').val();
	 var payment_term=$('#payment_term').val();
	 var gross_amount_totali=$('#gross_amount_totali').val();
	 var price_amount_totali=$('#price_amount_totali').val();
	 var vat_amount_totali=$('#vat_amount_totali').val();
	 var excise_totali=$('#excise_totali').val();
	 var invoice_amount_totali=$('#invoice_amount_totali').val();
	 var discount_amount_totali=$('#discount_amount_totali').val();
	 var purchase_quatation_no=$('#purchase_quatation_no').val();
	 var purchase_quatation_date=$('#purchase_quatation_date').val();
	 var gross_amount_totalis=$('#gross_amount_totalis').val();
	 var vat_amount_totalis=$('#vat_amount_totalis').val();
	 var excise_totalis=$('#excise_totalis').val();
	 var invoice_amount_totalis=$('#invoice_amount_totalis').val();
	 var gross_amount_totalis_id=$('#gross_amount_totalis_id').val();
	 var vat_amount_totalis_id=$('#vat_amount_totalis_id').val();
	 var excise_totalis_id=$('#excise_totalis_id').val();
	 var invoice_amount_totalis_id=$('#invoice_amount_totalis_id').val();
      
	 $.each($(".get_material"), function() {
        get_material.push($(this).val()); 
	 });

	 $.each($(".get_uom"), function() {

		uom.push($(this).val()); 
	 });
	 var isZeroQuantity = false;

	 $.each($(".quantity"), function() {

		var currentQuantity = $(this).val();
        quantity.push(currentQuantity);
			if (currentQuantity === '0')
			 {
				isZeroQuantity = true;
				 
			 }
			else
			 {
				quantity.push(currentQuantity);

			 }
	 });

	 $.each($(".price"), function() {

		 price.push($(this).val()); 
	 });

	 $.each($(".packing_size"), function() {

		 packing_size.push($(this).val()); 
	 });

	 $.each($(".discount"), function() {

		 discount.push($(this).val()); 
	 });

	 $.each($(".discount_id"), function() {

		 discount_id.push($(this).val()); 
	 });

	 $.each($(".vat"), function() {

		 vat.push($(this).val()); 
	 });

	 $.each($(".excise"), function() {

		excise.push($(this).val()); 
	 });

	 $.each($(".total"), function() {

		total.push($(this).val()); 
	 });

	 $.each($(".gross"), function() {

		gross.push($(this).val()); 
	 });
	 $.each($(".get_materials"), function() {
       get_materials.push($(this).val()); 
	});

	$.each($(".get_uoms"), function() {
       uoms.push($(this).val()); 
	});

	 $.each($(".pr_qty_id"), function() {
        pr_qty_name.push($(this).val()); 
	});

	$.each($(".unite_price_id"), function() {
     	unite_price_name.push($(this).val()); 
	});

	$.each($(".lead_time_id"), function() {
        lead_time_name.push($(this).val()); 
	});

	$.each($(".total_id"), function() {
         total_name.push($(this).val()); 
	});

	$.each($(".get_materials_ids"), function() {
       get_materials_id.push($(this).val()); 
	});

	$.each($(".get_uoms_ids"), function() {
       uoms_id.push($(this).val()); 
	});

	 $.each($(".pr_qty_id_ids"), function() {
        pr_qty_name_id.push($(this).val()); 
	});
	$.each($(".base_qty_id"), function() {

	   base_qty_name.push($(this).val()); 
	});
	$.each($(".unite_price_id_ids"), function() {
     	unite_price_name_id.push($(this).val()); 
	});

	$.each($(".lead_time_id_ids"), function() {
        lead_time_name_id.push($(this).val()); 
	});

	$.each($(".total_id_ids"), function() {
         total_name_id.push($(this).val()); 
	});
    
	
	   
			 $('#submit').attr('disabled',true); 
			 let formData = new FormData();
			 if(purchase_reference==='3')
			  {
				 var element1 = document.querySelector('.flag_2');
                 var element2 = document.querySelector('.rfq_show');
				if (element1 && element2)
				 {
					var displayStyle1 = window.getComputedStyle(element1).getPropertyValue('display');
					var displayStyle2 = window.getComputedStyle(element2).getPropertyValue('display');
					 
					if (displayStyle2 !== 'none')
					 {

						formData.append("cost_center_id1", cost_center_id1); 
						formData.append("cost_center_id", cost_center_id); 
						formData.append("purchase_reference", purchase_reference); 
						formData.append("requisition_date", requisition_date); 
						formData.append("purchase_no", purchase_no); 
						formData.append("updated_id", updated_id); 
						formData.append("payment_term1", payment_term1);
						formData.append("order_type", order_type); 
						formData.append("p_order_date", p_order_date); 
						formData.append("warehousess", warehousess);   
						formData.append("delivery_date", delivery_date); 
						formData.append("comment", comment); 
			            formData.append("supplier_names", supplier_names);
						formData.append("supplier_name", supplier_add);
						formData.append("gross_amount_totalis", gross_amount_totalis);
						formData.append("vat_amount_totalis", vat_amount_totalis);
						formData.append("excise_totalis", excise_totalis);
						formData.append("invoice_amount_totalis", invoice_amount_totalis);
						formData.append("material_names", get_materials);
						formData.append("uoms", uoms);
		                formData.append("base_qty_name", base_qty_name); 
						formData.append("pr_qty_name", pr_qty_name); 
						formData.append("unite_price_name", unite_price_name); 
						formData.append("lead_time_name", lead_time_name); 
						formData.append("total_name", total_name); 
						formData.append("purchase_quatation_date", purchase_quatation_date); 
						formData.append("purchase_quatation_no", purchase_quatation_no);
					}
					if (displayStyle1 !== 'none') {
						formData.append("cost_center_id", cost_center_id); 
						formData.append("cost_center_id1", cost_center_id1); 

						formData.append("purchase_reference", purchase_reference); 
						formData.append("requisition_date", requisition_date); 
						formData.append("purchase_no", purchase_no); 
						formData.append("updated_id", updated_id); 
						formData.append("payment_term1", payment_term1);
						formData.append("order_type", order_type); 
						formData.append("p_order_date", p_order_date); 
						formData.append("warehousess", warehousess);   
						formData.append("delivery_date", delivery_date); 
						formData.append("comment", comment); 
			            formData.append("supplier_names", supplier_names);
						formData.append("supplier_name", supplier_add);
						formData.append("gross_amount_totalis", gross_amount_totalis_id);
						formData.append("vat_amount_totalis", vat_amount_totalis_id);
						formData.append("excise_totalis", excise_totalis_id);
						formData.append("invoice_amount_totalis", invoice_amount_totalis_id);
						formData.append("material_names_id", get_materials_id);
						formData.append("uoms", uoms_id);
		                formData.append("base_qty_name", base_qty_name); 
						formData.append("pr_qty_name", pr_qty_name_id); 
						formData.append("unite_price_name", unite_price_name_id); 
						formData.append("lead_time_name", lead_time_name_id); 
						formData.append("total_name", total_name_id); 
						formData.append("purchase_quatation_date", purchase_quatation_date); 
						formData.append("purchase_quatation_no", purchase_quatation_no);
					} 
				 
				} 

				 
			 }
			 else{
				formData.append("cost_center_id", cost_center_id); 
				formData.append("cost_center_id1", cost_center_id1); 

				formData.append("purchase_reference", purchase_reference); 
				formData.append("p_rquisition_no", p_rquisition_no); 
				formData.append("updated_id", updated_id); 
				formData.append("supplier_namea", supplier_namea); 
				formData.append("requisition_date", requisition_date); 
				formData.append("department", department); 
				formData.append("required_date", required_date); 
				formData.append("project_master", project_master); 
				formData.append("purchase_no", purchase_no); 
				formData.append("order_type", order_type); 
				formData.append("p_order_date", p_order_date); 
				formData.append("distributor", distributor); 
				formData.append("pricing_plan_applied", pricing_plan_applied); 
				formData.append("warehouse", warehouse);  
				formData.append("delivery_date", delivery_date); 
				formData.append("comment", comment); 
				formData.append("supplier_name", supplier_add);
				formData.append("payment_term", payment_term);
				formData.append("gross_amount_totali", gross_amount_totali);
				formData.append("price_amount_totali", price_amount_totali);
				formData.append("vat_amount_totali", vat_amount_totali);
				formData.append("excise_totali", excise_totali);
				formData.append("invoice_amount_totali", invoice_amount_totali);
				formData.append("discount_amount_totali", discount_amount_totali);
				
				formData.append("material_name", get_material);
				formData.append("uom", uom);
				formData.append("quantity", quantity);
				formData.append("price", price);
				formData.append("packing_size", packing_size);
				formData.append("discount", discount); 
				formData.append("discount_id", discount_id); 
				formData.append("vat", vat); 
				formData.append("excise", excise); 
				formData.append("total", total); 
				formData.append("gross", gross); 
				formData.append("purchase_quatation_no", purchase_quatation_no); 
				formData.append("purchase_quatation_date", purchase_quatation_date); 
				
			 }
			 $.ajaxSetup({
			 headers: {
			 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			 }
			 });

			 if (isZeroQuantity == true)
			 {
				Swal.fire({
					icon: 'error',
					title: 'Qty Zero Is Not Allowed',
					showCancelButton: false,
					confirmButtonText: 'Ok'
				});
				return false; 

			 }else{
	   $.ajax({
		   
			 url:"{{route('purchase_store_order')}}",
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
							 timer: 1000
							 });
							 setTimeout(function(){
								   location.replace("{{ URL('purchase_order_list/') }}");
						 }, 1000); 
							   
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
	}
			 return false;

});


<!-- Deleting row-->
  function deleteRow(r,row) {
	$('#submit').prop('disabled', true);	
	$('.loadering').show();
	 
        if(row==0)
		 {
			Swal.fire({
			icon: 'error',
			title: 'You Can Not Remove First Row!',
		    })
		    $('.loadering').hide();
		    $('#submit').prop('disabled', false);	

         }
		else
		 {
	 		var i = r.parentNode.parentNode.rowIndex;
            document.getElementById("myTable").deleteRow(i);
			// reset_value1(r);
            calculate();
         }


   }
		
</script>	
 
<style>
	.users  {
  table-layout: fixed;
  width: 100% !important;
 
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
	width:550px !important;

	}
	#del 
	{
	width:40px !important;
	}
	#um
	{
		width:120px !important;
	}
	</style>

	

