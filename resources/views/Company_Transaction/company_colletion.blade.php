@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
                   
     
      <div>Add Invoice Collection</div>
    </div>  <!--page-title-heading-->
	        @php 
	         $role=login_role_info();
		    @endphp     
    <div class="page-title-actions">
                
     <div class="d-inline-block dropdown">
	   <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
		<i class="fa fa-arrow-left fa-w-20 text-white"></i> 
        Back
	   </a>
     </div>  <!--page-title-actions-->
    </div>   <!--page-title-actions-->
   </div>   <!--page-title-wrapper-->
  </div>    <!--page-title-title-->        
	
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
    <div class="main-card mb-3 card">
     <div class="card-body"><h5 class="card-title"></h5>
	   <form id="material_form" onsubmit="return checkForm(this);" class="" action="{{ route('company_colletion_store') }}" method="post">
	    {{ csrf_field() }}
		
         <div class="form-group row">
		    <!-- Start Admin PORTAL -->
		 <div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" for="distribution_type" class="">Collection Number</label>
			 <input type="text" id="" name="collection_number" class="form-control" value="{{$last_code}}" autocomplete="off" readonly>
			</div>  
	    </div> 
             
		<div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" for="distribution_type" class="">Collection Date</label>
			 <input type="date" id="collection_date" name="collection_date" class="form-control" value="" autocomplete="off" required>
			</div>     <!--position-relative form-group-->
	     </div> 
		 
		 <div class="col-md-4" id="" style="">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" for="distribution_type" class="">Customer Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select required class="mb-2 form-control" name="customer_type" id="distribution_type" {{request()->route('cust_type') ? 'disabled' : ''}}> 
			    @if(request()->route('cust_type'))
			   @foreach($customers_type as $c_type)
				<option {{request()->route('cust_type')==$c_type->id ? 'selected' : ''}} value="{{$c_type->id}}">{{$c_type->customer_type_name}}</option>  
				@endforeach 
			   @else
			   @foreach($customers_type as $c_type)
			     <option>     </option>
				<option  value="{{$c_type->id}}">{{$c_type->customer_type_name}}</option>  
				@endforeach 
				@endif
			   </select>
			</div>     <!--position-relative form-group-->
		   <input type="hidden" id="customer_type" name="customer_type" class="form-control" value="{{request()->route('cust_type') ? request()->route('cust_type') : ''}}" autocomplete="off">

		</div> 
	 
	<div class="col-md-4 hidden_customer" >
		<div class="position-relative form-group" id="customer_div">
		 <label  class="font-weight-bold mb-2" for="customer_type" class="">Customer<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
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
  
		  <div class="col-md-4">	
		   <div class="position-relative form-group">
		    <label  class="font-weight-bold mb-2" for="outstanding" class="">Total Outstanding </label>
			 <input  class="mb-2 form-control" name="total_outstanding" value="{{request()->route('cust_type')?  $total_outstanding: ''}}" id="total_outstanding" autocomplete="off"> 
		   </div>    <!--position-relative form-group-->
		  </div>
  
		 <div class="col-md-4">
			<div class="position-relative form-group">
			   <label  class="font-weight-bold mb-2" for="collection_type" class="">Collection Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			  <select class="mb-2 form-control" name="collection_type" id="collection_type" required> 
				<option  value=""></option>
				<option  value="1">Cash</option>
				<option  value="2">Cheque</option>
				<option  value="3">Transfer</option>
			<!--	<option  value="4">Credit Note</option> -->
				 </select>
			</div>   <!--position-relative form-group-->
		   </div>
		   <div class="col-md-4"  style="display:none;" id="cash">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold mb-2" for="cheque_number" class="">GL Bank</label>
			  <select type="text" id="gl_bank" name="gl_bank" class="form-control gl_bank" >
			 <option value=""></option> 
			 @foreach($gl_bank as $glmaster)
			 <option value ="{{$glmaster->id}}">{{$glmaster->gl_code}} - {{$glmaster->gl_name}}</option>
			 @endforeach 
			 </select> 
		   </div>   
		  </div>

		  <div class="col-md-4"  style="display:none;" id="other_cash">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold mb-2" for="cheque_number" class="">GL Bank</label>
			  <select type="text" id="gl_banks" name="gl_banks" class="form-control gl_banks" >
			 <option value=""></option>
			 @foreach($gl_banks as $glmaster)
			 <option value ="{{$glmaster->id}}" gl_name="{{$glmaster->gl_bank}}">{{$glmaster->gl_code}} - {{$glmaster->gl_name}}</option>
			 @endforeach
			 </select> 
		   </div>   
		  </div> 
		  
		  <div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" for="distribution_type" class="">Remark</label>
			 <input type="text" id="remark" name="remark" class="form-control" value="" autocomplete="off">
			</div>     <!--position-relative form-group-->
	     </div> 

		 <div class="col-md-4" style="display:none;" id="advance">
			<div class="position-relative form-group">
				<label  class="font-weight-bold mb-2" for="advance_payment" class="">Total Advance Payment</label>
				<input maxlength="20" class="mb-2 form-control" name="advance_payment" value="" id="advance_payment" readonly>
			</div>   <!--position-relative form-group-->
			</div>
		
		</div>   <!--form-group row-->
							
		 <div style="display:none;" class="form-group row" id="cheque">					
		  <div class="col-md-4">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold mb-2" for="cheque_number" class="">Cheque Number</label>
			 <input maxlength="20" class="mb-2 form-control" name="cheque_number" value="" id="cheque_number" autocomplete="off">
		   </div>   <!--position-relative form-group-->
		  </div>
								
		  <div class="col-md-4">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold mb-2" for="cheque_date" class="">Cheque Date</label>
			  <input maxlength="20" class="mb-2 form-control" type="date" name="cheque_date" value="" id="cheque_date" autocomplete="off"> 
		   </div>   <!--position-relative form-group-->
		  </div>

		   
		 </div>			
		 
		 <div style="display:none;" class="form-group row" id="transfer">
		  <div class="col-md-4">	
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold mb-2" for="bank_name" class="">Bank Name </label>
			 <input maxlength="70" class="mb-2 form-control" name="bank_name" value="" id="bank_name" autocomplete="off"> 
		   </div>  <!--position-relative form-group-->
		  </div>	
		  
      	  <div class="col-md-4">
		   <div class="position-relative form-group">
			  <label class="font-weight-bold mb-2" for="account_number" class="">Account Number</label>
			 
			  <input maxlength="30" class="mb-2 form-control" name="account_number" value="" id="account_number" autocomplete="off"> 
			
		   </div>  <!--position-relative form-group-->
	      </div>				
		  
		  <div class="col-md-4">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold mb-2" for="branch_name" class="">Branch Name
			  </label>
			  <input maxlength="20" class="mb-2 form-control" name="branch_name" value="" id="branch_name" autocomplete="off"> 
			  <input class="mb-2 form-control" value="{{$last_code}}" type="hidden" name="collection_number" value="" id="collection_number" autocomplete="off"> 
		   </div>  <!--position-relative form-group-->
		  </div>
		 
		 </div>
						
		 <!--  add row -->
	     <!--for distributor-->
		 
         <div id="distributor_table" class="panel panel-footer" >
          <table class="table table-bordered" id="myTable">
           <thead>
            <tr>
			<th style="width:15%; text-align: center;">Transaction Number</th>
			<th style="width:15%; text-align: center;">Date</th>
			<th style="width:13%; text-align: center;">Narration</th>
			<th style="width:10%; text-align: center;">Outstanding (Dr)</th>
			<th style="width:10%; text-align: center;">Outstanding Balance (Cr)</th>
			<th style="width:10%; text-align: center;">Paid Now</th>
			</tr>
		   </thead>
		   
		   <tbody id="dynmic_row">
		   @php
			$check_credit='';
		   @endphp
		    @if(request()->route('cust_type'))	
			 @foreach($total_outstanding_details as $key=> $details )
							
			  @if($details->delivery_type=='is_credit_note')
			   @php
				$check_credit=$key;
			   @endphp
				<input value="{{$check_credit}}"  id="is_credit" type="hidden" name="check_credit[]"  class="form-control" autocomplete="off">
			  @endif		
			   <tr id="row_0">
				
			   <td id="pitem_{{$key}}">
				<label  style="text-align:center;"  class="linvoice_number font-weight-bold ml-2 " id="linvoice_number_{{$key}}" for="comment"> {{$details->invoice_number}}  
				</label>
				 
				<input  value="{{$details->invoice_number}}"  id="invoice_number_{{$key}}" type="hidden" name="invoice_number[]" class="form-control invoice_number" autocomplete="off">
				<input  value="{{$details->id}}"  id="out_id{{$key}}" type="hidden" name="out_id[]" class="form-control out_id" autocomplete="off">
			   </td>
									
			   <td id="ditem_{{$key}}">
				<label   class="inv_date font-weight-bold ml-2 "  for="comment">     {{$details->invoice_date}} 
				
				</label>
				 
				<input  value="{{$details->invoice_date}}"  id="inv_date{{$key}}" type="hidden" name="invoice_date[]" class="form-control out_id" autocomplete="off">
			   </td>

			   <td id="ditem_{{$key}}">
				<label   class="lnurration font-weight-bold ml-2 " id="lnurration_{{$key}}" for="comment">     {{$details->delivery_type=='is_invoice'? 'Invoice':'Credit Note'}} 
				</label>
				 
				<input value="{{$details->delivery_type=='is_invoice'? 'Invoice':'Credit'}}"  id="nurration_{{$key}}" type="hidden" name="lnurration[]" class="form-control nurration" autocomplete="off">
			   </td>
									
			   <td id="vitem_{{$key}}">
				<label  class="loutstanding font-weight-bold ml-2" id="loutstanding_{{$key}}" for="comment">{{number_format($details->invoce_outstandig,2)}}
				</label>
					 
				<input value="{{$details->invoce_outstandig}}"  id="outstanding_{{$key}}" type="hidden" name="outstanding[]" class="form-control outstanding" autocomplete="off">
				<input value="{{$details->invoice_id}}"  id="invoice_id_{{$key}}" type="hidden" name="invoice_id[]" class="form-control invoice_id" autocomplete="off">
			   </td>
									
			   <td id="eitem_{{$key}}">
				<label   class="loutstanding_balance font-weight-bold ml-2 " id="loutstanding_balance" for="comment">   {{$details->delivery_type=='is_invoice'? '':'-'}}    {{number_format($details->delivery_type=='is_credit_note'? $details->credit_amount : $details->invoice_paid,2)}} 
				</label>
					  
				<input value="{{$details->delivery_type=='is_credit_note'? $details->credit_amount : $details->invoice_paid}}"  id="outstanding_balance_{{$key}}" type="hidden" name="outstanding_balance[]" class="form-control outstanding_balance" autocomplete="off">
			   </td>		
			   <td id="naitem_{{$key}}">
				<input value="{{$details->delivery_type=='is_credit_note'? 0:0}}"  id="paid_now_{{$key}}" type="{{$details->delivery_type=='is_credit_note'? 'hidden':'text'}}" name="paid_now[]" onblur="amount({{$key}})" class="form-control paid_now" autocomplete="off">
			   </td>
			   </tr>
				@endforeach
				 @if(count($total_outstanding_details)>0)
					 
				  <input value="{{$total_outstanding_details[0]->warehouse}}" id="warehouse" type="hidden" name="warehouse"  class="form-control" autocomplete="off">
				 @endif
				@endif	
		   </tbody>
		  </table>
		 </div>  
                  <!--  End add row -->	

	     <div class="text-center full-width-box">
	      
	       <div class="col-md-5 ml-5"></div>
		   
		   @if(request()->route('id'))
			<!--<button class="mt-3 btn btn-primary btn-lg">Update</button>
						-->
			@else
			 <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
			@endif
			 <a href="{{route('finance_colletion_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>   
		  
		  </div>
	    </form>
	   </div>
	  </div>
	 </div>
	</div>
   </div>
 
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
	  

  })
  
     
