@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
              
     <div>Add Sales Invoice</div>
            
    </div>  <!-- end page title heading -->
        @php
		  $role=login_role_info();
		@endphp
	<div class="page-title-actions">
     <div class="d-inline-block dropdown">
		<a id="back" class="mt-3 btn btn-primary btn-lg text-white">
		 <i class="fa fa-arrow-left fa-w-20 text-white"></i>
		  Back
		</a>
     </div>
    </div>  <!-- end page title action -->
   </div> <!-- end page title wrapper -->
  </div> <!-- end app page title -->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <h5 class="card-title"></h5>
		<form id="material_form" onsubmit="return checkForm(this);" action="{{ route('company_invoice_store') }}" method="post">
		  {{ csrf_field() }}
	            
	    <div class="form-group row">
	      <!-- Start Admin PORTAL -->
		  <div class="col-md-4">
                <div class="position-relative form-group">
                <label  class="font-weight-bold" for="customer_type" class="">Invoice Number</label>
                  <input readonly  type="text" id="invoice_number" name="invoice_number" class="form-control" value="{{$last_code}}" autocomplete="off" >
		       	  <input name="vat_flag_store" id="vat_flag_store"  type="hidden" class="form-control" value=""  required>

                </div>     <!--position-relative form-group-->
        </div>


		    <input  maxlength="120"  name="order_typehidden" id="order_typehidden"  type="hidden" class="form-control" value="1" autocomplete="off" required>
			  <input  type="hidden" id="company_invoice_number" name=" company_invoice_number" autocomplete="off" class="form-control" value="{{$last_code}}">
         
	 
		<div class="col-md-4" id="distribution_typ" >
		 <div class="position-relative form-group">
		  <label  class="font-weight-bold mb-2" for="distribution_type" class="">Customer Type:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select required type="hidden" class="mb-2 form-control" name="customer_type1" id="distribution_type"   {{request()->route('cust_type') ? 'disabled' : ''}} > 
			   @if(request()->route('cust_type')) 
			   @foreach($distribution_type as $c_type)
				<option {{request()->route('cust_type')==$c_type->id ? 'selected' : ''}} value="{{$c_type->id}}">{{$c_type->customer_type_name}}</option>  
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
       
     
	   <div class="col-md-4 hidden_customer" style="display:none;">
		<div class="position-relative form-group" id="customer_div">
		 <label  class="font-weight-bold mb-2" for="customer_type" class="">Customer:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px;"></i></label>
		  @if(request()->route('custommer_id'))
		  
		    <select required class="mb-2 form-control" name="customer_id" id="customer_add"> 
			 @foreach($customer as $distibutor)
            <option {{request()->route('custommer_id')==$distibutor->id ? 'selected':''}} value="{{$distibutor->id}}">
             {{$distibutor->customer_code}} - {{$distibutor->customer_name}}
            </option>
             @endforeach 
			 </select>  
		 @else
		  <select required class="mb-2 form-control" name="customer_id" id="customer_add"> 
			</select>
		@endif
		 </div>      <!--position-relative form-group-->
	   </div>
	    
		 <div class="col-md-4">			      
	      <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="customer_type" class="">Delivery Number <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px;"></i></label>
			 <select class="mb-2 form-control" name="order_number" id="order_number" required> 
			  @if(request()->route('return'))  
			  @foreach($order_name as  $details1)
			  <option {{request()->route('id')==$details1->id ? 'selected' :''}} value="{{$details1->id}}">
			  {{$details1->company_delivery_number}}  ({{$details1->customer_code}} - {{$details1->customer_name}})
			  </option>	
			  @endforeach
              @endif													
			  </select>
		  </div>    <!--position-relative form-group-->
		  
		 </div>
	
		 @if(request()->route('return'))  
		  <div class="col-md-4">			      
	      <div class="position-relative form-group">
			  <label class="font-weight-bold mb-2" for="customer_type" class="">Order Number </label>
			<input readonly type="text" name="order_id" class="form-control"
	            value="{{$get_order_number->company_order_number ?? ''}}">
			<input readonly type="hidden" name="order_id" class="form-control"
	            value="{{$get_order_number->id ?? ''}}">
		</div>    <!--position-relative form-group-->
		 </div>
		 
		@endif
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold">Vat Calculation<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		     <select class="mb-2 form-control" name="vat_flagllllll" id="vat_flag" required style="appearance: none;">  
				<option value=""></option>
			  <option value="0" {{ isset($get_data->vat_flag) && $get_data->vat_flag == '0' ? 'selected' : '' }}>Without VAT</option>
			  <option value="1" {{ isset($get_data->vat_flag) && $get_data->vat_flag == '1' ? 'selected' : '' }}>With VAT</option> 
		    </select>
		 </div>
	    </div>

        </div>   <!-- form-group row -->
	  
                <!--  add row -->
         
                <!--for distributor-->
		@php
		$j='';
		@endphp
			     
		@if(request()->route('id'))
			     
		@if(request()->route('return')=='1')
                       
        <div id="distributor_table" class="panel panel-footer" style="overflow-x: auto; width: 100%;">
         <table class="table table-bordered" id="myTable">
		  <thead>
           <tr>
			<th style="width:55%; text-align: center;">Material</th>
			<th style="width:15%; text-align: center;">UOM</th>
			<th style="width:10%; text-align: center;">Qty</th>
			<th style="width:10%; text-align: center;">Unit Price</th>
			<th style="width:10%; text-align: center;">Discount</th>
			<!-- <th style="width:10%; text-align: center;">Vat</th> -->
			<th style="width:10%; text-align: center;">Excise</th>
			<th style="width:15%; text-align: center;">Total</th>     
		   </tr>
		  </thead>
		  					
		  <tbody id="dynmic_row">
					
			@foreach($get_data_details as $key=> $details)
						
			<tr id="row_{{$key}}">
					   
			<td style="width: 15%; text-align:left;" id="mitem_0" >
				<label  style="text-align:left;" class="lprice font-weight-bold ml-2"  for="comment"> {{$details->mate_code}} - {{$details->material_name}}
				</label>
			   
			   <input type="hidden" id="get_material_{{$key}}" name="material_name[]" value ="{{$details->material_id}}">
			</td>
							
			<td id="uitem_{{$key}}" style="width: 10%; text-align:left;">
			     <label  style="text-align:left;" class="lprice font-weight-bold ml-2"  for="comment">{{$details->unit_notation }} 
				 </label>
			     <input type="hidden" name="uom[]" class="form-control"
	            value="{{$details->uom}}">
			  
			</td>		
			<td id="qitem_{{$key}}" style="text-align:right;">
			    <label  style="text-align:right;" class="lprice font-weight-bold ml-2"  for="comment"> {{$details->quantity}}  
				 </label>
				<input  value="{{$details->quantity}}" id="qty_{{$key}}" type="hidden" name="quantity[]" class="form-control quantity" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
			</td>
			
			<td id="pitem_{{$key}}" style="text-align:right;">
			   <label style="text-align:right;" class="lprice font-weight-bold ml-2" id="lprice_{{$key}}" for="comment">    {{number_format($details->unite_price,2)}}  
			   </label>
			   <input  value="{{$details->unite_price}}"  id="price_{{$key}}" type="hidden" name="price[]" class="form-control price" autocomplete="off">
			   
			   <input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
			  
			</td>
			
			<td id="ditem_{{$key}}" style="text-align:right;">
			  <label style="text-align:right;" class="ldiscount font-weight-bold ml-2 " id="ldiscount_{{$key}}" for="comment"></label>
			   <input value=""  id="discount_{{$key}}" type="hidden" name="discount[]" class="form-control discount" autocomplete="off">
			</td>
							
			<!-- <td id="vitem_{{$key}}">
			   <label  class="lvat font-weight-bold ml-2" id="lvat_{{$key}}" for="comment">   {{number_format($details->vat,2)}}</label>
			   <input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
			</td> -->
			
			<td id="eitem_{{$key}}" style="text-align:right;">
				<label style="text-align:right;"  class="lexcise font-weight-bold ml-2 " id="lexcise_{{$key}}" for="comment">  {{number_format($details->excise,2)}}  
				</label>
				<input value="{{$details->excise}}" readonly id="excise_{{$key}}" type="hidden" name="excise[]" class="form-control excise" autocomplete="off">
				<input value="{{$details->net_amount}}" id="net_amount_{{$key}}" type="hidden" name="net_amount[]" class="form-control net_amount" autocomplete="off">
				<input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
			</td> 
			   
			<td id="titem_{{$key}}" style="text-align:right;">
			   <label  style="text-align:right;" class="ltotal font-weight-bold ml-2 " id="ltotal_{{$key}}" for="comment"> 
				 {{number_format($details->total,2)}} 
			   </label>
			   <input value="{{$details->total}}"  id="total_{{$key}}" type="hidden" name="total[]" class="form-control total" autocomplete="off">
			   <input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross[]" class="form-control gross" autocomplete="off">
			</td>
		  
		    </tr>
		    		
			@php
			$j=$key;
			@endphp
						
			@endforeach		
					    
			 <input value="{{$j}}" id="inc" type="hidden" name="" class="form-control" autocomplete="off">				 
				    </tbody>
			     </table>
			   </div>

	        @endif
                    
             <input value="{{$get_data->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control" autocomplete="off">
					
			 <input value="{{$get_data->total_delivery_value}}" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control" autocomplete="off">
			 		
			 <input value="{{$get_data->total_vat}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control" autocomplete="off">
					
			 <input value="{{$get_data->net_total_amount}}" id="net_amount_totali" type="hidden" name="net_amount_totali" class="form-control" autocomplete="off">
					
			 <input value="{{$get_data->total_delivery_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control" autocomplete="off">
					
			 <input value="{{$get_data->total_Excise}}" id="excise_amount_totali" type="hidden" name="excise_amount_totali" class="form-control" autocomplete="off">
									
			<!--  End add row -->
				<div class="full-width-box">
			    <table class="table auto-width-table  table-bordered float-right">
					   
				@php
				$space=" ";
				@endphp
				
				<tr>
					<td  class="bg-faded text-left">
				   	 <strong>Gross Amount: {{$space}} ({{$login_user->currency_notation}}) </strong> 
 
					</td>
					<td id="" class="font-weight-bold text-right"> 
					 <span class="font-weight-bold" id="gross_amount_total">{{number_format($get_data->total_gross,2)}}</span>
					</td>
								
				</tr>
					        
				<tr id="tr_vat">
					<td  class="bg-faded text-left">
				     <strong>VAT Amount:  {{$space}} ({{$login_user->currency_notation}}) </strong> 
					</td>
					<td id="" class="bg-white font-weight-bold text-right"> 
					 <span class="font-weight-bold"  id="vat_amount_total">{{number_format($get_data->total_vat,2)}} </span>
					</td>
				</tr>
							
				<tr id="tr_excise ">
					<td class="bg-faded text-left">
					 <strong>Excise:  {{$space}} ({{$login_user->currency_notation}}) </strong> 
					</td>
					<td id="" class="bg-white font-weight-bold  text-right"> {{number_format($get_data->total_Excise,2)}}
					</td>
				</tr>
							
				<tr id="tr_discount">
					<td class="bg-faded text-left">
					  <strong>Discount:  {{$space}} ({{$login_user->currency_notation}}) </strong> 
					</td>
					<td class="bg-white font-weight-bold  text-right"> 
					   <span class="font-weight-bold" id="discount_amount_total">0.00</span>
					</td>
				</tr>    
				
				<tr id="tr_net">
				<td class="bg-faded text-left">
					<strong>Net Amount:{{$space}}  ({{$login_user->currency_notation}})</strong>
				</td>
									
				<td id="" class="bg-white font-weight-bold text-right"> 
					<span class="font-weight-bold" id="net_amount_total">{{number_format($get_data->net_total_amount,2)}} </span>
				</td>
				</tr> 

				<tr>
					<td class="bg-faded text-left">
						<strong>Invoice Value:  {{$space}} ({{$login_user->currency_notation}}) </strong>
					</td>
					<td class="bg-white font-weight-bold  text-right">
					  <span class="font-weight-bold" id="invoice_amount_total">{{number_format($get_data->total_delivery_value,2)}}</span>
					</td>
				</tr>
					    
				</table>
				</div>
                
        @endif	
		<div class="full-width-box">	
        <center>
          <div class="col-md-5 ml-0"></div> 
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
			 <a href="{{route('company_invoice_list')}}" class="mt-3 btn btn-danger ml-2 btn-secondary  btn-lg">Cancel</a>
		 </center>
		 </div>
        </form>
     </div>    <!--card-body-->
    </div>   <!--main-card mb-3 card-->
   </div>    <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->
 </div>     <!--app-main__inner-->
 
