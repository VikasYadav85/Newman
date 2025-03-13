@include('theme_layout/header')
@include('theme_layout/nav')


<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
     <div>  
	        {{ request()->route('id') ? 'Edit ' : 'Add '}} Sales Order 
     </div>
    </div> <!-- end page title heading -->
           
    <div class="page-title-actions">
     <div class="d-inline-block dropdown">
	   <a href="{{route('sales_order_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		<i class="fa fa-arrow-left fa-w-20 text-white"></i> Back
	   </a>
     </div>
    </div> <!-- end page title action -->  
   </div> <!-- end page title wrapper -->
  </div>  <!-- end page app title -->            
		
		
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <h5 class="card-title"></h5>
		<form id="material_form" class="" action="{{ route('sales_order_store') }}" method="post">
		 {{ csrf_field() }}
	  <div class="form-group row">
	  <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold mb-2" for="customer_type" class="">Order Type</label>
		     <input  maxlength="120"  name="pricing_plan_applied" id="pricing_plan_applied"  type="hidden" class="form-control" value="{{$order_data->pricing_plan_id}}" autocomplete="off" required>
		    <input  maxlength="120" name="discount_applied_on" id="discount_applied_on"  type="hidden" class="form-control" value="{{Session::get('discount_applied_on')}}" autocomplete="off" required>
		 
		     <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required>
			<select  class="mb-2 form-control" name="order_type"  id="order_type" required disabled> 
			<option  value=""></option>
			<option {{$order_data->order_type_id==1 ? 'selected' : ''}} value="1" >Sales Order</option>	
			<option {{$order_data->order_type_id==2 ? 'selected' : ''}} value="2" >Return Order</option>	
			</select>
			<input  maxlength="120" name="order_type" id="order_type" type="hidden" class="form-control" value="{{$order_data->order_type_id}}" autocomplete="off" required>
		  </div>      <!--form-group row-->
		</div>    <!--position-relative form-group-->
	    
					
	   <div class="col-md-4">
		<div class="position-relative form-group"  id="distribution_type1">
		 
			<label  class="font-weight-bold mb-2" for="distribution_type" class="">Customer Type:</label>
		    <select disabled class="mb-2 form-control" name="distribution_type" id="distribution_type" required> 
			<option {{$order_data->customer_type==$order_data->customer_type ? 'selected' : ''}} value="{{$order_data->customer_type}}" >{{$order_data->customer_type_name}}</option>	
			 		
            </select>
		 </div>      <!--position-relative form-group-->
	   </div> 
	  
	   <div class="col-md-4">
	   <div class="position-relative form-group">
		<label class="font-weight-bold ml-2"  for="comment" class="">Order Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input required maxlength="100" name="" id=""  type="text" class="form-control" value="{{$order_data->company_order_number}}" autocomplete="off" readonly>
		</div>       <!--position-relative form-group-->
	  </div>	
	  
	  <div class="col-md-4">
	   <div class="position-relative form-group">
		<label class="font-weight-bold ml-2"  for="comment" class="">Order Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input required maxlength="100" name="company_order_date" id="company_order_date"  type="date" class="form-control" value="{{$order_data->company_order_date}}" autocomplete="off" >
		</div>       <!--position-relative form-group-->
	  </div>	
	  	
	  
	 	@if($order_data->customer_type==2)
		 
		 <div class="col-md-4">
		  <div class="position-relative form-group" id="customer_div">
		     <label  class="font-weight-bold mb-2" for="customer_type" class="">Distributor:</label>
		     <select disabled class="mb-2 form-control" name="customer_id"  required>
              <option selected value="{{$distributer->cst_id}}" >{{$distributer->customer_code}} - {{ucfirst($distributer->customer_name)}}</option>  </select>
		   </div>    <!--form-group row-->
		 </div>     <!--position-relative form-group-->
	  
		@endif
		 
	   <div class="col-md-4">
		<div class="position-relative form-group" id="customer_div">
		   <label  class="font-weight-bold mb-2" for="customer_type" class="">Customer:</label>
		   <select disabled class="mb-2 form-control" name="customer_id" id= required>
            <option selected value="{{$order_data->id}}" >{{ $order_data->customer_code}} - {{ucfirst($order_data->cust_name)}}</option>  </select>
		   <input  maxlength="120" name="order_type1" id="customer_add" type="hidden" class="form-control" value="{{$order_data->customer_id}}" autocomplete="off" >
		  <input  maxlength="120" name="order_type1" id="distribution_type" type="hidden" class="form-control" value="{{$order_data->customer_type}}" autocomplete="off" >
          </div>    <!--form-group row-->
		</div>     <!--position-relative form-group-->
	 
											
	   <div class="col-md-4">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold mb-2" for="customer_type" class="">
			 Warehouse:
			</label>
		   <select disabled class="mb-2 form-control" name="warehouse" required> 
			<option selected value="{{$order_data->id}}" >{{$warehouse->warehouse_code}} - {{ucfirst($warehouse->warehouse_name)}}</option> 
			</select>
		   </div>  <!--form-group row-->
		</div>    <!--position-relative form-group-->
	   
 
       <div class="col-md-4">
		<div class="position-relative form-group">
		   <label class="font-weight-bold mb-2"  for="" class="">Tin No.</label>
		    <input  maxlength="120" readonly name="tin_no" id="tin_no"  type="text" class="form-control" value="{{$order_data->tin_no}}" autocomplete="off" required>
			<input name="tin_no" id="tin_no1"  type="hidden" class="form-control" value=""  required onkeypress="return this.value.length < 15;" oninput="if(this.value.length>=15) { this.value = this.value.slice(0,15); }" autocomplete="off"/>
			<input  maxlength="120" name="updated_id" id="updated_id" type="hidden" class="form-control" value="{{$order_data->id}}" autocomplete="off" required>
			<input  maxlength="120" name="order_type1" id="order_type1" type="hidden" class="form-control" value="{{$order_data->order_type_id}}" autocomplete="off" required>
		 </div>      <!--position-relative form-group-->
	   </div>
				
			@php 
			 $date = str_replace('/', '-', $order_data->delevary_date);
			 $newDate = date("Y-m-d", strtotime($date));
				   
			@endphp
				
	   <div class="col-md-4">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold" for="customer_type" class="">Delivery Date</label>
		    <input  disabled type="date" id="delevery_date" value="{{$order_data->delevary_date}}" name="delevery_date" placeholder="hello" class="form-control" autocomplete="off">
			<input  type="hidden" id="company_order_number" name="company_order_number" class="form-control" value="{{$order_data->company_order_number}}" autocomplete="off">
					
			<input  type="hidden" id="d_date" name="company_order_number1" class="form-control" value="{{$newDate}}" autocomplete="off">
		  
		 </div>      <!--form-group row-->
		</div>      <!--position-relative form-group-->
	   

		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold">Vat Calculation<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input maxlength="20" name="" id="" value="{{$order_data->vat_flag == 1 ? 'VAT' : 'Without VAT'}}"  type="text" class="form-control"  readonly>
		   <input  name="vat_flag" id="vat_flag"  type="hidden" class="form-control" value="{{$order_data->vat_flag}}"  required>
		 </div>  
	    </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		 
			<label class="font-weight-bold "  for="comment" class="">Remark</label>
		 
			<input disabled  name="comment" id="comment"  type="text" class="form-control" value="{{ucfirst($order_data->remark)}}" autocomplete="off" required>
		  </div>
		 </div>     <!--form-group row-->
		</div>     <!--position-relative form-group-->
	   
       <!--  add row -->
      <section>
		<!--for distributor-->
		@php
				
		$j='';
					
		@endphp
		
		@if($order_data->order_type_id==1)
      <div class="panel panel-footer" style="width: 100%;" >

	  <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab width="120" height="50">
       <table class="table table-bordered" id="myTable" style="width:100%; overflow-x: auto; ">
        <thead>
         <tr>
		 
		   <th style="min-width:357px; text-align: center;">Material </th>
		   <th style="min-width: 140px; text-align: center;">UOM</th>
		   <th style="min-width: 100px; text-align: center;">Qty</th>
		   <th style="min-width: 100px; text-align: center;">Unit Price</th> 
		   <th style="text-align: center;">Discount</th>
		   <!-- <th style="min-width: 120px; text-align: left;">Vat</th> -->
		   <th style="text-align: center;">Excise</th>
		   <th style="min-width: 120px; text-align: center;">Total</th>     
		   <th></th>      
		 </tr>
		</thead>
							
		<tbody id="dynmic_row">
		 @foreach($get_data_details as $key=> $details)
		 @php
		 $altpacksize1=$details->base_qty/$details->quantity;
		 @endphp	
		 <tr id="row_{{$key}}">
		  				
		  <td style="max-width:357px;" id="mitem_0" >
		  						  
		   <select placeholder="{{$key}}" type="text" id="get_material_{{$key}}" name="material_name[]" class="form-control mat material_sumo">
		   <option value=""></option>
		 			       
		 @foreach($material as $material_name)
		   <option {{$details->material_id==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}
		   </option>
		          
		 @endforeach
								
		   </select>
		   <input value="{{$key}}" id="increment" type="hidden" name="" class="form-control">

		        <input autocomplete="off" value="{{$details->brand_id}}"  id="get_brand_{{$key}}" type="hidden" name="brand[]" class="form-control brand">
			   <input autocomplete="off" value="{{$details->material_category_id}}"  id="get_material_category_{{$key}}" type="hidden" name="material_category[]" class="form-control material_category">
								
		  </td>
		  <?php 
            $material_master2 = DB::select('SELECT t2.id,t2.unit_notation,t2.uom_name FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, t1.alt_uom) WHERE t1.`id`='.$details->material_id.'');
		  ?>
								
		  <td id="uitem_{{$key}}" style="width: 10%;">
           <select placeholder="{{$key}}" id="uom_{{$key}}" name="uom[]" class="form-control uoms">
            @foreach($material_master2 as $uom_name)
									
		   <option {{$details->uom_id==$uom_name->id ? 'selected' : ''}}  value="{{$uom_name->id}}">
			{{$uom_name->unit_notation}}
		   </option> 
			@endforeach
		   </select>
		  </td>
									
		  <td id="qitem_{{$key}}">
			<input value="{{$details->quantity}}" id="orderqty_{{$key}}"  type="text" name="quantity[]" class="form-control quantity" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">

			<input autocomplete="off" id="orow_{{$key}}" type="hidden" name="rowm[]" value="{{$key}}" class="form-control orow" required>

		  </td>
									
		  <td id="pitem_{{$key}}">
			<label  style="text-align:center; max-width: 100px;"  class="lprice font-weight-bold ml-2 " id="lprice_{{$key}}" for="comment">   {{number_format($details->unite_price,2)}} 
			</label>
			
			<input  value="{{$details->unite_price}}"  id="price_{{$key}}" type="hidden" name="price[]" class="form-control price" autocomplete="off">
			
			<input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
			<input autocomplete="off" value="{{$altpacksize1}}"  id="begpacking_size_{{$key}}" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
									
		  </td>
			
		  <td id="ditem_{{$key}}">
			<label  style="max-width: 100px;" class="ldiscount font-weight-bold ml-2 " id="ldiscount_{{$key}}" for="comment">{{number_format($details->discount,2)}}</label>
			<input value="{{$details->discount}}"  id="discount_{{$key}}" type="hidden" name="discount[]" class="form-control discount" autocomplete="off">
			  <input value="{{$details->discount_id}}" id="discount_id{{$key}}" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off">
			  <input value="" id="discount_type{{$key}}" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off">
		  </td>
			 
		  <td id="eitem_{{$key}}">
			<label  class="lexcise font-weight-bold ml-2 " style="max-width: 100px;" id="lexcise_{{$key}}" for="comment">  {{number_format($details->excise,2)}} 
			</label>
		    <input value="{{$details->excise}}" readonly id="excise_{{$key}}" type="hidden" name="excise[]" class="form-control excise" autocomplete="off">
		    <input value="{{$details->material_excise}}" readonly id="isexcise_{{$key}}" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off">
		    <input value="{{$details->net_amount}}"  id="net_amount_{{$key}}" type="hidden" name="net_amount[]" class="form-control net_amount" autocomplete="off">
			<input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
			<input autocomplete="off" value="{{ Session::get('company_vat') }}"  id="isvat_{{$key}}" type="hidden" name="isvat[]" class="form-control isvat" required="">
		  </td> 
									
		  <td id="titem_{{$key}}" style="max-width: 132px;">
			<label   class="ltotal font-weight-bold ml-2 " style="max-width: 100px;" id="ltotal_{{$key}}" for="comment">  {{number_format($details->total,2)}}   </label>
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
             
      </div>
		  @else
	    <!--for return order-->		
          @php
		  $k='';
		  @endphp	
			 
	  <div id="return_table"  class="panel panel-footer" >
       <table class="table table-bordered" id="myTable1">
		<thead>
         <tr>
		  <th style="width:25%; text-align: center;">Material Name  </th>
		  <th style="width:10%; text-align: center;">UOM</th>
		  <th style="width:10%; text-align: center;">Qty</th>
		  <th style="width:10%; text-align: center;">Unit Price</th>
		  <th style="width:15%; text-align: center;">Return Type</th>
		  <th style="width:15%; text-align: center;">Return Reason</th>
		  <th style="width:15%; text-align: center;">Total</th>     
		  <th>Action</th>
		 </tr>
	    </thead>
							
		<tbody id="dynmic_row1">
		 @foreach($get_data_details as $key=> $details)
		 @php
		 $altpacksize1=$details->base_qty/$details->quantity;
		 
		 @endphp
		 <tr id="row_{{$key}}">
		  <td style="width: 15%;" id="mitem_0" >
		   <select placeholder="{{$key}}" type="text" id="orderget_material_{{$key}}" name="material_name1[]" class="form-control mat1 material_sumo">
		   <option value=""></option>
		 @foreach($material as $material_name)
		   <option {{$details->material_id==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}
		   </option>
		 @endforeach
		   </select>
		  </td>
							 
		  <?php 
	        $material_master2 = DB::select('SELECT t2.id, t2.uom_name FROM tbl_material_master as t1 LEFT JOIN tbl_unit_of_measurement as t2 ON find_in_set(t2.id,t1.alt_uom) WHERE t1.`id`='.$details->material_id.'');
		  ?>
							
		  <td id="uitem_{{$key}}" style="width: 10%;">
			<select  placeholder="{{$key}}" id="orderuom_{{$key}}" name="uom1[]" class="form-control oums1">
						      
			@foreach($material_master2 as $uom_name)
			<option {{$details->uom_id==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">
			  {{$uom_name->uom_name}}
			</option> 
			@endforeach
			</select>
						
		  </td>
							
		  <td id="qitem_{{$key}}">
			<input value="{{$details->quantity}}" id="qty_{{$key}}" type="text" name="quantity1[]" class="form-control quantity" autocomplete="off">
		  </td>
		  					
		  <td id="pitem_{{$key}}">
						
			<label style="text-align:center;" class="lprice font-weight-bold ml-2" id="orderlprice_{{$key}}" for="comment">  {{number_format($details->unite_price,2)}}  
			</label>
							
			<input  value="{{$details->unite_price}}"  id="orderprice_{{$key}}" type="hidden" name="price1[]" class="form-control price" autocomplete="off">
			<input autocomplete="off" value="{{$details->base_qty}}" id="opacking_size_{{$key}}" type="hidden" name="opacking_size[]" class="form-control opacking_size">
			<input autocomplete="off" value="{{$altpacksize1}}"  id="obegpacking_size_{{$key}}" type="hidden" name="obegpacking_size[]" class="form-control obegpacking_size">
		  </td>
							
		  <td style="width: 15%;" id="rtitem_{{$key}}"> 
							  
		    <select type="text" id="return_type_{{$key}}" name="return_type[]" class="form-control">
	        @if($details->return_type_id==1)									  
			<option selected value="1">Good Return</option>
			@else
			<option selected value="2">Bad Return</option>
			@endif
			</select>
		  </td>
							
		  <td style="width: 15%;" id="ritem_{{$key}}">
			<select type="text" id="resion_type_{{$key}}" name="resion[]" class="form-control"> 
			@foreach($reason as $details1)
			<option {{$details->resion_id == $details1->id ? 'selected' : '' }} value ="{{$details1->id}}"> {{$details1->reasion_type}}
			</option>
			@endforeach
			</select>
							
		  </td>
							
		  <td id="titem_{{$key}}">
			<label   class="ltotal font-weight-bold ml-2 " id="orderltotal_{{$key}}" for="comment"> 
			  	{{number_format($details->total,2)}}  
			</label>
			
			<input value="{{$details->total}}"  id="ototal_{{$key}}" type="hidden" name="total1[]" class="form-control total" autocomplete="off">
			<input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross1[]" class="form-control gross" autocomplete="off">
		  </td>
		  
		  <td>
			<button type="button" class="btn btn-danger font-weight-bold" onclick="deleteRow(this,{{$key}})">
			<i class="fa fa-trash" aria-hidden="true"></i>
			</button>
		  </td>
		 </tr>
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
		 <i class="fa fa-plus  text-white " aria-hidden="true" ></i> 
		  ADD
		 </button>
		</td>
      </div>     <!--panel panel-footer-->
	  
			 <!-- hidden fielde-->
      </section>
        
       @endif 
	   
        <input value="{{$get_data->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control" autocomplete="off">
			
	 		
		<input value="{{$get_data->total_vat}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control" autocomplete="off">
			
		<input value="{{$get_data->net_total_amount}}" id="net_amount_totali" type="hidden" name="net_amount_totali" class="form-control" autocomplete="off">
			
		<input value="{{$get_data->total_order_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control" autocomplete="off">

	 		
		<input value="{{$get_data->total_excise}}" id="excise_amount_totali" type="hidden" name="excise_amount_totali" class="form-control" autocomplete="off">

		<input value="{{$get_data->total_discount}}" id="discount_amount_totali" type="hidden" name="discount_amount_totali" class="form-control" autocomplete="off">
		
			<!--  End add row -->	      
            
	  <div class="full-width-box">
	   <table class="table auto-width-table  table-bordered float-right">
		   
		@php
		$space=" ";
		@endphp
		
		<tr>
		 <td  class="bg-faded text-left">
			<strong>Gross Amount:{{$space}} ({{$login_user->currency_notation}})</strong></td>
		 <td id="" class="font-weight-bold text-right">  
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
		   	<strong>Excise:{{$space}}({{$login_user->currency_notation}})</strong>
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

		<tr id="tr_net">
		 <td class="bg-faded text-left">
		   	<strong>Net Total:{{$space}}({{$login_user->currency_notation}})</strong>
		 </td>
		 <td id="" class="bg-white font-weight-bold text-right">  
		    <span class="font-weight-bold" id="net_amount_total">{{number_format($get_data->net_total_amount,2)}}</span>
		 </td>
		</tr>
					
		<tr>
		 <td class="bg-faded text-left">
		   	<strong>Order Value:{{$space}}({{$login_user->currency_notation}})</strong>
		 </td>
		 	            
		 <td id="" class="bg-white font-weight-bold text-right">  
		 	<span class="font-weight-bold" id="invoice_amount_total">{{number_format($get_data->total_order_value,2)}}</span>
		 </td>
		</tr>
	   </table>
	   </div>
       <center>
        <div class="col-md-5 ml-5"></div>
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
		<a href="{{route('sales_order_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>   
	  </center>
      </form>
     </div>     <!--card-body-->
    </div>     <!--main-card mb-3 card-->
   </div>    <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->
 </div>     <!--app-main__inner-->
                
@include('theme_layout/footer')
<script>
    var companyVat = {{ Session::get('company_vat') }};
</script>   
<script>

    var jq = $.noConflict();
   jq(document).ready(function(){
	$('#distribution_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('.material_sumo').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
		var vat_flag = $('#vat_flag').val();
		 $('#vat_flag_store').val(vat_flag);
		 
		if(vat_flag == '1') {
			$('#session_vat').val(companyVat);
		} else {
			$('#session_vat').val(0);
		}
		 

	var date12 =jq('#d_date').val();
		document.getElementById("delevery_date").value = ""+date12;
	
	$("#distribution_type").change(function(){
	var distribution_type = $('#distribution_type').val();
	
	$('#distribution_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#distribution_type')[0].sumo.reload();    
		get_customer(distribution_type);
   });
		
	$("#customer_add").change(function(){
	var customer_add = jq('#customer_add').val();
	
	$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#customer_add')[0].sumo.reload();
	//alert(customer_add);
		get_customer_tin(customer_add);
		get_warehouse(customer_add); 
   });
	
		jq("#order_type").change(function(){
    var order_type = jq('#order_type').val();
		document.getElementById("order_typehidden").value = order_type;
		document.getElementById("order_type").disabled = true;
   //get_customer_tin(customer_add);
			
	if(order_type=='2'){
	
		jq('#distributor_table').hide();
		jq('#return_table').show();
		jq('#tr_vat').hide();
		jq('#tr_discount').hide();
		jq('#tr_net').hide();
		jq('#tr_excise').hide();
		
	}
    if(order_type=='1'){
	
		jq('#distributor_table').show();
		jq('#return_table').hide();
		jq('#tr_vat').show();
		jq('#tr_discount').show();
		jq('#tr_net').show();
		jq('#tr_excise').show();
	}
 });
		
function get_customer(distribution_type){

	  jq.ajax({
      url: "{{ URL('order_get_customer/') }}"+"/" +distribution_type,       
      type:"GET",
      success:function(respons) {
     
	    if(respons){
			
			jq('#customer_add').html(respons);
			$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#customer_add')[0].sumo.reload();  
			
		}
     }
  });
}

function get_customer_tin(customer_add){

	jq.ajax({
    url: "{{ URL('order_get_customer_tin/') }}"+"/" +customer_add,       
    type:"GET",
    success:function(respons){
    
            if(respons){
			
				jq('#tin_no').val(respons);
				jq('#tin_no1').val(respons);
				
			}
          }
       });
     }
function get_warehouse(customer_add){

	jq.ajax({
    url: "{{ URL('order_get_warehouse/') }}"+"/" +customer_add,       
    type:"GET",
    success:function(respons) {
   
            if(respons){
			
				jq('#warehouse').html(respons);
				$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#warehouse')[0].sumo.reload(); 
			}
          }
       });
     }
});
<!--row calculation-->
	jq('tbody').delegate('.quantity','focusout',function(){
		jq('#img').show();
	 var gst=0;
	 var exc=0;
	 var per=100;
     var tr=jq(this).parent().parent();
     var quantity=tr.find('.quantity').val();
	 var order_type = jq('#order_type').val();
	var price=tr.find('.price').val();

    tr.find('.quantity').prop('readonly', true);
	/* This section for discount */
	var dmaterial_id=tr.find('.get_material').val();
			var dbrand_id=tr.find('.brand').val();
			var dcategory_id=tr.find('.material_category').val();
			var customer_type=$('#distribution_type').val();
			var value=tr.find('.orow').val();
				
			if(customer_type==1)
			{
				discount_for=4;
			}else{
				discount_for=1;
			}
			/* End discount section */

	 if(order_type=='1'){
		
				  
				   const options = { 
			  minimumFractionDigits: 2,
			  maximumFractionDigits: 2 
			};
		   const formatted = Number(price).toLocaleString('en', options);
				  
				  tr.find('.lprice').text(formatted);
		var begpacking_size1=tr.find('.begpacking_size').val();
	}
	 if(order_type=='2'){
		 var price_lebel = price.toLocaleString(
				  undefined, 
				  { minimumFractionDigits: 2 }
				  );
				  
				  tr.find('.lprice').text(price_lebel);
		 
		 var begpacking_size1=tr.find('.obegpacking_size').val();
	 }
	
	if(quantity==''){
    
		  reset_value();
		  function reset_value(){
			tr.find('.total').val('');
			tr.find('.gross').val('');
			tr.find('.excise').val('');
			tr.find('.vat').val('');

			tr.find('.discount').val('');
			tr.find('.discount_id').val('');
			tr.find('.discount_type').val('');
			tr.find('.ldiscount').text('');
			tr.find('.net_amount').val('');
			tr.find('.quantity').val('');

			tr.find('.ltotal').text('');
			tr.find('.lvat').text('');
			tr.find('.lexcise').text('');
			tr.find('.lnet_amount').text('');
			tr.find('.packing_size').text(begpacking_size1);
			//tr.find('.price').val('');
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
			else if(discount_applied_on==1)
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

			}else{

                var total_value1 = total.toLocaleString(
						undefined, 
						{ minimumFractionDigits: 2 }
						);
                     tr.find('.ltotal').text(total_value1);
					 tr.find('.total').val(total);
					 tr.find('.ldiscount').text('0.00');

			}
         
					var vat=(total*gst/per);
					var excise=(total*exc/per);
					var net_amount=total-(vat+excise);

					tr.find('.net_amount').val(net_amount);
					tr.find('.excise').val(excise);
					tr.find('.total').val(total);
					tr.find('.vat').val(vat);
						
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


			var actual_alt_packing_size=(quantity*begpacking_size1);
			var order_type = jq('#order_type').val();
			 if(order_type=='1')
			 {
				tr.find('.packing_size').val(actual_alt_packing_size);
				
			 }
			 else{
				 tr.find('.opacking_size').val(actual_alt_packing_size);
			 }
		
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
   document.getElementById("invoice_amount_totali").value = ftotal;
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
   var excise_value = fexcise.toLocaleString(
   undefined, 
   { minimumFractionDigits: 2 });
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
 document.getElementById("price_amount_total").innerHTML  = fprice;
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
		       inc1 =  jq('#inc1').val();	
              		   
			 if(inc1>0)
			 {
		     $('.mat').change(function(){
				var inc11= jq(this).attr('placeholder');

				var pricing_for='';
		    	var keyaccount_cust='';
				var route_wise_cust='';
				var customer_type=$('#distribution_type').val();
				if(customer_type==1)
				{
					pricing_for=4;
					keyaccount_cust=$('#customer_add').val();
						
						
				}else{
				     pricing_for=2;
					 route_wise_cust=$('#customer_add').val();
					
				}
				
			 var material_id =  jq('#get_material_'+inc11+'').val();
			 get_material_details(material_id,inc11);
			  is_vat(material_id,inc11);
	          is_excise(material_id,inc11);
			 setTimeout(function(){
             var uom_id =  jq('#uom_'+inc11+'').val();  
			 if(pricing_for==4){
                get_material_price(uom_id,material_id,inc11,pricing_for,keyaccount_cust);
			 }else{
				get_material_price(uom_id,material_id,inc11,pricing_for,route_wise_cust);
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

			 var pricing_for='';
		    	var keyaccount_cust='';
				var route_wise_cust='';
				var customer_type=$('#distribution_type').val();
				if(customer_type==1)
				{
					pricing_for=4;
					keyaccount_cust=$('#customer_add').val();
						
						
				}else{
					 pricing_for=2;
					 route_wise_cust=$('#customer_add').val();
					
				}

		     var material_id =  jq('#get_material_'+inc11+'').val();
			 if(pricing_for==4){
		        get_material_price(uom_id,material_id,inc11,pricing_for,keyaccount_cust);
			}else{
				get_material_price(uom_id,material_id,inc11,pricing_for,route_wise_cust);
			 }
			     get_material_alt_packing_size(uom_id,material_id,inc11);
			 
			 reset_value1(inc11);
			 calculate(); 
			});
			<!--getting order material of first row-->	
			$('.mat1').change(function(){
				var inc11= jq(this).attr('placeholder');
			var material_id1 =  jq('#orderget_material_'+inc11+'').val();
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
		  var material_id =  jq('#orderget_material_'+inc1+'').val();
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
			jq('#get_material_0').change(function(){
		    var material_id1 =  jq('#get_material_0').val();
	        var row=0;
		    get_material_details(material_id1,row);
			is_vat(material_id,inc1);
	          is_excise(material_id,inc1);
		    setTimeout(function(){
            var uom_id =  jq('#uom_0').val();     
			get_material_price(uom_id,material_id1,row);
			get_material_alt_packing_size(uom_id,material_id1,row);
            }, 1000);
		    
		    reset_value1(row);
		    calculate(); 
         });
	 
	 
         <!--getting for order material of first row-->		
	     jq('#orderget_material_0').change(function(){
		 var material_id1 =  jq('#orderget_material_0').val();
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
	     var material_id =  jq('#orderget_material_0').val();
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
		 { alert("select order type first");}
		 
		if(order_type=='1')	 
		 {
	        var trm='<tr id="row_'+value+'">'+
	        '<td style="max-width:357px;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""> <input autocomplete="off" value=""  id="get_brand_'+value+'" type="hidden" name="brand[]" class="form-control brand"><input autocomplete="off" value=""  id="get_material_category_'+value+'" type="hidden" name="material_category[]" class="form-control material_category"> </td>'+
			
	        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control uom"><option value=""></option></select> </td>'+
			
	        '<td id="qitem_'+value+'"><input type="text" value="" id="orderqty_'+value+'" name="quantity[]" class="form-control quantity" required="" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> <input autocomplete="off" id="orow_'+value+'" type="hidden" name="rowm[]" value="'+value+'" class="form-control orow" required> </td>'+
			
	        '<td id="pitem_'+value+'"><label style="max-width: 100px;"  class="lprice font-weight-bold ml-2 " id="lprice_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price" autocomplete="off"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"></td>'+
			
	         ' <td id="ditem_'+value+'"><label style="max-width: 100px;"  class="ldiscount font-weight-bold ml-2 " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount" autocomplete="off"><input value="" id="discount_id'+value+'" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off"><input value="" id="discount_type'+value+'" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off"> </td>'+
			 
			'<td id="eitem_'+value+'"><label  style="max-width: 100px;" class="lexcise font-weight-bold ml-2 " id="lexcise_'+value+'" for="comment">     </label><input value="" readonly id="excise_'+value+'" type="hidden" name="excise[]" class="form-control excise" required="" autocomplete="off"> <input value="" readonly id="isexcise_'+value+'" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off" required="">  <input readonly type="hidden" value="" id="net_amount_'+value+'" name="net_amount[]" class="form-control net_amount" autocomplete="off"><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required="" autocomplete="off"><input autocomplete="off" readonly type="hidden" value="' +companyVat+ '" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+
			
			' <td id="titem_'+value+'"  style="max-width: 132px;"><label  style="max-width: 100px;" class="ltotal font-weight-bold ml-2 " id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total" autocomplete="off"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross" autocomplete="off"></td>'+
			
	        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
	        '</tr>';
	        jq('#dynmic_row').append(trm);
		 }
		   
		if(order_type=='2')
	    {
			var trm='<tr id="row_'+value+'">'+
	        '<td style="width: 15%;" id="mitem_"><select type="text" id="orderget_material_'+value+'"  name="material_name1[]" class="form-control get_material" required=""></td>'+
			
	        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="orderuom_'+value+'" name="uom1[]" class="form-control uom"><option value=""></option></select> </td>'+
			
	        '<td id="qitem_'+value+'"><input type="text" value="" id="qty_'+value+'" name="quantity1[]" class="form-control quantity" required="" autocomplete="off"></td>'+
			
	        '<td id="pitem_'+value+'"><label   class="lprice font-weight-bold ml-2 " id="orderlprice_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="orderprice_'+value+'" name="price1[]" class="form-control price" autocomplete="off"> <input autocomplete="off" readonly type="hidden" value="" id="opacking_size_'+value+'" name="opacking_size[]" class="form-control opacking_size"> <input autocomplete="off" readonly type="hidden" value="" id="obegpacking_size_'+value+'" name="obegpacking_size[]" class="form-control obegpacking_size"></td>'+
			
	         ' <td style="width: 15%;" id="rtitem_'+value+'"><select type="text" id="return_type_'+value+'" name="return_type[]" class="form-control" required=""><option value=""></option><option value="1">Good Return</option> <option value="2">Bad Rtuen</option></select></td>'+
			
			'<td style="width: 15%;" id="ritem_'+value+'"><select type="text" id="resion_type_'+value+'" name="resion[]" class="form-control" required=""> <option value=""></option></select></td>'+
		
			
	        ' <td id="titem_'+value+'"><label   class="ltotal font-weight-bold ml-2 " id="orderltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="ototal_'+value+'" name="total1[]" class="form-control total" autocomplete="off"><input value="" id="gross_'+value+'" type="hidden" name="gross1[]" class="form-control gross" autocomplete="off"></td>'+
			
	        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
	        '</tr>';
	        jq('#dynmic_row1').append(trm);
		} 	  
			
		<!--getting material name-->
		    get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				
		     var material_id =  jq('#get_material_'+value+'').val();
			    var pricing_for='';
		    	var keyaccount_cust='';
				var route_wise_cust='';
				var customer_type=$('#distribution_type').val();
				if(customer_type==1)
				{
					pricing_for=4;
					keyaccount_cust=$('#customer_add').val();
						
						
				}else{
					 pricing_for=2;
					 route_wise_cust=$('#customer_add').val();
					
				}
			 //alert(material_id+' '+value);
			 get_material_details(material_id,value);
			 is_vat(material_id,value);
			 is_excise(material_id,value);
			
			 setTimeout(function(){
             var uom_id =  jq('#uom_'+value+'').val();  
			 if(pricing_for==4){
                  get_material_price(uom_id,material_id,value,pricing_for,keyaccount_cust);
			 }else{
				  get_material_price(uom_id,material_id,value,pricing_for,route_wise_cust);
			 }
			 get_material_alt_packing_size(uom_id,material_id,value);
             }, 1000);
			 reset_value1(value);
			 calculate();
		   });
			 
			 <!--getting for order material uom-->	
		     $('#orderget_material_'+value+'').change(function(){
			 var material_id =  jq('#orderget_material_'+value+'').val();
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
				if(customer_type==1)
				{
					pricing_for=4;
					keyaccount_cust=$('#customer_add').val();
						
						
				}else{
					pricing_for=2;
					 route_wise_cust=$('#customer_add').val();
					
				}

				if(pricing_for==4){
			         get_material_price(uom_id,material_id,value,pricing_for,keyaccount_cust);
				}else{
					 get_material_price(uom_id,material_id,value,pricing_for,route_wise_cust);

				}

			 get_material_alt_packing_size(uom_id,material_id,value);
			 reset_value1(value);
			 calculate(); 
			 });
			 
			 <!--getting material price for order-->	
			 jq('#orderuom_'+value+'').change(function(){
		     var uom_id =  jq('#orderuom_'+value+'').val();
			 var material_id =  jq('#orderget_material_'+value+'').val();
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
          success:function(respons){
          
            if(respons){
			
				       var order_type = jq('#order_type').val();
				       if(order_type=='')
		               { }
	                   if(order_type=='1')	
				       jq('#uom_'+row+'').html(respons);
					   if(order_type=='2')	
				       jq('#orderuom_'+row+'').html(respons);
			}
         
          }
       });
     }
	 
	  function is_vat(material_id1,row) {
	    
				 
		 jq.ajax({
		      url: "{{ URL('delevery_get_material_vat/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons){
				 document.getElementById('isvat_'+row+'').value =respons;
			
          }
       });
     }
	 
	function is_excise(material_id1,row) {
		 jq.ajax({
		      url: "{{ URL('delevery_get_material_excise/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons)   {
				 document.getElementById('isexcise_'+row+'').value =respons;
          }
       });
     }
	 <!--get_material_price-->
	 function get_material_price(uom_id1,material_id1,row,pricing_for,based_on) {
	
		jq.ajax({
		url: "{{ URL('company_get_material_price/') }}"+"/" +uom_id1+'/'+material_id1+'/'+pricing_for+'/'+based_on,     
              type:"GET",
              
          success:function(respons){
          
            if(respons){
			
				    var order_type = jq('#order_type').val();
					
				     if(order_type==''){
		             }
	                if(order_type=='1')	{
						
				        /* document.getElementById('price_'+row+'').value =respons; */

						var price_result=respons.split("-");
						document.getElementById('price_'+row+'').value =price_result[0];
					
					
						document.getElementById('pricing_plan_applied').value =price_result[1];
				  /* 
				        document.getElementById('lprice_'+row+'').innerHTML  =new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(respons); */
					}
					if(order_type=='2')	{
				      document.getElementById('orderprice_'+row+'').value =respons;
				  
				     /*  document.getElementById('orderlprice_'+row+'').innerHTML  =new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(respons); */
					}
			    }
         
             }
         });
       }
	   
	   function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('get_delevery_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
    success:function(respons){
    
    if(respons){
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
		       document.getElementById('obegpacking_size_'+row+'').value = result[0];
			   document.getElementById('opacking_size_'+row+'').value    = result[0];

		      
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
	          success:function(respons){
	          
	            if(respons){
				
					      var order_type = jq('#order_type').val();
					      if(order_type==''){
			                }
		                  if(order_type=='1'){
						  							  
							  jq('#get_material_'+value+'').html(respons);
							  $('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
							  $('#get_material_'+value+'')[0].sumo.reload();
						  }
						  if(order_type=='2'){	
						  
						     jq('#orderget_material_'+value+'').html(respons);
							  $('#orderget_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						      $('#orderget_material_'+value+'')[0].sumo.reload();
						  }
				}
	          }
	       });
	     }
	 
	 <!-- reseting Value-->
    	 function reset_value1(row){
				var order_type = jq('#order_type').val();
				if(order_type=='')
		        { }
	            if(order_type=='1')
			    {	
				   document.getElementById('lprice_'+row+'').innerHTML=' ';
				//    document.getElementById('lvat_'+row+'').innerHTML=' ';
				   document.getElementById('lexcise_'+row+'').innerHTML=' ';
				   document.getElementById('ltotal_'+row+'').innerHTML=' ';
				   document.getElementById('orderqty_'+row+'').value ='';
				   document.getElementById('price_'+row+'').value ='';
				   document.getElementById('vat_'+row+'').value ='';
				   document.getElementById('excise_'+row+'').value ='';
				   document.getElementById('net_amount_'+row+'').value ='';
				   document.getElementById('total_'+row+'').value =''; 
	            }
				if(order_type=='2'){
				 
					   document.getElementById('orderlprice_'+row+'').innerHTML=' ';
					   document.getElementById('orderltotal_'+row+'').innerHTML=' ';
					   document.getElementById('qty_'+row+'').value ='';
					   document.getElementById('orderprice_'+row+'').value ='';
					   document.getElementById('ototal_'+row+'').value ='';
					   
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
			            alert("you can not remove first row");
			        }
					else{
         var i = r.parentNode.parentNode.rowIndex;
	     var order_type = jq('#order_type').val();
	     
		 if(order_type==''){
		  }
	      if(order_type=='1') {
	     	 
           document.getElementById("myTable").deleteRow(i);
	       calculate();
	      }
	      if(order_type=='2'){
		  
	      document.getElementById("myTable1").deleteRow(i);
		  calculate();
		  }
	}
}
		
</script>	

