@include('theme_layout/header')
@include('theme_layout/nav')

	@php
	$row1 = date("d-m-Y ", strtotime($get_data->delivery_date));
	$row2 = date("d-m-Y ", strtotime($get_data->p_order_date));
	@endphp

	@php
	$row11 = date("d M Y H:i:s", strtotime($get_data->approved_date));
	$row22 = date("d M Y H:i:s ", strtotime($get_data->cancel_date));

	 
			if($get_data->purchase_reference== '1'){
				$purchase_reference ='With PR';
			}else{
				$purchase_reference ='Without PR';
			}
	@endphp
	<style>
			@media only screen and (max-width:480px) {
				.mobile_side
				{
					width: 50% !important;
                    margin-left:60% !important;
				}
			.card-header-tab-animation {
				margin-left: -0.625rem;
				height: 100%;
				width: -11% !important;
			}
				.app-page-title .btn {
               margin: -20px 0 !important;
}
          .dropdown-menu

			{
			margin-left:40px!important;
			width:70% !important;
			}
}
		</style>					
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
      
     <div>Purchase Order View
     </div>
    </div>        <!--page-title-heading-->
		
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white">
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	   <!-- start in apprval-->	
	  @if($get_data->status=="0") 
	   
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6">
			  
					<a href="{{ URL::to('p_order_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div>
					 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div> 
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
		@endif
		 <!-- End in apprval-->	
	 </div>
	</div>         <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>          <!--app-page-title-->
					
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">

	  <!--start reson-->					
	  <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header">
          
          <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
         
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
									   <!--start region form-->
                                
		  <div class="container" id="region_body_id">
		  
		  <form id="" class="" action="{{ route('cancel_p_orders') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="route_id" name="route_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason </label>
			  <Textarea required maxlength="120" name="reason_name" id="reason_name"   placeholder=""  type="text" value="" class="form-control"></Textarea>
			  
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
       	   
		   <!--form-row-->
		   								
		   <div class="form-row">
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"  class="mt-3 btn btn-primary btn-lg">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>
			
		   </div>      <!--form-row-->
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
                   
			<!--end reson -->	
	  <div class="container">  
	  <div class="form-group row">

		<div class="col-md-4">
			<div class="position-relative form-group"  id="">
			  <label  class="font-weight-bold ml-2" for="" class="">Purchase Reference </label>
				<select class="mb-2 form-control" name="purchase_reference" id="purchase_reference" disabled  > 
					
					 <option {{$get_data->purchase_reference== '1' ? 'selected' : ''}} value="1">With PR</option> 
					 <option {{$get_data->purchase_reference== '2' ? 'selected' : ''}} value="2">Without PR</option> 
					 <option {{$get_data->purchase_reference== '3' ? 'selected' : ''}} value="3">With RFQ</option> 
				</select>
			</div>     <!--position-relative form-group-->
		   </div>

		   <div class="col-md-4" id="rfq_id" style="display: none">
			<div class="position-relative form-group">
				<label class="font-weight-bold ml-2" for="purchase_quatation_no">Purchase Quotation</label>
				<select class="mb-2 form-control" name="purchase_quatation_no" id="purchase_quatation_no" disabled>
					<option value=""></option>
					
					@foreach ($purchase_order as $purchase_orders)
					<option value="{{ $purchase_orders->id }}" {{ $purchase_orders->id == $get_data->purchase_quatation_no ? 'selected' : '' }}>
						{{ $purchase_orders->purchase_quatation_no }}
					</option>
				@endforeach
				
				</select>
			</div>
		</div>
		
		  
		   <div class="col-md-4" id="redate" style="display: none">
			<div class="position-relative form-group">
				<label  class="font-weight-bold" >Requisition Date</label>
				<input type="text" name="requisition_date" id="requisition_date" class="form-control" required readonly>
			</div>   
		   </div> 
		   
		   <div class="col-md-4" id="redates" style="display: none">
			<div class="position-relative form-group">
				<label  class="font-weight-bold" >Purchase Quatation Date </label>
				<input type="text" name="purchase_quatation_date" id="purchase_quatation_date" class="form-control" required readonly>
			</div>    
		   </div> 
		@if($get_data->order_type==1)
			 
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   	<label class="font-weight-bold ml-2" for="customer_name" class="">Order Type</label>
		   <input name="supplier_name" id="supplier_id" value="{{$order_type}}"  type="text" class="form-control" readonly  > 
		  </div>        <!--position-relative form-group-->
	    </div>
		 <div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="tin_no" class="">Order Number</label>
		    <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->purchase_order_number}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>

		 <div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="invoice_date" class="">Order Date</label>
             <input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row2}}"  type="text" class="form-control"  readonly> 
		   </div>        <!--position-relative form-group-->
	    </div> 

		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   	<label class="font-weight-bold ml-2" for="customer_name" class="">Supplier</label>
		   <input name="supplier_name" id="supplier_id" value="{{$get_data->supplier_code}} - {{$get_data->supplier_name}}"  type="text" class="form-control" readonly  > 
		  </div>        <!--position-relative form-group-->
	    </div>   
	    
	   
		 
	    <div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="tin_no" class="">Warehouse</label>
		    <input maxlength="20" name="tin_no" id="tin_no" value="{{$get_data->warehouse_code}}-{{$get_data->warehouse_name}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>
		 
	    <div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="invoice_date" class="">Delivery Date</label>
            <input maxlength="20" name="delivery_date" id="delivery_date" value="{{$row1}}"  type="text" class="form-control"  readonly> 
		  </div>        <!--position-relative form-group-->
	    </div>  
		  
		        <!--form-group row-->
		
		@else
			 
		 <div class="col-md-4"> 
		 <div class="position-relative form-group">
		   	<label class="font-weight-bold ml-2" for="customer_name" class="">Order Type</label>
		   <input name="supplier_name" id="supplier_id" value="{{$order_type}}"  type="text" class="form-control" readonly  > 
		  </div>        <!--position-relative form-group-->
	    </div> 
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="tin_no" class="">Order Number</label>
		    <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->purchase_order_number}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>
		 <div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="invoice_date" class="">Order Date</label>
  
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row2}}"  type="text" class="form-control"  readonly> 
		    
		 </div>        <!--position-relative form-group-->
	    </div>
	    
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   	<label class="font-weight-bold ml-2" for="customer_name" class="">Supplier</label>
		   <input name="supplier_name" id="supplier_id" value="{{$get_data->supplier_code}} - {{$get_data->supplier_name}}"  type="text" class="form-control" readonly  > 
		  </div>        <!--position-relative form-group-->
	    </div>         
	       
	    <div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="tin_no" class="">Warehouse</label>
		    <input maxlength="20" name="tin_no" id="tin_no" value="{{$get_data->warehouse_code}}-{{$get_data->warehouse_name}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>
		 
		
	    <div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="invoice_date" class="">Delivery Date</label>
            <input maxlength="20" name="delivery_date" id="delivery_date" value="{{$row1}}"  type="text" class="form-control"  readonly> 
		  </div>        <!--position-relative form-group-->
	    </div>   
		 @endif  

		  <div class="col-md-4">					
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="comment" class="">Cost Center</label>
		    <input required maxlength="20" name="comment" id="comment" value="{{ $get_data->cost_center_code}} - {{ $get_data->cost_center_name}}"  type="text" class="form-control"  readonly> 
	       </div>        <!--position-relative form-group-->
	     </div> 

		 <div class="col-md-4">					
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="comment" class="">Created By</label>
		    <input required maxlength="20" name="comment" id="comment" value="{{ $get_data->f_nam}}"  type="text" class="form-control"  readonly> 
	       </div>        <!--position-relative form-group-->
	     </div> 

		 @if($get_data->approved_by > 0) 
		 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Approved By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->first_name}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Approved Date</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$row11}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
		 
         @endif
    @if($get_data->cancel_by > 0)
	 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Rejected Reason</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->rejected_reason}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Cancel By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->name}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Cancel Date</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$row22}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
		 
    @endif
	<div class="col-md-4">					
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="comment" class="">Remark</label>
		    <input required maxlength="20" name="comment" id="comment" value="{{ $get_data->remark}}"  type="text" class="form-control"  readonly> 
	       </div>        <!--position-relative form-group-->
	     </div> 
	</div> 
	   <div class="mb-3 card">
	     <div class="card-header card-header-tab-animation">
           <ul class="nav nav-justified">
            <li class="nav-item active"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link active"> Purchase Order </a></li>
            <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">GRN</a></li>
           </ul>
          </div><!--card-header card-header-tab-animation-->
			  
			<div class="card-body">
			<div class="tab-content">
		  <div class="tab-pane" id="tab-eg115-2" role="tabpanel">
		  @if(count($return_data1)==0) 
		   <center><div class="error  text-danger"  > There  Is No GRN Against This Purchase Order</div></center>
          @else	  
		 @foreach($return_data1 as $key => $grndetails)  
		 <h4>
		  <bold>{{$return_data1[$key]["grn_code"]}} - {{ date_format(date_create($return_data1[$key]["created_at"]), 'd M Y ') }} </bold> 
	     </h4>  
		 <div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >
		 <table class="table   table-hover  table-bordered"> 
		   <thead> 
		     <tr>
			 <th style="min-width:120px; text-align: left;">Material Code</th>
			 <th style="min-width:240px; text-align: left;">Material Name</th>
			 <th style="min-width:100px; text-align: right;">Available Qty</th>  
			 <th style="min-width:100px; text-align: right;">Receive Qty</th>
             <th style="min-width:100px; text-align: right;">Pending Qty</th>             
			</tr> 
		  <tbody>
		   		
        @foreach($return_data1[$key]["details"] as $key1 =>  $subdetails)   
		   <tr> 
            <td style="text-align:left;">  
			 <label type="text" id="material_name" name="material_name[]" class="font-weight-bold ml-2"  >{{$return_data1[$key]["details"][$key1]["material_code"]}} 
			 </label>   
			</td>

			<td style="text-align:left;">  
			 <label type="text" id="material_name" name="material_name[]" class="font-weight-bold ml-2"  >
			 {{$return_data1[$key]["details"][$key1]["material_name"]}} 
			 </label>   
			</td>
			 <td style="text-align:right;" style="width: 15%;" id="ritem_0" > 
			 <label readonly id="resion" name="order_qty" class="lresion font-weight-bold ml-2 " ="">
			 {{$return_data1[$key]["details"][$key1]["order_qty"]}} 
			 </label>
			</td> 
            <td style="text-align:right;">
			 <label  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 " > {{$return_data1[$key]["details"][$key1]["quantity"]}}</label>
			</td>  
			 <td style="text-align:right;"> 
			 <label type="text" id="amount" name="pending_qty[]"class="  font-weight-bold ml-2 "  > {{$return_data1[$key]["details"][$key1]["pending_qty"]}}
			 </label> 
			</td> 
           </tr> 
		   @endforeach 				
               	   
		  </tbody>  
		   </thead>
		   </table>
		   </div>
		  @endforeach  
		   @endif
		 </div><!--tab-pane active--> 
		
	    <div class="tab-pane active" id="tab-eg115-1" role="tabpanel">
		 <div class="panel panel-footer" style="overflow-x: auto; width: 100%;">
		 @if($get_data->purchase_reference== '3')

		 <table class="table table-hover table-bordered">
		 <thead>
		  <tr>
			<th style="min-width:120px; text-align: left;">Material Code</th>
			<th style="min-width:290px; text-align: left;">Material Name</th>
			<th style="min-width:90px; text-align: left;">UOM</th>
			<th style="min-width:90px; text-align: right;">Qty</th>
			<th style="min-width:110px; text-align: right;">Unit Price</th>
			<th style="min-width:110px; text-align: right;">Discount</th>
			<th style="min-width:130px; text-align: right;">Vat</th>
			<th style="min-width:130px; text-align: right;">Excise</th>   
			<th style="min-width:170px; text-align: right;">Total</th> 
		  </tr> 
		 <tbody id="dynmic_row">
	  
	        @foreach($get_data_details as $details)
		  
				<tr id="row_0">
					<td id="mitem_0" style="text-align:left;"> 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->mat_code}}
					</label> 
					</td>
					<td id="mitem_0" style="text-align:left;"> 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->material_name}} 
					</label> 
					</td>
					<td id="uitem_0"  style="text-align:left;" style="width: 13%;">
					<label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2 " >{{$details->unit_notation}} </label> 
					</td> 
					<td id="qitem_0" style="text-align:right;">
					<label  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 ">{{$details->pr_qty}}</label>
					</td> 
					<td id="pitem_0" style="text-align:right;">
					<label style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]"class=" font-weight-bold ml-2 ">{{number_format($details->unite_price,2)}} </label></td>
					<td id="ditem_0" style="text-align:right;">
					<label  style="text-align: center;" value=""   id="discount_0" type="text" name="discount[]"class=" font-weight-bold ml-2 ">{{number_format($details->discount,2)}}</label></td> 
					<td id="vitem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="vat_0" type="text" name="vat[]"class=" font-weight-bold ml-2 ">{{number_format($details->vat,2)}}</label></td>
					<td id="naitem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 ">{{number_format($details->excise_amount,2)}}</label></td>
					<td id="titem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 ">{{number_format($details->total,2)}}</label>
					</td> 
				</tr>
				
			@endforeach 
	 	 </tbody> 
         </thead>
        </table>
		</div>
		<div class="full-width-box mobile_side">	
         <table class="table auto-width-table  table-bordered float-right  ">
				@php
				$space=" ";
				@endphp 
          <tr>
            <td  class="bg-faded"><strong class="float-left">Basic Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="gross_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_gross,2)}}</span></td>
          </tr>
          <tr>
            <td class="bg-faded"><strong class="float-left">VAT Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="vat_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_vat,2)}}</span></td>
          </tr> 
		  <tr>
            <td class="bg-faded"><strong class="float-left">Discount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td class="bg-white font-weight-bold"> <span class="font-weight-bold ml-1 float-right" id="discount_amount_total"> {{number_format($get_data->total_discount,2)}}  </span></td>
          </tr> 
          <tr>
            <td class="bg-faded"><strong class="float-left">Excise: {{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="net_amount_total"><span class="bg-white font-weight-bold ml-1 float-right"> {{number_format($get_data->excise_total,2)}}</span></td>
          </tr>
		
          <tr>
            <td class="bg-faded"><strong class="float-left">Order Value:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="invoice_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_invoice_value,2)}}</span></td>
          </tr> 
          </table> 
		  </div>

		 @else
		<table class="table table-hover table-bordered">
		 <thead>
		  <tr>
			<th style="min-width:120px; text-align: left;">Material Code</th>
			<th style="min-width:290px; text-align: left;">Material Name</th>
			<th style="min-width:90px; text-align: left;">UOM</th>
			<th style="min-width:90px; text-align: right;">Qty</th>
			<th style="min-width:110px; text-align: right;">Unit Price</th>
			<th style="min-width:110px; text-align: right;">Discount</th>
			<th style="min-width:130px; text-align: right;">Vat</th>
			<th style="min-width:130px; text-align: right;">Excise</th>   
			<th style="min-width:170px; text-align: right;">Total</th> 
		  </tr> 
		 <tbody id="dynmic_row">
	  
	        @foreach($get_data_details as $details)
		  
				<tr id="row_0">
					<td id="mitem_0" style="text-align:left;"> 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->mat_code}}
					</label> 
					</td>
					<td id="mitem_0" style="text-align:left;"> 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->material_name}} 
					</label> 
					</td>
					<td id="uitem_0"  style="text-align:left;" style="width: 13%;">
					<label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2 " >{{$details->unit_notation}} </label> 
					</td> 
					<td id="qitem_0" style="text-align:right;">
					<label  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 ">{{$details->quantity}}</label>
					</td> 
					<td id="pitem_0" style="text-align:right;">
					<label style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]"class=" font-weight-bold ml-2 ">{{number_format($details->unite_price,2)}} </label></td>
					<td id="ditem_0" style="text-align:right;">
					<label  style="text-align: center;" value=""   id="discount_0" type="text" name="discount[]"class=" font-weight-bold ml-2 ">{{number_format($details->discount,2)}}</label></td> 
					<td id="vitem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="vat_0" type="text" name="vat[]"class=" font-weight-bold ml-2 ">{{number_format($details->vat,2)}}</label></td>
					<td id="naitem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 ">{{number_format($details->excise_amount,2)}}</label></td>
					<td id="titem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 ">{{number_format($details->total,2)}}</label>
					</td> 
				</tr>
				
			@endforeach 
	 	 </tbody> 
         </thead>
        </table>
		</div>
		<div class="full-width-box mobile_side">	
         <table class="table auto-width-table  table-bordered float-right  ">
				@php
				$space=" ";
				@endphp 
          <tr>
            <td  class="bg-faded"><strong class="float-left">Basic Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="gross_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_gross,2)}}</span></td>
          </tr>
          <tr>
            <td class="bg-faded"><strong class="float-left">VAT Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="vat_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_vat,2)}}</span></td>
          </tr> 
		  <tr>
            <td class="bg-faded"><strong class="float-left">Discount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td class="bg-white font-weight-bold"> <span class="font-weight-bold ml-1 float-right" id="discount_amount_total"> {{number_format($get_data->total_discount,2)}}  </span></td>
          </tr> 
          <tr>
            <td class="bg-faded"><strong class="float-left">Excise: {{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="net_amount_total"><span class="bg-white font-weight-bold ml-1 float-right"> {{number_format($get_data->excise_total,2)}}</span></td>
          </tr>
		
          <tr>
            <td class="bg-faded"><strong class="float-left">Order Value:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="invoice_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_invoice_value,2)}}</span></td>
          </tr> 
          </table> 
		  </div>
		  @endif
		 </div> 
        </div> 
	   </div> 
	  </div> 	  <!--container-->
	 <br><br>
    </div>        <!--card-body-->
   </div>        <!--main-card mb-3 card-->
  </div>        <!--tab-pane tabs-animation fade show active-->
 </div>        <!--tab-content-->
</div>        <!--app-main__inner-->
</div>        <!--app-main__inner-->  
 
 @include('theme_layout/footer')
 
</div>     <!--app-main__outer--> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>

<script>
   var jq = $.noConflict();
 
   jq(document).ready(function(){
			 jq("#back").click(function(){
				   window.history.back();
			   }) 
			
	  jq("#submit").click(function(){  
		var reason_name = jq('#reason_name').val(); 
        if(reason_name == null || reason_name == ''){
            Swal.fire({
				  icon: 'error',
				  title: 'Please Enter Rejection Reason !', 
				})
        }  
	});





	$("#purchase_reference").change(function(){
		//alert('hello');
	  var purchase_reference = jq('#purchase_reference').val();
	 
	    if(purchase_reference==1)
		{ 
			$("#project_show").show(); 
        }
		else{
		 $("#project_show").hide(); 
	    }
		  
	});
	

		 //RFQ

		 var purchase_reference = $('#purchase_reference').val();
		 if (purchase_reference == 3) {
		
			 $("#rfq_id").show();
			 
		 } else {
			 $("#rfq_id").hide();
			 $("#redates").hide();
			 
		 }

$("#purchase_reference").change(function() {
    var purchase_reference = $('#purchase_reference').val();
    if (purchase_reference == 3) {
        $("#rfq_id").show();
		
    } else {
        $("#rfq_id").hide();
		$("#redates").hide();
		
    }
});

$('#purchase_quatation_no').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});

//date_rfq

var purchase_quatation_no = $('#purchase_quatation_no').val();

jq.ajax({
 url:"{{URL('/purchase_quatation_data')}}"+"/"+purchase_quatation_no,
 type:"GET",
 success:function(response) 
  {
	 var purchase_reference = $('#purchase_reference').val();
	 if (purchase_reference == 3) 
	  {
		 
		 $("#redates").show();
		 var purchaseQuotationDate = moment(response.purchase_quatation_date);

		 var formattedDate = purchaseQuotationDate.format("DD-MM-YYYY");

		 $('#purchase_quatation_date').val(formattedDate);
	     //  $('#purchase_quatation_date').val(response.purchase_quatation_date);
	     $('#requisition_date').val(response.requisition_date);
	  }
	 else
	  {
		$("#redates").hide();
      }
 }
})

$("#purchase_quatation_no").change(function() {
    var purchase_quatation_no = $('#purchase_quatation_no').val();

  
   jq.ajax({
	url:"{{URL('/purchase_quatation_data')}}"+"/"+purchase_quatation_no,
	type:"GET",
	success:function(response) 
	 {
		var purchase_reference = $('#purchase_reference').val();
		if (purchase_reference == 3) {
			
			$("#redates").show();
		
		

		$('#purchase_quatation_date').val(response.purchase_quatation_date);
		$('#requisition_date').val(response.requisition_date);
	 }
	 else
	 {
        $("#redates").hide();
   

	 }
	}
 })

    // Add your additional conditions or actions based on p_rquisition_no if needed
});
			});
</script> 