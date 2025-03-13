@include('theme_layout/header')
@include('theme_layout/nav')

@php
 
$row1 = date("d M Y g:i A", strtotime($get_data->created_at));
  
@endphp

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading"> 
	  
	 <div>Delivery Note</div>    
	</div>     <!--page-title-heading-->


	<div class="page-title-actions"> 
		<div class="d-inline-block dropdown">
		
		 <a  href="{{route('delivery_list')}}" id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
		 <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
   
	
		 @if($get_data->approval_status === '0' || empty($get_data->approval_status))
		  <div class="dropdown d-inline-block">
			<button style="margin: 24px 0px 0px 5px;
			 padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			  <div style="margin: 0 0px 0px -260px;" tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu-lg dropdown-menu">
				<div class="dropdown-menu-header bg-primary">
					   <div  class="dropdown-menu-header-inner bg-primary ">
					   <div class="menu-header-image" style="background-image: url('assets/images/dropdown-header/city2.jpg');"></div>
					   <div class="menu-header-content"><h5 class="menu-header-title">Action</h5></div>
					  </div>
				 </div>
				  <div class="grid-menu grid-menu-3col">
				   <div class="no-gutters row">
					 <div class="col-sm-6 col-xl-6">
					 
					  <a  href="{{URL::to('approved_status/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approved</a>
					  
					  </div>
					  
					  <div class="col-sm-6 col-xl-6">
					   <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Reject </button>
					  </div>
				   </div>
				 </div>
			 </div>
		 </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right-->
		   <!--dropdown float-right-->
		
	 @endif        
		 
		</div>      <!--d-inline-block dropdown-->
	   </div> 		      <!--page-title-actions-->				
	  </div>      <!--page-title-wrapper-->
	 </div>    
	

		  	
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
	 
	 <form id="" class="" action="{{ route('cancle_status') }}" method="post">
	   {{ csrf_field() }}
	  <div class="form-row">
	   <div class="col-md-12">
		<div class="position-relative form-group">
		<input type="hidden" value="{{request()->route('id')}}" id="delivery_id" name="delivery_id">
		 <label for="region_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason</label>
		 <Textarea maxlength="120" name="delivery_name" id="delivery_name" placeholder="" type="text" value="" class="form-control" required></Textarea>
		 
		</div>      <!--position-relative form-group-->
	   </div>      <!--col-md-12-->
	  </div> 
		 
	  <!--form-row-->
									  
	  <div class="form-row">
	   <div class="col-md-5"></div> 
	   
	   <button href=" " id="submit"   class="mt-3 btn btn-primary btn-lg">Save</button>
									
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

  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	   <div class="form-group row"> 
	   
		<div class="col-md-4">	 
		 <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="customer_name" class="">Order Type</label>
		  <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->order_type == '1' ? 'Direct - Order' : 'Return - Order'}}"  type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>

		<div class="col-md-4">	 
		 <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="customer_name" class="">Customer Type</label>
		  <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->customer_type_code}} - {{$get_data->customer_type_name}}"  type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>
	
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="invoice_date" class=""> Delivery Number</label>
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$get_data->company_delivery_number}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
	    </div>
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="invoice_date" class="">Delivery Date</label>
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row1}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
	    </div>

        @if($get_data->customer_type==2)		
		<div class="col-md-4">	 
		 <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="customer_name" class="">Distributer</label>
		  <input maxlength="20" name="customer_name" id="customer_name" value="{{$distributer->customer_code}} - {{ucfirst($distributer->customer_name)}} "  type="text" class="form-control" readonly>
		 </div>    <!--position-relative form-group-->
		</div>
		@endif
		 <div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="customer_name" class="">Customer</label>
			<input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->customer_code}} - {{ucfirst($get_data->customer_name)}}" type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="customer_name" class="">Tin</label>
			<input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->tin_no}}"  type="text" class="form-control" readonly>
		 </div>
		</div> 
		 
	   <div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="comment" class="">Warehouse</label>
			<input maxlength="20" name="comment" id="comment" value="{{ucfirst($get_data->warehouse_name)}}" type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div> 
		
		
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="customer_name" class="">Created By</label>
			<input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->first_name}}"  type="text" class="form-control" readonly>
		 </div>
		</div> 
	   </div>     <!--form-group row--> 
	   
		
			<div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >
		<table class="table   table-hover  table-bordered">
		  <thead>
			<tr>
				<th style="min-width:130px; text-align: center;">Material Code</th>
				<th style="min-width:300px; text-align: center;">Material Name</th>
				<th style="min-width:100px; text-align: center;">UOM</th>
				<th style="min-width:100px; text-align: center;">Qty</th>
				<th style="min-width:100px; text-align: center;">Unit Price</th>
				<th style="min-width:100px; text-align: center;">Discount</th>
				{{--  <th style="min-width:100px; text-align: center;">Vat</th>  --}}
				<th style="min-width:100px; text-align: center;">Excise</th>
				<th style="min-width:120px; text-align: center;">Net Amount</th>
				<th style="min-width:130px; text-align: center;">Total</th>     
			</tr>
	                            
		 <tbody id="dynmic_row">
		  
		  @foreach($get_data_details as $details)
		   
		    <tr id="row_0">
			
			<td id="mitem_0">
			 <label style="float: left;" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_code}}
			 </label>
			</td>

			<td id="mitem_0">
			 <label style="float:left;" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_name}} 
			 </label>
			</td>
			
			<td id="uitem_0" >
			 <label  style="float:left;"  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details->unit_notation}}</label>
			</td>
									
		    <td id="qitem_0">
		     <label  style="float:right;" readonly value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details->quantity}}
		     </label>
		    </td>
		
		    <td id="pitem_0">
		     <label style="float:right;" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{number_format($details->unite_price,2)}}
		      </label>
		    </td>
		
			<td id="ditem_0">
			 <label style="float:right;" value="" readonly id="discount_0" type="text" name="discount[]" class=" font-weight-bold ml-2">{{number_format($details->discount,2)}}
			 </label>
			</td>
			
			{{--  <td id="vitem_0">
			 <label style="float:right;" value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required="">{{number_format($details->vat,2)}}
			 </label>
			</td>  --}}
									
			<td id="eitem_0">
			 <label style="float:right;" value=""  readonly id="excise_0" type="text" name="excise[]" class=" font-weight-bold ml-2" required="">{{number_format($details->excise,2)}}
			 </label>
			</td>
			
			<td id="naitem_0">
			 <label style="float:right;" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 net_amount">{{number_format($details->net_amount,2)}}
			 </label>
			</td>
			
			<td id="titem_0">
			 <label style="float:right;" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($details->total,2)}}
			 </label>
			</td>
	
	        </tr>
			</tr>
				   
		   @endforeach
			
		  </tbody>
	     </thead>
        </table>
		</div>
	<!-- 	@if($get_data->order_type == '1')  
	    @else
	 	<div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >
		<table class="table   table-hover  table-bordered">
	     <thead>
		  <tr>
			<th style="min-width:150px; text-align: center;">Material Code</th>
			<th style="min-width:300px; text-align: center;">Material Name</th>
			<th style="min-width:150px; text-align: center;">UOM</th>
			<th style="min-width:150px; text-align: center;">Qty</th>
			<th style="min-width:150px; text-align: center;">Unit Price</th>
			<th style="min-width:150px; text-align: center;">Discount</th>
				{{--  <th style="min-width:150px; text-align: center;">Vat</th>  --}}
				<th style="min-width:150px; text-align: center;">Excise</th>
				<th style="min-width:150px; text-align: center;">Net Amount</th>
			<th style="min-width:180px; text-align: center;">Total</th>     
		  </tr>

		 <tbody id="dynmic_row">
	    @foreach($get_data_details as $details)
		
		  <tr id="row_0">
		  
			<td id="mitem_0" >
			 <label style="float: right;"  type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" readonly>
			 <option value="">{{$details->material_code}}
			 </label>
			</td>

			<td id="mitem_0" >
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" readonly>
			 <option value="">{{$details->material_name}}
			 </label>
			</td>
			
			<td id="uitem_0" >
			 <label id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly> {{$details->unit_notation}}</label>
			</td>
			
			<td id="qitem_0">
			 <label readonly value="" id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details->quantity}}
			 </label>
			</td>
				
			<td id="pitem_0">
			 <label value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">       {{number_format($details->unite_price,2)}}
			 </label>
			</td>
			
			<td id="rtitem_0">
			 <label readonly type="text" id="return_type" name="return_type[]" class="font-weight-bold mb-2" required="">
		   
			@if($details->return_type==1)									  
			  Good Return
			   @else
			  Bad Return
			 @endif
			 </label>
			</td>
		
			<td id="ritem_0">
			 <label readonly type="text" id="resion" name="resion[]" class=" font-weight-bold ml-2" required=""> 
			 {{$details->reasion_type}}
			 </label>
			</td>
		
			<td id="titem_0">
			 <label value="" readonly id="total_0" type="text" name="total[]" class="font-weight-bold mb-2"> {{number_format($details->total,2)}}
			 </label>					
			</td>
			</tr>
			</tr>

		@endforeach
		 </tbody>
		 </thead>
		</table>
   </div>   
		@endif -->
		<div class="full-width-box">
		<table class="table  mobile_side table-bordered float-right auto-width-table">
		
		@php
		$space=" ";
		@endphp

			<tr>
			<td  class="bg-faded text-left">
				<strong>Gross Amount:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
			
			<td id="gross_amount_total" class="bg-white font-weight-bold text-right">
			     {{number_format($get_data->total_gross,2)}}
			</td>
			</tr>
					        
			<tr>
			<td class="bg-faded text-left">
			<strong>VAT Amount:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
		
			<td id="vat_amount_total" class="bg-white font-weight-bold text-right">
			  {{number_format($get_data->total_vat,2)}}
			</td>
			</tr>
	
			<tr>
			<td class="bg-faded text-left">
			<strong>Excise:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
		
			<td id="" class="bg-white font-weight-bold text-right">
			  {{number_format($get_data->total_Excise,2)}}  
			<span class="font-weight-bold" id="excise_amount_total"></span>
			</td>
			</tr>
							
			<tr>
			<td class="bg-faded text-left">
				<strong>Discount:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
			
			<td class="bg-white font-weight-bold text-right">
				 {{number_format($get_data->total_discount,2)}} 
				<span class="font-weight-bold" id="discount_amount_total"></span>
			</td>
			</tr>
   
		
			<tr>    
			<td class="bg-faded text-left" >
				<strong>Net Total:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
			
			<td id="net_amount_total" class="bg-white font-weight-bold text-right">  {{number_format($get_data->net_total_amount,2)}}
			</td>
			</tr>
							
			<tr>
			<td class="bg-faded text-left">
				<strong>Delivery Value:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
			
			<td id="invoice_amount_totali" class="bg-white font-weight-bold text-right">
				  {{number_format($get_data->total_delivery_value,2)}}
			</td>
			</tr>
					    
		</table>
		</div>
     </div>    <!--card-body-->
    </div>     <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>       <!--tab-content-->
 </div>      <!--app-main__inner-->

@include('theme_layout/footer')

</div>      <!--app-main__outer-->

 <script>

   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })
   })
</script> 			   
  <style>
			@media only screen and (max-width:480px) {
				.mobile_side
				{
					width: 100% !important;
  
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