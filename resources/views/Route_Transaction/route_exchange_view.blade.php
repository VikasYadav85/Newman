@include('theme_layout/header')
@include('theme_layout/nav')

    @php 
    $row1 = date("d M Y g:i a", strtotime($get_data->exchange_date)); 
    $row2 = date("d M Y g:i a", strtotime($get_data->created_at)); 
    @endphp
								  
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>Route Exchange View 
	 </div>
	</div>
			
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	 </div>
	</div>     <!--page-title-actions--> 
   </div>     <!--page-title-wrapper--> 
  </div>      <!--app-page-title--> 
					
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel"> 
    <div class="main-card mb-3 card">
     <div class="card-body">
	  <div class="container">
             
       <div class="form-group row">
	    <div class="col-md-4"> 
		 <div class="position-relative form-group">
		      <label class="font-weight-bold" for="exchange_number" class="">Exchange Code</label>
			  <input maxlength="20" name="exchange_number" id="exchange_number" value="{{ $get_data->exchange_number}}" type="text" class="form-control" readonly  >
		  </div>       <!--position-relative form-group-->
		</div> 
	    <div class="col-md-4">										
		 <div class="position-relative form-group">
		   <label class="font-weight-bold" for="exchange_date" class="">Exchange Date</label>
		   <input maxlength="20" name="exchange_date" id="exchange_date" value="{{$row1}}"  type="text" class="form-control"  readonly> 
		 </div>      <!--position-relative form-group-->
		</div>
	   
		<div class="col-md-4">
		 <div class="position-relative form-group">
		   
			<label class="font-weight-bold" for="customer_name" class="">Outlet Name </label>
		    
			<input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->customer_code}} - {{$get_data->customer_name}}"  type="text" class="form-control" readonly  >
		     
		 </div>     <!--position-relative form-group-->
		</div>
		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		     <label class="font-weight-bold" for="salesman_name" class="">Salesman</label>
		     <input maxlength="20" name="salesman_name" id="salesman_name" value="{{$get_data->salesman_code}} - {{$get_data->salesman_name}} "  type="text" class="form-control"  readonly> 
	      </div>    <!--position-relative form-group-->
	    </div>
		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		   <label class="font-weight-bold" for="route_id" class="">Warehouse</label>
			 
			 <input maxlength="20" name="warehouse_name" id="warehouse_name" value="{{$get_data->warehouse_code}} - {{$get_data->warehouse_name}}"  type="text" class="form-control" readonly  > 
		  </div>    <!--position-relative form-group-->
		</div>
		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		   <label class="font-weight-bold" for="route_id" class="">Route</label>
			 
			 <input maxlength="20" name="route_name" id="route_name" value="{{$get_data->route_name}} - {{$get_data->route_code}}"  type="text" class="form-control" readonly  > 
		  </div>    <!--position-relative form-group-->
		</div>
		@if(isset($get_data->return_code) && isset($invoice_id->id) )
		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		   <label class="font-weight-bold" for="invoice_code" class="">Invoice Code</label>
			<br>&nbsp;
			 
			<font style="font-family:Optima;" color="black">Click here</font><a href="{{ URL::to('salesman_invoice_view/'.$invoice_id->id)}}" target="_blank"> <b style="font-family:Optima; font-size:16px; color:blue;">{{$get_data->invoice_code}}</b> </a> 
		  </div>    <!--position-relative form-group-->
		</div>
		@endif
		
		@if(isset($get_data->return_code) && isset($return_id->id) )
		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		   <label class="font-weight-bold" for="return_code" class="">Return Code</label>
			<br>&nbsp;
			<font style="font-family:Optima;" color="black">Click here</font><a href="{{ URL::to('return_sales_view/'.$return_id->id)}}" target="_blank"> <b style="font-family:Optima; font-size:16px; color:blue;">{{$get_data->return_code}}</b></a> 
			 
		  </div>    <!--position-relative form-group-->
		</div>
		@endif
		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		   <label class="font-weight-bold" for="amount" class="">Amount</label>
			 
			 <input maxlength="20" name="amount" id="amount" value="{{number_format($get_data->amount,2)}}"  type="text" class="form-control" readonly  > 
		  </div>    <!--position-relative form-group-->
		</div>
		<div class="col-md-4">										
		 <div class="position-relative form-group">
		   <label class="font-weight-bold" for="exchange_date" class=""> Date</label>
		   <input maxlength="20" name="exchange_date" id="exchange_date" value="{{$row2}}"  type="text" class="form-control"  readonly> 
		 </div>      <!--position-relative form-group-->
		</div>
		</div>        <!--form-group row-->
              <div class="mb-3 card">
              <div class="card-header card-header-tab-animation">
               <ul class="nav nav-justified">
               
               <li class="nav-item active"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link active"> Return Details</a></li>
               <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Invoice Details </a></li>
              </ul>
            </div><!--card-header card-header-tab-animation-->
           <div class="card-body">
           <div class="tab-content">
            
        <div class="tab-pane active" id="tab-eg115-1" role="tabpanel">
		 <div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >
	    <table class="table   table-hover  table-bordered">
		   <thead>
			<tr>
			 
			 <th style="min-width:120px; text-align: left;">Material Code</th>
			 <th style="min-width:230px; text-align: left;">Material Name</th>
			 <th style="min-width:90px; text-align: left;">UOM</th>
			 <th style="min-width:90px; text-align: right;">Qty</th>
			 <th style="min-width:120px; text-align: right;">Unit Price</th>
			 {{--  <th style="min-width: 84px; text-align: center;">Vat</th>  --}}
			 
             <th style="min-width:130px; text-align: left;">Return Type</th>
			 <th style="min-width:150px; text-align: left;">Return Reason</th>
			 
			 <th style="min-width:130px; text-align: right;">Total</th>									
			</tr> 
			
		  <tbody>
			@if($get_return_details)
	       @foreach($get_return_details as $details)
		   
		   <tr id="row_0">
		   
		   <td id="mitem_0" style="text-align:left;"> 
			<label type="text" id="get_material_0" name="material_name[]"class="  font-weight-bold ml-2 "  >{{$details->material_code}}
			</label> 
		   </td>

		   <td id="mitem_0" style="text-align:left;"> 
			<label type="text" id="get_material_0" name="material_name[]"class="  font-weight-bold ml-2 "  >{{$details->material_name}} 
			</label> 
		   </td>
		   <td id="uitem_0" style="text-align:left;">
			<label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2 " >{{$details->unit_notation}}</label> 
		   </td> 
		   <td id="qitem_0" style="text-align:right;">
			<label  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 " >{{$details->quantity}}</label>
		   </td> 
		   <td id="pitem_0" style="text-align:right;">
			<label style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2 ">{{number_format($details->unite_price,2)}}</label>
		   </td>
		   {{--  <td id="vitem_1">
		   <label  class="lvat font-weight-bold ml-2" id="lvat_1s" for="comment">{{$details->vat}}</label>
		   <input value="{{$details->vat}}"  id="vat_1s" type="hidden" name="vat[]" class="form-control vats" autocomplete="off">
		   <input autocomplete="off" value=""  id="isvat_1s" type="hidden" name="isvat[]" class="form-control isvats" required=""> 
		   <input value="{{$details->net_amount}}"  id="net_amount_1s" type="hidden" name="net_amount[]" class="form-control net_amounts" autocomplete="off">
	   </td>  --}}
   
		   <td id="rtitem_0" style="text-align:left;">
		   
			  <label  type="text" id="return_type" name="return_type[]" class="  font-weight-bold ml-2 "> 
			  @if($details->return_type >0)
			 @if($details->return_type==1)									  
			  Good Return
			  @else
			  Bad Return
			 @endif
			 @endif	
			</label>
			
		   </td>  
							   
		   <td id="ritem_0" style="text-align:left;" > 
			<label readonly id="resion" name="resion" class="lresion font-weight-bold ml-2 " ="">
			{{$details->reason_name}} 
			</label>
		   </td> 
		   <td id="titem_0" style="text-align:right;">
			<label style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class="  font-weight-bold ml-2 ">{{number_format($details->total,2)}}</label>
			
		   </td>
		  </tr>
			@endforeach
			@else 
			<tr></tr>
			@endif
		  </tbody> 
		  </thead>
		 </table>
        </div><!--over-flow-->
        </div><!--tab-pane active-->
        <div class="tab-pane" id="tab-eg115-2" role="tabpanel">
          <table class="table   table-hover  table-bordered">
		   <thead>
		   <tr>
			<th style="min-width:130px; text-align: left;">Material Code</th>
			<th style="min-width:280px; text-align: left;">Material Name</th>
			<th style="min-width:90px; text-align: left;">UOM</th>
			<th style="min-width:80px; text-align: right;">Qty</th>
			<th style="min-width:110px; text-align: right;">Unit Price</th>
			<th style="min-width:110px; text-align: right;">Discount</th>
			<th style="min-width:110px; text-align: right;">Vat Amount</th>
			<th style="min-width:110px; text-align: right;">Net Amount</th>
			<th style="min-width:110px; text-align: right;">Basic Amount</th>
			<th style="min-width:110px; text-align: right;">Total (Vat Incl)</th> 
		  </tr> 
			
		  <tbody>
			@if($get_invoice_details)
	       @foreach($get_invoice_details as $details1)
		   
		   <tr id="row_0">
					<td id="mitem_0" style="text-align:left;"> 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details1->mat_code}}
					</label> 
					</td>

					<td id="mitem_0" style="text-align:left;" > 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details1->material_name}} 
					</label> 
					</td>

					<td id="uitem_0" style="text-align:left;" >
					<label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2 " >{{$details1->unit_notation}} </label> 
					</td> 
					<td id="qitem_0" style="text-align:right;">
					<label  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 ">{{$details1->quantity}}</label>
					</td> 
					<td id="pitem_0" style="text-align:right;">
					<label style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]"class=" font-weight-bold ml-2 ">{{number_format($details1->unite_price,2)}} </label></td>
					<td id="ditem_0" style="text-align:right;">
					<label  style="text-align: center;" value=""   id="discount_0" type="text" name="discount[]"class=" font-weight-bold ml-2 ">{{number_format($details1->discount,2)}}</label></td> 
					<td id="vitem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="vat_0" type="text" name="vat[]"class=" font-weight-bold ml-2 ">{{number_format($details1->vat,2)}}</label></td>
					<td id="naitem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 ">{{number_format($details1->net_amount,2)}}</label></td>
					<td id="naitem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 ">{{number_format($details1->gross_total,2)}}</label></td>
					<td id="titem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 ">{{number_format($details1->total,2)}}</label>
					</td> 
				</tr>
			@endforeach 
			@else 
			<tr id="row_0">
				</tr>
			@endif
		  </tbody> 
		  </thead>
		 </table> 
        </div><!--tab-pane-->
       </div><!--tab-content-->
      </div><!--card-body-->
        </div> <!--mb-3 card-->
        </div>    <!--container-->
	  <br><br>
	 </div>   <!--card-body-->
	</div>    <!--main-card mb-3 card--> 
   </div>    <!--tab-pane tabs-animation fade show active-->
  </div>     <!--tab-content-->
 </div>     <!--app-main__inner-->
 
	@include('theme_layout/footer')
	
</div>     <!--app-main__outer-->


<script>
   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })

   })
</script>  