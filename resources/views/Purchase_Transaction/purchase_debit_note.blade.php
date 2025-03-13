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
             
     <div> Add Return Delivery Note </div>
            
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
	 <div class="loadering" style="display: none;"></div>
	  <form id="material_form" onsubmit="return checkForm(this);" class="" action="{{ route('purchase_debit_note_store') }}" method="post">
	  {{ csrf_field() }}
		               
      <div class="form-group row">
	   <div class="col-md-4">
		<div class="position-relative form-group"  id="distribution_type1">
			 
		  <label  class="font-weight-bold ml-2" for="distribution_type" class="">Order Type</label>
			<select class="mb-2 form-control" name="order_type1" id="order_type1" {{request()->route('flag') ? 'disabled':''}}>
			 @if(request()->route('id'))  
              
              @foreach($supliertype as $supliertype_data)
                <option {{ request()->route('flag') == $supliertype_data->id ? 'selected' : '' }} value="{{ $supliertype_data->id }}">{{ $supliertype_data->supplier_type_name }}</option>
              @endforeach
             @else				 
			      <option value=""></option>  
				@foreach($supliertype as $supliertype_data)
				  <option value="{{$supliertype_data->id}}">{{$supliertype_data->supplier_type_name}}</option>  
				@endforeach
			@endif
            </select>
			
			<input  maxlength="120" name="order_type" id="order_type"  type="hidden" class="form-control" value="{{request()->route('flag')? request()->route('flag'):''}}" autocomplete="off" required>
	    </div>     <!--position-relative form-group-->
	   </div>
	   
	   <div class="col-md-4" style="display:none" id="manufacturer_data">
        <div class="position-relative form-group">
        <label for="supplier_id" class="font-weight-bold ml-2">Manufacturer</label>
		<input type="text"  class="mb-2 form-control outlet" name="" id="" readonly value="{{isset($supplier_manufacturer->supplier_code) ? $supplier_manufacturer->supplier_code : ''}} - {{isset($supplier_manufacturer->supplier_name) ? $supplier_manufacturer->supplier_name : ''}}"  >  
		<input type="hidden" class="mb-2 form-control outlet" name="supplier_namea" id="" value="{{isset($supplier_manufacturer->id) ? $supplier_manufacturer->id : ''}}"  >  
	        </div>   <!--position-relative form-group-->
        </div>

       <div class="col-md-4" style="display:none" id="supplier_data">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Supplier :</label>
		  	<input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" >						
		   <select  class="mb-2 form-control" name="supplier_id"  id="supplier_id"  > 
		    @if(request()->route('id'))
			   @foreach($supplier as $supplier )
			     <option {{request()->route('id')==$supplier->id ? 'selected':''}} value="{{$supplier->id}}">{{$supplier->supplier_code}} - {{$supplier->supplier_name}} </option>
			   @endforeach
		   @else	
		        <option value=""></option>
               @foreach($supplier as $supplier )
				 <option value="{{$supplier->id}}">{{$supplier->supplier_code}} - {{$supplier->supplier_name}} </option>
			   @endforeach
		    @endif 
		 	 	
		   </select>
		   <input maxlength="120" name="order_typehidden" id="order_typehidden" type="hidden" class="form-control" value="" autocomplete="off" required> 
		    <input type="hidden" id="debit_note_code" name="debit_note_code" class="form-control" value="{{$last_code}}" autocomplete="off"> 
	
		</div>     <!--position-relative form-group-->
	   </div>
	   
	
	 @if(count($distributor_id)>1)
	    <div class="col-md-4" style="display:none" id="distibutor_data">
		<div class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="customer_type" class="">Distributor :</label>
		  <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" >						
		   <select  class="mb-2 form-control" name="distributor_id"  id="distributor_id" > 
		   
		   <option value="" ></option>
		    @if(request()->route('id'))
			
				 @foreach($distributor_id as $distributor_id )
			    <option {{request()->route('id')==$distributor_id->id ? 'selected':''}} value="{{$distributor_id->id}}">{{$distributor_id->customer_code}} - {{$distributor_id->customer_name}} </option>
			   @endforeach
		   @else	
			   @foreach($distributor_id as $distributor_id )
				<option value="{{$distributor_id->id}}">{{$distributor_id->customer_code}} - {{$distributor_id->customer_name}} </option>
				@endforeach
		    @endif 
		 	 	
		   </select>
		    
		</div>     <!--position-relative form-group-->
	   </div>
	   @else
	   <input  maxlength="120" readonly name="distributor_id" id="distributor_id"  type="hidden" class="form-control" value="{{(isset($distributor_id[0]) ? $distributor_id[0]->id : '')}}" autocomplete="off" required>

	   @endif

		 <input maxlength="120" name="order_typehidden" id="order_typehidden" type="hidden" class="form-control" value="" autocomplete="off" required> 
		    <input type="hidden" id="debit_note_code" name="debit_note_code" class="form-control" value="{{$last_code}}" autocomplete="off">
			
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 <label  class="font-weight-bold ml-2" for="customer_type" class="">Purchase Return Order: </label>
		 <select class="mb-2 form-control" name="purchase_return_code" id="purchase_return_code"> 	
		   @if(request()->route('order')) 
             @if(request()->route('flag')==1)  			   
					@foreach($order_name as  $details1) 
					<option {{request()->route('order')==$details1->id ? 'selected':''}} value="{{$details1->id}}">
					{{$details1->purchase_return_code}} ({{$details1->customer_code}} -{{$details1->customer_name}})
					</option>	 			  
					@endforeach
			  @else
				 @foreach($order_name as  $details1) 
					<option {{request()->route('order')==$details1->id ? 'selected':''}} value="{{$details1->id}}">
					{{$details1->purchase_return_code}}  ({{$details1->supplier_code}} -{{$details1->supplier_name}})
					</option> 				  
					@endforeach
			  @endif
			@else
			@endif	
         </select> 
		  
		</div>     <!--position-relative form-group-->
	   </div>
	  </div>      <!--form-group row-->

	  <div class="mb-5" >
	   <h5>
		<p id="code" class="font-weight-bold float-right">
		Return Delivery Note No:  #{{$last_code}} 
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
		 
              @php
			  $k='';
			 @endphp	
			   
			<div id="return_table"  class="panel panel-footer" >
             <table class="table table-bordered" id="myTable1" style="table-layout: fixed;">
			  <thead>
               <tr>
				<th style="width:35%; text-align: center;">Material</th>
				<th style="width:10%; text-align: center;">UOM</th>
				<th style="width:8%; text-align: center;">Qty</th>
				<th style="width:9%; text-align: center;">Unit Price</th>
			    <th style="width:10%; text-align: center;">Vat</th>
			    <th style="width:7%; text-align: center;">Excise</th>
			    <th style="width:12%; text-align: center;">Total</th>     
				<th style="width:3%; "> </th>
			   </tr>
			  </thead>
			  				
			  <tbody id="dynmic_row1">
				 
				{{--  @foreach($get_data_details as $key => $details)
				@php
				  $altpacksize1=$details->base_qty/$details->quantity;
				@endphp  --}}

				@foreach($get_data_details as $key => $details)
                @php
        
                 $altpacksize1 = ($details->quantity != 0) ? $details->base_qty / $details->quantity : 0;
                @endphp
   
        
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
								
				 <select disabled style="text-align:left;" placeholder="{{$key}}" id="orderuom_{{$key}}" name="uom1ii[]" class="form-control oums1">
				  			      
				  @foreach($material_master2 as $uom_name)
				  <option {{$details->uom_id==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">
					{{$uom_name->unit_notation}}
				  </option> 
				  @endforeach
				 </select>
				  <input value="{{$details->uom_id}}"  type="hidden" name="uom1[]" class="form-control">
				</td>
				
				<td id="qitem_{{$key}}">
				 <input required style="text-align:right;" value="{{$details->quantity}}" id="qty_{{$key}}" type="text" name="quantity1[]" class= "form-control quantity order_get_qty"  autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
				 
				 <input  value="{{$details->quantity}}" id="hqty_{{$key}}" type="hidden" name="hquantity1[]" class= "form-control hquantity horder_get_qty" autocomplete="off">
				</td>		
				<td id="pitem_{{$key}}">
							
				 <label style="text-align:right;" class="lprice font-weight-bold ml-2" id="orderlprice_{{$key}}" for="comment">  {{number_format($details->unite_price,2)}}  
				 </label>
							
				 <input  value="{{$details->unite_price}}"  id="orderprice_{{$key}}" type="hidden" name="price1[]" class="form-control price" autocomplete="off">
				 
				 
				 <input autocomplete="off" value="{{$details->base_qty}}" id="opacking_size_{{$key}}" type="hidden" name="opacking_size[]" class="form-control opacking_size">
				 <input autocomplete="off" value="{{$altpacksize1}}"  id="obegpacking_size_{{$key}}" type="hidden" name="obegpacking_size[]" class="form-control obegpacking_size">
				</td>
				 
				<td id="vitem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="vat_0" type="text" name="vat[]"class=" font-weight-bold ml-2 ">{{number_format($details->vat,2)}}</label>
					<input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat111[]" class="form-control total" autocomplete="off">
				</td>
					<td id="naitem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 ">{{number_format($details->excise_amount,2)}}</label>
					<input value="{{$details->excise_amount}}"  id="excise_{{$key}}" type="hidden" name="excise11[]" class="form-control total" autocomplete="off">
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
        
       <br>
            
			 
            <input value="{{$get_data->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control" autocomplete="off">
			
            <input value="{{$get_data->total_gross}}" id="temp_gross_amount_totali" type="hidden" name="temp_gross_amount_totali" class="form-control" autocomplete="off">
			   
			<input value="{{$get_data->total_order_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control" autocomplete="off">
			
			<input value="{{$get_data->total_order_value}}" id="temp_invoice_amount_totali" type="hidden" name="temp_invoice_amount_totali" class="form-control" autocomplete="off">
			
			<!--  End add row -->	
			 

			 <div class="full-width-box">	
         <table class="table auto-width-table  table-bordered float-right">
				@php
				$space=" ";
				@endphp 
          <tr>
            <td  class="bg-faded"><strong class="float-left">Basic Amount:{{$space}}({{$login_user->currency_notation}})</strong></td>
            <td id="gross_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_gross,2)}}</span></td>
          </tr>
          <tr>
            <td class="bg-faded"><strong class="float-left">VAT Amount:{{$space}}({{$login_user->currency_notation}})</strong></td>
            <td id="vat_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_vat,2)}}</span></td>
          </tr> 
		  <tr>
            <td class="bg-faded"><strong class="float-left">Discount:{{$space}}({{$login_user->currency_notation}})</strong></td>
            <td class="bg-white font-weight-bold"> <span class="font-weight-bold ml-1 float-right" id="discount_amount_total"> {{number_format($get_data->total_discount,2)}}  </span></td>
          </tr> 
          <tr>
            <td class="bg-faded"><strong class="float-left">Excise: {{$space}}({{$login_user->currency_notation}})</strong></td>
            <td id="net_amount_total"><span class="bg-white font-weight-bold ml-1 float-right"> {{number_format($get_data->total_excise,2)}}</span></td>
          </tr>
		
          <tr>
            <td class="bg-faded"><strong class="float-left">Order Value:{{$space}}({{$login_user->currency_notation}})</strong></td>
            <td id="invoice_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_order_value,2)}}</span></td>
          </tr> 
          </table> 
		  </div> 
		 
		<br><br><br><br> 
            @endif	

            <div class="full-width-box text-center">	          
		       <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
				<a href="{{route('purchase_debit_note_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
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
	   
	 
		    $("#supplier_data").show();
			$("#manufacturer_data").hide(); 
	 
		$('#order_type1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#purchase_return_code').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#distributor_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('.mat_sumo').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		var supplier_id = jq('#supplier_id').val();
		var distributor_id = jq('#distributor_id').val();
		
    $("#purchase_return_code").change(function(){
		var purchase_return_code = jq('#purchase_return_code').val();
		var supplier_id = jq('#supplier_id').val();
		var distributor_id = jq('#distributor_id').val();
		var order_type = jq('#order_type').val();
		var flag = jq('#order_type').val(); 
	    if(order_type==1)
		{
			var flag=1;
          location.replace("{{ URL('purchase_debit_note/') }}"+"/"+supplier_id+'/'+purchase_return_code+'/'+flag);
			  
		 
		}
		else
		{
		  location.replace("{{ URL('purchase_debit_note/') }}"+"/"+supplier_id+'/'+purchase_return_code+'/'+flag);
			
		}
	
    }); 
	
	
	$("#order_type1").change(function(){
		var order_type = jq('#order_type1').val();
		jq('#order_type1').prop("disabled", true);
		jq('#order_type').val(order_type);
	    // if(order_type==1)
		// {
		// 	$("#manufacturer_data").show(); 
		// 	$("#distibutor_data").show();
		// 	$("#supplier_data").hide();
			 
			 
		// 	  var distributor_id = jq('#distributor_id').val();
		// 	  var flag="manufacturer";
		// 	  get_order_number(distributor_id,flag);
			  
		// }
		// else{
			$("#supplier_data").show();
			$("#distibutor_data").hide();
			$("#manufacturer_data").hide();
			get_supplier_debit_note(order_type);      
		// }
	  
	});
    
    $("#supplier_id").change(function(){
		 
			var supplier_id = jq('#supplier_id').val();
			$('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#supplier_id')[0].sumo.reload();   
			document.getElementById("order_typehidden").value = supplier_id;
			document.getElementById("supplier_id").disabled = true;
			var flag="supplier";
			var flag121="manufacturer";
			var order_type = jq('#order_type1').val();
		 if(order_type==1)
	     {
		    get_order_number(supplier_id,flag121);
		 }
		else 
		 {
		    get_order_number(supplier_id,flag);

		 }

    if(supplier_id=='1')
	 {
		jq('#distributor_table').show();
		jq('#return_table').hide();
		jq('#tr_net').show();
		jq('.mat').attr("required","required");
		jq('.get_qty').attr("required","required");
		jq('.order_material').removeAttr('required'); 
		jq('.order_get_qty').removeAttr('required'); 
	 }

    }); 

 $("#distributor_id").change(function(){
     var distributor_id = jq('#distributor_id').val();
	 $('#distributor_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 $('#distributor_id')[0].sumo.reload();   
	 var flag="manufacturer";
	 get_order_number(distributor_id,flag);
	  
    });
	  

	function get_supplier_debit_note(order_type){
       jq.ajax({
            url:"{{URL('get_supplier_debit_note/')}}"+"/"+order_type,
			type:"GET",
			success:function(respons){
				jq('#supplier_id').html(respons);
		        $('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		        $('#supplier_id')[0].sumo.reload();
			}
	   });
	}


	function get_order_number(supplier_id,flag)
	{
		jq.ajax({
		url: "{{ URL('get_good_receipt_note_order1/') }}"+"/" +supplier_id+"/" +flag ,       
        type:"GET",
        
        success:function(respons)
        {
            if(respons)
			{
				 
				jq('#purchase_return_code').html(respons);
				$('#purchase_return_code').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#purchase_return_code')[0].sumo.reload(); 
                		
			}
         }
       });
     }
 	 });
	
	  jq('tbody').delegate('.quantity,.price','keyup',function(){
         $('#submit').prop('disabled', true);

      })
	  
   <!--row calculation-->
         jq('tbody').delegate('.quantity,.price','focusout',function(){

		$('.loadering').show();

			var gst=0;
			var exc=0;
			var per=100;
			var tr=jq(this).parent().parent();
			var quantity=tr.find('.quantity').val();
			var input_qty=tr.find('.quantity').val();
			var real_qty=tr.find('.hquantity').val();
			var temp_qty=0;
	 
		
			temp_qty=Number(real_qty)-Number(input_qty);
			var supplier_id = jq('#supplier_id').val();
		    var begpacking_size1=tr.find('.obegpacking_size').val();
			 
		if(quantity=='')
		{
			reset_value();
			function reset_value(){
		      tr.find('.total').val('');
              tr.find('.gross').val('');
              tr.find('.lnet_amount').text('');
			  tr.find('.ltotal').text('');
			  tr.find('.ltin_no').text('');
              tr.find('.quantity').val('');
			 
		     }
		
	    }
		else
		{
           var price=tr.find('.price').val();
	       var actual_alt_packing_size=(quantity*begpacking_size1);
	<!--calculate vat for setting in input-->
		 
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
		  
		     var total_value1 = total.toLocaleString(
	         undefined, 
	      { minimumFractionDigits: 2 }
	      );

        tr.find('.total').val(total);
        tr.find('.temp_total').val(temp_total);
        tr.find('.gross').val(gross);
        tr.find('.temp_gross').val(temp_gross);
		 
		<!--for lebel -->
        tr.find('.ltotal').text(total_value1);
       
 	   <!--getting stored vat-->
		 
		var total1=tr.find('.total').val();
		var total12=tr.find('.temp_total').val();
		
		/* <!--for getting excise-->
		 var temp_exe = (total12*exc/per);
	     var excise_value1 = excise.toLocaleString(
	      undefined, 
	      { minimumFractionDigits: 2}
	      ); */
		/* tr.find('.temp_excise_amount').val(Math.trunc(temp_exe));
		  tr.find('.lnet_amount').text(Math.trunc(excise)+'.00');
		  */
		}

		setTimeout(function(){
			
		    calculate();  
		}, 1000);
		
    
    });
	
       <!-- reset value-->
	  <!--total calculation-->
		function calculate(){
			var ftotal=0;
			var temp_total=0;
			var fnet_total=0;
			var temp_net_total=0;
		    var fgross=0;
			var temp_gross=0;
			var fexcise=0;
			var fprice=0;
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
  

    <!-- vat total-->
  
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
	 
     document.getElementById("price_amount_totali").value = fprice;
     }, 200);  	
	 
	        setTimeout(function(){			  
				$('.loadering').hide();	
				$('#submit').prop('disabled', false);		  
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
	        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""></td>'+
			
	        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control"><option value=""></option></select> </td>'+
			
	        '<td id="qitem_'+value+'"><input type="text" value="" id="orderqty_'+value+'" name="quantity[]" class="form-control quantity" required="" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+
			
	        '<td id="pitem_'+value+'"><label   class="lprice font-weight-bold ml-2 " id="lprice_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price" autocomplete="off"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"></td>'+
			
			 ' <td style="width: 15%;" id="rtitem_'+value+'"><select type="text" id="return_type_'+value+'" name="return_type[]" class="form-control" required=""><option value=""></option><option value="1">Good Return</option> <option value="2">Bad Rtuen</option></select></td>'+
			
			'<td style="width: 15%;" id="ritem_'+value+'"><select type="text" id="resion_type_'+value+'" name="resion[]" class="form-control" required=""> <option value=""></option></select></td>'+
		
			
	       //  ' <td id="ditem_'+value+'"><label   class="ldiscount font-weight-bold ml-2 " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount" autocomplete="off"></td>'+
			
			
			//'<td id="vitem_'+value+'"><label   class="lvat font-weight-bold ml-2" id="lvat_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required="" autocomplete="off"><input autocomplete="off" readonly type="hidden" value="0" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+
			
			//'<td id="eitem_'+value+'"><label   class="lexcise font-weight-bold ml-2 " id="lexcise_'+value+'" for="comment">     </label><input value="" readonly id="excise_'+value+'" type="hidden" name="excise[]" class="form-control excise" required="" autocomplete="off"> <input value="" readonly id="isexcise_'+value+'" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off" required=""><input readonly type="hidden" value="" id="net_amount_'+value+'" name="excise_amount[]" class="form-control excise_amount" autocomplete="off"> </td>'+
			
			
	        ' <td id="titem_'+value+'"><label   class="ltotal font-weight-bold ml-2 " id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total" autocomplete="off"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross" autocomplete="off"></td>'+
			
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
	 
	/*   function is_vat(material_id1,row){
				 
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
     } */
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
				 //  document.getElementById('ldiscount_'+row+'').innerHTML=''
				//   document.getElementById('discount_'+row+'').value ='';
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
					   document.getElementById('excise_'+row+'').value ='';
				    document.getElementById('lexcise_'+row+'').innerHTML='';
					document.getElementById('vat_'+row+'').value ='';
				   document.getElementById('lvat_'+row+'').innerHTML='';	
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
			             
			        }
					else{
				
	   
              var i = r.parentNode.parentNode.rowIndex;
	    
           document.getElementById("myTable1").deleteRow(i);
	       calculate();
	     
	}
}
		
</script>	  
  