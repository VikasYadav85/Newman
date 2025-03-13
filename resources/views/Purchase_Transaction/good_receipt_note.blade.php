@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
              
     <div> Add Good Receipt Note </div>
            
    </div>  <!-- end page title heading -->
                            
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
	  <form id="material_form" onsubmit="return checkForm(this);" class="" method="post">
	  {{ csrf_field() }}
		               
      <div class="form-group row">
	  <div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" for="distribution_type" class=""> GRN Number</label>
			 <input type="text" id="" name="" class="form-control" value="{{$last_code}}" autocomplete="off" readonly>
			</div>  
	    </div>

	   <div class="col-md-4">
		<div class="position-relative form-group"  id="distribution_type1">
		  <label  class="font-weight-bold ml-2" for="distribution_type" class="">Order Type</label>
			<select class="mb-2 form-control" name="order_type1" id="order_type1" {{request()->route('flag')? 'disabled':''}}>
             @if(request()->route('id'))  
            <option value=""></option>  

			   @foreach($supliertype as $supplier )
			    <option {{request()->route('flag')==$supplier->id ? 'selected':''}} value="{{$supplier->id}}">{{$supplier->supplier_type_code}} - {{$supplier->supplier_type_name}} </option>
			   @endforeach
			

             @else				 
			<option value=""></option>  
			   @foreach($supliertype as $supplier_type )
			    <option  value="{{$supplier_type->id}}">{{$supplier_type->supplier_type_code}} - {{$supplier_type->supplier_type_name}} </option>
			   @endforeach
			
			@endif
            </select>
			
			<input  maxlength="120" name="order_type" id="order_type"  type="hidden" class="form-control" value="{{request()->route('flag')? request()->route('flag'):''}}" autocomplete="off" required>
	    </div>     <!--position-relative form-group-->
	   </div>
	  
	   <div class="col-md-4" id="hidden_manufuture" style="display:none" > 
		<div class="position-relative form-group"> 
		<label  class="font-weight-bold" for="customer_type" class=""> Manufacturer </label> 
		@if(request()->route('id'))
		<input type="text"  class="mb-2 form-control outlet" name="" id="" readonly value="{{isset($supplier_manufacturer->supplier_code) ? $supplier_manufacturer->supplier_code : ''}} - {{isset($supplier_manufacturer->supplier_name) ? $supplier_manufacturer->supplier_name : ''}}"  >  
		<input type="hidden" class="mb-2 form-control outlet" name="supplier_namea" id="supplier_ids" value="{{isset($supplier_manufacturer->id) ? $supplier_manufacturer->id : ''}}"  >  
		@else
		<input type="text"  class="mb-2 form-control outlet" name="" id="" readonly value="{{isset($supplier_manufacturer->supplier_code) ? $supplier_manufacturer->supplier_code : ''}} - {{isset($supplier_manufacturer->supplier_name) ? $supplier_manufacturer->supplier_name : ''}}"  >  
		<input type="hidden" class="mb-2 form-control outlet" name="supplier_namea" id="supplier_ids" value="{{isset($supplier_manufacturer->id) ? $supplier_manufacturer->id : ''}}"  >  
		@endif
	     </div>       <!--position-relative form-group-->
	   </div> 
	  
	  
       <div class="col-md-4"  style="display:none" id="supplier_data">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Supplier :</label>
		  	<input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" >						
		   <select  class="mb-2 form-control" name="supplier_id"  id="supplier_id" {{request()->route('flag')? 'disabled':''}}> 
		    
		    @if(request()->route('id'))
			@if($result)
			 @foreach($suppliername as $supp)
				<option {{ $result->supplier_id == $supp->id ? 'selected' : '' }} value="{{ $supp->id }}">{{ $supp->supplier_code }} - {{  $supp->supplier_name }}</option>
			 @endforeach
		   @else	
		   @foreach($suppliername as $supp)
				<option value="{{ $supp->id }}">{{ $supp->supplier_code }} - {{  $supp->supplier_name }}</option>
			 @endforeach
			 @endif 

		   @else	
		     <option value=""></option>
			  
		    @endif 
		 	 	
		   </select>
		   <input maxlength="120" name="order_typehidden" id="order_typehidden" type="hidden" class="form-control" value="" autocomplete="off" required> 
		    <input type="hidden" id="grn_code" name="grn_code" class="form-control" value="{{$last_code}}" autocomplete="off"> 
	
		</div>     <!--position-relative form-group-->
	   </div>
	 
	   @if(request()->route('id'))
	     
	     @if(count($distributor_id)>1)
	    <div class="col-md-4 distibutor_data" style="display:none;">  
		   <div class="position-relative form-group">
		      <label class="font-weight-bold ml-2" for="route" class="">Distributor<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" >
			    <select class="mb-2 form-control country1" name="distributor" id="distributor" required >  
                     <option value=""> </option>
					   @foreach($distributor_id as $distributor)
                        <option {{request()->route('id')==$distributor->id ? 'selected' : ''}} value ="{{$distributor->id}}">{{$distributor->customer_code}} - {{ucfirst($distributor->customer_name)}}</option>
                        @endforeach
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
     
	 @else 
          <input maxlength="120" readonly name="distributor" id="distributor"  type="hidden" class="form-control" value="{{isset($distributor_id[0]->id) ? $distributor_id[0]->id : ''}}" autocomplete="off" required>
       @endif 
		  @else
		   @if(count($distributor_id)>1)
		   <div class="col-md-4 distibutor_data" style="display:none;"> 
		   <div class="position-relative form-group">
		      <label class="font-weight-bold ml-2" for="route" class="">Distributor<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" >
		         <select class="mb-2 form-control country1" name="distributor" id="distributor" required >  
                     <option value=""> </option>
                        @foreach($distributor_id as $distributor)
                        <option value ="{{$distributor->id}}">{{$distributor->customer_code}} - {{ucfirst($distributor->customer_name)}}</option>
                        @endforeach
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
     @else 
	   <input maxlength="120" readonly name="distributor" id="distributor"  type="hidden" class="form-control" value="{{isset($distributor_id[0]->id) ? $distributor_id[0]->id : ''}}" autocomplete="off" required>
       @endif
			@endif  
	  
		 <input maxlength="120" name="order_typehidden" id="order_typehidden" type="hidden" class="form-control" value="" autocomplete="off" required> 
		    <input type="hidden" id="grn_code" name="grn_code" class="form-control" value="{{$last_code}}" autocomplete="off">
			
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 <label  class="font-weight-bold ml-2" for="customer_type" class="">Purchase Order: </label>
		 <select class="mb-2 form-control" name="purchase_order_number" id="purchase_order_number" {{request()->route('flag')? 'disabled':''}}> 	
		   @if(request()->route('order')) 
		   
             @if(request()->route('flag')==1)  				 
			       @foreach($order_name as  $details1)														
						<option {{request()->route('order')==$details1->id ? 'selected':''}} value="{{$details1->id}}">
						{{$details1->purchase_order_number}} ({{$details1->supplier_code}} -{{$details1->supplier_name}})
						</option>														
					@endforeach			        
			  @else
			       @foreach($order_name as  $details1)												
						<option {{request()->route('order')==$details1->id ? 'selected':''}} value="{{$details1->id}}">
						{{$details1->purchase_order_number}}  ({{$details1->supplier_code}} -{{$details1->supplier_name}})
						</option>																			  
					@endforeach	
			  @endif
			@else
			@endif	
			
         </select> 		  
		</div>     <!--position-relative form-group-->
	   </div>
	  </div>      <!--form-group row--> 
      <!--  add row -->        
       <section>
	  <!--for distributor-->
		@php				
		$j='';					
		@endphp		 	 
		 @if(request()->route('id'))		 
              @php
			  $k='';
			 @endphp				 
			<div id="return_table" class="panel panel-footer" style="overflow-x: auto; width: 100%;">
             <table class="table table-bordered" id="myTable1" style="table-layout: fixed;">
			  <thead>
               <tr>
				<th style="width:42%; text-align: center;">Material</th>
				<th style="width:12%; text-align: center;">UOM</th>				
				<th style="width:12%; text-align: center;">Unit Price</th>
				<th style="width:9%; text-align: center;">Order Qty</th>
			    <th style="width:8%; text-align: center;">GRN Qty</th>			   
				<th style="width:13%; text-align: center;">Total</th>     
				<th style="width:"></th>
			   </tr>
			  </thead>			  				
			  <tbody id="dynmic_row1">				 
				@foreach($get_data_details as $key => $details)
				
				@if($details->base_qty > 0)
				@php
				  $altpacksize1=$details->base_qty/$details->quantity;
				  @endphp 
				@else
				@php
				   $altpacksize1=$details->quantity;
				   @endphp 
                @endif
			
			   <tr id="row_{{$key}}">
				<td style="width: 15%;" id="mitem_0" >
				 <select disabled style="text-align:left;" placeholder="{{$key}}" type="text" required id="orderget_material_{{$key}}" name="material_name1[]" class="form-control mat1 material_sumo mat_sumo order_material">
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
				 <select disabled placeholder="{{$key}}" style="text-align:left;" id="orderuom_{{$key}}" name="uom1ii[]" class="form-control oums1">				  			      
				  @foreach($material_master2 as $uom_name)
				  <option {{$details->uom==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">
					{{$uom_name->unit_notation}}
				  </option> 
				  @endforeach
				 </select>
				  <input value="{{$details->uom}}"  type="hidden" name="uom1[]" class="form-control">
				</td>				
						
				<td id="pitem_{{$key}}" style="text-align:right;">							
				 <label style="text-align:center;" class="lprice font-weight-bold ml-2" id="orderlprice_{{$key}}" for="comment">  {{number_format($details->unite_price,2)}}  
				 </label>							
				 <input  value="{{$details->unite_price}}"  id="orderprice_{{$key}}" type="hidden" name="price1[]" class="form-control price" autocomplete="off">
				 <input autocomplete="off" value="{{$details->base_qty}}" id="opacking_size_{{$key}}" type="hidden" name="opacking_size[]" class="form-control opacking_size">
				 <input autocomplete="off" value="{{$altpacksize1}}"  id="obegpacking_size_{{$key}}" type="hidden" name="obegpacking_size[]" class="form-control obegpacking_size">
				 <input autocomplete="off" value="0"  id="dis_flag_{{$key}}" type="hidden"  class="form-control dis_flag">				
				 <input value=""  id="discount_{{$key}}" type="hidden" name="discount[]" class="form-control discount" autocomplete="off">
				
                <!--  vat info -->				
				<input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">				 
				<input value="{{$details->vat}}"  id="temp_vat_{{$key}}" type="hidden" name="temp_vat[]" class="form-control temp_vat" autocomplete="off">				  
				<input autocomplete="off" value="{{$details->material_vat}}"  id="isvat_{{$key}}" type="hidden" name="isvat[]" class="form-control isvat" required="">				  
				   <!-- End  vat info -->				   
				    <!--  Net ammount info -->						
				<input autocomplete="off" value="{{$details->net_amount}}"  id="net_amount_{{$key}}" type="hidden" name="excise_amount[]" class="form-control excise_amount">
				<input autocomplete="off" value="{{$details->net_amount}}"  id="temp_net_amount_{{$key}}" type="hidden" name="temp_excise_amount[]" class="form-control temp_excise_amount"> 
				<input value="{{$details->net_amount >1 ? $details->material_excise:''}}" readonly id="isexcise_0" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off">
				 
				   <!-- End  ammount info -->
				</td>
				<td id="order_qitem_{{$key}}" style="text-align:right;">
				<label style="text-align:center;" class="lprice font-weight-bold ml-2" id="orderlprice_{{$key}}" for="comment">  {{number_format($details->quantity)}}  
				</label>
				<input  value="{{$details->quantity}}" id="order_hqty_{{$key}}" type="hidden" name="order_hquantity1[]" class= "form-control order_hquantity order_horder_get_qty" autocomplete="off">
				</td>
				
				<td id="qitem_{{$key}}">
				 <input required value="{{$details->quantity}}" style="text-align:right;" id="qty_{{$key}}" type="text" name="quantity1[]" class= "form-control quantity order_get_qty"  autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
				 <input  value="{{$details->quantity}}" id="hqty_{{$key}}" type="hidden" name="hquantity1[]" class= "form-control hquantity horder_get_qty" autocomplete="off">
				</td>
				 
		  		<td id="titem_{{$key}}" style="text-align:right;">
				 <label   class="ltotal font-weight-bold ml-2 " id="orderltotal_{{$key}}" for="comment"> 
				  {{number_format($details->total,2)}}  
				 </label>
				 <input value="{{$details->total}}"  id="ordertotal_{{$key}}" type="hidden" name="total1[]" class="form-control total" autocomplete="off">
				 <input value="{{$details->total}}"  id="temp_ordertotal_{{$key}}" type="hidden" name="temp_total1[]" class="form-control temp_total" autocomplete="off">
				 <input value="{{$details->gross_total}}" id="temp_gross_{{$key}}" type="hidden" name="temp_gross1[]" class="form-control temp_gross" autocomplete="off">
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
            </div>      <!---return_table-->			
			 <!-- hidden fielde-->
		   </section>         
			 
            <input value="{{$get_data->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control" autocomplete="off">			
            <input value="{{$get_data->total_gross}}" id="temp_gross_amount_totali" type="hidden" name="temp_gross_amount_totali" class="form-control" autocomplete="off">			 
			<input value="{{$get_data->total_invoice_value}}" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control" autocomplete="off">
			<input value="{{$get_data->total_vat}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control" autocomplete="off">			
			<input value="{{$get_data->total_vat}}" id="temp_vat_amount_totali" type="hidden" name="temp_vat_amount_totali" class="form-control" autocomplete="off">			
			<input value="{{$get_data->excise_total}}" id="excise_amount_totali" type="hidden" name="excise_amount_totali" class="form-control" autocomplete="off">			
			<input value="{{$get_data->excise_total}}" id="temp_excise_totali" type="hidden" name="temp_excise_totali" class="form-control" autocomplete="off">			
			<input value="{{$get_data->total_invoice_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control" autocomplete="off">			
			<input value="{{$get_data->total_invoice_value}}" id="temp_invoice_amount_totali" type="hidden" name="temp_invoice_amount_totali" class="form-control" autocomplete="off">
			
			<!--  End add row -->
			<div class="full-width-box">
			<table class="table auto-width-table table-bordered float-right">			   
				@php
				$space=" ";
				@endphp			       
			 <tr>
			  <td  class="bg-faded"><strong class="float-left">Basic Amount:{{$space}}({{$login_user->currency_notation}})</strong></td>
			  <td id="" class="font-weight-bold">   
			   <span class="font-weight-bold float-right" id="gross_amount_total">{{number_format($get_data->total_gross,2)}}</span>
			  </td>
			 </tr>
			        
			 <tr id="tr_vat">
			  <td  class="bg-faded">
			   	<strong class="float-left">VAT Amount: {{$space}}({{$login_user->currency_notation}})</strong>
			  </td>
			  <td id="" class="bg-white font-weight-bold">  
			    <span class="font-weight-bold float-right"  id="vat_amount_total">{{number_format($get_data->total_vat,2)}} </span>
			   </td>
			  </tr>
			 
			   <tr id="tr_discount">			         
			   <td class="bg-faded">
			    <strong class="float-left">Excise:{{$space}}({{$login_user->currency_notation}})</strong>
			   </td>
			            
			    <td class="bg-white font-weight-bold"> 
			      <span class="font-weight-bold float-right" id="excise_amount_total">{{number_format($get_data->excise_total,2)}}</span>
			    </td>			        
			   </tr>
			   
			   <tr>
			    <td class="bg-faded">
			       	<strong class="float-left">GRN Value:{{$space}}({{$login_user->currency_notation}})</strong>
			    </td>
			            
			    <td id="" class="bg-white font-weight-bold">  
			      <span class="font-weight-bold float-right " id="invoice_amount_total">{{number_format($get_data->total_invoice_value,2)}}</span>
			    </td>
			   </tr>			   
		     </table>
            </div>          
            @endif	

            <div class="full-width-box text-center">
		       <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
				<a href="{{route('good_receipt_note_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 			 
			</div>    <!--container-->
           </form>
          </div>   <!--card-body-->
         </div>    <!--main-card mb-3 card-->
       </div>   <!--tab-pane tabs-animation fade show active-->
    </div>   <!--tab-content-->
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
	   })
	   
	   @if(request()->route('flag')==1) 
		 
			    $(".distibutor_data").show();
				$("#hidden_manufuture").hide(); 
				$("#supplier_data").show();
	         
		@else

		    $("#hidden_manufuture").hide(); 
            $("#supplier_data").show();
			document.getElementById("distributor").value = order_type;
	        document.getElementById("distributor").disabled = true;
			  
	   @endif
	   
	$('#order_type1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#purchase_order_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('.mat_sumo').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

   var supplier_id = jq('#supplier_id').val();
   var distributor_id = jq('#distributor').val();   
   
    $("#purchase_order_number").change(function(){
		var purchase_order_number = jq('#purchase_order_number').val();
		var supplier_id = jq('#supplier_id').val();
		var distributor_id = jq('#distributor').val();
	    var order_type = jq('#order_type').val();
	    if(order_type==1)
		{	

			  var flag=order_type;
			  location.replace("{{ URL('good_receipt_note/') }}"+"/"+supplier_id+'/'+purchase_order_number+'/'+flag);
 
		}
		else
		{
			  var flag=order_type;
			location.replace("{{ URL('good_receipt_note/') }}"+"/"+supplier_id+'/'+purchase_order_number+'/'+flag);			   
		}	
	   jq('#purchase_order_number').prop("disabled", true);

    }); 
	
	
	$("#order_type1").change(function(){
      var order_type = jq('#order_type1').val();
	//   jq('#order_type1').prop("disabled", true);
	  jq('#order_type').val(order_type);
	    if(order_type==1)
		 {
			$("#hidden_manufuture").hide(); 
			$(".distibutor_data").show();
			$("#supplier_data").show();
			
			   var distributor_id = "manufacturer";
			   var flag="manufacturer";
			//  get_order_number(order_type,flag);
			 get_supplier_type(order_type)			 
		
		 }
		else
		 {

			$("#supplier_data").show();
			$(".distibutor_data").hide();
			$("#hidden_manufuture").hide();
			document.getElementById("distributor").value = order_type;
	        document.getElementById("distributor").disabled = true;
			get_supplier_type(order_type)			 
		 }
	  
	});

	function get_supplier_type(order_type){
       jq.ajax({
            url:"{{URL('get_supplier_type/')}}"+"/"+order_type,
			type:"GET",
			success:function(respons){
				jq('#supplier_id').html(respons);
		        $('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		        $('#supplier_id')[0].sumo.reload();
			}
	   });
	}
    
    $("#supplier_id").change(function(){
     var supplier_id = jq('#supplier_id').val();
	 $('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 $('#supplier_id')[0].sumo.reload();   
	  
	 document.getElementById("order_typehidden").value = supplier_id;
	//  document.getElementById("supplier_id").disabled = true;
	  var flag="supplier";
	  var flag1="manufacturer";
	  var order_type = jq('#order_type1').val();
	   
     if(order_type==1){
		get_order_number(supplier_id,flag1);	  

	 }else{
		get_order_number(supplier_id,flag);	  

	 }
   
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

    }); 

 $("#distributor").change(function(){
     var distributor_id = jq('#distributor').val();
	 $('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 $('#distributor')[0].sumo.reload();   
	   var flag="manufacturer";
	 get_order_number(distributor_id,flag);	  
    });
		
		 
	function get_order_number(supplier_id,flag)
	{
		jq.ajax({
		url: "{{ URL('get_good_receipt_note_order/') }}"+"/" +supplier_id+"/" +flag ,       
        type:"GET",
        
        success:function(respons)
        {
            if(respons)
			{				 
				jq('#purchase_order_number').html(respons);
				$('#purchase_order_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#purchase_order_number')[0].sumo.reload(); 
                 //alert('hh');				
			}
         }
       });
     }
 	 });
	 
	  jq('tbody').delegate('.quantity,.price','keyup',function(){		 
		  $('#submit').prop('disabled', true);	
       });
         <!--row calculation-->
         jq('tbody').delegate('.quantity,.price','focusout',function(){
			jq('#img').show();
	    	$('.loadering').show();
			
	     var gst=0;
	     var exc=0;
	     var per=100;
         var tr=jq(this).parent().parent();
         var quantity=tr.find('.quantity').val();
		 
		 var input_qty=tr.find('.quantity').val();
         var real_qty=tr.find('.hquantity').val();
         var temp_qty=0;

	   if(Number(input_qty)>Number(real_qty))
		 {
			 Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Enter Quantity More Than '+real_qty+'!',
				})
				tr.find('.dis_flag').val(1);
				$('#submit').prop('disabled', true);
		 }
		 else
		 {
			tr.find('.dis_flag').val(0);
			
	     }
		 
		 temp_qty=Number(real_qty)-Number(input_qty);
		 
		 var supplier_id = jq('#supplier_id').val();
	
		 var begpacking_size1=tr.find('.obegpacking_size').val();
			
		
		if(quantity=='')
		{
			reset_value();
			function reset_value(){
		
		      tr.find('.total').val('');
              tr.find('.gross').val('');
              tr.find('.excise').val('');
		      tr.find('.vat').val('');
		      tr.find('.excise_amount').val('');
		      tr.find('.lnet_amount').text('');
			  tr.find('.ltotal').text('');
			  tr.find('.ltin_no').text('');
              tr.find('.lvat').text('');
			  tr.find('.lexcise').text('');
			  tr.find('.quantity').val('');
			   
		     }
		
	    }
		else
		{
        var price=tr.find('.price').val();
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
		var actual_alt_packing_size=(quantity*begpacking_size1);
	<!--calculate vat for setting in input-->
		var vat=(price*gst/per)*quantity;
		var temp_vat=(price*gst/per)*temp_qty;
		
		var total=(quantity*price);
		var temp_total=(temp_qty*price);
		
		var gross=(quantity*price);
		var temp_gross=(temp_qty*price);
		var supplier_id = jq('#supplier_id').val();
			 if(supplier_id=='1')
			{
				
				tr.find('.packing_size').val(actual_alt_packing_size);
				
			}
			 else{
				 tr.find('.opacking_size').val(actual_alt_packing_size);
			 }
		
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

        tr.find('.total').val(total);
        tr.find('.temp_total').val(temp_total);
        tr.find('.gross').val(gross);
        tr.find('.temp_gross').val(temp_gross);
		tr.find('.vat').val(vat);
		tr.find('.temp_vat').val(temp_vat);
		
		<!--for lebel -->
        tr.find('.ltotal').text(total_value1);
        tr.find('.lvat').text(vat_value1);
	
 	   <!--getting stored vat-->
		var get_vat=tr.find('.vat').val();
		var get_temp_vat=tr.find('.temp_vat').val();
		var total1=tr.find('.total').val();
		var total12=tr.find('.temp_total').val();
		
		<!--for getting excise-->
		var excise=(total1*exc/per);
		var excise_amount=(total1-get_vat);
		
		var temp_exe = (total12*exc/per);
		var excise = (total1*exc/per);
		 
		var temp_excise_amount=(total12-get_temp_vat);
	    var excise_value1 = excise.toLocaleString(
	      undefined, 
	      { minimumFractionDigits: 2}
	      );
		 
		tr.find('.excise_amount').val(Math.trunc(excise));
		tr.find('.temp_excise_amount').val(Math.trunc(temp_exe));
		tr.find('.lnet_amount').text(Math.trunc(excise)+'.00');

		var counter=0;

	
		 
		}
		
       calculate();  
    });
	
       <!-- reset value-->
	  <!--total calculation-->
		function calculate(){
		 var ftotal=0;
		 var temp_total=0;
		 var fnet_total=0;
		 var temp_net_total=0;
		 var temp_vat=0;
		 var fvat=0;
		 var fgross=0;
		 var temp_gross=0;
		 var fexcise=0;
		 var fprice=0;
		<!-- total calculation-->
       
		 
	 
	  setTimeout(function(){
        jq('.temp_vat').each(function() {
	    var tmpvat=jq(this).val()-0;
	    temp_vat+=tmpvat;
	     });
		 
		 document.getElementById("temp_vat_amount_totali").value  = temp_vat;
	  }	, 200);
	  
	   setTimeout(function(){
        jq('.temp_excise_amount').each(function() {
	    var tmptemp_net_total=jq(this).val()-0;
	    temp_net_total+=tmptemp_net_total;
	     });
		 
		 document.getElementById("temp_excise_totali").value  = temp_net_total;
	  }	, 200);
	  
	  
	   setTimeout(function(){
        jq('.temp_total').each(function() {
	    var tmptotal=jq(this).val()-0;
	    temp_total+=tmptotal;
	     });
		
		 document.getElementById("temp_invoice_amount_totali").value  = temp_total;
	  }	, 500);
	  
	   setTimeout(function(){
        jq('.temp_gross').each(function() {
	    var tmpgross=jq(this).val()-0;
	    temp_gross+=tmpgross;
	     });
		 
		 document.getElementById("temp_gross_amount_totali").value  = temp_gross;
	  }	, 200);
	  
	  
  <!-- net total-->
    setTimeout(function(){
    jq('.excise_amount').each(function() {
    var net_total=jq(this).val()-0;
    fnet_total+=net_total;
	});
	
	var net_total_value = fnet_total.toLocaleString(
    undefined, 
    { minimumFractionDigits: 2 }
    );
    
	
    document.getElementById("excise_amount_totali").value = fnet_total;
	document.getElementById("excise_amount_total").innerHTML  = fnet_total;
    }, 200);

    <!-- vat total-->
    setTimeout(function(){
    jq('.vat').each(function() {
    var vat_total=jq(this).val()-0;
	fvat+=vat_total;
	});
	//let fvat = final_totals.toFixed(2);	
    var vat_value = fvat.toFixed(
    2 );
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
	 
	 setTimeout(function(){
        jq('.total').each(function() {
	    var total=jq(this).val()-0;
	    ftotal+=total;
	});
	 	//$final_total = 	ftotal+fvat+fgross ;
		 final_totals=fnet_total+fvat+fgross;
		 let final_total = final_totals.toFixed(2);	
     var total_value = final_total.toLocaleString(
     undefined, 
     { minimumFractionDigits: 2 }
    );
   document.getElementById("invoice_amount_total").innerHTML  = total_value;
   
   document.getElementById("invoice_amount_totali").value = final_total;
   
    }, 200);

	     setTimeout(function(){			  
				$('.loadering').hide();	
				var counter=0;
			
				$('.dis_flag').each(function() {
					counter = parseInt(counter) + parseInt($(this).val());
					
				});
			
				if(parseInt(counter)>0){
                     
					$('#submit').prop('disabled', true);

				}else{
					$('#submit').prop('disabled', false);
					
				}
	
				  
	        }, 1000);

    } 

		   <!--end calculation	-->	
		   <!--add row	-->	
		      var inc1='';
		     var supplier_id = jq('#supplier_id').val();
			  if(supplier_id=='')
				 { }
			 if(supplier_id=='1')	 
			    inc1 =  jq('#inc').val();
			 if(supplier_id=='2')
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
		var supplier_id = jq('#supplier_id').val();
		 if(supplier_id=='')
		 {
			 Swal.fire({
				  icon: 'error',
				  title: 'Select Order Type First!',
				})
			  }
		 
         if(supplier_id=='1'){
			
	        var trm='<tr id="row_'+value+'">'+
	        '<td style="width: 15%;" id="mitem_"><select style="text-align:left;" type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""></td>'+
			
	        '<td id="uitem_'+value+'" style="width: 10%;"><select style="text-align:left;" type="text" id="uom_'+value+'" name="uom[]" class="form-control"><option value=""></option></select> </td>'+
			
	        '<td id="qitem_'+value+'"><input type="text" style="text-align:right;" value="" id="orderqty_'+value+'" name="quantity[]" class="form-control quantity" required="" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+
			
	        '<td id="pitem_'+value+'" style="text-align:right;"><label   class="lprice font-weight-bold ml-2 " id="lprice_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price" autocomplete="off"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size">'+
			
	         ' <td id="ditem_'+value+'" style="text-align:right;"><label   class="ldiscount font-weight-bold ml-2 " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount" autocomplete="off"></td><input autocomplete="off"  type="hidden" value="" id="dis_flag_'+value+'" class="form-control dis_flag" ></td>'+
			
			
			'<td id="vitem_'+value+'" style="text-align:right;"><label   class="lvat font-weight-bold ml-2" id="lvat_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required="" autocomplete="off"><input autocomplete="off" readonly type="hidden" value="0" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+
			
			'<td id="eitem_'+value+'" style="text-align:right;"><label   class="lexcise font-weight-bold ml-2 " id="lexcise_'+value+'" for="comment">     </label><input value="" readonly id="excise_'+value+'" type="hidden" name="excise[]" class="form-control excise" required="" autocomplete="off"> <input value="" readonly id="isexcise_'+value+'" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off" required=""><input readonly type="hidden" value="" id="net_amount_'+value+'" name="excise_amount[]" class="form-control excise_amount" autocomplete="off"> </td>'+
			
			
	        ' <td id="titem_'+value+'" style="text-align:right;"><label   class="ltotal font-weight-bold ml-2 " id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total" autocomplete="off"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross" autocomplete="off"></td>'+
			
	        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
	        '</tr>';
	        jq('#dynmic_row').append(trm);
		 }
		
		 
		<!--getting material name-->
		    get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				
		     var material_id =  jq('#get_material_'+value+'').val();
			 //alert(material_id+' '+value);
			 get_material_details(material_id,value);
			 is_vat(material_id,value);
			 is_excise(material_id,value);
			
			 setTimeout(function(){
             var uom_id =  jq('#uom_'+value+'').val();  
             get_material_price(uom_id,material_id,value);
			 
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
			 get_material_price(uom_id,material_id,value);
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
	      url: "{{ URL('good_receipt_note_get_material_detailsUom/') }}"+"/" +material_id1+'/'+row,
	      type:"GET",
          success:function(respons)
          {
            if(respons){
				var supplier_id = jq('#supplier_id').val();
				if(supplier_id==''){
					}
	                if(supplier_id=='1')	
				    jq('#uom_'+row+'').html(respons);
					if(supplier_id=='2')	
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
				 
		 jq.ajax({
		      url: "{{ URL('route_delevery_get_material_excise/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons)
          {
				 document.getElementById('isexcise_'+row+'').value =respons;
          }
       });
     }
	 <!--get_material_price-->
	 function get_material_price(uom_id1,material_id1,row){
		jq.ajax({
		url: "{{ URL('good_receipt_note_price/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons){
            if(respons){
				    var supplier_id = jq('#supplier_id').val();
					
				     if(supplier_id=='')
		            { }
	                if(supplier_id=='1')	{
						
				        document.getElementById('price_'+row+'').value =respons;
				  
				        document.getElementById('lprice_'+row+'').innerHTML  =new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(respons);
					}
					if(supplier_id=='2')	{
				      document.getElementById('orderprice_'+row+'').value =respons;
				  
				      document.getElementById('orderlprice_'+row+'').innerHTML  =new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(respons);
					}
			    }
         
             }
         });
       }      <!--end of get_material_price function-->
	   
	   function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('get_good_receipt_note_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
    success:function(respons)
    {
    if(respons)
	{
		
		    var supplier_id = jq('#supplier_id').val();
		     if(supplier_id=='')
            { }
            if(supplier_id=='1')	{
		      document.getElementById('begpacking_size_'+row+'').value =respons;
			  document.getElementById('packing_size_'+row+'').value =respons;
		  
			}
			if(supplier_id=='2')	{
		      
		       document.getElementById('obegpacking_size_'+row+'').value =respons;
			   document.getElementById('opacking_size_'+row+'').value =respons;
		      
			}
	    }
         
       }
    });
 }
		<!--get_material_name-->
		function get_material(value){
			jq.ajax({
			url: "{{ URL('good_receipt_note_material/') }}",
	        type:"GET",
	          success:function(respons)
	          {
	            if(respons)
				{
					      var supplier_id = jq('#supplier_id').val();
					      if(supplier_id=='')
			               { }
		            if(supplier_id=='1'){	
					  
						  jq('#get_material_'+value+'').html(respons);
						  
						  $('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						  $('#get_material_'+value+'')[0].sumo.reload();
				       }
				    if(supplier_id=='2')
				    {					  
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

		        
		        document.getElementById('gross_'+row+'').value ='';
		        <!--for lebel-->
				var supplier_id = jq('#supplier_id').val();
				if(supplier_id=='')
		        { }
	            if(supplier_id=='1')
			    {
				   document.getElementById('vat_'+row+'').value ='';
				   document.getElementById('lvat_'+row+'').innerHTML='';	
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
				if(supplier_id=='2')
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
	 
	 var token =  $('input[name="csrfToken"]').attr('value'); 
	 
	 const order_material=[];
	 const oums1=[]; 
	 const price=[];
	 const opacking_size=[];
	 const obegpacking_size=[];
	 const dis_flag=[]; 
	 const discount=[];
	 const vat=[];
	 const temp_vat=[];
	 const isvat=[];
	 const excise_amount=[];
	 const temp_excise_amount=[];
	 const isexcise=[];
	 const order_hquantity=[];
	 const quantity=[];
	 const hquantity=[];
	 const total=[];
	 const temp_total=[];
	 const temp_gross=[];
	 const gross=[];
	  
	 var order_type=$('#order_type').val();
	 var supplier_ids=$('#supplier_ids').val();
	 var purchase_order_number=$('#purchase_order_number').val();
	 var supplier_id=$('#supplier_id').val();
	 var gross_amount_totali=$('#gross_amount_totali').val();
	 var grn_code=$('#grn_code').val();
	 var order_typehidden=$('#order_typehidden').val();
	 var distributor=$('#distributor').val();
	 var temp_gross_amount_totali=$('#temp_gross_amount_totali').val();
	 var price_amount_totali=$('#price_amount_totali').val();
	 var vat_amount_totali=$('#vat_amount_totali').val();
	 var temp_vat_amount_totali=$('#temp_vat_amount_totali').val();
	 var excise_amount_totali=$('#excise_amount_totali').val();
	 var temp_excise_totali=$('#temp_excise_totali').val();
	 var invoice_amount_totali=$('#invoice_amount_totali').val();
	 var temp_invoice_amount_totali=$('#temp_invoice_amount_totali').val();
	  
	 $.each($(".order_material"), function() {

		 order_material.push($(this).val()); 
	 });

	 $.each($(".oums1"), function() {

		 oums1.push($(this).val()); 
	 });

	 $.each($(".price"), function() {

		 price.push($(this).val()); 
	 });

	 $.each($(".opacking_size"), function() {

		 opacking_size.push($(this).val()); 
	 });

	 $.each($(".obegpacking_size"), function() {

		 obegpacking_size.push($(this).val()); 
	 });

	 $.each($(".dis_flag"), function() {

		 dis_flag.push($(this).val()); 
	 });

	 $.each($(".discount"), function() {

		 discount.push($(this).val()); 
	 });

	 $.each($(".vat"), function() {

		vat.push($(this).val()); 
	 });

	 $.each($(".temp_vat"), function() {

		 temp_vat.push($(this).val()); 
	 });

	 $.each($(".isvat"), function() {

		 isvat.push($(this).val()); 
	 });

	 $.each($(".excise_amount"), function() {

		 excise_amount.push($(this).val()); 
	 });

	 $.each($(".temp_excise_amount"), function() {

		 temp_excise_amount.push($(this).val()); 
	 });

	 $.each($(".isexcise"), function() {

		isexcise.push($(this).val()); 
	 });

	 $.each($(".order_hquantity"), function() {

		order_hquantity.push($(this).val()); 
	 });
	 $.each($(".quantity"), function() {

		quantity.push($(this).val()); 
	 });
	 $.each($(".hquantity"), function() {

		hquantity.push($(this).val()); 
	 });
	 $.each($(".total"), function() {

		total.push($(this).val()); 
	 });
	 $.each($(".temp_total"), function() {

		temp_total.push($(this).val()); 
	 });
	 $.each($(".temp_gross"), function() {

		temp_gross.push($(this).val()); 
	 });
	 $.each($(".gross"), function() {

		gross.push($(this).val()); 
	 });   
	   
			 $('#submit').attr('disabled',true); 
			 let formData = new FormData();

			 formData.append("order_type", order_type); 
			 formData.append("supplier_namea", supplier_ids); 
			 formData.append("purchase_order_number", purchase_order_number);  
			 formData.append("supplier_id", supplier_id); 
			 formData.append("order_typehidden", order_typehidden); 
			 formData.append("grn_code", grn_code); 
			 formData.append("distributor", distributor); 
			 formData.append("gross_amount_totali", gross_amount_totali); 
			 formData.append("temp_gross_amount_totali", temp_gross_amount_totali);
			 formData.append("price_amount_totali", price_amount_totali);
			 formData.append("vat_amount_totali", vat_amount_totali);
			 formData.append("temp_vat_amount_totali", temp_vat_amount_totali);
			 formData.append("excise_amount_totali", excise_amount_totali);
			 formData.append("temp_excise_totali", temp_excise_totali);
			 formData.append("invoice_amount_totali", invoice_amount_totali);
			 formData.append("temp_invoice_amount_totali", temp_invoice_amount_totali);
			  
			 formData.append("material_name1", order_material);
			 formData.append("uom1", oums1);
			 formData.append("price1", price);
			 formData.append("opacking_size", opacking_size);
			 formData.append("obegpacking_size", obegpacking_size);
			 formData.append("discount", discount);
			 formData.append("vat", vat);
			 formData.append("temp_vat", temp_vat); 
			 formData.append("isvat", isvat); 
			 formData.append("excise_amount", excise_amount); 
			 formData.append("temp_excise_amount", temp_excise_amount); 
			 formData.append("isexcise", isexcise); 
			 formData.append("quantity1", quantity); 
			 formData.append("hquantity1", hquantity); 
			 formData.append("total1", total); 
			 formData.append("temp_total1", temp_total); 
			 formData.append("temp_gross1", temp_gross); 
			 formData.append("gross1", gross); 
			  
			 $.ajaxSetup({
			 headers: {
			 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			 }
			 });

	   $.ajax({
		   
			 url:"{{route('good_receipt_note_store')}}",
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
							 timer: 3000
							 });
							 setTimeout(function(){
								   location.replace("{{ URL('good_receipt_note_list/') }}");
						 }, 3000); 
							   
						 }else{
							 Swal.fire({
							 icon: 'error',
							 title: ''+responce.message,
							 showCancelButton: false,
							 timer: 3000
							 }); 
							 setTimeout(function(){
								   location.replace("{{ URL('good_receipt_note_list/') }}");
						 }, 3000); 

						 }
				
			 }
			  
	   });
			 return false;

 });

			<!-- Deleting row-->
			  function deleteRow(r,row) {
				$('.loadering').show();
                $('#submit').prop('disabled', true);
				 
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
	    
           document.getElementById("myTable1").deleteRow(i);
	       calculate();
	     
	}
}
		
</script>	  

<style>
		#img
		{
			
			left: 965px !important;
            top: 402px !important;
            
		}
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
	width:300px !important;

	}
	#del 
	{
	width:40px !important;
	}
	#um
	{
		width:120px !important;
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
