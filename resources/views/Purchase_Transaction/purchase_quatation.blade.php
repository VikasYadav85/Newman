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
	   	Purchase Quatation
		 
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
			<!--   START TO P REQUISITION SELECT BASE -->	
	 @if(request()->route('flag')=='1') 
	   
	 <div class="col-md-4" style="" id="">
		<div class="position-relative form-group"  id="">
		  <label  class="font-weight-bold ml-2" for="" class="">PR Number</label>
		   <input  maxlength="120" readonly  name="" id=""  type="" class="form-control" value="{{$get_requisition_header->purchase_requisition_number}}" autocomplete="off" >
			 <input  maxlength="120"  name="p_rquisition_no" id="p_rquisition_no"  type="hidden" class="form-control" value="{{$get_requisition_header->id}}" autocomplete="off" >
			 <input  maxlength="120"  name="" id="flag_details_parts"  type="hidden" class="form-control flag_details_parts" value="{{(request()->route('flag'))}}" autocomplete="off" >

	    </div>     <!--position-relative form-group-->
	   </div>

	    <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> RFQ Number:</label>
		  <input required  type="text" id="purchase_no" name="purchase_no" class="form-control" value="{{$last_code1}}" autocomplete="off" readonly >
	    </div>     <!--position-relative form-group-->
	  </div>	

	  <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> RFQ Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="date" id="p_order_date" name="p_order_date" class="form-control" autocomplete="off" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" >
	    </div>     <!--position-relative form-group-->
	  </div>

	   <div class="col-md-4" id="">
		<div class="position-relative form-group"  id="">
		  <label  class="font-weight-bold ml-2" for="distribution_type" class="">Supplier</label>
			<select class="mb-2 form-control" name="supplier_name" id="supplier_name" required> 
			   <option value=""></option>  
			 @foreach($supplier as $supliertype_data)
			   <option value="{{$supliertype_data->id}}">{{$supliertype_data->supplier_code}} - {{$supliertype_data->supplier_name}}</option>  
             @endforeach
		    </select>
	    </div>     <!--position-relative form-group-->
	   </div>	   
	 
	  <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Requisition Date:</label>
		  <input readonly  type="" id="requisition_date" value="{{$get_requisition_header->requisition_date}}" name="requisition_date" class="form-control" autocomplete="off"  >
		  <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required>
		   <input  maxlength="120" name="discount_applied_on" id="discount_applied_on"  type="hidden" class="form-control" value="{{Session::get('discount_applied_on')}}" autocomplete="off" required>
	    </div>     <!--position-relative form-group-->
	  </div>	
	    
		 <div class="col-md-4">
		<div class="position-relative form-group">		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Department
		   </label>		   
		   	 <input readonly  type="" id="" value="{{$get_requisition_header->department_code}} - {{$get_requisition_header->names}}" name="" class="form-control" autocomplete="off">
			 <input readonly  type="hidden" id="department" value="{{$get_requisition_header->department}}" name="department" class="form-control" autocomplete="off">
		</div>       <!--position-relative form-group-->
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Cost Center
		   </label>		   
		   	 <input readonly  type="" id="" value="{{$get_requisition_header->cost_center_code}} - {{$get_requisition_header->cost_center_name}}" name="" class="form-control" autocomplete="off">
			 <input readonly  type="hidden" id="cost_center" value="{{$get_requisition_header->cost_center}}" name="cost_center" class="form-control" autocomplete="off">
		</div>       <!--position-relative form-group-->
	   </div> 

	    <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Required Date:</label>
	     <input readonly  type="" id="required_date" value="{{$get_requisition_header->required_date}}" name="required_date" class="form-control" autocomplete="off"  >
	    </div>     <!--position-relative form-group-->
	  </div>	

	  <div class="col-md-4">
		<div class="position-relative form-group">		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Warehouse
		   </label>		   
		    <input readonly  type="" id="warehouse_name" value="{{$get_requisition_header->warehouse_code}} - {{$get_requisition_header->warehouse_name}}" name="" class="form-control" autocomplete="off">
			 <input readonly  type="hidden" id="warehouse" value="{{$get_requisition_header->warehouse_id}}" name="warehouse" class="form-control" autocomplete="off">
		</div>       <!--position-relative form-group-->
	   </div> 
	    @if($get_requisition_header->department=='1')
		 <div class="col-md-4" >
		  <div class="position-relative form-group">		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Project</label>		   
		       <input readonly  type="" id="" value="{{$get_requisition_header->project_no}} - {{$get_requisition_header->project_description}}" name="" class="form-control" autocomplete="off">
			    <input readonly  type="hidden" id="project_master" value="{{$get_requisition_header->project_master}}" name="project_master" class="form-control" autocomplete="off">
	       	</div>       <!--position-relative form-group-->
	     </div> 	   
	    @endif   
  
	   <div class="col-md-4 ">
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2"  for="comment" class="">Remark</label>		 
		   <input readonly autocomplete="off" maxlength="200" name="comment" id="comment"  type="text" class="form-control" value="{{$get_requisition_header->remark}}"  >
		   <input autocomplete="off" value="{{$get_requisition_header->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control gross_amount_totali">
			<input autocomplete="off" value="{{$get_requisition_header->total_vat}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control vat_amount_totali">
			<input autocomplete="off" value="{{$get_requisition_header->total_invoice_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control invoice_amount_totali">		  
		</div>     <!--position-relative form-group--> 
	   </div> 
	  <input  maxlength="120"  name="pricing_plan_applied" id="pricing_plan_applied"  type="hidden" class="form-control" value="" autocomplete="off" required>
		 <!--   END TO P REQUISITION SELECT BASE -->
		 @else	  
	  <input  maxlength="120"  name="pricing_plan_applied" id="pricing_plan_applied"  type="hidden" class="form-control" value="" autocomplete="off" required>

	  <div class="col-md-4" style="" id="">
		<div class="position-relative form-group"  id="">
		  <label  class="font-weight-bold ml-2" for="" class="">PR Number</label>
			<select class="mb-2 form-control" name="p_rquisition_no" id="p_rquisition_no" > 
			   <option value=""></option>  
			  @foreach($get_requisition as $get_requisitions)
			   <option value="{{$get_requisitions->id}}">{{$get_requisitions->purchase_requisition_number}} </option>  
             @endforeach			 
		    </select>
	    </div>     <!--position-relative form-group-->
	   </div>
 
	   <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> RFQ Number:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="text" id="purchase_no" name="purchase_no" class="form-control" value="{{$last_code1}}" autocomplete="off" readonly >
	    </div>     <!--position-relative form-group-->
	  </div> 
	   
	  <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> RFQ Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="date" id="p_order_date" name="p_order_date" class="form-control" autocomplete="off"  >
	    </div>     <!--position-relative form-group-->
	  </div>	 
	    
    	  @endif	  
