@include('theme_layout/header')
@include('theme_layout/nav')

	@php
	 
	$load_date=str_split($get_data->created_at,10);
	
	$row1 = date("d M Y g:i A", strtotime($get_data->order_date.' '.$load_date[1]));
	$row2 = date("d-m-Y", strtotime($get_data->route_delivery_date));
	@endphp
			
	@php
	$row11 = date("d M Y H:i:s", strtotime($get_data->approved_date));
	$row22 = date("d M Y H:i:s ", strtotime($get_data->cancel_date));
	@endphp

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
     <div>Route Order
     </div>
    </div>        <!--page-title-heading-->
							
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white">
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	  @if($get_data->status=="pending") 
	   
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6">
			  
					<a href="{{ URL::to('route_order_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div>
					 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div>
		   
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right-->
		  
				 
		@endif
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
		  
		  <form id="" class="" action="{{ route('cancel_route_orders') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="route_id" name="route_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason</label>
			  <Textarea maxlength="120" name="reason_name" id="reason_name" required placeholder="" type="text" value="" class="form-control"></Textarea>
			  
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
			 
	  <div class="container"> 
	   <div class="form-group row">
	  
	   <div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="route_id" class="">Order Number</label>
		   
			<input maxlength="20" name="route_id" id="route_code" value=" {{$get_data->order_number}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>

		<div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="invoice_date" class="">Order Date</label>
  
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row1}}"  type="text" class="form-control"  readonly> 
		    
		 </div>        <!--position-relative form-group-->
	    </div>    

		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   	<label class="font-weight-bold ml-2" for="customer_name" class="">Outlet Name  </label>
		  
			<input name="customer_name" id="customer_name" value="{{$get_data->customer_code}} - {{$get_data->customer_name}}"  type="text" class="form-control" readonly  > 
		  
		 </div>        <!--position-relative form-group-->
	    </div>         
	    
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="route_id" class="">Warehouse</label>
		   
			<input maxlength="20" name="route_id" id="route_code" value="{{$get_data->warehouse_name}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>

        <div class="col-md-4">
		 <div class="position-relative form-group">
		   
			<label class="font-weight-bold ml-2" for="route_id" class="">Route</label>
		    
			  <input maxlength="20" name="route_id" id="route_code" value="{{ $get_data->route_name}}"  type="text" class="form-control" readonly  >
		    
		 </div>        <!--position-relative form-group-->
		</div>  
	    
		<div class="col-md-4">
		 <div class="position-relative form-group">
		    
		    <label class="font-weight-bold ml-2" for="trading_name" class="">Salesman</label>
		   
            <input maxlength="20" name="trading_name" id="trading_name" value="{{$get_data->salesman_name}} "  type="text" class="form-control"  readonly >
		 </div>        <!--position-relative form-group-->
		</div>  
 
		<div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="invoice_date" class="">Dilevery Date</label>
  
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row2}}"  type="text" class="form-control"  readonly> 
		    
		 </div>        <!--position-relative form-group-->
	    </div> 	

		<div class="col-md-4">				
    <div class="position-relative form-group">
        <label class="font-weight-bold ml-2" for="invoice_date">VAT</label> 
        <input maxlength="20" name="invoice_date" id="invoice_date" value="{{$get_data->vat_flag == 1 ? 'VAT' : 'Without VAT'}}"  type="text" class="form-control"  readonly>  
    </div> <!-- position-relative form-group -->
