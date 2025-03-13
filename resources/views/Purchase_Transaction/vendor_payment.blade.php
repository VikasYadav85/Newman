@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
       <div>Add Vendor Payment</div>
    </div>  <!--page-title-heading-->
            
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
	   <form id="material_form" onsubmit="return checkForm(this);" class="" method="post">
	    {{ csrf_field() }}
		
         <div class="form-group row"> 
		   <div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2">Vendor Payment Number</label>
			 <input type="text" class="form-control" value="{{$last_code}}" autocomplete="off" readonly>
			</div>  
	      </div>  
		@if(request()->route('supplier_id'))
		  <div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" >Vendor Payment Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <input type="date" id="vendor_date" name="vendor_date" class="form-control"  value="{{request()->route('vendor_date') ? : ''}}" autocomplete="off" required>
			</div>  
	      </div> 
		@else
		  <div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" >Vendor Payment Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <input type="date" id="vendor_date" name="vendor_date" class="form-control"  value="" autocomplete="off" required>
			</div>  
	     </div> 
		@endif

		<div class="col-md-4">
		<div class="position-relative form-group"  id="distribution_type1">
		  <label  class="font-weight-bold ml-2" >Order Type</label>
			<select class="mb-2 form-control" name="order_type1" id="order_type1"> 
			
			@if(request()->route('flag'))
		       
				@foreach($supliertype as $supliertype_data)
						<option value="{{$supliertype_data->id}}" {{request()->route('flag') == $supliertype_data->id ? "selected" : ''}}>{{$supliertype_data->supplier_type_name}}</option>  
				@endforeach
			@else
               <option value=""></option>  
			     @foreach($supliertype as $supliertype_data)
			        <option value="{{$supliertype_data->id}}">{{$supliertype_data->supplier_type_name}}</option>  
               @endforeach
			@endif
            </select>
			
			
			<input  maxlength="120" name="order_type" id="order_type"  type="hidden" class="form-control" value="@if(request()->route('flag')) @php echo request()->route('flag'); @endphp @endif" autocomplete="off">
			
	    </div>     <!--position-relative form-group-->
	   </div>
	   <div class="col-md-4" style="display:none" id="manufacturer_data">
        <div class="position-relative form-group">
        <label class="font-weight-bold ml-2">Manufacturer</label>
          <input type="text" class="mb-2 form-control outlet" readonly value="{{ isset($supplier_manufacturer->supplier_code) ? $supplier_manufacturer->supplier_code:'' }} - {{isset($supplier_manufacturer->supplier_name) ? $supplier_manufacturer->supplier_name :''}}"  >  
		 <input type="hidden" class="mb-2 form-control outlet" name="supplier_namea" id="supplier_namea" value="{{isset($supplier_manufacturer->id) ? $supplier_manufacturer->id :''}}"  > 
            </div>   <!--position-relative form-group-->
        </div>
				
		<div class="col-md-4" style="display:none" id="supplier_data">	
		   <div class="position-relative form-group">
			  <label class="font-weight-bold ml-2">Supplier</label>
			  
			  <select class="mb-2 form-control" name="supplier" id="supplier" > 

				@if(request()->route('supplier_id'))
				     <option  value=""></option> 
						@foreach($suppliers as $supplier)
							<option {{request()->route('supplier_id')==$supplier->id ? 'selected' : ''}} value="{{$supplier->id}}"> {{ $supplier->supplier_code}}-{{ $supplier->supplier_name}}
						</option>	
						@endforeach

					@else
						 <option value=""> </option>
						@foreach($suppliers as $supplier)
							<option value="{{$supplier->id}}" >{{$supplier->supplier_code}}-{{ $supplier->supplier_name}}
						</option>	
						@endforeach
					@endif
			  </select>
		   </div>   <!--position-relative form-group-->
		  </div>  
		    
	 @if(count($distributor_id)>1)
	    <div class="col-md-4" style="display:none" id="distibutor_data">
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" >Distributor:</label> 
		   <select class="mb-2 form-control" name="distributor_id1"  id="distributor_id"> 
		   @if(request()->route('supplier_id'))
		   <option value="" ></option> 
				 @foreach($distributor_id as $distributor_id ) 
			    <option {{request()->route('supplier_id')==$distributor_id->id ? 'selected' : ''}} value="{{$distributor_id->id}}">{{$distributor_id->customer_code}} - {{$distributor_id->customer_name}} </option>
			   @endforeach
		   @else	
			    <option value=""> </option>
					@foreach($distributor_id as $distributor_id)
					<option value="{{$distributor_id->id}}">{{$distributor_id->customer_code}} - {{$distributor_id->customer_name}}</option>
					@endforeach
			 @endif
		   </select>
		    
		</div>     <!--position-relative form-group-->
	   </div>
	   @else
	  <input maxlength="120" readonly name="distributor_id1" id="distributor" type="hidden" class="form-control" value="{{isset($distributor_id[0]->id) ? $distributor_id[0]->id : ''}}" autocomplete="off" >
	   @endif

	   @if(request()->route('supplier_id'))
			@php 
			 $adv_outs = $advance_total ? $advance_total->adv_amount : 0;
		    @endphp

		    @php 
		     $total_outs = 0;
		     $total_outs =  $total_outstanding - $adv_outs;
		    @endphp
	      @endif
		  <div class="col-md-4">	
		   <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2">Total Outstanding</label>
			<input class="mb-2 form-control" value="{{request()->route('supplier_id') ? number_format($total_outstanding,2): ''}}" autocomplete="off" readonly>  
			<input class="mb-2 form-control" type="hidden" name="total_outstandingss" value="{{request()->route('supplier_id') ? ($total_outstanding): ''}}" id="total_outstandingss" autocomplete="off" > 
		   </div>    <!--position-relative form-group-->
		  </div>
		  @if(request()->route('supplier_id'))

		  <div class="col-md-4">	
		   <div class="position-relative form-group">
			
		    <label  class="font-weight-bold ml-2">Payable Outstanding</label>
			@if($adv_outs < $total_outstanding )
			<input  class="mb-2 form-control" value="{{request()->route('supplier_id') ? number_format($total_outs,2): ''}}"  autocomplete="off" readonly>  
			@else
			<input  class="mb-2 form-control" value="0.00" autocomplete="off">  
			@endif
			    </div>    <!--position-relative form-group-->
		  </div>
		  <div class="col-md-4">	
		   <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2">Total Advance Amount </label>
			 <input readonly class="mb-2 form-control" name="total_advance_amount" value="{{request()->route('supplier_id') ? number_format($advance_total->adv_amount,2): ''}}" id="total_advance_amount" autocomplete="off"> 
		   </div>    <!--position-relative form-group-->
		  </div> 
		  @endif	         
		  <div class="col-md-4">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold ml-2">Payment Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="mb-2 form-control" name="collection_type" id="collection_type" required> 
			   <option  value=""></option>
			   <option  value="1">Cash</option>
			   <option  value="2">Cheque</option>
			   <option  value="3">Transfer</option>
			   
			  </select>
		   </div>   <!--position-relative form-group-->
		  </div>
		  <div class="col-md-4" style="display:none;" id="cash">
		   <div class="position-relative form-group">
			  <label class="font-weight-bold mb-2">Select GL</label>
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
			  <label class="font-weight-bold mb-2">Select GL</label>
			  <select type="text" id="gl_banks" name="gl_banks" class="form-control gl_banks" >
			 <option value=""></option>
			 @foreach($gl_banks1 as $glmaster)
			 <option value ="{{$glmaster->id}}" >{{$glmaster->gl_code}} - {{$glmaster->gl_name}}</option>
			 @endforeach
			 </select> 
		   </div>   
		  </div> 

		  <div class="col-md-4" style="display:none;" id="other_cashs">
		   <div class="position-relative form-group">
			  <label class="font-weight-bold mb-2" for="cheque_number" class="">Select GL</label>
			  <select type="text" id="gl_bankss" name="gl_bankss" class="form-control gl_banks" >
			 <option value=""></option>
			 @foreach($gl_banks1 as $glmaster)
			 <option value ="{{$glmaster->id}}" >{{$glmaster->gl_code}} - {{$glmaster->gl_name}}</option>
			 @endforeach
			 </select> 
		   </div>   
		  </div> 
	    
          
		 <div class="col-md-4" style="display:none;" id="transfer">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2">Bank Name </label>
		   <input type="text" class="mb-2 form-control" name="" value="" id="bank_name" readonly> 
		   <input name="bank_name" id="bank_name1"  type="hidden" class="form-control" value="" onkeypress="return this.value.length < 15;" oninput="if(this.value.length>=15) { this.value = this.value.slice(0,15); }" autocomplete="off"/>
		  </div>
		</div>
		  <div class="col-md-4" style="display:none;" id="transfer1">
		   <div class="position-relative form-group">
			  <label class="font-weight-bold ml-2">Account Number:</label> 
			  <input type="text" class="mb-2 form-control" name="" value="" id="account_number" autocomplete="off" readonly>  
			  <input name="account_number" id="account_number1"  type="hidden" class="form-control" value=""  onkeypress="return this.value.length < 20;" oninput="if(this.value.length>=20) { this.value = this.value.slice(0,20); }" autocomplete="off"/>
			 </div>  <!--position-relative form-group-->
	      </div> 
 	  
		 				
		  <div class="col-md-4" style="display:none;" id="cheque">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold ml-2" >Cheque Number:</label>
			 <input maxlength="20" class="mb-2 form-control" name="cheque_number" value="" id="cheque_number" autocomplete="off">
		   </div>   <!--position-relative form-group-->
		  </div>
								
		  <div class="col-md-4" style="display:none;" id="cheque1">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold ml-2">Cheque Date:</label>
			  <input maxlength="20" class="mb-2 form-control" type="date" name="cheque_date" value="" id="cheque_date" autocomplete="off"> 
		   </div>   <!--position-relative form-group-->
		  </div>

		  <div class="col-md-4">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold ml-2">Remark:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
			  </label>
			  <input maxlength="20" class="mb-2 form-control" type="text" name="remark" value="" id="remark" autocomplete="off" required>  
		   </div>  <!--position-relative form-group-->
		  </div>  
		 </div>			
		   
		 <!--  add row -->
	     <!--for distributor-->
		 
         <div id="distributor_table" class="panel panel-footer" >
          <table class="table table-bordered" id="myTable">
           <thead>
            <tr>
			  <th style="width:12%; text-align: center;">Invoice Number</th>
			  <th style="width:10%; text-align: center;">Invoice Date</th>
		    @if(request()->route('flag')==1)	
		 
			@else
			  <th style="width:13%; text-align: center;">Supplier</th>
			@endif
			
			  <th style="width:11%; text-align: center;">Invoice Amount</th>
			@if(request()->route('supplier_id'))
			 @if($advance_total->is_advance_zero==null) 
			 @else
		      <th style="width:11%; text-align: center;">Advance Amount</th>
			 @endif
			@endif
			  <th style="width:11%; text-align: center;">Outstanding Amount</th>
			  <th style="width:11%; text-align: center;">Paid Amount</th>
			  <th style="width:11%; text-align: center;">Payable Outstanding Amount</th>
			  <th style="width:10%; text-align: center;">Paid Now</th>
			</tr>
		   </thead>
		   
		   <tbody id="dynmic_row">
			 
		   	@if(request()->route('supplier_id'))
			   @php 
		        $adj = $advance_total->adv_amount ;
		       @endphp
			   @foreach($total_outstanding_details as $key => $details )
				    
			   <tr id="row_{{$key}}">
				  @if($adj > $details->amount_outstanding)
					@php   
						$reduce_advanced=$details->amount_outstanding;
						$temp = $adj - $details->amount_outstanding; 
						$adj  = $temp;
                    @endphp 
				  @else  
					@php   
						$reduce_advanced=$adj;
						$temp =  0; 
						$adj= $temp;
					@endphp 
				  @endif 
  
			   <td id="">
				<label  style="text-align:center;"  class="linvoice_number font-weight-bold ml-2 " id="" for="comment"> {{$details->invoice_number}}
				</label>
				<input  value="{{$details->invoice_number}}"  id="invoice_number" type="hidden" name="invoice_number[]" class="form-control invoice_number" autocomplete="off">
				<input  value="{{$details->invoice_id}}"  id="invoice_id" type="hidden" name="invoice_id[]" class="form-control invoice_id" autocomplete="off"> 
				<input  value="{{$details->project_master}}"  id="project_master" type="hidden" name="project_master[]" class="form-control project_master" autocomplete="off">
				<input  value="{{$details->id}}"  id="out_id" type="hidden" name="out_id[]" class="form-control out_id" autocomplete="off"> 
				<input  value="{{$details->supplier_id}}"  id="supplier_id" type="hidden" name="supplier_id[]" class="form-control supplier_id" autocomplete="off">
				<input  value="{{$details->distributor_id}}"  id="distributor_id" type="hidden" name="distributor_id[]" class="form-control distributor_id" autocomplete="off">
				<input  value="{{$details->invoice_amount}}"  id="total_outstanding" type="hidden" name="total_outstanding[]" class="form-control total_outstanding" autocomplete="off">
				<input  value="{{$details->due_date}}"  id="due_date" type="hidden" name="due_date[]" class="form-control due_date" autocomplete="off">
				<input  value="{{$last_code}}"  id="collection_number" type="hidden" name="collection_number" class="form-control collection_number" autocomplete="off">
			 	 
			</td>

				<td>
				 <label class="font-weight-bold ml-2 " > {{$details->due_date}} </label> 
				</td> 

		    @if(request()->route('flag')==1)						
			   
			@else
				<td >
				 <label class=" font-weight-bold ml-2 " >  {{$details->supplier_name}} </label>
				</td>
            @endif 
			   
			  <td>
				<label class="font-weight-bold ml-2 " >{{number_format($details->invoice_amount,2)}} </label> 
		      </td> 
 
			   @if(request()->route('flag')==2) 
			  
			   @if($advance_total->is_advance_zero==null)
			   @else 
				@if($reduce_advanced >= $details->amount_outstanding)
				   <td>
				    <label class="font-weight-bold ml-2" >{{number_format($reduce_advanced,2)}} </label> 
				   </td>
			    @else
				  @if($reduce_advanced > 0)
				   <td>
				    <label class="font-weight-bold ml-2" >{{number_format($reduce_advanced,2)}}  </label> 
				   </td>
				  @else
				   <td>
			        <label class="font-weight-bold ml-2" >0.00 </label> 
				   </td>
				  @endif
				@endif
			   @endif  
			        
				@else 
				@if($advance_total->is_advance_zero==null)
				@else 
				  @if($reduce_advanced >= $details->amount_outstanding)
				   <td>
				    <label class="font-weight-bold ml-2" >{{number_format($reduce_advanced,2)}} </label> 
				   </td>
				  @else
				  @if($reduce_advanced > 0)
				   <td>
				    <label class="font-weight-bold ml-2" >{{number_format($reduce_advanced,2)}}  </label> 
				   </td>
				  @else
				   <td>
			        <label class="font-weight-bold ml-2" >0.00 </label> 
				   </td>
				  @endif
			     @endif
				@endif  
			   @endif 
   
			   <td>
					<label class="font-weight-bold ml-2 "> {{number_format($details->amount_outstanding,2)}} </label>
					<input value="{{$details->amount_outstanding}}"  id="outstanding_{{$key}}" type="hidden" name="outstanding[]" class="form-control advoance_outstanding" autocomplete="off">
			   </td>

			   <td>
					<label class="font-weight-bold ml-2"> {{number_format($details->amount_paid,2)}} </label>
					<input value="{{$details->amount_paid}}"  id="outstandingt_{{$key}}" type="hidden" name="paid_ammount[]" class="form-control outstanding" autocomplete="off">

			   </td>
			   
			   @if($reduce_advanced > 0)
			    
				@if($reduce_advanced >= $details->amount_outstanding) 
					@php
					  $pay_outstanding = $reduce_advanced - $details->amount_outstanding ;
					@endphp
				@elseif($reduce_advanced <= $details->amount_outstanding)
					@php
					  $pay_outstanding = $details->amount_outstanding - $reduce_advanced ;
					@endphp
				@endif
			   <td>
					<label class="font-weight-bold ml-2"> {{number_format($pay_outstanding,2)}}
					</label>
					@if($reduce_advanced >= $details->amount_outstanding) 
					<input value="{{$pay_outstanding}}"  id="total_advs_pending_{{$key}}" type="hidden" name="total_advs_pending[]"  class="form-control" autocomplete="off">
					@endif
					<input value="{{$reduce_advanced}}"  id="total_advs_pending1_{{$key}}" type="hidden" name="total_advs_pending[]"  class="form-control" autocomplete="off">

				  </td>
			 	@else
				 <td>
					<label class="font-weight-bold ml-2"> {{number_format($details->amount_outstanding,2)}}
					</label>
					<input value="{{$reduce_advanced}}"  id="total_advs_pending1_{{$key}}" type="hidden" name="total_advs_pending[]"  class="form-control" autocomplete="off">
					 
				  </td>
			   @endif
			   
			   <td>  
			  @if(request()->route('flag')==2) 
			   
			    @if($advance_total->is_advance_zero==null)
				  <input value="0"  id="paid_now_{{$key}}" type="" name="paid_nows[]" onblur="amount({{$key}})"  class="form-control paid_now"  >
					<input value="0"  id="advance_amounts9_{{$key}}" type="hidden" name="paid_now[]"  class="form-control paid_nowsd" autocomplete="off" >

				  <input value="0"  id="advance_payment_store" type="hidden" name="advance_payment_store[]"  class="form-control advance_payment_store">
 				
				@else  

				  @if($reduce_advanced > $details->amount_outstanding)
				 
					<input value="0"  id="paid_now_{{$key}}" type="" name="paid_nows[]" onblur="amount({{$key}})" readonly="readonly"  class="form-control paid_now"  >
					<input value="0"  id="advance_amounts9_{{$key}}" type="hidden" name="paid_now[]"  class="form-control paid_nowsd" autocomplete="off" >

					<input value="{{$details->amount_outstanding}}"  id="advance_amounts21_{{$key}}" type="hidden" name="paid_now[]"  class="form-control outstanding" autocomplete="off">
					<input value="{{$details->amount_outstanding}}"  id="advance_amounts21_{{$key}}" type="hidden" name="advance_payment_store[]"  class="form-control advance_payment_store" autocomplete="off">
					
                  @else

				  @if($reduce_advanced > 0)
				   
					<input value="0"  id="paid_now_{{$key}}" type="" name="paid_nows[]" onblur="amount({{$key}})" onkeyup="myFunction({{$key}})" class="form-control paid_now"   autocomplete="off">
					<input value="0"  id="advance_amounts9_{{$key}}" type="hidden" name="paid_now[]"  class="form-control paid_nowsd" autocomplete="off" >
					<input value="{{$reduce_advanced}}"  id="total_advs_pending" type="hidden" name="total_advs_pending[]"  class="form-control" autocomplete="off">
					<input value="{{$reduce_advanced}}"  id="total_advs_pending" type="hidden" name="advance_payment_store[]"  class="form-control advance_payment_store" autocomplete="off">

				  @else
				
				    <input value="0"  id="paid_now_{{$key}}" type="" name="paid_nows[]" onblur="amount({{$key}})" onkeyup="myFunction({{$key}})" class="form-control paid_now" autocomplete="off">
					<input value="0" id="advance_amounts9_{{$key}}" type="hidden" name="paid_now[]"  class="form-control paid_nowsd" autocomplete="off" >

				    <input value="{{$reduce_advanced}}"  id="" type="hidden" name="advance_payment_store[]"  class="form-control advance_payment_store" autocomplete="off">
				   @endif
				  @endif
				  @endif
			        
				@else 
				@if($advance_total->is_advance_zero==null)
					<input value="0"  id="paid_now_{{$key}}" type="" name="paid_nows[]" onblur="amount({{$key}})" onkeyup="myFunction({{$key}})" class="form-control paid_now"   autocomplete="off">
					<input value="0"  id="" type="hidden" name="advance_payment_store[]"  class="form-control advance_payment_store" autocomplete="off">
					<input value="0"  id="advance_amounts9_{{$key}}" type="hidden" name="paid_now[]"  class="form-control paid_nowsd" autocomplete="off" >
					
				@else 
				  @if($reduce_advanced >= $details->amount_outstanding)
					<input value="0"  id="paid_now_{{$key}}" type="" name="paid_nows[]" onblur="amount({{$key}})" readonly="readonly"  onkeyup="myFunction({{$key}})" class="form-control paid_now"  >
					<input value="{{$details->amount_outstanding}}"  id="advance_amounts11_{{$key}}" type="hidden" name="paid_now[]"  class="form-control" autocomplete="off">
					<input value="{{$details->amount_outstanding}}"  id="advance_amounts11_{{$key}}" type="hidden" name="advance_payment_store[]"  class="form-control advance_payment_store" autocomplete="off">
					<input value="0"  id="advance_amounts9_{{$key}}" type="hidden" name="paid_now[]"  class="form-control paid_nowsd" autocomplete="off" >
					
				  @else
				  @if($reduce_advanced > 0)
					<input value="0"  id="paid_now_{{$key}}" type="" name="paid_nows[]" onblur="amount({{$key}})" onkeyup="myFunction({{$key}})" class="form-control paid_now"   autocomplete="off">
					<input value="{{$reduce_advanced}}"  id="advance_amounts8_{{$key}}" type="hidden" name="paid_nows[]"  class="form-control" autocomplete="off">
					<input value="{{$reduce_advanced}}"  id="total_advs_pending8_{{$key}}" type="hidden" name="total_advs_pending[]"  class="form-control" autocomplete="off">
					<input value="{{$reduce_advanced}}"  id="" type="hidden" name="advance_payment_store[]"  class="form-control advance_payment_store" autocomplete="off">
					<input value="0"  id="advance_amounts9_{{$key}}" type="hidden" name="paid_now[]"  class="form-control paid_nowsd" autocomplete="off" >
					
				   @else
					 <input value="0"  id="paid_now_{{$key}}" type="" name="paid_nows[]" onblur="amount({{$key}})" onkeyup="myFunction({{$key}})" class="form-control paid_now"   autocomplete="off">
					 <input value="{{$reduce_advanced}}"  id="" type="hidden" name="advance_payment_store[]"  class="form-control advance_payment_store" autocomplete="off">
					<input value="0"  id="advance_amounts9_{{$key}}" type="hidden" name="paid_now[]"  class="form-control paid_nowsd" autocomplete="off" >

				   @endif
				 @endif
				 @endif  
			     @endif
 			  </td> 
			         
			   </tr>
 
				@endforeach

				@if(request()->route('flag')==2)
				 @if($advance_total->is_advance_zero==null)
				   <input value="" id="total_adv_pending" type="hidden"  name="advance_zero"  class="form-control" autocomplete="off">
				 
				 @else
				  <td>
					 <label class="font-weight-bold ml-2"> Advance Payment </label> 
				  </td>

				  <td>
					 <label class="font-weight-bold ml-2 "> {{$advance_total->adv_date}} </label> 
				  </td>
			   
			      <td>
					 <label class="font-weight-bold ml-2"> {{$advance_total->supplier_name}} </label> 
			      </td> 
			  
			   <td>
					<label class="font-weight-bold ml-2"></label> 
			   </td>
			   
			   <td>
					
					<input value="{{$advance_total->adv_amount}}"  id="advance_amounts" type="hidden" name="advance_amounts" class="form-control outstanding" autocomplete="off">
					 
				@if($adj > 0)
					<label class="font-weight-bold ml-2" > {{number_format($advance_total->adv_amount,2)}} </label>
					<input value="{{$adj}}" id="total_adv_pending" type="hidden"  name="advance_zero"  class="form-control" autocomplete="off">
				@else
				    <label class="font-weight-bold ml-2"> {{number_format($advance_total->adv_amount,2)}} </label>
					<input value="0" id="total_adv_pending" type="hidden"  name="advance_zero"  class="form-control" autocomplete="off">
				@endif

			   </td>
			   <td>
					<label class="font-weight-bold ml-2"> 0.00 </label> 
			   </td>
			   <td>
					<label class="font-weight-bold ml-2"> 0.00 </label> 
			   </td>
				@endif
			   
			   @else
				 @if($advance_total->is_advance_zero==null)
				  <input value="" id="total_adv_pending" type="hidden"  name="advance_zero"  class="form-control" autocomplete="off">

				 @else
			   <td>
					<label class="font-weight-bold ml-2"> Advance Payment </label> 
			   </td>
			 
			   <td>
					<label class="font-weight-bold ml-2">{{$advance_total->adv_date}} </label> 
			   </td>
			   <td>
					<label class="font-weight-bold ml-2"></label> 
			   </td>
			 
			   <td>
					 
					 <input value="{{$advance_total->adv_amount}}"  id="advance_amountss" type="hidden" name="advance_amountss" class="form-control" autocomplete="off">
					@if($adj > 0)
					  <label class="font-weight-bold ml-2"> {{number_format($advance_total->adv_amount,2)}} </label>
					  <input value="{{$adj}}" id="total_adv_pending" type="hidden"  name="advance_zero"  class="form-control" autocomplete="off"> 
				    @else
					  <label class="font-weight-bold ml-2"> {{number_format($advance_total->adv_amount,2)}} </label>
					  <input value="0" id="total_adv_pending" type="hidden"  name="advance_zero"  class="form-control" autocomplete="off">

					@endif  
				</td>
			   <td>
					<label class="font-weight-bold ml-2"> 0.00 </label> 
			   </td>
			   <td>
					<label class="font-weight-bold ml-2"> 0.00 </label> 
			   </td>
			   <td>
					<label class="font-weight-bold ml-2"> 0.00 </label> 
			   </td>
					@endif
			   
			   @endif
			  @endif
				  <input value="" id="warehouse" type="hidden" name="warehouse"  class="form-control" autocomplete="off">
			
		   </tbody>
		  </table>
		 </div>   
                  <!--  End add row -->	

	     <div class="full-width-box text-center">
			 <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
			 <a href="{{route('finance_vendor_payment_list')}}" class="mt-3 btn btn-danger ml-2  btn-lg">Cancel</a>   		  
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
			});
		});
	
		$('#order_type1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#supplier').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#collection_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#distributor_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#gl_bank').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#gl_banks').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#gl_bankss').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      
			$total_amount = 0;
			$total_amounts = 0;
			 
			function myFunction(key)
			 {
				var advance_am21=jq('#total_advs_pending1_'+key+'').val();
				var outstanding2=jq('#outstanding_'+key+'').val(); 
				var pay_now = document.getElementById('paid_now_'+key+'').value; 
				$total_amounts = (Number(advance_am21) + Number(pay_now))
		  
				  document.getElementById('advance_amounts9_'+key+'').value = $total_amounts;
				 
		     }
		  
     function amount(key)
	  {
		 var outstanding1=jq('#outstanding_'+key+'').val();
		 var paid_now1=jq('#paid_now_'+key+'').val();
		 var advance_am1=jq('#total_advs_pending_'+key+'').val();
		 var advance_am2=jq('#total_advs_pending8_'+key+'').val();
		 $total1 = Math.abs(Number(advance_am1) - Number(outstanding1))
         $total2 = Math.abs(Number(advance_am2) - Number(outstanding1))
		 
		if(Number(paid_now1)>Number($total1))  
		 {
			 
			 Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Enter Amount Greater Than Advance Amount!',
				})
		    
	       document.getElementById("submit").disabled = true; 
		 }

		else if(Number(paid_now1)>Number($total2))
		 {
			 
			 Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Enter Amount Greater Than Advance Amount!',
				})
		    
	       document.getElementById("submit").disabled = true; 
		 }

		else if(Number(paid_now1)>Number(advance_am1))
		 {
			 
			 Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Enter Amount Greater Than Payable Outstanding Amount!',
				})
		    
	       document.getElementById("submit").disabled = true; 
		 }


		else if(Number(paid_now1)>Number(outstanding1))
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

		$("#supplier").change(function(){
	       var supplier_id = jq('#supplier').val();
		   var order_type1= jq('#order_type1').val();
		   var flag=jq('#order_type').val();
		   var vendor_date=jq('#vendor_date').val();
		   if(vendor_date)
		    {
			  location.replace("{{ URL('supplier_outstanding_details/') }}"+"/"+supplier_id+"/"+flag+"/"+vendor_date);

		    }
		   else
		    {
			  Swal.fire({
				  icon: 'error',
				  title: 'Select Vendor Payment Date',
				})
		    }
		    $("#supplier").val(supplier_id);
		    $("#order_type1").val(order_type1);
         });
		  
		$("#distributor_id").change(function(){
		   var distributor_id =  jq('#distributor_id').val(); 
		   var order_type1= jq('#order_type1').val();
           var flag=1;
		   var vendor_date=jq('#vendor_date').val();
		   if(vendor_date)
		    {
			  location.replace("{{ URL('supplier_outstanding_details/') }}"+"/"+distributor_id+"/"+flag+"/"+vendor_date);

		    }
		   else
		    {
			  Swal.fire({
				  icon: 'error',
				  title: 'Select Vendor Payment Date',
				})
		    }

		    $("#distributor_id").val(distributor_id);
		    $("#order_type1").val(order_type1);

        });

		function get_supplier_type(order_type)
		 {
			jq.ajax({
					url:"{{URL('get_supplier_type/')}}"+"/"+order_type,
					type:"GET",
					success:function(respons){
						jq('#supplier').html(respons);
						$('#supplier').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#supplier')[0].sumo.reload();
					}
			});
	    }
 
          @if(request()->route('flag'))
           
            var distributor_id =  jq('#distributor_id').val();
            var supplier =  jq('#supplier').val();
            var flag=jq('#order_type').val();
		    var order_type= jq('#order_type').val();
            $("#supplier_data").show();
			$("#manufacturer_data").hide();
	 
         @endif  
		 
		 $("#order_type1").change(function(){
			var order_type = jq('#order_type1').val();
			jq('#order_type1').prop("disabled", true);
			jq('#order_type').val(order_type);
			 
			get_supplier_type(order_type);
			$("#supplier_data").show();
			$("#manufacturer_data").hide();
			$('#supplier').prop('required',true);
  
	   });
		
    jq(document).ready(function(){
		var outstanding=jq('#total_outstanding').val();
		if(outstanding<1)
		 {
			document.getElementById("submit").disabled = true;
		 }
 
   $("#collection_type").change(function(){
        var collection_type = jq('#collection_type').val();
		if(collection_type=='2')
		 {
			jq('#cheque').show();
			jq('#other_cash').show();
			jq('#other_cashs').hide();
			jq('#cash').hide(); 
			jq('#transfer').hide();
			jq('#transfer1').hide();
			jq('#cheque1').show();
			jq(".paid_now"). prop('readonly', false);			  
		 }
		if(collection_type=='3')
		 {
			jq('#other_cash').hide();
			jq('#other_cashs').show();
			jq('#cash').hide(); 
			jq('#transfer').show();
			jq('#cheque').hide();
			jq('#transfer1').show();
			jq('#cheque1').hide();
			jq(".paid_now"). prop('readonly', false);
		 }
		
		if(collection_type=='1') 
		 {
			jq('#other_cash').hide();
			jq('#other_cash').hide();
			jq('#cash').show(); 
			jq('#transfer').hide();  
			jq('#cheque').hide();
			jq('#transfer1').hide();
			jq('#cheque1').hide();
			jq(".paid_now"). prop('readonly', false);
		 }
		
		if(collection_type=='4')
		 {
			jq('#transfer').hide();  
			jq('#cheque').hide();
			jq('#transfer1').hide();
			jq('#cheque1').hide();
			jq(".paid_now"). prop('readonly', true);
		 }
				
		});


		$("#gl_bankss").change(function(){
			var bank_acount =  jq('#gl_bankss').val(); 
			get_bank_acount_no(bank_acount);
			get_bank_acount_nos(bank_acount);
	     });

	});

	 function get_bank_acount_no(bank_acount)
	  { 
		 
			jq.ajax({
				url: "{{ URL('get_bank_acount_nu') }}" +"/" + bank_acount,
				type:"GET",
			success:function(respons)
			 { 
				jq('#account_number').val(" ");
				var result=respons.split("-"); 
				jq('#account_number').val(result[0]);
				jq('#account_number1').val(result[0]);
			 }
		});
      }

	 function get_bank_acount_nos(bank_acount)
	  { 
		 
			jq.ajax({
				url: "{{ URL('get_bank_acount_nus') }}" +"/" + bank_acount,
				type:"GET",
			success:function(respons)
			 {
				jq('#bank_name').val(" ");
				var result=respons.split("-"); 
				jq('#bank_name').val(result[0]);
				jq('#bank_name1').val(result[0]);
				
			 }
		});
     }

	 /*  Insert record */			 
	$("#submit").click(function()
	 {
 
		var token =  $('input[name="csrfToken"]').attr('value'); 
		
        const invoice_number        =[];
        const invoice_id            =[];
        const project_master        =[];
        const out_id                =[]; 
        const advoance_outstanding  =[];
        const outstanding           =[];
        const paid_now              =[];
        const advance_payment_store =[];
        const supplier_id           =[];
        const due_date              =[];
        
        var vendor_date       =$('#vendor_date').val();
        var order_type1       =$('#order_type1').val();
        var collection_number =$('#collection_number').val();
        var order_type        =$('#order_type').val();
        var supplier_namea    =$('#supplier_namea').val();
        var supplier          =$('#supplier').val();
        var distributor       =$('#distributor').val();
        var total_outstanding =$('#total_outstanding').val();
        var collection_type   =$('#collection_type').val();
        var gl_bank           =$('#gl_bank').val();
        var gl_banks          =$('#gl_banks').val();
        var gl_bankss         =$('#gl_bankss').val();
        var bank_name1        =$('#bank_name1').val();
        var account_number1   =$('#account_number1').val();
        var cheque_number     =$('#cheque_number').val();
        var cheque_date       =$('#cheque_date').val();
        var remark            =$('#remark').val();
        var advance_zero      =$('#total_adv_pending').val();
        
        $.each($(".invoice_number"), function(){
             invoice_number.push($(this).val()); 
         });

		 $.each($(".invoice_id"), function(){
             invoice_id.push($(this).val()); 
         });

		 $.each($(".project_master"), function(){
			project_master.push($(this).val()); 
         });

        $.each($(".out_id"), function(){
             out_id.push($(this).val()); 
         });

        $.each($(".advoance_outstanding"), function(){
             advoance_outstanding.push($(this).val()); 
         });
 
        $.each($(".outstanding"), function(){
             outstanding.push($(this).val()); 
         });

        $.each($(".paid_nowsd"), function(){
             paid_now.push($(this).val()); 
         });

		$.each($(".advance_payment_store"), function(){
             advance_payment_store.push($(this).val()); 
		});
   
		$.each($(".supplier_id"), function(){
             supplier_id.push($(this).val()); 
		 });

		$.each($(".due_date"), function(){
             due_date.push($(this).val()); 
		 });
  
		 $('#submit').attr('disabled',true); 
			let formData = new FormData();

			formData.append("vendor_date", vendor_date); 
			formData.append("collection_number", collection_number); 
			formData.append("order_type1", order_type1); 
			formData.append("order_type", order_type);  
			formData.append("supplier_namea", supplier_namea); 
			formData.append("supplier", supplier); 
			formData.append("distributor_id1", distributor); 
			formData.append("total_outstanding", total_outstanding);
			formData.append("due_date", due_date);
			formData.append("collection_type", collection_type);
			formData.append("gl_bank", gl_bank);
			formData.append("gl_banks", gl_banks);
			formData.append("gl_bankss", gl_bankss);
			formData.append("bank_name", bank_name1);
			formData.append("account_number", account_number1);
			formData.append("cheque_number", cheque_number);
			formData.append("cheque_date", cheque_date);
			formData.append("remark", remark);
				
			formData.append("invoice_number", invoice_number);
			formData.append("invoice_id", invoice_id);
			formData.append("project_master", project_master);
			formData.append("out_id", out_id);
			formData.append("supplier_id", supplier_id);
			formData.append("outstanding", advoance_outstanding);
			formData.append("paid_ammount", outstanding);
			formData.append("paid_now", paid_now);
			formData.append("advance_payment_store", advance_payment_store);
			formData.append("advance_zero", advance_zero);
			
				   
			$.ajaxSetup({
				headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				}
			 });

          $.ajax({
              
			  url:"{{route('vendor_payment_store')}}",
			  data: formData,
			  processData: false,
			  contentType: false,
			  type: 'POST',
			success: function (responce)
			 {
				 
				if(responce.status==true)
				 {
					Swal.fire({
					
						icon: 'success',
						title: ''+responce.message,
						showConfirmButton: false,
						timer: 1000
					});
					setTimeout(function()
					 {
						       location.replace("{{ URL('vendor_payment_list/') }}");
				     }, 1000); 
								  
				 }
				else
				 {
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
    });
	  
	 
</script>
 