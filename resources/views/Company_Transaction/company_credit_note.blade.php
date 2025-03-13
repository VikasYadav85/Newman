@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
        
    
      <div>Add Credit Note</div>
    </div>  <!--page-title-heading-->
	        @php 
	         $role=login_role_info();
		    @endphp  
    <div class="page-title-actions">
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"><i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	 </div>
    </div>   <!--page-title-actions-->
   </div>    <!--page-title-wrapper-->
  </div>   <!--app-page-title-->          
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
    <div class="main-card mb-3 card">
     <div class="card-body"><h5 class="card-title"></h5>
	  <form id="material_form" class="" onsubmit="return checkForm(this);" action="{{ route('company_credit_note_store') }}" method="post">
	  
	  {{ csrf_field() }}
	  
	  <div class="form-group row">
      
	       <input  maxlength="120"  name="order_typehidden" id="order_typehidden"  type="hidden" class="form-control" value="2" autocomplete="off" required>
		   <input  type="hidden" id="company_credit_note_number" name="company_credit_note_number" class="form-control" value="{{$last_code}}" autocomplete="off">
		   
	   
		<div class="col-md-4">
		<div class="position-relative form-group"  id="distribution_type1">
		 <label  class="font-weight-bold mb-2" for="distribution_type" class="">Customer Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px;"></i></label>
		  <select required class="mb-2 form-control" name="customer_type" id="distribution_type" {{request()->route('cust_type') ? 'disabled' : ''}}> 
			<option value=""></option> 
			@if(request()->route('cust_type')) 
			  @foreach($distribution_type as $c_type)
                    <option {{ $c_type->id == $cust_types ? 'selected' : '' }} value="{{ $c_type->id }}">
                        {{ $c_type->customer_type_name }}
                    </option>
                @endforeach 
			@else
            @foreach($distribution_type as $c_type)
			<option value="{{$c_type->id}}">{{$c_type->customer_type_name}}</option>  
			@endforeach
            @endif
			</select>
	    </div>     <!--position-relative form-group-->
		 <input type="hidden" id="customer_type" name="customer_type" class="form-control" value="{{request()->route('cust_type') ? request()->route('cust_type') : ''}}" autocomplete="off">
	   </div>
	 
		<div class="col-md-4">			      
	      <div class="position-relative form-group">
			  <label class="font-weight-bold mb-2" for="customer_type" class="">Credit Note Number </label>
			   <input readonly type="text" name="" class="form-control"
	            value="{{$last_code}}">				 
		  </div>    <!--position-relative form-group-->
		 </div> 
	  
	<div class="col-md-4 " style=>
		<div class="position-relative form-group" id="customer_div">
		 <label  class="font-weight-bold mb-2" for="customer_type" class="">Customer<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px;"></i></label>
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
		 </div>     <!--position-relative form-group-->
	</div>
	 
	   <div class="col-md-4">
        <div class="position-relative form-group">
		   <label  class="font-weight-bold mb-2" for="customer_type" class="">Delivery <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px;"></i></label>
		  <select class="mb-2 form-control" name="delivery_number" id="delivery_number" required > 
		   @if(request()->route('return'))  
			@foreach($order_name as  $details1)
			 <option {{request()->route('id')==$details1->id ? 'selected' : ''}} value="{{$details1->id}}">{{$details1->company_delivery_number}}  ({{$details1->customer_code}} - {{$details1->customer_name}} )
			 </option>	
			@endforeach
           @endif													
		   </select>
		</div>    <!--position-relative form-group-->
	   </div>
	 
	   	  @if(request()->route('return'))  
		 <div class="col-md-4">			      
	      <div class="position-relative form-group">
			  <label class="font-weight-bold mb-2" for="customer_type" class="">Return Number </label>
			   <input readonly type="text" name="" class="form-control" value="{{$get_order_number->return_order_number}}">
				<input readonly type="hidden" name="return_order_d" class="form-control" value="{{$get_order_number->id}}"> 
		  </div>    <!--position-relative form-group-->
		 </div>
		@endif
		
		
	   
	  </div>    <!-- form-group row -->
	  <div class="form-group row">

        </div>

	 
