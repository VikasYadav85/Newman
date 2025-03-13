@include('theme_layout/header')
@include('theme_layout/nav')
    @php
	     $row1 = date("d-m-Y", strtotime($get_data->vendor_date));
	     @endphp
		 <style>

  	    
	.data-table

{
  width: 100% !important;
}
@media only screen and (max-width:480px) {

  .overflow-x-auto
  {
	overflow: scroll;
  }
 .data-table

{
  width: 100% !important;
}
}
  
</style>
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	 
	 <div>View Vendor Payment</div>
	 
	</div>  <!--page-title-heading-->
	 <div class="page-title-actions">
	  <div class="d-inline-block dropdown">
	   <a id="back" class="mt-3 btn btn-primary btn-lg text-white">
	   <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	  </div>
	 </div>   <!--page-title-actions-->
   </div> <!--page-title-wrapper -->
  </div>  <!--app-page-title -->  
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
    <div class="main-card mb-3 card">
     <div class="card-body">
      <div class="container">
	   <div class="form-group row">
	   <div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" for="distribution_type" class="">Vendor Payment Number</label>
			 <input type="text" id="" name="" class="form-control" value="{{$get_data->vendor_payment_code}}" autocomplete="off" readonly>
			</div>  
	    </div>

		<div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="invoice_date" class="">Vendor Payment Date</label>
  
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row1}}"  type="text" class="form-control"  readonly> 
		    
		 </div>        <!--position-relative form-group-->
	    </div>

	   <div class="col-md-4">	 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="customer_name" class="">Order Type</label>
		  <input maxlength="20" name="customer_name" id="customer_name" value="{{$order_type}}"  type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>
		 @if($get_data->order_type==1)
		 <div class="col-md-4">	 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="customer_name" class="">Manufacturer </label>
		  <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->supplier_code}}-{{$get_data->supplier_name}}"  type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>  
		     @else
		   
		<div class="col-md-4">	 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="customer_name" class="">Supplier </label>
		  <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->supplier_name}}"  type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div> 
			@endif 
		<div class="col-md-4">
		 <div class="position-relative form-group">
		 <label  class="font-weight-bold ml-2" for="collection_type" class="">Payment Type</label>
		   <input  value="{{$get_data->collection_type == 1 ? "Cash" :($get_data->collection_type == 2 ? "Cheque" :($get_data->collection_type == 3 ? "Transfer" : "Credit Note"))}}"  type="text" class="form-control" readonly  >
		   </div>
		  </div>
		 
		  <div class="col-md-4">
		 <div  class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="cheque_date" class="">Select GL</label>
		   <input readonly class="mb-2 form-control" type="" name="cheque_date" value="{{$get_data->gl_code}} - {{$get_data->gl_name}}" id="cheque_date"> 
		 </div>
		</div>

		@if($get_data->collection_type=='2')		 
								
		<div class="col-md-4">
		 <div  class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="cheque_number" class="">Cheque Number </label>
		   <input readonly class="mb-2 form-control" name="cheque_number" value="{{$get_data->cheque_no}}" id="cheque_number"> 
		 </div>
		</div>
	   
		<div class="col-md-4">
		 <div  class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="cheque_date" class="">Cheque Date</label>
		   <input readonly class="mb-2 form-control" type="date" name="cheque_date" value="{{$get_data->cheque_date}}" id="cheque_date"> 
		 </div>
		</div>
	  
								     
	   @endif 
		@if($get_data->collection_type=='3')	
		
		<div class="col-md-4">
		 <div  class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="bank_name" class="">Bank Name </label>
		   <input readonly class="mb-2 form-control" name="bank_name" value="{{$get_data->bank_name}}" id="bank_name"> 
		 </div>
		</div> 		
	   
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="account_number" class="">Account Number</label>
		  <input readonly class="mb-2 form-control" name="account_number" value="{{$get_data->account_no}}" id="account_number"> 
		 </div>      <!--position ralative form group-->
		</div> 
	    @endif 

		<div class="col-md-4">
		 <div  class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="cheque_date" class="">Created By</label>
		   <input readonly class="mb-2 form-control" type="" name="cheque_date" value="{{$get_data->first_name}}" id="cheque_date"> 
		 </div>
		</div>

		<div class="col-md-4">
		 <div  class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="cheque_date" class="">Remark</label>
		   <input readonly class="mb-2 form-control" type="" name="cheque_date" value="{{ucfirst($get_data->remark)}}" id="cheque_date"> 
		 </div>
		</div>

	   </div>   <!--end form group row-->
	  
<!--  add row -->				
<!--for distributor-->
<div class="overflow-visible overflow-x-auto">

      <table class="table table-bordered" id="myTable">
	   <thead>
		<tr>
		 <th style="width:15%; text-align: left;">Invoice Number</th>
		 <th style="width:10%; text-align: right;">Total Outstanding</th>
		 <th style="width:10%; text-align: right;">Advance Amount</th> 
		 <th style="width:10%; text-align: right;">Remaining Outstanding</th>
		 <th style="width:10%; text-align: right;">Currently Paid Amount</th>
	 	</tr>
	   </thead>
	   
	   <tbody>
		@foreach($get_data_details as $key=> $details )
		 <tr id="row_0">
		  <td id="ditem_{{$key}}" style="text-align:left;">
		   <label   class="lnurration font-weight-bold ml-2 " id="lnurration_{{$key}}" for="comment"> {{$details->invoice_number}} </label>
		  </td>
		  <td id="vitem_{{$key}}" style="text-align:right;">
		   <label  class="loutstanding font-weight-bold ml-2" id="loutstanding_{{$key}}" for="comment">{{number_format($details->total_outstanding,2)}} </label> 
		  </td>	
		  <td id="eitem_{{$key}}" style="text-align:right;">
		   <label   class="loutstanding_balance font-weight-bold ml-2 " id="loutstanding_balance" for="comment">   {{number_format($details->advance_amount,2)}} 
		   </label>
		  </td>
		  <td id="eitem_{{$key}}" style="text-align:right;">
		   <label   class="loutstanding_balance font-weight-bold ml-2 " id="loutstanding_balance" for="comment">   {{number_format($details->outstanding_amt,2)}} 
		   </label>
		  </td>

          <td id="naitem_{{$key}}" style="text-align:right;">
		   <label class="loutstanding_balance font-weight-bold ml-2 " id="loutstanding_balance" for="comment">   {{number_format($details->paid_amount,2)}} 
		   </label>
		  </td>
       
          </tr>
         @endforeach
	    </tbody>
	   </table>
	   </div>     <!--container-->
	   </div>     <!--container-->
              <br><br>
     </div>     <!--card body-->
    </div>       <!--main-card mb-3 card"-->                    
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->
 </div>    <!--app-main__inner-->
@include('theme_layout/footer')
 
<script>
   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })

   })
</script> 				    