</div>


		
		
		<div class="col-md-4">					
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="comment" class="">Created By</label>
		    <input required maxlength="20" name="comment" id="comment" value="{{ $get_data->first_name}}"  type="text" class="form-control"  readonly> 
	       </div>        <!--position-relative form-group-->
	     </div> 

		 @if($get_data->approved_by > 0) 
		 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Approved By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->usname}}"  type="text" class="form-control" autocomplete="off" readonly>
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
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->uname}}"  type="text" class="form-control" autocomplete="off" readonly>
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
		    <label class="font-weight-bold ml-2" for="comment" class="">Remark*</label> 
		    <input required maxlength="20" name="comment" id="comment" value="{{ucfirst($get_data->remark)}}"  type="text" class="form-control"  readonly> 
	         
	     </div>        <!--position-relative form-group-->
	    </div>  
	   </div>         <!--form-group row-->
	       

		<div class="mb-3 card">
	     <div class="card-header card-header-tab-animation">
           <ul class="nav nav-justified">
            <li class="nav-item active">
			 <a data-toggle="tab" href="#tab-eg115-1" class="nav-link active"> Details </a></li>
            <li class="nav-item">
			 <a data-toggle="tab" href="#tab-eg115-2" class="nav-link">History Details</a></li>
           </ul>
          </div><!--card-header card-header-tab-animation-->
			      
		 <div class="card-body">
		 <div class="tab-content">
		  <div class="tab-pane active" id="tab-eg115-1" role="tabpanel">
		  
		 <div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >				 
		<table class="table table-hover table-bordered">
		 <thead>
		  <tr>
			<th style="min-width:130px; text-align: left;">Material Code</th>
			<th style="min-width:330px; text-align: left;">Material Name</th>
			<th style="min-width:60px; text-align: left;">UOM</th>
			<th style="min-width:55px; text-align: right;">Qty</th>
			<th style="min-width:100px; text-align: right;">Unit Price</th>
			<th style="min-width:100px; text-align: right;">Discount</th>
			<th style="min-width:120px; text-align: right;">Net Amount</th>
			<th style="min-width:130px; text-align: right;">Total (Vat Incl)</th> 
		  </tr> 
		 <tbody id="dynmic_row">   
	  
	        @foreach($get_data_details as $details)
		  
				<tr id="row_0">
					<td id="mitem_0" style="text-align: left;"> 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->mat_code}} 
					</label> 
					</td>

					<td id="mitem_0" style="text-align: left;" > 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->material_name}} 
					</label> 
					</td>

					<td id="uitem_0" style="text-align: left;" >
					<label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2 " >{{$details->unit_notation}} </label> 
					</td> 
					<td id="qitem_0" style="text-align: right;">
					<label  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 " >{{$details->quantity}}</label>
					</td> 
					<td id="pitem_0" style="text-align: right;">
					<label style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]"class=" font-weight-bold ml-2 ">{{number_format($details->unite_price,2)}} </label></td>
					<td id="ditem_0" style="text-align: right;">
					<label  style="text-align: center;" value=""   id="discount_0" type="text" name="discount[]"class=" font-weight-bold ml-2 ">{{number_format($details->discount,2)}}</label></td> 
					 
					<td id="naitem_0" style="text-align: right;">
					<label  style="text-align: center;" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 ">{{number_format($details->net_amount,2)}}</label></td>
					<td id="titem_0" style="text-align: right;" >
					<label  style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 ">{{number_format($details->total,2)}}</label>
					</td> 
				</tr>
				
			@endforeach 
	 	 </tbody> 
         </thead>
   
		</table>
     </div>
		<table class="table  table-bordered float-right tablesm" style="width: 50%;">
				@php
				$space=" ";
				@endphp 
		   <tr>
            <td  class="bg-faded"><strong class="float-left">Total Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="gross_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->footer_total,2)}}</span></td>
          </tr>		
          <tr>
            <td  class="bg-faded"><strong class="float-left">Basic Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="gross_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_gross,2)}}</span></td>
          </tr>

		  <tr>
            <td class="bg-faded"><strong class="float-left">Discount Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td class="bg-white font-weight-bold"> <span class="font-weight-bold ml-1 float-right" id="discount_amount_total"> {{number_format($get_data->total_discount,2)}}  </span></td>
          </tr> 
          <tr>
            <td class="bg-faded"><strong class="float-left">Net Amount:{{$space}}({{$get_data->currency_notation}} )</strong></td>
            <td id="net_amount_total"><span class="bg-white font-weight-bold ml-1 float-right"> {{number_format($get_data->net_total_amount,2)}}</span></td>
          </tr>
          <tr>
            <td class="bg-faded"><strong class="float-left">VAT Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="vat_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_vat,2)}}</span></td>
          </tr> 
		  
          <tr>
            <td class="bg-faded"><strong class="float-left">Gross Total:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="invoice_amount_total"><span class="bg-white font-weight-bold ml-1 float-right ">  {{number_format($get_data->total_invoice_value,2)}} </span></td>
          </tr> 
        </table>  
		</div><!--tab-pane active--> 
  
		  
	    <div class="tab-pane" id="tab-eg115-2" role="tabpanel">
		 <div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >
		 <table class="table table-striped table-bordered table-sm" cellspacing="0" width="100%">
		 <thead>
		  <tr>
		    <th style="min-width:130px; text-align: left;">Material Code</th>
			<th style="min-width:330px; text-align: left;">Material Name</th>
			<th style="min-width:70px; text-align: left;">UOM</th>
			<th style="min-width:65px; text-align: right;">Qty</th>
			<th style="min-width:100px; text-align: right;">Unit Price</th>
			<th style="min-width:100px; text-align: right;">Discount</th>
			<th style="min-width:120px; text-align: right;">Net Amount</th>
			<th style="min-width:130px; text-align: right;">Total (Vat Incl)</th> 
			<th style="text-align: right;">Amendment history</th> 
		  </tr> 
		 <tbody id="dynmic_row1"> 
	        @foreach($get_data_details1 as $details1)
		  
				<tr id="row_0">
					<td id="mitem_0" style="text-align: left;"> 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details1->mat_code}} 
					</label> 
					</td>

					<td id="mitem_0" style="text-align: left;" > 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details1->material_name}} 
					</label> 
					</td>

					<td id="uitem_0" style="text-align: left;" >
					<label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2 " >{{$details1->unit_notation}} </label> 
					</td> 
					<td id="qitem_0" style="text-align: right;">
					<label  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 " >{{$details1->quantity}}</label>
					</td> 
					<td id="pitem_0" style="text-align: right;">
					<label style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]"class=" font-weight-bold ml-2 ">{{number_format($details1->unite_price,2)}} </label></td>
					<td id="ditem_0" style="text-align: right;">
					<label  style="text-align: center;" value=""   id="discount_0" type="text" name="discount[]"class=" font-weight-bold ml-2 ">{{number_format($details1->discount,2)}}</label></td> 
					 
					<td id="naitem_0" style="text-align: right;">
					<label  style="text-align: center;" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 ">{{number_format($details1->net_amount,2)}}</label></td>
					<td id="titem_0" style="text-align: right;" >
					<label  style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 ">{{number_format($details1->total,2)}}</label>
					</td> 
					<td id="titem_0" style="text-align: right;" >
					<label  style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 ">{{$details1->count}}</label>
					</td> 
				</tr>
				
			@endforeach 
	 	  </tbody> 
         </thead>
        </table>
		</div>
	   </div>

	  </div>
	 </div> 
    </div> 





	   </div>        <!--  container-->
		<br><br>
     </div>        <!--card-body-->
	</div>        <!--main-card mb-3 card-->
   </div>        <!--tab-pane tabs-animation fade show active-->
  </div>        <!--tab-content-->
 </div>        <!--app-main__inner-->
 
 @include('theme_layout/footer')
 
</div>     <!--app-main__outer--> 
<style>
	@media only screen and (max-width:480px) {
  .tablesm

{
  width: 100% !important;
}
}
	</style>
<script>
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

			});


</script> 
 