<!--  add row -->
<!--for return order-->		
	  @php
		$k='';
	  @endphp
	  
	@if(request()->route('id'))
	@if(request()->route('return')=='2')			 
			 
	  <div id="return_table"  class="panel panel-footer" style="overflow-x: auto; width: 100%;">
       <table class="table table-bordered" id="myTable1">
		<thead>
         <tr>
		  <th style="width:15%; text-align: center;">Material Code</th>
		  <th style="width:40%; text-align: center;">Material Name</th>
		   <th style="width:8%; text-align: center;">UOM</th>
		   <th style="width:8%; text-align: center;">Qty</th>
		   <th style="width:12%; text-align: center;">Unit Price</th>
		   <th style="width:5%; text-align: center;">Discount</th>
		   <th style="width:30%; text-align: center;">Vat</th>
		   <th style="width:30%; text-align: center;">Excise</th>
		   <th style="width:25%; text-align: center;">Total</th>     
						<!--<th>Action</th>-->
		 </tr>
		</thead>
		 					
		 <tbody id="dynmic_row1">
		 @foreach($get_data_details as $key=> $details)
					
	     <tr id="row_{{$key}}">
		 <td style="width: 15%;" id="mitem_0" >
		    <label  style="text-align:center;" class="lprice font-weight-bold ml-2"  for="comment"> {{$details->mat_code}}  
				</label> 
		 </td>

		 <td style="width: 15%;" id="mitem_0" >
		    <label  style="text-align:center;" class="lprice font-weight-bold ml-2"  for="comment"> {{$details->material_name}} </label>
		   <input type="hidden" id="get_material_{{$key}}" name="material_name1[]" value ="{{$details->material_id}}">
		 </td>
						 
		 <td id="uitem_{{$key}}" style="width: 10%;">
		  <label  style="text-align:center;" class="lprice font-weight-bold ml-2"  for="comment"> {{$details->unit_notation}}
			</label>
		<input type="hidden" name="uom[]" class="form-control"
	            value="{{$details->uom}}">
				
		 </td>
		 				
		 <td id="qitem_{{$key}}">
		    <label  style="text-align:center;" class="lprice font-weight-bold ml-2"  for="comment"> {{$details->quantity}}  
				 </label>
		   <input  value="{{$details->quantity}}" id="qty_{{$key}}" type="hidden" name="quantity1[]" class="form-control quantity" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		 </td>		
		 <td id="pitem_{{$key}}">
		  <label  style="text-align:center;"  class="lprice font-weight-bold ml-2 " id="orderlprice_{{$key}}" for="comment">  {{number_format($details->unite_price,2)}}   
		  </label>
		  <input  value="{{$details->unite_price}}"  id="orderprice_{{$key}}" type="hidden" name="price1[]" class="form-control price" autocomplete="off">
		  <input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
						   
		 </td>
		 <td  id="ritem_{{$key}}">
		  
		  <label  style="text-align:center;"  class="lprice font-weight-bold ml-2 " id="orderlprice_{{$key}}" for="comment">  {{$details->discount}}   
		  </label> 
		   
		 </td>	
						
		 <td  id="rtitem_{{$key}}">  
		  <label  style="text-align:center;"  class="lprice font-weight-bold ml-2 " id="orderlprice_{{$key}}" for="comment">  {{$details->vat}}   
		  </label> 
		  
		 </td>		
		 
		 <td  id="ritem_{{$key}}"> 
		  <label  style="text-align:center;"  class="lprice font-weight-bold ml-2 " id="orderlprice_{{$key}}" for="comment">  {{$details->excise}}   
		  </label> 
		   
		 </td>		
		 <td id="titem_{{$key}}">
		  <label   class="ltotal font-weight-bold ml-2 " id="orderltotal_{{$key}}" for="comment">{{number_format($details->total,2)}}   
		  </label>	   
	      <input value="{{$details->total}}"  id="ordertotal_{{$key}}" type="hidden" name="total1[]" class="form-control total" autocomplete="off">
		  <input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross1[]" class="form-control gross" autocomplete="off">
		  <input value="{{$details->excise}}" readonly id="excise_{{$key}}" type="hidden" name="excise[]" class="form-control excise" autocomplete="off">
			        <input value="{{$details->net_amount}}"  id="net_amount_{{$key}}" type="hidden" name="net_amount[]" class="form-control net_amount" autocomplete="off">
				  <input value="{{$details->discount}}"  id="discount_{{$key}}" type="hidden" name="discount[]" class="form-control discount" autocomplete="off">
			 	 <input value="{{$details->discount_id}}" id="discount_id{{$key}}" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off">
			 	 <input value="" id="discount_type{{$key}}" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off">
				  <input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
			
		
		</td>
