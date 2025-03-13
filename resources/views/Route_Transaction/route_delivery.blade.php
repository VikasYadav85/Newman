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
	.get_qty
	{
		width: 76px !important;
	}
		</style>
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
            
     <div> Add Route Dispatch </div>
            
    </div>  <!-- end page title heading -->
                            
	<div class="page-title-actions">
     <div class="d-inline-block dropdown">
      <a  id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	 </div>  
    </div> <!-- end page title action -->
   </div> <!-- end page title wrapper -->
  </div>  <!-- end app page title -->            
  <input  maxlength="120" name="discount_applied_on" id="discount_applied_on"  type="hidden" class="form-control" value="{{Session::get('discount_applied_on')}}" autocomplete="off" required>			 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
    <div class="main-card mb-3 card">
     <div class="card-body"><h5 class="card-title"></h5>
	 <div class="loadering" style="display: none;"></div>

	  <form id="material_form" class="" method="POST" onsubmit="return checkForm(this);">
	  {{ csrf_field() }}
                       
      <div class="form-group row"> 
	  @if(request()->route('return')=='1')
	     <input  maxlength="120"  name="pricing_plan_applied" id="pricing_plan_applied"  type="hidden" class="form-control" value="{{$get_data->pricing_plan_id}}" autocomplete="off" required>
		 <input  maxlength="120"  name="route_id1" id="route_id1"  type="hidden" class="form-control" value="{{$get_data->route_id}}" autocomplete="off" required>
	  @endif	 

       <div class="col-md-4">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold" for="customer_type" class="">Route Order Type:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  							
		   <select  class="mb-2 form-control" name="order_typehidden"  id="order_type" required > 
            <option  value=""></option>
		    <option {{request()->route('return')=='1' ? 'selected' : ''}} value="1" >Route Order - Delivery</option>	
		  <!--  <option {{request()->route('return')=='2' ? 'selected' : ''}} value="2" >Route - Return - Delivery </option>	 -->
		   </select>
		    <input maxlength="120" name="order_typehidden1" id="order_typehidden" type="hidden" class="form-control" value="" autocomplete="off" required>
		    <input type="hidden" id="route_delivery_number" name="route_delivery_number" class="form-control" value="{{$last_code}}" autocomplete="off">
			<input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="" autocomplete="off" required>
			<input  name="vat_flag_store" id="vat_flag_store"  type="hidden" class="form-control" value=""  required>

		
		</div>     <!--position-relative form-group-->
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold" for="customer_type" class="">Order Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   @if(request()->route('return')=='1')
		    <input maxlength="120" name="order_date" id="order_date" type="date" class="form-control" value="{{request()->route('order_date')}}" autocomplete="off" required>
	       @else
		   <input maxlength="120" name="order_date" id="order_date" type="date" class="form-control" value="" autocomplete="off" required>
		   @endif
		</div>     <!--position-relative form-group-->
	   </div>
	   <input maxlength="120" name="order_date_hidden" id="order_date" type="hidden" class="form-control" value="{{request()->route('order_date')}}" autocomplete="off" required>	
	     
	   <div class="col-md-4">
		 <div class="position-relative form-group">
		   <label  class="font-weight-bold" for="customer_type" class="">Route Order:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   @if(request()->route('return')=='1')
		     <select class="mb-2 form-control" name="order_number" id="order_number" >
			 @foreach($oderdetails as  $details1)
			 <option {{request()->route('id')==$details1->id ? 'selected':''}} value="{{$details1->id}}">
			{{$details1->order_number}}  ({{$details1->customer_code}} - {{$details1->customer_name}})-{{$details1->order_date}}
			</option>
			@endforeach
			</select>
		   
		  @else
			  <select class="mb-2 form-control" name="return_number" id="order_number" > 
			 
             </select>
		  @endif
          </div>    <!--position-relative form-group-->
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		  <label  class="font-weight-bold" for="customer_type" class="">Delivery Salesman:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  
		  @if(request()->route('return')=='1')
		   <select class="mb-2 form-control" name="salesman" id="salesman_id" required>
		      <option value=""></option>
				@foreach($salesman as  $details1)
				<option value="{{$details1->sals_id}}">
			      {{$details1->salesman_code}} - {{$details1->salesman_name}}
			   </option>
			@endforeach 
		   </select>
		   <span id="salesman_idq" style="color:red;font-weight: bold;"></span>
		   @else
		   <select class="mb-2 form-control" name="salesman" id="salesman_id" required>
		     </select>
		   @endif
		
		 </div>    <!--position-relative form-group-->
	  </div>
  

	  <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold">Vat Calculation<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		     <select class="mb-2 form-control" name="vat_flagllllll" id="vat_flag" required>  
				<option value=""></option>
			  <option value="0" {{ isset($get_data->vat_flag) && $get_data->vat_flag == '0' ? 'selected' : '' }}>Without VAT</option>
			  <option value="1" {{ isset($get_data->vat_flag) && $get_data->vat_flag == '1' ? 'selected' : '' }}>With VAT</option> 
		    </select>
		 </div>
	    </div>

	  </div>      <!--form-group row-->
	  
	  <div class="mb-5" >
	   <h5>
		<p id="code" class="font-weight-bold float-right">
		 {{request()->route('return') ? 'Order Delivery Number:  #'.$last_code:''}}
		</p>
	   </h5>
	  </div> 
      <!--  add row -->
        
       <section>
	  <!--for distributor-->
		@php
				
		$j='';
					
		@endphp
					
		 @if(request()->route('id'))
		 @if(request()->route('return')=='1')

	 <div id="distributor_table" class="panel panel-footer" >

	 <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab width=120" height="50">
     
       <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr>		 
		   <th style="min-width:400px; text-align: center;">Material</th>
		   <th style="min-width: 110px; text-align: center;">UOM</th>
		   <th style="min-width: 80px; text-align: center;">Available Stock (Pcs)</th>
		   <th style="width:45px; text-align: center;">Qty</th>
	
		   <th style="min-width: 115px; text-align: center;">Unit Price</th> 
		   <th style="min-width: 91px; text-align: center;">Discount</th>
		   <!-- <th style="min-width: 95px; text-align: left;">Vat</th> -->
		   <th style="min-width: 100px; text-align: left;">Net Amount</th> 
		   <th style="min-width: 100px; text-align: left;">Basic Amount</th>  
		   <th style="min-width: 107px; text-align: center;">Total</th>     
		   <th style="min-width: 30px;"></th>        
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
			         $stock_av=0;
					 if(isset($material_wise_total[$details->material_id])) {
						$material_wise_total[$details->material_id] += $altpacksize1 ;
					   }  else {
						$material_wise_total[$details->material_id] = $altpacksize1 ;
					   }
						
					// checking availble stock
					$stock_check = DB::table('tbl_warehouse_stock')->select('tbl_warehouse_stock.qty')->where('warehouse_id','=',$get_data->warehouse_id)->where('material_id','=',$details->material_id)
					->get()->first();
			
					$avalblestock=0;
					 $style= '';
                      if(is_object($stock_check)){
						$stock_av=$stock_check->qty ;
						if($stock_check->qty >= $material_wise_total[$details->material_id]){
							$avalblestock=0;
							  $style= '';
						   }  else{
							$avalblestock=1;
							$style= $avalblestock? 'solid red':'1px solid #e9ecef';
						   }   

					  }else{
						$avalblestock=1;
						$style= $avalblestock? 'solid red':'1px solid #e9ecef';

					  }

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
						 
			<tr id="row_{{$key}}" style="border:{{$style}}" class="stock_itm_{{$details->material_id}}">
								
			<td style="width: 15%;" id="mitem_0" >
							  
			 <select required disabled placeholder="{{$key}}" type="text" id="get_material_{{$key}}"  class="form-control mat material_sumo mat_sumo"> 
			 <option value=""></option>
								       
			@foreach($material as $material_name)								       
			 <option {{$details->material_id==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}
			 </option>
						         
			@endforeach								
			 </select>
			  <input value="{{$key}}" id="increment" type="hidden" name="" class="form-control">
			  <input value="{{$details->material_id}}"  type="hidden" name="material_name[]" class="form-control get_material">

			  <input autocomplete="off" value="{{$details->brand}}"  id="get_brand_{{$key}}" type="hidden" name="brand[]" class="form-control brand">
			<input autocomplete="off" value="{{$details->total}}"  id="get_material_category_{{$key}}" type="hidden" name="material_category[]" class="form-control material_category" data-id="{{$details->material_category_id}}">
			<input autocomplete="off" id="discount_item_{{$key}}" type="hidden"  value="{{$discount_item}}" class="form-control discount_item">
								
			</td>
			 						
			 <?php              
			 $material_master2 = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation  FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, t1.alt_uom) WHERE t1.`id`='.$details->material_id.'');			 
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
			
			<label  style="text-align:center;"  class=" font-weight-bold ml-2 lavl_stock" id="lavl_stock{{$key}}" for="comment"> {{$stock_av>0 ? number_format($stock_av):'0'}} 
			 </label>
			 
			</td>

			<td id="qitem_{{$key}}">
			 <input required value="{{$details->quantity}}" id="orderqty_{{$key}}" type="text" name="quantity[]" class="form-control quantity get_qty" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
			 <input autocomplete="off" id="orow_{{$key}}" type="hidden"  value="{{$key}}" class="form-control orow" required>
			 <input autocomplete="off" id="is_greatter_qty{{$key}}" type="hidden"  value="{{$avalblestock? '1':'0'}}" class="form-control is_greatter_qty">
			</td>

			
				
			<td id="pitem_{{$key}}">
			 <label  style="text-align:center;"  class="lprice font-weight-bold ml-2 " id="lprice_{{$key}}" for="comment">   {{number_format($details->unite_price,2)}} 
			 </label>
				
			 <input  value="{{$details->unite_price}}"  id="price_{{$key}}" type="hidden" name="price[]" class="form-control price" autocomplete="off">				
			 <input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
			 <input autocomplete="off" value="{{$altpacksize12}}"  id="begpacking_size_{{$key}}" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
			 <input autocomplete="off" value="{{$details->pricing_plan}}"  id="pricing_plan{{$key}}" type="hidden" name="pricing_plan[]" class="form-control pricing_plan">
				
			</td>
				
			<td id="ditem_{{$key}}">
			 <label   class=" font-weight-bold ml-2 ldiscount" id="ldiscount_{{$key}}" for="comment"> {{number_format($details->discount,2)}}</label>			 
			 <input value="{{$details->discount}}"  id="discount_{{$key}}" type="hidden" name="discount[]" class="form-control discount" autocomplete="off" data-id="{{$details->material_category_id}}">
			  <input value="{{$details->discount_id}}" id="discount_id{{$key}}" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off">
			  <input value="" id="discount_type{{$key}}" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off">

			</td>
				
			<!-- <td id="vitem_{{$key}}">
			 <label  class="lvat font-weight-bold ml-2" id="lvat_{{$key}}" for="comment">{{number_format($details->vat,2)}}</label>
			 <input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
			 <input autocomplete="off" value="{{ Session::get('company_vat') }}"  id="isvat_{{$key}}" name="isvat[]" type="hidden"  class="form-control isvat" required="">  
			</td>   -->
			
			<td id="net_amountitem_{{$key}}">
			 <label  class="lnet_amount font-weight-bold ml-2" id="lnet_amount_{{$key}}" for="comment">{{number_format($details->net_amount,2)}}</label>
			 <input value="{{$details->net_amount}}"  id="net_amount_{{$key}}" type="hidden" name="net_amount[]" class="form-control net_amount" autocomplete="off">
			 <input autocomplete="off" value="{{$details->net_amount}}"  id="isnet_amount_{{$key}}" type="hidden"  class="form-control isnet_amount" required="">
			 <input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
			 <input autocomplete="off" value="{{ Session::get('company_vat') }}"  id="isvat_{{$key}}" name="isvat[]" type="hidden"  class="form-control isvat" required=""> 
			</td>

			<td id="basic_a_{{$key}}">
			 <label   class="lbasic_amount font-weight-bold ml-2 " id="lbasic_amount_{{$key}}" for="comment">  {{number_format($details->gross_total,2)}}   </label> 
			 <input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross[]" class="form-control gross" autocomplete="off">
			</td>
				
			<td id="titem_{{$key}}">
			 <label   class="ltotal font-weight-bold ml-2 " id="ltotal_{{$key}}" for="comment">  {{number_format($details->total,2)}}   </label>
			 <input value="{{$details->total}}"  id="total_{{$key}}" type="hidden" name="total[]" class="form-control total" autocomplete="off">
			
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
			 
	 <div id="return_table" class="panel panel-footer"  >
       <table class="table table-bordered" id="myTable1" style="width:100%;">
        <thead>
         <tr>
		 
		   <th style="min-width:400px; text-align: center;">Material</th>
		   <th style="min-width: 120px; text-align: center;">UOM</th>
		   <th style="min-width: 100px; text-align: center;">Qty</th>
		   <th style="min-width: 100px; text-align: center;">Unit Price</th> 
		   <th style="min-width: 160px; text-align: center;">Return Type</th>
		   <th style="min-width: 220px; text-align: left;">Return Reason</th>
		   
		   <th style="min-width: 120px; text-align: center;">Total</th>     
		   <th > </th>      
		 </tr>  
			  </thead>
			  				
			  <tbody id="dynmic_row1">
				 
				@foreach($get_data_details1 as $key=> $details)
				@php
				  $altpacksize1=$details->base_qty/$details->quantity;
				@endphp
			   <tr id="row_{{$key}}">
				<td style="width: 15%;" id="mitem_0" >
				 <select disabled placeholder="{{$key}}" type="text" required id="orderget_material_{{$key}}" name="material_name1[]" class="form-control mat1 material_sumo mat_sumo order_material">
				 			    
				 <option value=""></option>
							     
				@foreach($material as $material_name)
							     
				 <option {{$details->material_id==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}
				 </option>
						
				@endforeach
				 </select>
				 
				 <input value="{{$details->material_id}}"  type="hidden" name="material_name1[]" class="form-control">
				</td>
							 
				<?php 
	                        
	             $material_master2 = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN tbl_unit_of_measurement as t2 ON find_in_set(t2.id,t1.alt_uom) WHERE t1.`id`='.$details->material_id.'');
							
				?>
							
				<td id="uitem_{{$key}}" style="width: 10%;">
								
				 <select  placeholder="{{$key}}" id="orderuom_{{$key}}" name="uom1[]" class="form-control oums1">
				  			      
				  @foreach($material_master2 as $uom_name)
				  <option {{$details->uom==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">
					{{$uom_name->unit_notation}}
				  </option>  
				  @endforeach
				 </select>
				</td>
				<td id="qitem_{{$key}}">
				 <input required value="{{$details->quantity}}" id="qty_{{$key}}" type="text" name="quantity1[]" class= "form-control quantity order_get_qty" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
				</td>		
				<td id="pitem_{{$key}}"> 
							
				 <label style="text-align:center;" class="lprice font-weight-bold ml-2" id="orderlprice_{{$key}}" for="comment">  {{number_format($details->unite_price,2)}}  
				 </label>
							
				 <input  value="{{$details->unite_price}}"  id="orderprice_{{$key}}" type="hidden" name="price1[]" class="form-control price" autocomplete="off">
				 <input autocomplete="off" value="{{$details->base_qty}}" id="opacking_size_{{$key}}" type="hidden" name="opacking_size[]" class="form-control opacking_size">
				 <input autocomplete="off" value="{{$altpacksize1}}"  id="obegpacking_size_{{$key}}" type="hidden" name="obegpacking_size[]" class="form-control obegpacking_size">
				</td>
							
			     <td style="width: 15%;" id="rtitem_{{$key}}"> 
		          <select type="text" id="return_type_{{$key}}" name="return_type[]" class="form-control" required="">
		           <option value=""></option>									
		           <option {{$details->return_type ==1? 'selected':''}} value="1">Good Return</option>
		           <option {{$details->return_type ==2? 'selected':''}} value="2">Bad Return</option>
		           </select>
		         </td>
					
		         <td style="width: 15%;" id="ritem_{{$key}}">
		          <select type="text" id="resion_type_{{$key}}" name="resion[]" class="form-control"> 
							    
				  @foreach($reason as $details1)
							     
					<option {{$details->resion == $details1->id ? 'selected' : '' }} value ="{{$details1->id}}"> {{$details1->reasion_type}}
					</option>
							 
				  @endforeach
							 
				 </select>
		         </td>
							
				<td id="titem_{{$key}}">
				 <label   class="ltotal font-weight-bold ml-2 " id="orderltotal_{{$key}}" for="comment"> 
				  {{number_format($details->total,2)}}  
				 </label>
				 <input value="{{$details->total}}"  id="ordertotal_{{$key}}" type="hidden" name="total1[]" class="form-control total" autocomplete="off">
				 <input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross1[]" class="form-control gross" autocomplete="off">
				</td>
				<td>
				 <button type="button" class="btn btn-danger font-weight-bold" onclick="deleteRow(this,{{$key}})">
				  <i class="fa fa-trash" aria-hidden="true"></i>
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
				  <i class="fa fa-plus  text-white " aria-hidden="true" ></i> 
				   ADD
				 </button>
				</td>
            </div>      <!---return_table-->
			
			 <!-- hidden fielde-->
		   </section>
        
            @endif
			
			
		    @if(request()->route('return')=='1')  

			<input value="{{$get_data ->footer_total}}" id="footer_amount_totali" type="hidden" name="footer_amount_totali" class="form-control" autocomplete="off">

            <input  value="{{$get_data->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control" autocomplete="off">

			<input value="{{$get_data->total_vat}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control" autocomplete="off">

			<input value="{{$get_data->total_discount}}" id="discount_amount_totali" type="hidden" name="discount_amount_totali" class="form-control" autocomplete="off">
			
			<input value="{{$get_data->net_total_amount}}" id="net_amount_totali" type="hidden" name="net_amount_totali" class="form-control" autocomplete="off">

			<input value="{{$get_data ->total_invoice_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control" autocomplete="off">


			<input autocomplete="off" value="{{$get_data->region}}" type="hidden" id="region" name="region" class="form-control" value="0">
		    <input autocomplete="off"  type="hidden" id="customer_segment" name="customer_segment" class="form-control" value="{{$get_data->customer_category}}"> 
			 		
		  @else
		   <input  value="{{$get_data1->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control" autocomplete="off">
		   <input value="{{$get_data1->total_invoice_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control" autocomplete="off">
		  			  
	   	@endif	 
			<!--  End add row -->
			 
			 @if(request()->route('return')=='1')
			
			<table class="table  table-bordered float-right" style="width: 50%;">
			  
				@php
				$space="";
				@endphp
			      
				<tr>
			  <td class="bg-faded"><strong class="float-left">Total Amount:{{$space}}({{$login_user->currency_notation}})</strong></td>
			  <td id="" class="font-weight-bold">   
			   <span class="font-weight-bold float-right " id="footer_amount_total">
			   {{number_format($get_data->footer_total,2)}}</span>
			  </td>
			 </tr>

			 <tr>
			  <td class="bg-faded"><strong class="float-left">Basic Amount:{{$space}}({{$login_user->currency_notation}})</strong></td>
			  <td id="" class="font-weight-bold">   
			   <span class="font-weight-bold float-right " id="gross_amount_total">
			   {{number_format($get_data->total_gross,2)}}</span>
			  </td>
			 </tr>
			        
			  <tr id="tr_vat">
			  <td  class="bg-faded">
			   	<strong class="float-left">VAT Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			  </td>
			  <td id="" class="bg-white font-weight-bold">   
			    <span class="font-weight-bold float-right"  id="vat_amount_total">{{number_format($get_data ->total_vat,2)}} </span>
			   </td>
			  </tr>
						
			  <tr id="tr_discount">
			         
			   <td class="bg-faded">
			    <strong class="float-left">Discount:{{$space}}({{$login_user->currency_notation}})</strong>
			   </td>
			            
			    <td class="bg-white font-weight-bold"> 
			      <span class="font-weight-bold float-right" id="discount_amount_total">{{number_format($get_data->total_discount,2)}}</span>
			    </td> 
			        
			   </tr> 			    

			   <tr id="tr_net">
			         
			   <td class="bg-faded">
			    <strong class="float-left">Net Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			   </td>
			            
			    <td class="bg-white font-weight-bold"> 
			      <span class="font-weight-bold float-right" id="net_amount_total">{{number_format($get_data->net_total_amount,2)}}</span>
			    </td> 
			        
			   </tr>
			   
			   <tr>
			    <td class="bg-faded">
			       	<strong class="float-left">Gross Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			    </td>
			            
			    <td id="" class="bg-white font-weight-bold">  
			      <span class="font-weight-bold float-right" id="invoice_amount_total">{{number_format($get_data ->total_invoice_value,2)}}</span>
			    </td>
			   </tr>
			   
		     </table>
			  
			 @else
			  	  
			 <table class="table  table-bordered float-right" style="width: 50%;">
			   
				@php
				$space="";
				@endphp
			       
			 <tr>
			  <td class="bg-faded"><strong>Gross Amount:</strong></td>
			  <td id="" class="font-weight-bold">{{$login_user->currency_notation}} {{$space}}  
			   <span class="font-weight-bold" id="gross_amount_total">
			   {{number_format($get_data1->total_gross,2)}}</span>
			  </td>
			 </tr>
			    
			   <tr>
			    <td class="bg-faded">
			       	<strong>Delivery Value:</strong>
			    </td>
			            
			    <td id="" class="bg-white font-weight-bold">{{$login_user->currency_notation}} {{$space}} 
			      <span class="font-weight-bold" id="invoice_amount_total">{{number_format($get_data1 ->total_invoice_value,2)}}</span>
			    </td>
			   </tr>  
			   
		     </table>
			 	
			 @endif	 
		<br><br><br><br>
		<br><br><br><br>
		<br><br><br><br>
                      
            @endif	

            <div class="text-center full-width-box">	          
				<button id="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button>
				<a href="{{route('route_delivery_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>   			 
			</div>    <!--container-->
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
   jq(document).ready(function(){
	    jq("#back").click(function(){
		   window.history.back();
	   })

	   @if(request()->route('id'))
	    jq('#img').show();
		$('.loadering').show();

		setTimeout(function(){
			            jq('#img').hide();
	                     $('.loadering').hide();
			}, 1000);
		
		
      @endif

	$('#salesman_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#order_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('.mat_sumo').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#vat_flag').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
	// $("#vat_flag").change(function(){
		var vat_flag = $('#vat_flag').val();
		 $('#vat_flag_store').val(vat_flag);
		
	 
		if(vat_flag == '1') {
			$('#session_vat').val(companyVat);
		} else {
			$('#session_vat').val(0);
		}
			$("#vat_flag").prop('disabled', true);  
	//  });   

	

   var order_type = jq('#order_type').val();
   if(order_type=='')
   {
	
	  document.getElementById("submit").disabled = true; 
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

		jq('#submit').prop('disabled', true);	
		var order_number = jq('#order_number').val();
		var order_type = jq('#order_type').val();  
		var order_date = jq('#order_date').val();  
	   
	    location.replace("{{ URL('route_delivery_order/') }}"+"/"+order_number+'/'+order_type+"/"+order_date);
	    get_salesman_name_delivery(order_number)

    });  


	$("#order_date").change(function(){
		 var order_type = jq('#order_type').val();
		 var order_date = jq('#order_date').val();
		 get_order_number(order_type,order_date) 
		jq('#img').show();
		$('.loadering').show();

	})

  
	
    $("#order_type").change(function(){
     var order_type = jq('#order_type').val();
	 $('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 $('#order_type')[0].sumo.reload();   
	 
	 document.getElementById("order_typehidden").value = order_type;
	 document.getElementById("order_type").disabled = true;
	 
	 
	  
	 get_return_code(order_type) 
	  
	 
    //get_customer_tin(customer_add);
		
		
	if(order_type=='2')
	 {
		jq('#distributor_table').hide();
		jq('#return_table').show();
		jq('#tr_vat').hide();
		jq('#tr_discount').hide();
		jq('#tr_net').hide();
		jq('#tr_excise').hide();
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
		 
	function get_order_number(order_type,order_date)
	 {
		jq.ajax({
		url: "{{ URL('get_route_order_number/') }}"+"/" +order_type+"/" +order_date,       
        type:"GET",
        success:function(respons)
         {
			 
            if(respons)
			{
				 
				jq('#order_number').html(respons);
				$('#order_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#order_number')[0].sumo.reload();  
				  
				jq('#img').hide();
		        $('.loadering').hide();
			}
         } 
       });
     }

	function get_salesman_name_delivery(order_number)
	 {
		jq.ajax({
		url: "{{ URL('get_salesman_name_delivery/') }}"+"/" +order_number,       
        type:"GET",
        
        success:function(respons)
         {
			 
            if(respons)
			 {
				 
				jq('#salesman_id').html(respons);
				$('#salesman_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#salesman_id')[0].sumo.reload();  
				  
			 }
         } 
       });
     }
	 
   }  else{
	$("#order_number").change(function(){
     var order_number = jq('#order_number').val();
	 var order_type = jq('#order_type').val();  
	 var order_date = jq('#order_date').val();  
	   
	   location.replace("{{ URL('route_delivery_order/') }}"+"/"+order_number+'/'+order_type+"/"+order_date);
/* 	  // alert(order_number);
	  location.replace("{{ URL('route_delivery_order/') }}"+"/"+order_number+'/'+order_type); */
	    get_salesman_name_delivery(order_number)

    });    
   }
  });
	
	function get_return_code(order_type)
   {
	
	  jq.ajax({
      url: "{{ URL('get_route_return_code_delevery/') }}"+"/" +order_type,       
      type:"GET",
      success:function(respons)
      {
	    if(respons)
		{
         		
		   jq('#code').text("Delivery Number:  #"+respons);
		   jq('#route_delivery_number').val(respons);
		}
     }
  });
}

jq('tbody').delegate('.quantity,.price','keyup',function(){
    $('#submit').prop('disabled', true);
})						 
         <!--row calculation-->
 jq('tbody').delegate('.quantity','focusout',function(){
		jq('#img').show();
		$('.loadering').show();

	     var gst=0;
	     var exc=0;
	     var per=118;
         var tr=jq(this).parent().parent();
		 var uom_id=tr.find('.uoms').val();
         var material_id=tr.find('.mat_sumo').val();
         var value=tr.find('.orow').val();
         var quantity=tr.find('.quantity').val();
		 
		 var order_type = jq('#order_type').val();
         
		 tr.find('.quantity').prop('readonly', true);

		 /* This section for discount */
		 var discount_flag=0;
		 var dmaterial_id=tr.find('.get_material').val();
			var dbrand_id=tr.find('.brand').val();
			var dcategory_id=tr.find('.material_category').data('id');
			var customer_type=$('#distribution_type').val();

			var customer_segment=$('#customer_segment').val();
			var customer_region=$('#region').val();
			
			var order_type = jq('#order_type').val();

			var begpacking_size1=tr.find('.begpacking_size').val(); 
			var actual_alt_packing_size=(quantity*begpacking_size1);
	
			
			tr.find('.packing_size').val(actual_alt_packing_size);							
				 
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
					 
			       var index=indexOfAll(item_array , dmaterial_id);	
				  
					const iterator = index.values();				
					var i=0;
					for (const letter of iterator) {
						if(qty_array[letter]!==''){
							baseqty=baseqty+parseInt(packing_size_array[letter]);
						}
					}
		
					var warehouse1_id =  jq('#warehouse_stock_id').val();	
				               	 
				  check_availbl_stock(warehouse1_id,uom_id,material_id,value,baseqty,packing_size_array);
				  
						
			discount_for=2; 
			/* End discount section */ 
	
			
		
		if(quantity=='')
		{
			reset_value();
			function reset_value(){
		
		      tr.find('.total').val('');
              tr.find('.gross').val('');             
		      tr.find('.vat').val('');
			  tr.find('.discount').val('');
		      tr.find('.discount_id').val('');
		      tr.find('.discount_type').val('');
			  tr.find('.ldiscount').text('');
		      tr.find('.net_amount').val('');
			  tr.find('.ltotal').text('');
              tr.find('.lvat').text('');
			  tr.find('.packing_size').val(begpacking_size1);
			  tr.find('.lexcise').text('');			 
			  tr.find('.quantity').val('');			  
		      var order_type = jq('#order_type').val();
		

		     }
		
	    }
		else
		{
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

        /* This section for discount */
		
             /*  alert(dmaterial_id+','+dcategory_id+','+dcategory_id+','+discount_for+','+quantity+','+customer_segment+','+customer_region+','+value); */
		async  function  get_discount(mat_array,dbrand_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value){
           await jq.ajax({
				url: "{{ URL('route_invoice_get_discount/') }}"+"/" +mat_array+'/'+dbrand_id+"/" +cat_wise_total+"/" +dcategory_id+'/'+discount_for+'/'+quantity+'/'+customer_segment+'/'+customer_region,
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
                     
					var total_value1 = total.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);
				/* 	tr.find('.ldiscount').text(ldiscount);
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

			}else{

				    tr.find('.ldiscount').text('');
					 tr.find('.discount').val(0);

			 }         
				
			     if(discount_flag==0){

                    get_discount_reverse_calculation(1,0,0);

                  }
				

			}, 1000);

	    	}	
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
						        document.getElementById("pricing_plan_applied").value = pricing_id_total;
						      }
				           });

						     if(is_pricing_applied==0){
						        document.getElementById("pricing_plan_applied").value ='0';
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
		 var fexcise=0;
		 var fprice=0;
		 var ldisc=0;
		 var footer_total=0;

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
                   document.getElementById("footer_amount_total").innerHTML  = footer_total_value;
				   document.getElementById("footer_amount_totali").value = footer_total;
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
   /*  document.getElementById("excise_amount_total").innerHTML  = excise_value;
    document.getElementById("excise_amount_totali").value = fexcise; */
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
	  /*  document.getElementById("price_amount_total").innerHTML  = fprice; 
     document.getElementById("price_amount_totali").value = fprice; */
     }, 200);
                                 	
	 setTimeout(function(){			  
	    $('.loadering').hide();	
		$('#submit').prop('disabled', false);		  
	}, 700);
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
				
			 var material_id =  jq('#get_material_'+inc11+'').val();
			 get_material_details(material_id,inc11);
			  is_vat(material_id,inc11);
	          is_excise(material_id,inc11);
			 setTimeout(function(){
             var uom_id =  jq('#uom_'+inc11+'').val();  
             get_material_price(uom_id,material_id,inc11);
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
		     get_material_price(uom_id,material_id,inc11);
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
		  var add_flag=0;
		  jq('.addRow').on('click',function(){
			$('.mat_sumo').each(function() {									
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
	     $('#orderget_material_0').change(function(){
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
		 {
			 Swal.fire({
				  icon: 'error',
				  title: 'Select Order Type First!',
				})
			  }
		 
		if(order_type=='1'){
			
	        var trm='<tr id="row_'+value+'" class="row12" >'+
	        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material mat_sumo"  required=""> <input autocomplete="off" value=""  id="get_brand_'+value+'" type="hidden" name="brand[]" class="form-control brand"><input autocomplete="off" value=""  id="get_material_category_'+value+'" type="hidden" name="material_category[]" class="form-control material_category" data-id="0"> <input autocomplete="off" id="discount_item_'+value+'" type="hidden" value="0" class="form-control discount_item"> </td>'+
			
	        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control uoms"><option value=""></option></select> </td>'+
			'<td id="qitem_'+value+'"><label  style="text-align:center;"  class="lavl_stock font-weight-bold ml-2 " id="lavl_stock'+value+'" for="comment">   </label></td>'+
	        '<td id="qitem_'+value+'"><input type="text" value="" id="orderqty_'+value+'" name="quantity[]" class="form-control quantity" required="" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"><input autocomplete="off" id="orow_'+value+'" type="hidden"  value="'+value+'" class="form-control orow" required><input autocomplete="off" id="is_greatter_qty'+value+'" type="hidden"  value="0" class="form-control is_greatter_qty"></td>'+
			
	        '<td id="pitem_'+value+'"><label   class="lprice font-weight-bold ml-2 " id="lprice_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price" autocomplete="off"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"><input autocomplete="off" value="0"  id="pricing_plan'+value+'" type="hidden" name="pricing_plan[]" class="form-control pricing_plan"></td>'+
			
	         ' <td id="ditem_'+value+'"><label   class="ldiscount font-weight-bold ml-2 " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount" autocomplete="off" data-id="0"><input value="" id="discount_id'+value+'" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off"><input value="" id="discount_type'+value+'" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off"> </td>'+
			 
			'<td id="net_amountitem_'+value+'"><label   class="lnet_amount font-weight-bold ml-2" id="lnet_amount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="net_amount_'+value+'" name="net_amount[]" class="form-control net_amount" required="" autocomplete="off"><input autocomplete="off" readonly type="hidden" value="0" id="isnet_amount_'+value+'"  class="form-control isnet_amount" required=""><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required="" autocomplete="off"><input autocomplete="off" readonly type="hidden" value="'+companyVat+'" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+

			'<td id="basam_'+value+'"><label  style="word-break: break-all;"  class="lbasic_amount font-weight-bold ml-4 " id="lbasic_amount_'+value+'" for="comment">  </label><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross"></td>'+
			  
	        ' <td id="titem_'+value+'"><label   class="ltotal font-weight-bold ml-2 " id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total" autocomplete="off"></td>'+
			
	        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
	        '</tr>';
	        jq('#dynmic_row').append(trm);
		 }
		
		if(order_type=='2'){
			var trm='<tr id="row_'+value+'">'+
	        '<td style="width: 15%;" id="mitem_"><select type="text" id="orderget_material_'+value+'"  name="material_name1[]" class="form-control get_material" required=""></td>'+
			
	        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="orderuom_'+value+'" name="uom1[]" class="form-control"><option value=""></option></select> </td>'+
			
	        '<td id="qitem_'+value+'"><input type="text" value="" id="qty_'+value+'" name="quantity1[]" class="form-control quantity" required="" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+
			
	        '<td id="pitem_'+value+'"><label   class="lprice font-weight-bold ml-2 " id="orderlprice_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="orderprice_'+value+'" name="price1[]" class="form-control price" autocomplete="off"> <input autocomplete="off" readonly type="hidden" value="" id="opacking_size_'+value+'" name="opacking_size[]" class="form-control opacking_size"> <input autocomplete="off" readonly type="hidden" value="" id="obegpacking_size_'+value+'" name="obegpacking_size[]" class="form-control obegpacking_size"></td>'+
			
			' <td style="width: 15%;" id="rtitem_'+value+'"><select type="text" id="return_type_'+value+'" name="return_type[]" class="form-control" required=""><option value=""></option><option value="1">Good Return</option> <option value="2">Bad Rtuen</option></select></td>'+
			
			'<td style="width: 15%;" id="ritem_'+value+'"><select type="text" id="resion_type_'+value+'" name="resion[]" class="form-control" required=""> <option value=""></option></select></td>'+
			
	        ' <td id="titem_'+value+'"><label   class="ltotal font-weight-bold ml-2 " id="orderltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="ordertotal_'+value+'" name="total1[]" class="form-control total" autocomplete="off"><input value="" id="gross_'+value+'" type="hidden" name="gross1[]" class="form-control gross" autocomplete="off"></td>'+
			
	        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
	        '</tr>';
	        jq('#dynmic_row1').append(trm);
		} 	  
			

		<!--getting material name-->
		    get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				
		     var material_id =  jq('#get_material_'+value+'').val();

			 jq('#row_'+value+'').addClass("stock_itm_"+material_id);
			 var route12 = jq('#route_id1').val();	
			 get_material_details(material_id,value);
			
			 is_vat(material_id,value);
			 is_excise(material_id,value);
			
			 setTimeout(function(){
             var uom_id =  jq('#uom_'+value+'').val(); 
			  get_material_price9(material_id,uom_id,value);
			  get_material_price1(uom_id,material_id,value,route12);
			  get_material_alt_packing_size(uom_id,material_id,value);

             }, 1000);
			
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
			 var route12 = jq('#route_id1').val();	
		     var uom_id =  jq('#uom_'+value+'').val();
			 var material_id =  jq('#get_material_'+value+'').val();
			 get_material_price1(uom_id,material_id,value,route12);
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
	      url: "{{ URL('route_deliver_get_material_detailsUom/') }}"+"/" +material_id1+'/'+row,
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
				    jq('#orderuom_'+row+'').html(respons);
			}
         
          }
       });
     }      <!--end of get_material_details function-->
	 
	  function is_vat(material_id1,row){
				  
		 jq.ajax({
		      url: "{{ URL('route_delevery_get_material_vat/') }}"+"/" +material_id1,
              type:"GET",
              success:function(respons){
				document.getElementById('isvat_'+row+'').value =respons;
				 
             }
          });
       }
	 
	function is_excise(material_id1,row){
				 
	
     }
	 <!--get_material_price-->
	 function get_material_price(uom_id1,material_id1,row){
		var route12 = jq('#route_id1').val();	
		//alert(route12);
		jq.ajax({
		url: "{{ URL('get_material_price11/') }}"+"/" +uom_id1+'/'+material_id1+'/'+route12,     
              type:"GET",
              
          success:function(respons){
            if(respons){
				var resp=respons.split("-");
				
				    var order_type = jq('#order_type').val();
					
				     if(order_type=='')
		            { }
	                if(order_type=='1')	{
						
				        document.getElementById('price_'+row+'').value =resp[0];
				  
				        document.getElementById('lprice_'+row+'').innerHTML  =new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(resp[0]);
					}
					if(order_type=='2')	{
				      document.getElementById('orderprice_'+row+'').value =resp[0];
				  
				      document.getElementById('orderlprice_'+row+'').innerHTML  =new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(resp[0]);
					}
			    }
         
             }
         });
       }     
	   
	   function get_material_price1(uom_id1,material_id1,row,route12){
	     
			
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
	   /*  <!--end of get_material_price function--> */
	   
	   function get_material_alt_packing_size(uom_id1,material_id1,row){
		
		 jq.ajax({
		      url: "{{ URL('get_route_delevery_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
    success:function(respons)
    {
    if(respons)
	{
		    var order_type = jq('#order_type').val();
		     if(order_type=='')
            { }
            if(order_type=='1')	{
		      document.getElementById('begpacking_size_'+row+'').value =respons;
			  document.getElementById('packing_size_'+row+'').value =respons;

					var	result=respons.split("-");
					document.getElementById('begpacking_size_'+row+'').value =result[0];
					document.getElementById('packing_size_'+row+'').value =result[0];
					  jq('#get_material_category_'+row+'').attr('data-id',result[1]);
				      jq('#discount_'+row+'').attr('data-id',result[1]);
					document.getElementById('get_brand_'+row+'').value =result[2];
					document.getElementById('discount_item_'+row+'').value =result[3];
					
		  
			}
			if(order_type=='2')	{
		      
		       document.getElementById('obegpacking_size_'+row+'').value =result[0];
			   document.getElementById('opacking_size_'+row+'').value =result[0];
		      
			}
	    }
         
       }
    });
 }
		<!--get_material_name-->
		function get_material(value){
			jq.ajax({
			url: "{{ URL('route_delivery_get_material/') }}",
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
				              jq('#orderget_material_'+value+'').html(respons);
				              $('#orderget_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						      $('#orderget_material_'+value+'')[0].sumo.reload();
				    }
				}
	         
	          }
	       });
	     }
		 function check_availbl_stock(warehouse1_id,uom_id1,material_id1,row,quantity){
 
				jq.ajax({
				url: "{{ URL('check_availbl_stock_route_delivery/') }}"+"/" +warehouse1_id+'/'+uom_id1+'/'+material_id1,       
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
		<!--get_material_price-->

	function get_material_price9(material_id1,uom_id,row){
		// var warehouse=2;
		var warehouse =  jq('#warehouse_stock_id').val();	
        var reason_type=0;
		
			jq.ajax({
			url: "{{ URL('get_material_price9_route_delivery/') }}"+"/" +warehouse+'/'+material_id1+"/"+uom_id+"/"
			+reason_type,       
			type:"GET",

			success:function(respons)
			{
			if(respons)
			{
				
			
			if(! parseInt(respons)==0)
			{

			var calculate_price1=parseInt(respons);
			var calculate_price=Math.trunc(calculate_price1);
			}
			else
			{
				var calculate_price=respons;  
			}
	
			document.getElementById('lavl_stock'+row+'').innerHTML  = calculate_price;
			}

			}
		});
		}
	 <!-- reseting Value-->
    	 function reset_value1(row){ 
			jq('#gross_'+row+'').val('');
		        
		        <!--for lebel-->
				var order_type = jq('#order_type').val();
				if(order_type=='')
		        { }
	            if(order_type=='1')
			    {
					jq('#vat_'+row+'').val('');
				//    document.getElementById('lvat_'+row+'').innerHTML='';	
				   document.getElementById('orderqty_'+row+'').value ='';
				   jq('#price_'+row+'').val('');
				   document.getElementById('lprice_'+row+'').innerHTML='';
				   jq('#total_'+row+'').val('');
				   document.getElementById('ltotal_'+row+'').innerHTML='';
				//    document.getElementById('net_amount_'+row+'').value ='';
				   document.getElementById('ldiscount_'+row+'').innerHTML='';
				   jq('#discount_'+row+'').val('');
				//    document.getElementById('excise_'+row+'').value ='';
				//    document.getElementById('lexcise_'+row+'').innerHTML='';
	            }
				if(order_type=='2')
				 {
					   document.getElementById('qty_'+row+'').value ='';
					   document.getElementById('orderprice_'+row+'').value ='';
					   document.getElementById('orderlprice_'+row+'').innerHTML='';
					   document.getElementById('ordertotal_'+row+'').value ='';
					   document.getElementById('orderltotal_'+row+'').innerHTML='';
				  }
		       }
			 
				<!--get_resion-->
			    function get_resion(get_resion,row)
				{		 
					 jq.ajax({
					 url: "{{ URL('route_order_get_resion/') }}"+"/" +get_resion,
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
			
	/*  Insert record */			 
	$("#submit").click(function(){
		var finalqty = 0;  
				
			$('.is_greatter_qty').each(function() {
				var count_greatter_qty = $(this).val() - 0;
				finalqty += count_greatter_qty;
			});

			if (finalqty > 0) {
				Swal.fire({
					icon: 'error',
					title: 'Material Is Out Of Stock!',
				});
				return false; // Prevent form submission

				
			}   else{
		var token =  $('input[name="csrfToken"]').attr('value'); 
		
        const get_material=[];
        const brand=[]; 
        const material_category=[];
        const discount_item=[];
        const uom=[];
        const quantity=[]; 
        const rowm=[];
        const is_greatter_qty=[];
        const price=[];
        const packing_size=[];
        const begpacking_size=[];
        const pricing_plan=[];
        const vat=[];
        const isvat=[];
        const net_amount=[];
        const discount=[];
        const discount_id=[];
        const discount_type=[];
        const gross=[];
        const total=[];


        var order_type=$('#order_type').val();
        var order_number=$('#order_number').val();
		var vat_flag_store=$('#vat_flag_store').val();
        var order_date=$('#order_date').val();
        var salesman_id=$('#salesman_id').val();
        var pricing_plan_applied=$('#pricing_plan_applied').val();
        var footer_amount_totali=$('#footer_amount_totali').val();
        var gross_amount_totali=$('#gross_amount_totali').val();
        var vat_amount_totali=$('#vat_amount_totali').val();
        var discount_amount_totali=$('#discount_amount_totali').val();
        var net_amount_totali=$('#net_amount_totali').val();
        var invoice_amount_totali=$('#invoice_amount_totali').val();
        var region=$('#region').val();
        var customer_segment=$('#customer_segment').val();

        $.each($(".get_material"), function() {

			get_material.push($(this).val()); 
        });
 
        $.each($(".uoms"), function() {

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
 
        $.each($(".pricing_plan"), function() {

			pricing_plan.push($(this).val()); 
        });

        $.each($(".vat"), function() {

			vat.push($(this).val()); 
        });
 
        $.each($(".net_amount"), function() {

        net_amount.push($(this).val()); 
        });

        $.each($(".discount"), function() {

			discount.push($(this).val()); 
        });

        $.each($(".discount_id"), function() {

			discount_id.push($(this).val()); 
        });
 
        $.each($(".gross"), function() {

			gross.push($(this).val()); 
        });

        $.each($(".total"), function() {

			total.push($(this).val()); 
        });
          if(salesman_id=='')
		   {
			     Swal.fire({
					icon: 'error',
					title: 'Please Select Salesman', 
					showCancelButton: false,
					confirmButtonText: 'Ok'
					}) 
		   }
		   else{
				$('#submit').attr('disabled',true); 
				let formData = new FormData();

				formData.append("order_typehidden", order_type); 
				formData.append("order_number", order_number); 
				formData.append("order_date", order_date); 
				formData.append("salesman", salesman_id);  
				formData.append("footer_amount_totali", footer_amount_totali); 
				formData.append("gross_amount_totali", gross_amount_totali); 
				formData.append("vat_amount_totali", vat_amount_totali);
				formData.append("discount_amount_totali", discount_amount_totali);
				formData.append("net_amount_totali", net_amount_totali);
				formData.append("invoice_amount_totali", invoice_amount_totali);
				formData.append("pricing_plan_applied", pricing_plan_applied);
                formData.append("vat_flag_store", vat_flag_store); 
				 
				formData.append("material_name", get_material);
				formData.append("uom", uom);
				formData.append("quantity", quantity);
				formData.append("price", price);
				formData.append("packing_size", packing_size);
				formData.append("pricing_plan", pricing_plan);
				formData.append("vat", vat);
				formData.append("net_amount", net_amount);
				formData.append("discount", discount); 
				formData.append("discount_id", discount_id); 
				formData.append("gross", gross); 
				formData.append("total", total); 
				  
				$.ajaxSetup({
				headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				}
				});

          $.ajax({
              
				url:"{{route('route_sales_delivery_store')}}",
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
									  location.replace("{{ URL('route_delivery_list/') }}");
							}, 1000); 
								  
							}else{
								Swal.fire({
								icon: 'error',
								title: ''+responce.message, 
								showCancelButton: false,
								confirmButtonText: 'Ok'
								}) 
								
							}
                   
                }
				 
          });
				return false;
		}
		}
  });
	 
	<!-- Deleting row-->
		function deleteRow(r,row) {
		
		       $('#submit').prop('disabled', true);
               var i=0;
		       $('.loadering').show();
                  jq('.total').each(function() {
					  i++;
					});	 
				   
				// if(row === 0)
				//  {
				// 		Swal.fire({
				// 		icon: 'error',
				// 		title: 'You Can Not Remove First Row!',
				// 	   })
				// 	  $('.loadering').hide();
						
				//  }
				// else
				//  {
	               var i = r.parentNode.parentNode.rowIndex;
		           var order_type = jq('#order_type').val();
		
					if(order_type=='')
					{}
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
					   const iterator = index.values();				
					   var i=0;
					   for (const letter of iterator)
					    {
							baseqty=baseqty+parseInt(packing_size_array[letter]);
						}
				
				       var warehouse1_id =  jq('#warehouse_stock_id').val();	
				               	
			           check_availbl_stock(warehouse1_id,uom_id,dmaterial_id,row,baseqty);
                       
						/* STOCK CHECK END */
						var cat_wise_total = 0;

						jq('.total').each(function() {

							  var total_value=parseInt(jq(this).val());
							  cat_wise_total+=total_value;

						}).promise().done( function(){ 
							  getting_item();
						
						});
									
						function getting_item()
						 {
							  const mat_array = [];
							  var i=0;
							  jq('.get_material').each(function() {
										mat_array[i] = jq(this).val();
										i++;
								}).promise().done( function(){ 
								
									get_discount(mat_array,dcategory_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value);
							 });

						 }
		                var discount_applied_on = jq('#discount_applied_on').val();

						if(quantity=='')
						 {
							quantity=0; 
						 }
 
					    async  function  get_discount(mat_array,dbrand_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value){
					
					    await jq.ajax({
							url: "{{ URL('route_invoice_get_discount/') }}"+"/" +mat_array+'/'+dbrand_id+"/" +cat_wise_total+"/" +dcategory_id+'/'+discount_for+'/'+quantity+'/'+customer_segment+'/'+customer_region,
							type:"GET",
							success:function(respons)
							 {
								var result=respons.split("-");
										if(result[1]>0)
										 {
											discount_flag=1;
											get_discount_reverse_calculation(result[1],result[2],1);
										 }
										else
										 {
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
	        // }
        }
 
</script>	  
