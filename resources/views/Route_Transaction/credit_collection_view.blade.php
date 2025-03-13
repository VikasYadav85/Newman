 
@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	 
	 <div>Route Collection 
	 </div>
    </div>   <!--page-title-heading-->
		<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	 </div>
	</div> 					
	<!-- <div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
		<a href="{{route('credit_collection_list')}}" class="mb-2 mr-2 btn-icon btn-square btn btn-secondary btn-lg">
		<i class="fa fa-arrow-left fa-w-20">
		</i> Back</a>
	 </div>
	</div>  */    <!--page-title-actions-->
   </div>     <!--page-title-wrapper-->
  </div>      <!--app-page-title-->
					
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel"> 
    <div class="main-card mb-3 card">
     <div class="card-body">
      <div class="container"> 
	   <div class="form-row">
		 
	   <div class="col-md-4"> 
         <div class="position-relative form-group">
		 
		  <label class="font-weight-bold ml-2" for="route_id" class="">Route Collection Number</label>
		  <input maxlength="20" name="route_id" id="route_id" value="{{$result->collection_number}}"  type="text" class="form-control" readonly required >
		  
		 </div>      <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
         <div class="position-relative form-group">
		 
		  <label class="font-weight-bold ml-2" for="route_id" class="">Route Collection Date</label>
		  <input maxlength="20" name="route_id" id="route_id" value="{{date("d M Y g:i A", strtotime($result->created_at))}}"  type="text" class="form-control" readonly required >
		  
		 </div>      <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
         <div class="position-relative form-group">
		 
		  <label class="font-weight-bold ml-2" for="route_id" class="">Route</label>
		  <input maxlength="20" name="route_id" id="route_id" value="{{ ucfirst($result->route_name)}}"  type="text" class="form-control" readonly required >
		  
		 </div>      <!--position-relative form-group-->
		</div>
		
		<div class="col-md-4"> 
         <div class="position-relative form-group">
		 
		  <label class="font-weight-bold ml-2" for="customer" class="">Warehouse</label>
		  <input maxlength="20" name="customer" id="customer" value="{{ ucfirst($result->warehouse_name)}}"  type="text" class="form-control" required readonly>
		 
		 </div>      <!--position-relative form-group-->
        </div>
	
	<div class="col-md-4"> 
		<div class="position-relative form-group">
		
		 <label class="font-weight-bold ml-2" for="date" class="">Trading Center</label>
		 <input maxlength="20" name="date" id="date" value="{{ucfirst($result->trading_name)}}"  type="text" class="form-control" readonly required >
		
		</div>     <!--position-relative form-group-->
		
	   </div>    
			 	
        <div class="col-md-4">
         <div class="position-relative form-group">
		
		 <label class="font-weight-bold ml-2" for="date" class="">Oultle Name</label>
		 <input maxlength="20" name="date" id="date" value="{{$result->customer_code}} - {{ucfirst($result->customer_name)}}"  type="text" class="form-control" readonly required >
		
		</div>     <!--position-relative form-group-->
		</div>
		 
	<div class="col-md-4">
		 <div class="position-relative form-group">
		 <label  class="font-weight-bold ml-2" for="collection_type" class="">Collection Type</label>
		   <input  value="{{$result->collection_type == 1 ? "Cash" :($result->collection_type == 2 ? "Cheque" :($result->collection_type == 3 ? "Transfer" : "Credit Note"))}}"  type="text" class="form-control" readonly  >
		   </div>
		  </div> 
		
		@if($result->collection_type=='2')		 
								
		<div class="col-md-4">
		 <div  class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="cheque_number" class="">Cheque Number </label>
		   <input readonly class="mb-2 form-control" name="cheque_number" value="{{$result->cheque_number}}" id="cheque_number"> 
		 </div>
		</div>
	   
		<div class="col-md-4">
		 <div  class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="cheque_date" class="">Cheque Date</label>
		   <input readonly class="mb-2 form-control" type="date" name="cheque_date" value="{{$result->cheque_date}}" id="cheque_date"> 
		 </div>
		</div>
	   
								     
	   @endif 
		@if($result->collection_type=='3')	
		
		<div class="col-md-4">
		 <div  class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="bank_name" class="">Bank Name </label>
		   <input readonly class="mb-2 form-control" name="bank_name" value="{{ucfirst($result->bank_name)}}" id="bank_name"> 
		 </div>
		</div>
		 					
	   
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="account_number" class="">Account Number</label>
		  <input readonly class="mb-2 form-control" name="account_number" value="{{$result->account_number}}" id="account_number"> 
		 </div>      <!--position ralative form group-->
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="branch_name" class="">Branch Name</label>
		   <input readonly class="mb-2 form-control" name="branch_name" value="{{ucfirst($result->branch_name)}}" id="branch_name">
		 </div>        <!--position ralative form group-->
		</div>
	    @endif
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="branch_name" class="">Created By</label>
		   <input readonly class="mb-2 form-control" name="branch_name" value="{{ucfirst($result->first_name)}}" id="branch_name">
		 </div>        <!--position ralative form group-->
		</div> 

		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="branch_name" class="">Remark</label>
		   <input readonly class="mb-2 form-control" name="branch_name" value="{{ucfirst($result->remark)}}" id="branch_name">
		 </div>        <!--position ralative form group-->
		</div> 
	</div>
 <div class="overflow-visible overflow-x-auto">
	   
		<table class="table table-bordered" id="myTable">
	   <thead>
		<tr>
		 <th style="width:15%; text-align: left;">Invoice Number</th> 
		 <th style="width:10%; text-align: left;">Invoice Date</th>
		 <th style="width:10%; text-align: right;">Total Outstanding</th>
		 <th style="width:10%; text-align: right;">Paid Amount</th>
		 <th style="width:10%; text-align: right;">Remaining Oustanding</th>
	 	</tr>
	   </thead>

	   <tbody>
	 
		@foreach($get_data as $key=> $details )
		 <tr id="row_0">
		  <td id="ditem_{{$key}}" style="text-align:left;">
		   <label   class="lnurration font-weight-bold ml-2 " id="lnurration_{{$key}}" for="comment"> {{$details->invoice_no}} </label>
		  </td>
		  <td id="vitem_{{$key}}" style="text-align:left;">
		   <label  class="loutstanding font-weight-bold ml-2" id="loutstanding_{{$key}}" for="comment">{{date("d M Y g:i A", strtotime($details->created_at))}} </label>
		  </td>	
		  
		  <td id="eitem_{{$key}}" style="text-align:right;">
		   <label   class="loutstanding_balance font-weight-bold ml-2 " id="loutstanding_balance" for="comment">   {{number_format($details->total_outstanding,2)}} 
		   </label>
		  </td>

          <td id="naitem_{{$key}}" style="text-align:right;">
		   <label class="loutstanding_balance font-weight-bold ml-2 " id="loutstanding_balance" for="comment">   {{number_format($details->paid_amt,2)}} 
		   </label>
		  </td>
       
		  <td id="naitem_{{$key}}" style="text-align:right;">
		   <label class="loutstanding_balance font-weight-bold ml-2 " id="loutstanding_balance" for="comment">   {{number_format($details->outstanding_amt,2)}} 
		   </label>
		  </td>
          </tr>
         @endforeach
	    </tbody>
	   </table>
</div>
      </div>     <!--container-->  
       <br>  <br>
     </div>     <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>     <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
</div>       <!--app-main__outer-->

   <script>
   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })

   })
</script> 
                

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