<!-- <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>-->
		 </tr>
		 </tr>
					
		 @php
		 $k=$key;
		 @endphp
		 @endforeach
		 
		  <input value="{{$k}}" id="inc1" type="hidden" name="" class="form-control">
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
      
      <table class="table auto-width-table  table-bordered float-right">
       @php
	   $space=" ";
	   @endphp
       <tr>
         <td  class="bg-faded text-left"><strong>Gross Amount:{{$space}}({{$login_user->currency_notation}})</strong></td>
         <td id="" class="bg-white font-weight-bold text-right">  <span   class="font-weight-bold" id="gross_amount_total">{{number_format($get_data->total_gross,2)}}</span></td>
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
			    <span class="font-weight-bold"  id="excise_amount_total">{{number_format($get_data->total_Excise,2)}}</span>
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
						<span class="font-weight-bold" id="discount_amount_total">{{number_format($get_data->net_total_amount,2)}}</span>
					  </td>
						  
					 </tr>
        
        <tr>
         <td class="bg-faded text-left">
          <strong>CN Value:{{$space}} ({{$login_user->currency_notation}})</strong>
         </td>
         <td id="" class="bg-white font-weight-bold text-right"> 
          <span class="font-weight-bold" id="invoice_amount_total">{{number_format($get_data->total_delivery_value,2)}}</span>
         </td>
        </tr>
      </table>
    @endif

	    <div class="text-center full-width-box">	 
		  <div class="col-md-6 ml-5"></div>
		   <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
			<a href="{{route('company_credit_note_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg btn-secondary">Cancel</a>		 
		</div>
	  </form>
     </div>    <!--class card body-->
    </div>    <!--main-card mb-3 card-->
   </div>     <!--class = tab-pane tabs-animation fade show active-->
 </div>    <!--tab-content-->
</div>    <!--app-main__inner-->
              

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
		$('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#delivery_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#distribution_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#warehouses_hidden_store').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 
		@if(request()->route('cust_type'))
		 var customer_type= jq('#customer_type').val();
	    
			 jq('#warehouses_hidden').show(); 
			 jq('.hidden_customer').show();
		 
		     document.getElementById("distributor").disabled = true;
	 @endif	

	 
	
    $("#distribution_type").change(function(){
	 
	  var customer_type = $('#distribution_type').val();
	  
		 jq('#warehouses_hidden').show(); 
         jq('.distributer_add').hide();		 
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
        $("#delivery_number").change(function(){
			var delivery_number = jq('#delivery_number').val();
			var order_type = jq('#order_typehidden').val();
		    var customer_type = jq('#distribution_type').val();
			var warehouse_add = jq('#warehouses_hidden_store').val();
            var distributer_add = 0;
            var customer_add = jq('#customer_add').val();
			 
			if(customer_type==3)
	          {
		         distributer_add=0;
			     
	             location.replace("{{ URL('company_credit_note/') }}"+"/"+delivery_number+'/'+order_type+'/'+customer_type+'/'+distributer_add+'/'+customer_add);   
	         }
	       else
		     {
	    	     location.replace("{{ URL('company_credit_note/') }}"+"/"+delivery_number+'/'+order_type+'/'+customer_type+'/'+distributer_add+'/'+customer_add);  
	         }

			 
	     });
		//  var distributer_add = jq('#distributor').val();
	
		//  get_distributer_customer(distributer_add)

	$("#customer_add").change(function(){
			  var order_type = jq('#order_typehidden').val();
			  var customer = jq('#customer_add').val();
			  get_order_number(order_type,customer);
		  });

    $("#order_type").change(function(){
       var order_type = jq('#order_type').val();
	   document.getElementById("order_typehidden").value = order_type;
	   document.getElementById("order_type").disabled = true;
	   get_order_number(order_type);
     	
	if(order_type=='2')
	{
		jq('#distributor_table').hide();
		jq('#return_table').show();
		jq('#tr_vat').hide();
		jq('#tr_discount').hide();
		jq('#tr_net').hide();
		jq('#tr_excise').hide();
		
	}
    if(order_type=='1')
	{
		jq('#distributor_table').show();
		jq('#return_table').hide();
		jq('#tr_vat').show();
		jq('#tr_discount').show();
		jq('#tr_net').show();
		jq('#tr_excise').show();
	}

   });
			 
	 
	 function get_order_number(order_type,customer_id)
	 {
	    jq.ajax({
	    url: "{{ URL('get_delivery_number2/') }}"+"/" +order_type+"/" +customer_id,       
	    type:"GET",
	    success:function(respons)
	    {
			 
	        if(respons)
			{
				 jq('#delivery_number').html(respons);
				 $('#delivery_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				 $('#delivery_number')[0].sumo.reload();  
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
		     if(order_type=='')
			 { }
		     if(order_type=='1')
		     {	 
	           document.getElementById("myTable").deleteRow(i);
		       calculate();
		     }
		     if(order_type=='2')
			 {
		       document.getElementById("myTable1").deleteRow(i);
			   calculate();
			 }
		   }
	    }
			
</script>	