@include('theme_layout/footer')
<script>
    var companyVat = {{ Session::get('company_vat') }};
</script>       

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
	$('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#distribution_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#order_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouses_hidden_store').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
   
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
			 jq('#warehouses_hidden').show(); 
			 jq('.hidden_customer').show();		 
	@endif
	 
   
  $("#distribution_type").change(function(){	  
	var customer_type = $('#distribution_type').val();
		 jq('#warehouses_hidden').show(); 
         jq('.distributer_div').hide();		 
	   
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


function get_warehouse(distributer_id){
  
	jq.ajax({
    url: "{{ URL('order_get_warehouse/') }}"+"/" +distributer_id,       
    type:"GET",
    success:function(respons){
    
            if(respons){
			
				jq('#warehouse_id').html(respons);
				$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#warehouse_id')[0].sumo.reload(); 
			}
          }
       });
     }

	    
	$("#customer_add").change(function(){
			  var order_type = jq('#order_typehidden').val();
			  var customer = jq('#customer_add').val();
			   get_order_number(order_type,customer);
		  });

    var order_type = jq('#order_type').val();
          if(order_type=='1') {
			
				 document.getElementById("order_typehidden").value = order_type;
			     document.getElementById("order_type").disabled = true;
			}
			if(order_type=='2'){
			
				 document.getElementById("order_typehidden").value = order_type;
			     document.getElementById("order_type").disabled = true;
			}
            
            $("#order_number").change(function(){
				var order_number =    jq('#order_number').val();
				var order_type =      jq('#order_typehidden').val();
				var customer_type =   jq('#distribution_type').val();
				var warehouse_add =   jq('#warehouses_hidden_store').val();
				var distributer_add = 0;
				var customer_add =    jq('#customer_add').val();
				
			if(customer_type== 3)  
	          {
 
		       distributer_add=0;
			   
	           location.replace("{{ URL('company_details/') }}"+"/"+order_number+'/'+order_type+'/'+customer_type+'/'+distributer_add+'/'+customer_add);   
	         }
	     else
		     {
     
               location.replace("{{ URL('company_details/') }}"+"/"+order_number+'/'+order_type+'/'+customer_type+'/'+distributer_add+'/'+customer_add);  
	         }
			   
        });
         
		
         $("#order_type").change(function(){
             var order_type = jq('#order_type').val();
		  
				document.getElementById("order_typehidden").value = order_type;
				document.getElementById("order_type").disabled = true;
				
			 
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
			 
	 
	 function get_order_number(order_type,customer){
	 
		  jq.ajax({
		  url: "{{ URL('get_delivery_number/') }}"+"/" +order_type+"/" +customer,       
          type:"GET",
          success:function(respons){
          
            if(respons){
			
				jq('#order_number').html(respons);
				 $('#order_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				 $('#order_number')[0].sumo.reload();  
			}
         
          }
       });
     }
});
	
	
 
<!-- Deleting row-->
  function deleteRow(r,row) {
	 if(row==0)
	 {
		 Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
 
     }
	else
	{
         var i = r.parentNode.parentNode.rowIndex;
	     var order_type = jq('#order_type').val();
	     
		 if(order_type==''){
		  }
	      if(order_type=='1'){
	      	 
           document.getElementById("myTable").deleteRow(i);
	       calculate();
	      }
	      if(order_type=='2') {
		 
	      document.getElementById("myTable1").deleteRow(i);
		  calculate();
		  }
	}
}
		
</script>	


    

	