<!--  add row -->

	 @if(request()->route('flag')=='1') 
	 <section>       
	  <div class="panel panel-footer">
	  <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}" alt="Elite SoftLab" width="120" height="50">	 
       <table class="table table-bordered users " id="myTable" style="width: 102%;">
        <thead>
         <tr>		 
		   <th id="mt" style="min-width:700px; text-align: center;">Material</th>
		   <th  id="um" style="min-width: 110px; text-align: center;">UOM</th>
		   <th  id="qt" style="min-width:120px; text-align: center;">PR Qty</th>
		   <th style="min-width:80px; text-align: center;">Unit Price</th> 
		   <th style="text-align: center; min-width:90px;">Lead Time</th>  
		  
		   <th style="min-width: 80px; text-align: center;">Total</th>     
		   <th id="del"></th>       
		 </tr>
	    </thead>							 
		<tbody id="dynmic_row">
		@foreach($get_requisition_details as $key=> $details)
		        @php
				  $altpacksize1=$details->base_qty/$details->purchase_qty;
				@endphp
		 <tr id="row_{{$key}}">
		  <td style="" id="mitem_{{$key}}" > 
		   <select placeholder="{{$key}}" type="text" id="get_material_{{$key}}" name="material_names[]" class="form-control get_material" required="" disabled>
		     @foreach($material as $material_name)
			  <option {{$details->material_id==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}} </option>
			 @endforeach
		    </select>
			<input autocomplete="off" value="{{$details->material_id}}" type="hidden" name="material_name[]" class="form-control get_materials" >
		     <input autocomplete="off" value=""  id="get_brand_{{$key}}" type="hidden" name="brand[]" class="form-control brand">
			 <input autocomplete="off" value=""  id="get_material_category_{{$key}}" type="hidden" name="material_category[]" class="form-control material_category"> 
		  </td>
		  <?php 
	            $material_master2 = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN tbl_unit_of_measurement as t2 ON find_in_set(t2.id,t1.alt_uom) WHERE t1.`id`='.$details->material_id.'');
			  ?>

		  <td id="uitem_{{$key}}">
		   <select  id="uom_{{$key}}" name="uom[]" class="form-control get_uom"> 
		         @foreach($material_master2 as $uom_name)
				   <option {{$details->uom==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">{{$uom_name->unit_notation}}
				   </option>  
				  @endforeach
		 </select> 
		  </td> 
		  <td id="qitem_{{$key}}"> 
		   <input autocomplete="off" value="{{$details->purchase_qty}}"  id="qty_{{$key}}" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   <input autocomplete="off" id="rowm_{{$key}}" type="hidden" name="rowm[]" value="0" class="form-control rowm" required>		   
		   <input autocomplete="off" id="is_greatter_qty_{{$key}}" type="hidden" name="is_greatter_qty[]" value="0" class="form-control is_greatter_qty">
		  </td>
		  <td id="pitem_{{$key}}">
		   
		   <input autocomplete="off" value=""  id="price_{{$key}}" type="text" name="price[]" class="form-control price" required=""> 
		   <input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
		   <input autocomplete="off" value="{{$altpacksize1}}"  id="begpacking_size_{{$key}}" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
		  </td>
		  <td id="ditem_{{$key}}">
		  
		   <input autocomplete="off" value=""  id="discount_{{$key}}" type="date" name="discount[]" class="form-control discount"> 
		   <input value="{{$details->discount_id}}" id="discount_id{{$key}}" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off">
			<input value="" id="discount_type{{$key}}" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off">
		  <input autocomplete="off" value=""  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" required=""> 
		   <input autocomplete="off" value=""  id="isvat_{{$key}}" type="hidden" name="isvat[]" class="form-control isvat" required=""> 
		  <input autocomplete="off" value=""  id="excise_{{$key}}" type="hidden" name="excise[]" class="form-control excise"> 
		   <input value="" readonly id="isexcise_{{$key}}" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off">
		  </td>
		  <td id="titem_{{$key}}">
		   <label   class="ltotal font-weight-bold" id="ltotal_{{$key}}" for="comment" > </label>
			<input autocomplete="off" value=""  id="total_{{$key}}" type="hidden" name="total[]" class="form-control total">
			<input value="" id="gross_{{$key}}" type="hidden" name="gross[]" class="form-control gross">
			<input autocomplete="off" value="" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="excise_totali" type="hidden" name="excise_totali" class="form-control ">
			<input autocomplete="off" value="" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="discount_amount_totali" type="hidden" name="discount_amount_totali" class="form-control ">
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
			 
	  <div class="container " style="width: 100%;">
    
	   <table class="table  table-bordered float-right" style="width: 30%;">
   
		@php
		$space=" ";
		@endphp
        <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Basic Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span class="font-weight-bold ml-1 float-right" id="gross_amount_total">0.00</span>
			</td> 
        </tr>
        <tr>
            <td class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">VAT Amount:{{$space}} ({{$login_user->currency_notation}} )</strong>
			</td>
            <td id="" class="bg-white font-weight-bold" style="width: 20%;">   
 			 <span class="font-weight-bold ml-1 float-right"  id="vat_amount_total">0.00 </span>
			</td>
        </tr>
	 
        <tr>
            <td class="bg-faded " style=" background-color: #dfe2e8;">
			 <strong class="float-left">Excise:{{$space}}({{$login_user->currency_notation}} )</strong>
			</td>
            <td id="" class="bg-white font-weight-bold" style="width: 20%;">
			 <span class="font-weight-bold ml-1 float-right" id="excise_total">0.00</span>
			</td> 
        </tr>
		
        <tr>
            <td class="bg-faded" style="width:35%; background-color: #dfe2e8;">
			 <strong class="float-left">Order Value:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="bg-white font-weight-bold" style="width: 20%;"> 
			 <span class="font-weight-bold ml-1 float-right" id="invoice_amount_total">0.00 </span>
			</td>
        </tr>
       </table>

		@else
         <section> 
      
	  <div class="panel panel-footer "  >
	  <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">	 
       <table class="table table-bordered users " id="myTable" style="width: 102%;">
        <thead>
         <tr>
		 
		   <th id="mt" style="min-width:700px; text-align: center;">Material</th>
		   <th  id="um" style="min-width: 110px; text-align: center;">UOM</th>
		   <th  id="qt" style="min-width:120px; text-align: center;">PR Qty</th>
		   <th style="min-width:80px; text-align: center;">Unit Price</th> 
		   <th style="min-width:90px; text-align: center;">Lead Time</th> 
		   <th style="min-width: 80px; text-align: center;">Total</th>     
		   <th id="del"></th>       
		 </tr>
	    </thead>
							 
		<tbody id="dynmic_row">
		 <tr id="row_0">
		  <td style="" id="mitem_0" > 
		   
		   <select type="text" id="get_material_0" name="material_name[]" class="form-control get_material" required="" >
		    <option></option>
		  
		    </select>

		     <input autocomplete="off" value=""  id="get_brand_0" type="hidden" name="brand[]" class="form-control brand">
			 <input autocomplete="off" value=""  id="get_material_category_0" type="hidden" name="material_category[]" class="form-control material_category"> 

		  </td>
		  <td id="uitem_0">
		   <select  id="uom_0" name="uom[]" class="form-control get_uom"> 
		    <option value=""></option> </select> 
		  </td> 
		  <td id="qitem_0"> 
		   <input autocomplete="off" value=""  id="qty_0" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   <input autocomplete="off" id="rowm_0" type="hidden" name="rowm[]" value="0" class="form-control rowm" required>
		   
		   <input autocomplete="off" id="is_greatter_qty_0" type="hidden" name="is_greatter_qty[]" value="0" class="form-control is_greatter_qty">
		  </td>
		  <td id="pitem_0">
		
		   <input autocomplete="off" value=""  id="price_0" type="text" name="price[]" class="form-control price" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> 

		   <input autocomplete="off" value=""  id="packing_size_0" type="hidden" name="packing_size[]" class="form-control packing_size">
		   <input autocomplete="off" value=""  id="begpacking_size_0" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
		  </td>     
		  
		  
		  <td id="naitem_0">
		   
		   <input autocomplete="off" value=""  id="excise_0" type="date" name="excise[]" class="form-control excise"> 
		   <input value="0" readonly id="isexcise_0" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off">
		  </td>
		  <td id="titem_0">
		   <label   class="ltotal font-weight-bold" id="ltotal_0" for="comment" >     </label>
			<input autocomplete="off" value=""  id="total_0" type="hidden" name="total[]" class="form-control total">
			<input value="" id="gross_0" type="hidden" name="gross[]" class="form-control gross">
			<input autocomplete="off" value="" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="excise_totali" type="hidden" name="excise_totali" class="form-control ">
			<input autocomplete="off" value="" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="discount_amount_totali" type="hidden" name="discount_amount_totali" class="form-control ">
		  </td>
									
		  <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
		 </tr> 
		</tbody> 
       </table>
		<td>
			<!-- <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button> -->
		</td>
      </div>
        </section>
		<!--<input autocomplete="off" value="0" id="check_stock_availbility" type="hidden" name="check_stock_availbility" class="form-control ">-->
<!--  End add row -->	

	  <div class="container " style="width: 100%;">
    
	   <table class="table  table-bordered float-right" style="width: 30%;">
   
		@php
		$space=" ";
		@endphp
        <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Basic Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span  class="font-weight-bold ml-1 float-right" id="gross_amount_total">0.00</span>
			</td> 
        </tr>
        <tr>
            <td class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">VAT Amount:{{$space}} ({{$login_user->currency_notation}} )</strong>
			</td>
            <td id="" class="bg-white font-weight-bold" style="width: 20%;">   
 			 <span class="font-weight-bold ml-1 float-right"  id="vat_amount_total">0.00 </span>
			</td>
        </tr>
	 
        <tr>
            <td class="bg-faded " style=" background-color: #dfe2e8;">
			 <strong class="float-left">Excise:{{$space}}({{$login_user->currency_notation}} )</strong>
			</td>
            <td id="" class="bg-white font-weight-bold" style="width: 20%;">
			 <span class="font-weight-bold ml-1 float-right" id="excise_total">0.00</span>
			</td> 
        </tr>
		
        <tr>
            <td class="bg-faded" style="width:35%; background-color: #dfe2e8;">
			 <strong class="float-left">Order Value:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="bg-white font-weight-bold" style="width: 20%;"> 
			 <span class="font-weight-bold ml-1 float-right" id="invoice_amount_total">0.00 </span>
			</td>
        </tr>
       </table>

	   @endif
					<br><br><br><br><br><br>
					<br><br><br><br><br><br>
	
	  

	  <div class="row ">
       <div class="col-md-5 ml-5">
	   </div>
		<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		<a href="{{route('purchase_quotation_list')}}" class="mt-3 btn btn-danger ml-2  btn-lg">Cancel</a> 
		
	   </div>     <!--row--> 
	  </div>         <!--container--> 
	 </form>
	 </div>     <!--card-body--> 
	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 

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
	   });

    $('.get_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#supplier_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#supplier_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#purchase_reference').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#p_rquisition_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
	      
     $("#purchase_reference").change(function(){
		 
	  var purchase_reference = jq('#purchase_reference').val();
	    if(purchase_reference==1)
		{ 
			$("#project_show").show(); 
			$("#order_type_hide").hide();
		    $("#warehouse_hide").hide();
		    $("#delivery_date_hide").hide();
		    $("#remark_hide").hide();
			}
			else{
			$("#project_show").hide(); 
			$("#order_type_hide").show();
			$("#warehouse_hide").show();
			$("#delivery_date_hide").show();
			$("#remark_hide").show();
				
			}
			
		});

		 $("#p_rquisition_no").change(function(){
			var p_rquisition_no = jq('#p_rquisition_no').val();			 
			//var purchase_reference = jq('#purchase_reference').val();
				
				if(p_rquisition_no!='')
				{ 
					var flag = 1 ; 
					location.replace("{{ URL('purchase_quatation/') }}"+"/"+p_rquisition_no+"/"+flag);					
				}
				 			
			});  

    
	 
 });