@if(request()->route('cust_type'))
		var customer_type= jq('#customer_type').val();
	
	     if(customer_type==3)
		 {
			 jq('.hidden_customer').show();
			
		 }
		 else{
			 
			 jq('.hidden_customer').show();
			 jq('.distributer_add').show();	
		 }
	@endif 

	     
		 	
	
  var jq = $.noConflict();
	function amount(key) {
      var outstanding1=jq('#outstanding_'+key+'').val();
      var paid_now1=jq('#paid_now_'+key+'').val();
				// alert("i");
	   if(Number(paid_now1)>Number(outstanding1))
		 {
			 Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Enter Amount Greater Than Outstanding!',
				})
		    
	       document.getElementById("submit").disabled = true;
		 }
		 else
		 {
		  document.getElementById("submit").disabled = false;
	     }
        }
		
		jq(document).ready(function(){
			jq('#distribution_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
			jq('#gl_bank').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
			jq('.gl_banks').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	

			jq('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			jq('#collection_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			jq('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			 
		 
			 
	      var outstanding=jq('#total_outstanding').val();
		   if(outstanding<1)
		   {
			 document.getElementById("submit").disabled = true;
		   }

		 
		
     jq("#distribution_type").change(function(){
	    var customer_type = jq('#distribution_type').val();
	    jq('#customer_type').val(customer_type); 
		  jq('.distributer_add').hide();		 
	     sales_order_get_customer_s(customer_type);
	 
	   document.getElementById("distribution_type").disabled = true;
   });
   
   function sales_order_get_customer_s(customer_type)
    {
		
	  jq.ajax({
      url: "{{ URL('sales_order_get_customer_s/') }}"+"/" +customer_type,       
      type:"GET",
      success:function(respons)
       {
	    if(respons)
		{	
			jq('#customer_add').html(respons);
			jq('.hidden_customer').show();
			jq('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			jq('#customer_add')[0].sumo.reload();  
			
		}
       }
     });
   }
   
   
  
 
jq("#collection_type").change(function(){
    var collection_type = jq('#collection_type').val();
			if(collection_type=='2'){
				jq('#cash').hide();
				jq('#other_cash').show();
				jq('#cheque').show();
				jq('#transfer').hide();
				jq('#advance').hide()
				jq(".paid_now"). prop('readonly', false);			  
				}	
			if(collection_type=='3') {
				jq('#other_cash').show();
				jq('#cash').hide();
				jq('#transfer').show();
				jq('#cheque').hide();
				jq('#advance').hide()
				jq(".paid_now"). prop('readonly', false);
				}
			
			if(collection_type=='1')
			{
				jq('#cash').show(); 
				jq('#other_cash').hide();
				jq('#transfer').hide();  
				jq('#cheque').hide();
				jq('#advance').hide()
				jq(".paid_now"). prop('readonly', false);
			}
			
			if(collection_type=='4')
			{
				jq('#cash').empty(); 
				jq('#other_cash').empty();
				jq('#transfer').hide();  
				jq('#cheque').hide();
				jq('#advance').hide()
				jq(".paid_now"). prop('readonly', true);
			}

			if(collection_type=='5')
			{
				jq('#cash').empty(); 
				jq('#other_cash').empty();
				jq('#advance').show()
				jq('#transfer').hide();  
				jq('#cheque').hide();
				jq(".paid_now"). prop('readonly', true);
				var customer = jq('#customer_add').val();
				get_advance_payment(customer);
			} 
        }); 
		 
 jq("#customer_add").change(function(){ 
   var warehouse_add = 0;
   var customer_type = jq('#distribution_type').val();
   var distributer_add = 0;
   var customer_add = jq('#customer_add').val();
   
   if(customer_type== 3)
	 {
		  distributer_add=0;
		  warehouse_add=0;
		  location.replace("{{ URL('outstanding_details/') }}"+"/"+customer_type+'/'+distributer_add+'/'+customer_add+'/'+warehouse_add);   
	 }else{
		 
		 location.replace("{{ URL('outstanding_details/') }}"+"/"+customer_type+'/'+distributer_add+'/'+customer_add+'/'+warehouse_add); 
		 
	 } 
    });
	 
	function get_advance_payment(customer){
		jq.ajax({
		url: "{{ URL('get_advance_payment_company_collection/') }}"+"/" +customer,       
        type:"GET",
        success:function(respons)
        {
              if(respons){
				jq('#advance_payment').val(respons);

				 }
        }
        });
	}

	
	 
function get_outstanding(customer_add){
	jq.ajax({
	url: "{{ URL('get_outstanding/') }}"+"/" +customer_add,       
    type:"GET",
    success:function(respons){

	if(respons){
		jq('#outstanding').val(respons);
		$('#outstanding').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
	 $('#outstanding')[0].sumo.reload();
				}
              }
           });
         }   // end of get outstanding function
	 });
	
</script>	