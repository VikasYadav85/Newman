@include('theme_layout/header')
@include('theme_layout/nav')
	
 @php
 $row1 = date("d M Y g:i a", strtotime($get_data->created_at));
 @endphp
 
 <div class="app-main__outer">
  <div class="app-main__inner">
   <div class="app-page-title">
    <div class="page-title-wrapper">
     <div class="page-title-heading">         
      
       <div>Credit Note</div>
      </div> <!--page-title-heading-->
			  
      <div class="page-title-actions">        
       <div class="d-inline-block dropdown">
		<a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
       </div>      
      </div>    <!--page-title-actions-->
     </div>   <!--page-title-wrapper-->
    </div>     <!--app-page-title-->        
			
    <div class="tab-content">
	 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	  <div class="main-card mb-3 card">
	   <div class="card-body">
	    <div class="container">			
		 <div class="form-group row">
		  
         <div class="col-md-4">	 
		   <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="customer_name" class="">Customer Type</label>
		     <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->customer_type_name}}"  type="text" class="form-control" readonly>
		     </div>     <!--position-relative form-group-->
		   </div>
		   <div class="col-md-4">	 
		   <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="customer_name" class="">Credit Note Number</label>
		     <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->company_credit_note_number}}"  type="text" class="form-control" readonly>
		     </div>     <!--position-relative form-group-->
		   </div>

		   <div class="col-md-4">
	       <div class="position-relative form-group">
	          <label class="font-weight-bold mb-2" for="invoice_date" class="">Credit Not Date</label>
	          <input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row1}}" type="text" class="form-control"  readonly>
	       </div>     <!--position-relative form-group-->
          </div>
		  @if($get_data->customer_type==2)		
		  <div class="col-md-4">	 
		   <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="customer_name" class="">Distributor</label>
		    <input maxlength="20" name="customer_name" id="customer_name" value="{{$distributer->custcode}} - {{$distributer->customer_name}} "  type="text" class="form-control" readonly>
		   </div>    <!--position-relative form-group-->
		  </div>
		 @endif
		   <div class="col-md-4">										
            <div class="position-relative form-group">
		     <label class="font-weight-bold mb-2" for="customer_name" class="">Customer</label>
			  <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->customer_code}} - {{$get_data->customer_name}}"  type="text" class="form-control" readonly>
            </div>
           </div>

		   <div class="col-md-4">
           <div class="position-relative form-group">
              <label class="font-weight-bold mb-2" for="customer_name" class="">Tin</label>
              <input maxlength="20" name="customer_name" id="customer_name" value=" {{$get_data->tin_no}}" 
               type="text" class="form-control" readonly>
           </div>      <!--position-relative form-group-->
          </div>
		 
		   <div class="col-md-4">										
            <div class="position-relative form-group">
              <label class="font-weight-bold mb-2" for="comment" class="">Warehouse</label>
              <input maxlength="20" name="comment" id="comment" value="{{ $get_data->warehouse_name}}"  type="text" class="form-control"  readonly>
           </div>   <!--position-relative form-group-->
          </div>
		 
		  <div class="col-md-4">
           <div class="position-relative form-group">
              <label class="font-weight-bold mb-2" for="customer_name" class="">Created By</label>
              <input maxlength="20" name="customer_name" id="customer_name" value=" {{$get_data->first_name}}" 
               type="text" class="form-control" readonly>
           </div>      <!--position-relative form-group-->
          </div>
		
		  <div class="col-md-4">
           <div class="position-relative form-group">
              <label class="font-weight-bold mb-2" for="customer_name" class="">Remark</label>
              <input maxlength="20" name="customer_name" id="customer_name" value=" {{$get_data->remark}}" 
               type="text" class="form-control" readonly>
           </div>      <!--position-relative form-group-->
          </div>
		   
		 </div>   <!--form-group row-->
					
		 
			<div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >	 
		 <table class="table   table-hover  table-bordered">
		  <thead>
		   <tr>
			<th style="min-width:140px; text-align: center;">Material Code</th>
			<th style="min-width:280px; text-align: center;">Material Name</th>
			<th style="min-width:90px;text-align: center;">UOM</th>
			<th style="min-width:90px; text-align: center;">Qty</th>
			<th style="min-width:110px; text-align: center;">Unit Price</th>
			<th style="min-width:90px; text-align: center;">Discount</th>
			{{--  <th style="min-width:100px; text-align: center;">Vat</th>  --}}
			<th style="min-width:100px; text-align: center;">Excise</th>
			<th style="min-width:120px; text-align: center;">Total</th>     
		   </tr>   
		   				  
		  <tbody id="dynmic_row">
						    
			@foreach($get_data_details as $details)
								
			 <tr id="row_0">
			 <td id="mitem_0">
			 <label style="float: left;" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->mat_code}}
			 </label>
			</td>
			<td style="width: 15%;" id="mitem_0">
			 <label style="float: left;" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_name}} 
			 </label>
			</td>
			  
			 <td id="uitem_0" >
			  <label style="float: left;" id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly> 
			  {{$details->unit_notation}}
			  </label>
			 </td>
			 
			 <td id="qitem_0">
			  <label style="float: right;" readonly value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 quantity" required="">{{$details->quantity}}</label>
			 </td>
			 
			 <td id="pitem_0">
			  <label style="float: right;" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2 price">{{number_format($details->unite_price,2)}}
			  </label>
			 </td> 
							
			 <td id="rtitem_0"> 
			  <label style="float:left;" readonly type="text" id="return_type" name="return_type[]" class=" font-weight-bold ml-2" required="">
			  {{$details->discount}}  
			  </label>
			 </td>
									
			 {{--  <td id="ritem_0">
			  <label style="float:left;" readonly type="text" id="resion" name="resion[]" class=" font-weight-bold ml-2" required=""> 
			   {{$details->vat}}
			  </label>
			 </td>  --}}
			 <td id="ritem_0">
			  <label style="float:left;" readonly type="text" id="resion" name="resion[]" class=" font-weight-bold ml-2" required=""> 
			   {{$details->excise}}
			  </label>
			 </td>
									
			 <td id="titem_0">
			  <label style="float: right;" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">
			  {{number_format($details->total,2)}}
			  </label>
			 </td>
			</tr>
			</tr>
							
			@endforeach
						
		   </tbody>
		  </thead>
		 </table>							
			</div>	
         <table class="table auto-width-table  table-bordered float-right">
		 @php
		 $space=" ";
		 @endphp
						
		 <tr>
		 <td  class="bg-faded text-left"><strong>Gross Amount: {{$space}}({{$get_data->currency_notation}})</strong></td>
		 <td id="gross_amount_total" class="bg-white font-weight-bold text-right">
		   	  {{number_format($get_data->total_gross,2)}}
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
						<span class="font-weight-bold" id="discount_amount_total">{{$get_data->net_total_amount}}</span>
					  </td>
						  
					 </tr>
		
		 <tr>
		 <td class="bg-faded text-left">
		   	<strong>CN  Value:{{$space}} ({{$get_data->currency_notation}})</strong>
		 </td>
				    
		 <td id="invoice_amount_totali" class="bg-white font-weight-bold text-right">
		  	  {{number_format($get_data->total_delivery_value,2)}}
		 </td>
		 </tr>
		</table>

	    </div>    <!--container-->
		<br> <br>
		 
       </div>   <!--card-body-->
      </div>    <!--main-card mb-3 card-->
     </div>   <!--tab-pane tabs-animation fade show active-->
    </div>   <!--tab-content-->
  </div>    <!--app-main__inner-->

@include('theme_layout/footer')

 </div>    <!--app-main__outer-->
 <script>
   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })

   })
</script> 