<!--row calculation-->

jq('tbody').delegate('.quantity,.price','keyup',function(){
  $('#submit').prop('disabled', true);

}) 
		
	var flag_details_parts = jq('#flag_details_parts').val();
	 if(flag_details_parts=='1') {
	 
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
	
<!--getting material of first row-->		
	$('.get_material').change(function(){
		var inc1= jq(this).attr('placeholder');	
		var dist_id=0;
	    var material_id1 =  jq('#get_material_'+inc1+'').val();
		//alert(material_id1);
	    var distributor_id =  jq('#distributor').val();
     if(!distributor_id=='')
	  {
		dist_id=distributor_id;
	  }
	    
	   var row=0; 
	   reset_value1(inc1);
			 calculate(); 
	   get_material_details(material_id1,inc1);
	   is_vat(material_id1,inc1);
	   is_excise(material_id1,inc1);
	   
	   setTimeout(function(){
			   var uom_id =  jq('#uom_'+inc1+'').val();     
			   get_material_price(uom_id,material_id1,inc1, );
			   get_material_alt_packing_size(uom_id,material_id1,inc1);
	   
			}, 1000);
     });

<!--getting material of first row-->
		 
	 jq('#uom_'+inc1+'').change(function(){
	    	var dist_id=0;
		    var row=0;
		    var uom_id =  jq('#uom_'+inc1+'').val();
            var material_id =  jq('#get_material_'+inc1+'').val();
			var distributor_id =  jq('#distributor').val();
			if(!distributor_id=='')
			 {
				dist_id=distributor_id;
			 } 
			reset_value1(inc1);
			calculate(); 
		   get_material_price(uom_id,material_id,inc1,dist_id);
		   get_material_alt_packing_size(uom_id,material_id,inc1);
		   
		 });
	
    function addRow(value)
     {
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""><input autocomplete="off" value=""  id="get_brand_'+value+'" type="hidden" name="brand[]" class="form-control brand"><input autocomplete="off" value=""  id="get_material_category_'+value+'" type="hidden" name="material_category[]" class="form-control material_category"></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control get_uom"><option value=""></option></select> </td>'+
		
        '<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+		
		
        '<td><input  type="text" value="" id="price_'+value+'" name="price[]" class="form-control price"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"> </td>'+
		
        ' <td id="ditem_'+value+'"><input type="date" value="" id="discount_'+value+'" name="discount[]" class="form-control discount"><input value="" id="discount_id'+value+'" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off"><input value="" id="discount_type'+value+'" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off"><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required=""> <input autocomplete="off" readonly type="hidden" value="0" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""><input autocomplete="off" value=""  id="excise_'+value+'" type="hidden" name="excise[]" class="form-control excise"> <input value="0" readonly id="isexcise_'+value+'" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off"></td>'+
		
        ' <td id="titem_'+value+'"><label    class="ltotal font-weight-bold" id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross"></td>'+
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);
		
		<!--getting material name-->   
	     
           get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				  var dist_id=0;
		          var material_id =  jq('#get_material_'+value+'').val();
				  //alert("second");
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
				 document.getElementById('prices_'+row+'').value =price_result[0];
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
				
		     //   document.getElementById('ldiscount_'+row+'').innerHTML=''
		        document.getElementById('ltotal_'+row+'').innerHTML='';
			//	document.getElementById('lprice_'+row+'').innerHTML='';
			//	document.getElementById('lexcise_'+row+'').innerHTML='';
		    //    document.getElementById('lvat_'+row+'').innerHTML='';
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

	// var purchase_reference=$('#purchase_reference').val();
	 var p_rquisition_no=$('#p_rquisition_no').val();
	 var supplier_name=$('#supplier_name').val();
	 var requisition_date=$('#requisition_date').val();
	 var department=$('#department').val();
	 var cost_center=$('#cost_center').val();
	 var required_date=$('#required_date').val();
	 var project_ma=$('#project_master').val();
	 
	 var project_master=$('#project_master').val();
	 
	 var purchase_no=$('#purchase_no').val();
	// var order_type=$('#order_type').val();
	 var p_order_date=$('#p_order_date').val();
	 var distributor=$('#distributor').val();
	 var pricing_plan_applied=$('#pricing_plan_applied').val();
	 var warehouse=$('#warehouse').val();
	// var delivery_date=$('#delivery_date').val();
	 var comment=$('#comment').val();
	// var supplier_add=$('#supplier_add').val();
	// var payment_term=$('#payment_term').val();
	 var gross_amount_totali=$('#gross_amount_totali').val();
	 var price_amount_totali=$('#price_amount_totali').val();
	 var vat_amount_totali=$('#vat_amount_totali').val();
	 var excise_totali=$('#excise_totali').val();
	 var invoice_amount_totali=$('#invoice_amount_totali').val();
	 var discount_amount_totali=$('#discount_amount_totali').val();

	 $.each($(".get_material"), function() {

		 get_material.push($(this).val()); 
	 });

	 $.each($(".get_uom"), function() {

		uom.push($(this).val()); 
	 });

	 $.each($(".quantity"), function() {

		 quantity.push($(this).val()); 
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
	 
 
			 $('#submit').attr('disabled',true); 
			 let formData = new FormData();

			// formData.append("purchase_reference", purchase_reference); 
			 formData.append("p_rquisition_no", p_rquisition_no); 
			// formData.append("supplier_namea", supplier_namea); 
			 formData.append("requisition_date", requisition_date); 
			 formData.append("department", department); 
			 formData.append("cost_center", cost_center); 
			 formData.append("required_date", required_date); 
			 formData.append("project_master", project_master); 
			 formData.append("purchase_no", purchase_no); 
			// formData.append("order_type", order_type); 
			 formData.append("p_order_date", p_order_date); 
			 formData.append("distributor", distributor); 
			 formData.append("pricing_plan_applied", pricing_plan_applied); 
			 formData.append("warehouse", warehouse);  
			// formData.append("delivery_date", delivery_date); 
			 formData.append("comment", comment); 
			 formData.append("supplier_name", supplier_name);
			// formData.append("payment_term", payment_term);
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
			 formData.append("load_time", discount); 
			 formData.append("discount_id", discount_id); 
			 formData.append("vat", vat); 
			 formData.append("excise", excise); 
			 formData.append("total", total); 
			 formData.append("gross", gross); 
			  
			 $.ajaxSetup({
			 headers: {
			 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			 }
			 });

	   $.ajax({
		   
			 url:"{{route('purchase_store_quatation')}}",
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
								   location.replace("{{ URL('purchase_quotation_list/') }}");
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
		    calculate();
         }
   }			

	}
	else{

		
	jq('tbody').delegate('.quantity,.price','focusout',function(){
		jq('#img').show();
		$('.loadering').show();
		var gst=0;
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
		}else{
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
		  

	

	
		setTimeout(function(){
            
          var discount_value=tr.find('.discount').val();
		  var discount_type=tr.find('.discount_type').val();
	      
          if(discount_applied_on==2)
		    {
				if(discount_type==1){
					
                     var final_total=  discount_value*total/100;
                     total=total-final_total;
					  
                   }else if(discount_type==2){
                         var final_total=  discount_value;
                         total=total-final_total;
                     }

                    if(final_total){
						var ldiscount =  final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");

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
		/* 	else if(discount_applied_on==1)
			{
               if(discount_type==1){
						var final_total=  discount_value*total/100;
				    	var dtotal=total-final_total;
				  }else if(discount_type==2){
                      var final_total=  discount_value;
					  var dtotal=total-final_total;

			     }

			     if(final_total){
						var ldiscount =  final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");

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
		
		
		 /*  var vat_value1 = vat.toLocaleString(
	      undefined, 
	      { minimumFractionDigits: 2 }
	      ); */
		  var vat_value1 = vat.toFixed(
    2 );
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
			 if(order_type=='1'){
				
				tr.find('.packing_size').val(actual_alt_packing_size);
			}
			 else{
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

	/* 		  var net_total_value = fnet_total.toFixed(
    2 ); */
		    document.getElementById("excise_total").innerHTML  = net_total_value;
		    document.getElementById("excise_totali").value = fnet_total;
			// final_total+=fnet_total;
   
		}, 200);
				
<!-- vat total-->
		setTimeout(function(){
                        
		   jq('.vat').each(function() {
		   var vat_total=jq(this).val()-0;
		   fvat+=vat_total;
	        });
/* 			var vat_value = fvat.toFixed(
    2 ); */
		 var vat_value = fvat.toLocaleString(

			 undefined, 
			 { minimumFractionDigits: 2 }
			  ); 
		   document.getElementById("vat_amount_total").innerHTML  = vat_value;
		   document.getElementById("vat_amount_totali").value = fvat;
		//    final_total+=fvat;
   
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
				   	/* var final_totalsss = final_total.toFixed(2);  */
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
	var i=0;
    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	
<!--getting material of first row-->		
	$('#get_material_0').change(function(){
		var dist_id=0;
	 var material_id1 =  jq('#get_material_0').val();
	 var distributor_id =  jq('#distributor').val();
     if(!distributor_id=='')
	 {
		dist_id=distributor_id;
	 }
	    
	   var row=0; 
	   reset_value1(row);
			 calculate(); 
	   get_material_details(material_id1,row);
	   is_vat(material_id1,row);
	   is_excise(material_id1,row);
	   
	   setTimeout(function(){
			   var uom_id =  jq('#uom_0').val();     
			   get_material_price(uom_id,material_id1,row, );
			   get_material_alt_packing_size(uom_id,material_id1,row);
	   
			}, 1000);
     });
<!--getting material of first row-->
		 
	 jq('#uom_0').change(function(){
	    	var dist_id=0;
		    var row=0;
		    var uom_id =  jq('#uom_0').val();
            var material_id =  jq('#get_material_0').val();
			var distributor_id =  jq('#distributor').val();
			if(!distributor_id=='')
			{
				dist_id=distributor_id;
			} 
			 reset_value1(row);
			 calculate(); 
		   get_material_price(uom_id,material_id,row,dist_id);
		   get_material_alt_packing_size(uom_id,material_id,row);
		   
		 });
	
    function addRow(value)
    {
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""><input autocomplete="off" value=""  id="get_brand_'+value+'" type="hidden" name="brand[]" class="form-control brand"><input autocomplete="off" value=""  id="get_material_category_'+value+'" type="hidden" name="material_category[]" class="form-control material_category"></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control get_uom"><option value=""></option></select> </td>'+
		
        '<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+
		
		
        '<td> <input  type="text" value="" id="price_'+value+'" name="price[]" class="form-control price" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"> </td>'+
		
        ' <td id="ditem_'+value+'"><label    class="ldiscount font-weight-bold ml-4 " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount"><input value="" id="discount_id'+value+'" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off"><input value="" id="discount_type'+value+'" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off"></td>'+
		
		
		'<td id="vitem_'+value+'"><label  class="lvat font-weight-bold" id="lvat_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required=""> <input autocomplete="off" readonly type="hidden" value="0" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+
		
        '<td id="naitem_'+value+'"><label  class="lexcise font-weight-bold" id="lexcise_'+value+'" for="comment">     </label><input autocomplete="off" value=""  id="excise_'+value+'" type="hidden" name="excise[]" class="form-control excise"> <input value="0" readonly id="isexcise_'+value+'" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off"></td>'+
		
        ' <td id="titem_'+value+'"><label    class="ltotal font-weight-bold" id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross"></td>'+
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);
		
		<!--getting material name-->   
	 	   get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				var dist_id=0;
		       var material_id =  jq('#get_material_'+value+'').val();
			   var distributor_id =  jq('#distributor').val();
				if(!distributor_id=='')
				{
					dist_id=distributor_id;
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
			   var distributor_id =  0;
				if(!distributor_id=='')
				{
					dist_id=0;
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
		//alert(material_id1);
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

	// var purchase_reference=$('#purchase_reference').val();
	 var p_rquisition_no=$('#p_rquisition_no').val();
	 var supplier_name=$('#supplier_name').val();
	 var requisition_date=$('#requisition_date').val();
	 var department=$('#department').val();
	 var cost_center=$('#cost_center').val();
	 var required_date=$('#required_date').val();
	 var project_master=$('#project_master').val();
	 var purchase_no=$('#purchase_no').val();
	// var order_type=$('#order_type').val();
//	 var p_order_date=$('#p_order_date').val();
	 var distributor=$('#distributor').val();
	 var pricing_plan_applied=$('#pricing_plan_applied').val();
	 var warehouse=$('#warehouse').val();
	// var delivery_date=$('#delivery_date').val();
	 var comment=$('#comment').val();
	// var supplier_add=$('#supplier_add').val();
	// var payment_term=$('#payment_term').val();
	 var gross_amount_totali=$('#gross_amount_totali').val();
	 var price_amount_totali=$('#price_amount_totali').val();
	 var vat_amount_totali=$('#vat_amount_totali').val();
	 var excise_totali=$('#excise_totali').val();
	 var invoice_amount_totali=$('#invoice_amount_totali').val();
	 var discount_amount_totali=$('#discount_amount_totali').val();

	 $.each($(".get_material"), function() {

		 get_material.push($(this).val()); 
	 });

	 $.each($(".get_uom"), function() {

		uom.push($(this).val()); 
	 });

	 $.each($(".quantity"), function() {

		 quantity.push($(this).val()); 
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
	 
 
			 $('#submit').attr('disabled',true); 
			 let formData = new FormData();

			 
			 formData.append("p_rquisition_no", p_rquisition_no); 
			// formData.append("supplier_namea", supplier_namea); 
			 formData.append("requisition_date", requisition_date); 
			 formData.append("department", department); 
			 formData.append("cost_center", cost_center); 
			 formData.append("required_date", required_date); 
			 formData.append("project_master", project_master); 
			 formData.append("purchase_no", purchase_no); 
			 
			 formData.append("p_order_date", p_order_date); 
			 formData.append("distributor", distributor); 
			 formData.append("pricing_plan_applied", pricing_plan_applied); 
			 formData.append("warehouse", warehouse);  
			 
			 formData.append("comment", comment); 
			 formData.append("supplier_name", supplier_name);
			 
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
			 formData.append("load_time", discount); 
			 formData.append("discount_id", discount_id); 
			 formData.append("vat", vat); 
			 formData.append("excise", excise); 
			 formData.append("total", total); 
			 formData.append("gross", gross); 
			  
			 $.ajaxSetup({
			 headers: {
			 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			 }
			 });

	   $.ajax({
		   
			 url:"{{route('purchase_store_quatation')}}",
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
								   location.replace("{{ URL('purchase_quotation_list/') }}");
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
			 return false;

});

<!-- Deleting row-->
  function deleteRow(r,row) {
	$('#submit').prop('disabled', true);	
	$('.loadering').show();
	 
        if(row==0){
            			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
		$('.loadering').hide();
		$('#submit').prop('disabled', false);	

        }
		else{
	 		var i = r.parentNode.parentNode.rowIndex;
            document.getElementById("myTable").deleteRow(i);
			
       calculate();
    
		}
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
	width:600px !important;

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

	

